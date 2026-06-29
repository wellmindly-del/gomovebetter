<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TherapistDetails;
use App\Models\TherapistAvailability;
use App\Models\TherapyBooking;
use App\Models\Coupan; 
use Illuminate\Support\Facades\Session;
use App\Models\Service;
use App\Services\AdminNotificationService;
use App\Models\User;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Show booking form (requires login)
     */
    public function create($therapist_id)
    {
        $therapist = TherapistDetails::with(['user', 'availabilities'])
            ->where(function($q) use ($therapist_id) {
                $q->where('id', $therapist_id)
                  ->orWhere('user_id', $therapist_id);
            })
            ->where('status', 1)
            ->first();

        if (!$therapist) {
            abort(404, 'Therapist not found');
        }

        $availableDays = $therapist->availabilities
            ->pluck('day_name')
            ->unique()
            ->values();

        try {
            $services = Service::where('status', 'active')->get();
        } catch (\Exception $e) {
            $services = collect();
        }

        return view('customer.booking', compact('therapist', 'availableDays', 'services'));
    }

    /**
     * AJAX: Get available time slots
     */

    public function getSlots(Request $request)
    {
        $request->validate([
            'therapist_id' => 'required|integer',
            'date'         => 'required|date',
        ]);

        $dayName = Carbon::parse($request->date)->format('l');

        $therapist = TherapistDetails::where(function($q) use ($request) {
            $q->where('id', $request->therapist_id)
              ->orWhere('user_id', $request->therapist_id);
        })->first();

        if (!$therapist) {
            return response()->json([]);
        }

        $slots = TherapistAvailability::where('therapist_id', $therapist->id)
            ->where('day_name', $dayName)
            ->where('is_available', 1)
            ->get();

        $bookedSlots = TherapyBooking::where(function($q) use ($therapist) {
        $q->where('therapist_id', $therapist->id)
          ->orWhere('therapist_id', $therapist->user_id);
    })
    ->where('meeting_date', $request->date)
    ->whereIn('status', ['pending', 'confirmed', 'scheduled', 'paid'])
    ->pluck('meeting_slot')
    ->toArray();

        // Normalize booked slots — strip seconds so both formats match
        // e.g. "10:00 - 11:00" and "10:00:00 - 11:00:00" both become "10:00 - 11:00"
        $normalizedBooked = array_map(function($slot) {
            return preg_replace('/(\d{2}:\d{2}):\d{2}/', '$1', $slot);
        }, $bookedSlots);

        $availableSlots = [];
        foreach ($slots as $slot) {
            // Normalize slot label too (strip seconds)
            $startNorm = substr($slot->start_time, 0, 5); // "10:00:00" → "10:00"
            $endNorm   = substr($slot->end_time, 0, 5);   // "11:00:00" → "11:00"
            $labelNorm = $startNorm . ' - ' . $endNorm;   // "10:00 - 11:00"

            $availableSlots[] = [
                'id'     => $slot->id,
                'label'  => $labelNorm,
                'start'  => $startNorm,
                'end'    => $endNorm,
                'booked' => in_array($labelNorm, $normalizedBooked),
            ];
        }

        return response()->json($availableSlots);
    }
    
    // public function getSlots(Request $request)
    // {
    //     $request->validate([
    //         'therapist_id' => 'required|integer',
    //         'date' => 'required|date',
    //     ]); 

    //     $dayName = Carbon::parse($request->date)->format('l');

    //     $therapist = TherapistDetails::where(function($q) use ($request) {
    //         $q->where('id', $request->therapist_id)
    //           ->orWhere('user_id', $request->therapist_id);
    //     })->first();

    //     if (!$therapist) {
    //         return response()->json([]);
    //     }

    //     $slots = TherapistAvailability::where('therapist_id', $therapist->id)
    //         ->where('day_name', $dayName)
    //         ->where('is_available', 1)
    //         ->get();

    //     $bookedSlots = TherapyBooking::where('therapist_id', $therapist->id)
    //         ->where('meeting_date', $request->date)
    //         ->whereIn('status', ['pending', 'confirmed', 'scheduled', 'paid'])
    //         ->pluck('meeting_slot')
    //         ->toArray();

    //     $availableSlots = [];
    //     foreach ($slots as $slot) {
    //         $slotLabel = $slot->start_time . ' - ' . $slot->end_time;

    //             $availableSlots[] = [
    //                 'id' => $slot->id,
    //                 'label' => $slotLabel,
    //                 'start' => $slot->start_time,
    //                 'end' => $slot->end_time,
    //                  'booked' => in_array($slotLabel, $bookedSlots),
    //             ];
          
    //         // if (!in_array($slotLabel, $bookedSlots)) {
    //         //     $availableSlots[] = [
    //         //         'id' => $slot->id,
    //         //         'label' => $slotLabel,
    //         //         'start' => $slot->start_time,
    //         //         'end' => $slot->end_time,
    //         //          'booked' => in_array($slotLabel, $bookedSlots),
    //         //     ];
    //         // }
    //     }

    //     return response()->json($availableSlots);
    // }

    /**
     * Store booking — creates PENDING booking (customer sends request)
     */
    public function store(Request $request)
    {
        $request->validate([
            'therapist_id' => 'required|integer',
            'service_id' => 'nullable|integer',
            'meeting_date' => 'required|date|after_or_equal:today',
            'meeting_slot' => 'required|string',
            'notes' => 'nullable|string|max:1000',
        ]);

        $therapist = TherapistDetails::where(function($q) use ($request) {
            $q->where('id', $request->therapist_id)
              ->orWhere('user_id', $request->therapist_id);
        })->first();

        if (!$therapist) {
            return back()->with('error', 'Therapist not found');
        }

        $realTherapistUserId = $therapist->user_id;

        // Check slot already booked
        $alreadyBooked = TherapyBooking::where('therapist_id', $realTherapistUserId)
            ->where('meeting_date', $request->meeting_date)
            ->where('meeting_slot', $request->meeting_slot)
            ->whereIn('status', ['pending', 'confirmed', 'scheduled', 'paid'])
            ->exists();

        if ($alreadyBooked) {
            return back()->with('error', 'This slot is already booked. Please select another time.');
        }

         // Calculate price
    $price = $therapist->fee ?? 0;
    $serviceImage = null;
    $serviceId = $request->service_id;

    if ($serviceId) {
        try {
            $service = Service::find($serviceId);
            if ($service) {
                $price = $service->price ?? $price;
                $serviceImage = $service->image ?? null;
            }
        } catch (\Exception $e) {}
    }

    // Check for applied coupon
    $discountPercentage = 0;
    $couponId = null;
    $finalPrice = $price;

    if (Session::has('applied_coupon')) {
        $couponData = Session::get('applied_coupon');
        // Verify coupon is still valid
        $coupon = Coupan::find($couponData['id']);
        if ($coupon && $coupon->status && $coupon->used_count < $coupon->usage_limit) {
            $discountPercentage = $couponData['discount_percent'];
            $couponId = $coupon->id;
            $finalPrice = $couponData['final_price'];
        }
        Session::forget('applied_coupon');
    }

    // Create booking
    $booking = TherapyBooking::create([
        'customer_id'         => Auth::id(),
        'therapist_id'        => $realTherapistUserId,
        'service_id'          => $serviceId,
        'meeting_date'        => $request->meeting_date,
        'meeting_slot'        => $request->meeting_slot,
        'notes'               => $request->notes,
        'status'              => 'confirmed',
        'price'               => $price,
        'discount_percentage' => $discountPercentage,
        'coupon_id'           => $couponId,
        'currency'            => $therapist->currency ?? 'INR',
        'pay_link_date_time'  => now(),
    ]);

    // If coupon used, increment usage
    if ($couponId) {
        $coupon = Coupan::find($couponId);
        if ($coupon) {
            $coupon->incrementUsage();
        }
    }

    AdminNotificationService::newBooking($booking);

    // AdminNotificationService::notify(
    //         'new_booking_therapist',
    //         'New Session Booking',
    //         "You have a new booking from " . (Auth::user()->name ?? 'a customer') . " on " . Carbon::parse($request->meeting_date)->format('d M Y') . " at " . $request->meeting_slot,
    //         [
    //             'icon' => 'fas fa-calendar-check',
    //             'icon_color' => '#10b981',
    //             'link' => route('counsellor.bookings'), // therapist dashboard link
    //             'meta' => [
    //                 'booking_id' => $booking->id,
    //                 'customer_name' => Auth::user()->name ?? 'Customer',
    //                 'date' => $request->meeting_date,
    //                 'slot' => $request->meeting_slot,
    //                 'amount' => $finalPrice,
    //             ],
    //         ]
    //     );


    return redirect()->route('booking.success', $booking->id)
        ->with('success', $couponId 
            ? 'Booking request sent with ' . $discountPercentage . '% discount!' 
            : 'Booking created successfully. Please complete payment.');
}

        // Calculate price
    //     $price = $therapist->fee ?? 0;
    //     $serviceImage = null;

    //     if ($request->service_id) {
    //         try {
    //             $service = Service::find($request->service_id);
    //             if ($service) {
    //                 $price = $service->price ?? $price;
    //                 $serviceImage = $service->image ?? null;
    //             }
    //         } catch (\Exception $e) {
    //             // ignore
    //         }
    //     }

    //     // Create booking with PENDING status
    //     $booking = TherapyBooking::create([
    //         'customer_id'         => Auth::id(),
    //         'therapist_id'        => $realTherapistUserId,
    //         'service_id'          => $request->service_id,
    //         'meeting_date'        => $request->meeting_date,
    //         'meeting_slot'        => $request->meeting_slot,
    //         'notes'               => $request->notes,
    //         'status'              => 'pending',  // 🔥 Default: pending (counsellor needs to confirm)
    //         'price'               => $price,
    //         'currency'            => $therapist->currency ?? 'INR',
    //         'discount_percentage' => 0,
    //         'pay_link_date_time'  => now(),
    //     ]);

    //     // TODO: Send notification to counsellor (email/SMS)
    //     // $this->notifyCounsellor($therapist, $booking);

    //     return redirect()->route('booking.success', $booking->id)
    //         ->with('success', 'Booking request sent! Waiting for counsellor confirmation.');
    // }

    /**
     * Booking success page
     */
    public function success($id)
    {
        $booking = TherapyBooking::with(['therapist', 'therapistDetails', 'service'])
            ->where('customer_id', Auth::id())
            ->findOrFail($id);

        return view('customer.booking-success', compact('booking'));
    }

    /**
     * My Bookings page
     */

    public function myBookings()
{
    $statusFilter = request('status', 'all');
    $dateFilter = request('date');

    $bookings = TherapyBooking::with(['therapist', 'therapistDetails', 'service'])
        ->where('customer_id', Auth::id())
        ->when($statusFilter != 'all', function ($query) use ($statusFilter) {
            $query->where('status', $statusFilter);
        })
        ->when($dateFilter, function ($query, $date) {
            $query->whereDate('meeting_date', $date);
        })
        ->latest()
        ->paginate(10)
        ->appends([
            'status' => $statusFilter,
            'date' => $dateFilter
        ]);

    return view('customer.bookings.index', compact('bookings', 'statusFilter', 'dateFilter')); 
}

    // public function myBookings()
    // {
    //     $bookings = TherapyBooking::with(['therapist', 'therapistDetails', 'service'])
    //         ->where('customer_id', Auth::id())
    //         ->latest()
    //         ->paginate(10);

    //     return view('customer.bookings.index', compact('bookings')); 
    // }

    /**
     * Customer pays for confirmed booking
     */
    public function payBooking($booking_id)
    {
        $booking = TherapyBooking::with(['therapist', 'therapistDetails', 'service'])
            ->where('customer_id', Auth::id())
            ->where('status', 'confirmed')
            ->findOrFail($booking_id);

        return view('customer.payment', compact('booking'));
    }

    /**
 * Show single booking detail (customer view)
 */
public function show($id)
{
    $booking = TherapyBooking::with([
        'therapist', 
        'therapistDetails', 
        'service', 
        'customer',  
        'customerDetails', 
        'payment',
        'stripeTransaction',
        'zoommetting',
        'review',
        'customerReview'
    ])
    ->where('customer_id', Auth::id())
    ->findOrFail($id);

    return view('customer.bookings.show', compact('booking'));
}


/**
 * Apply Coupon to Booking (AJAX)
 */
// public function applyCoupon(Request $request)
// {
//     $request->validate([
//         'code'          => 'required|string',
//         'therapist_id'  => 'required|integer',
//         'price'         => 'required|numeric|min:0',
//     ]);

//     $coupon = Coupan::where('code', strtoupper($request->code))->first();

//     if (!$coupon) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Invalid coupon code.'
//         ]);
//     }

//     // Check status
//     if (!$coupon->status) {
//         return response()->json([
//             'success' => false,
//             'message' => 'This coupon is inactive.'
//         ]);
//     }

//     // Check dates
//     if ($coupon->start_date && now()->lt($coupon->start_date)) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Coupon not valid yet. Starts ' . $coupon->start_date->format('d M Y')
//         ]);
//     }
//     if ($coupon->end_date && now()->gt($coupon->end_date)) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Coupon expired on ' . $coupon->end_date->format('d M Y')
//         ]);
//     }

//     // Check usage limit
//     if ($coupon->used_count >= $coupon->usage_limit) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Coupon usage limit reached.'
//         ]);
//     }

//     // Check once_per_user
//     if ($coupon->once_per_user && $coupon->hasUserUsed(Auth::id(), $coupon->id)) {
//         return response()->json([
//             'success' => false,
//             'message' => 'You have already used this coupon.'
//         ]);
//     }

//     // Calculate discount
//     $originalPrice = $request->price;
//     $discountAmount = round($originalPrice * ($coupon->discount_percent / 100), 2);
//     $finalPrice = max(0, $originalPrice - $discountAmount);

//     // Store in session
//     Session::put('applied_coupon', [
//         'id'                => $coupon->id,
//         'code'              => $coupon->code,
//         'discount_percent'  => $coupon->discount_percent,
//         'discount_amount'   => $discountAmount,
//         'original_price'    => $originalPrice,
//         'final_price'       => $finalPrice,
//     ]);

//     return response()->json([
//         'success'         => true,
//         'message'         => 'Coupon applied! ' . $coupon->discount_percent . '% off',
//         'code'            => $coupon->code,
//         'discount_percent'=> $coupon->discount_percent,
//         'discount_amount' => $discountAmount,
//         'original_price'  => $originalPrice,
//         'final_price'     => $finalPrice,
//     ]);
// }

        public function applyCoupon(Request $request)
{
    $request->validate([
        'code'          => 'required|string',
        'therapist_id'  => 'required|integer',
        'price'         => 'required|numeric|min:0',
    ]);

    $coupon = Coupan::where('code', strtoupper($request->code))->first();

    if (!$coupon) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid coupon code.'
        ]);
    }

    // ✅ Check dates FIRST — expired message has priority over inactive
    if ($coupon->start_date && now()->lt($coupon->start_date)) {
        return response()->json([
            'success' => false,
            'message' => 'Coupon not valid yet. Starts ' . $coupon->start_date->format('d M Y')
        ]);
    }
    if ($coupon->end_date && now()->gt($coupon->end_date)) {
        return response()->json([
            'success' => false,
            'message' => 'Coupon expired on ' . $coupon->end_date->format('d M Y')
        ]);
    }

    // Check status (ab yeh date check ke baad chalega)
    if (!$coupon->status) {
        return response()->json([
            'success' => false,
            'message' => 'This coupon is inactive.'
        ]);
    }

    // Check usage limit
    if ($coupon->used_count >= $coupon->usage_limit) {
        return response()->json([
            'success' => false,
            'message' => 'Coupon usage limit reached.'
        ]);
    }

    // Check once_per_user
    if ($coupon->once_per_user && $coupon->hasUserUsed(Auth::id(), $coupon->id)) {
        return response()->json([
            'success' => false,
            'message' => 'You have already used this coupon.'
        ]);
    }

    // Calculate discount
    $originalPrice = $request->price;
    $discountAmount = round($originalPrice * ($coupon->discount_percent / 100), 2);
    $finalPrice = max(0, $originalPrice - $discountAmount);

    // Store in session
    Session::put('applied_coupon', [
        'id'                => $coupon->id,
        'code'              => $coupon->code,
        'discount_percent'  => $coupon->discount_percent,
        'discount_amount'   => $discountAmount,
        'original_price'    => $originalPrice,
        'final_price'       => $finalPrice,
    ]);

    return response()->json([
        'success'         => true,
        'message'         => 'Coupon applied! ' . $coupon->discount_percent . '% off',
        'code'            => $coupon->code,
        'discount_percent'=> $coupon->discount_percent,
        'discount_amount' => $discountAmount,
        'original_price'  => $originalPrice,
        'final_price'     => $finalPrice,
    ]);
}

/**
 * Remove Applied Coupon
 * 
 */
public function removeCoupon(Request $request)
{
    Session::forget('applied_coupon');
    return response()->json(['success' => true]);
}


}
