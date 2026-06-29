<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; 
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\UserDetail; 
use App\Models\TherapistDetails;   
use App\Models\TherapyBooking;
use App\Services\AdminNotificationService;
use App\Models\TherapistReview;
use App\Models\TherapistAvailability;
use App\Models\ZoomMeeting;
use App\Models\WithdrawalRequest;
use App\Models\TherapistEarning;
use App\Models\CustomerReview;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Mail\CounsellorPasswordResetOtpMail;

class CounsellorAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->role === 'therapist') {
            return redirect()->route('counsellor.dashboard');
        }
        return view('counsellor.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]); 

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        $user = User::where('email', $request->email)->first();

        $therapist = TherapistDetails::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'No account found with this email.'])->onlyInput('email');
        }

        if ($user->role !== 'therapist') {
            return back()->withErrors(['email' => 'This portal is only for Counsellors.'])->onlyInput('email');
        }

         // Agar therapist nahi mila
if (!$therapist) {
    return back()
        ->withErrors(['email' => 'Therapist not found.'])
        ->onlyInput('email');
}

// Agar therapist inactive hai
if (!$therapist->status) {
    return back()
        ->withErrors(['email' => 'Your account has been inactive. Please contact support.'])
        ->onlyInput('email');
}


        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->route('counsellor.dashboard')
                ->with('success', 'Welcome back, ' . Auth::user()->name . '!');
        }

        return back()->withErrors(['email' => 'Invalid password.'])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check() && Auth::user()->role === 'therapist') {
            return redirect()->route('counsellor.dashboard');
        }
        return view('counsellor.auth.register');
    }

    public function register(Request $request)
    {
        Log::info('COUNSELLOR REGISTER METHOD CALLED', [
            'method' => $request->method(),
            'all' => $request->except(['password', 'password_confirmation'])
        ]);

        try {
            $validated = $request->validate([
                'name'                  => 'required|string|max:100',
                'email'                 => 'required|email|unique:users,email',
                'phone'                 => 'required|string|max:20',
                'password'              => 'required|string|min:6|confirmed',
                'terms'                 => 'required|accepted',
                'gender'                => 'nullable|string|in:male,female,other,prefer_not_to_say',
                'dob'                   => 'nullable|date|before:today',
                'age'                   => 'nullable|integer|min:18|max:120',
                'language'              => 'nullable|string|max:100',
                'profile_photo'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'address_line1'         => 'nullable|string|max:255',
                'address_line2'         => 'nullable|string|max:255',
                'city'                  => 'nullable|string|max:100',
                'state'                 => 'nullable|string|max:100',
                'country'               => 'nullable|string|max:100',
                'postal_code'           => 'nullable|string|max:20',
                'specialization'        => 'required|string|max:200',
                'qualification'         => 'required|string|max:200',
                'experience'            => 'required|string|max:50',
                'reg_no'                => 'nullable|string|max:100',
                'fee'                   => 'nullable|string|max:50',
                'currency'              => 'nullable|string|max:10',
                'mode_session'          => 'nullable|string|max:100',
                'session_duration'      => 'nullable|string|max:50',
                'online_method'         => 'nullable|string|max:50',
                'bio'                   => 'nullable|string|max:2000',
                'therapy_style'         => 'nullable|string|max:1000',
                'achievements'          => 'nullable|string|max:1000',
                'certificates'          => 'nullable|string|max:1000',
                'linkedin'              => 'nullable|string|max:255',
                'instagram'             => 'nullable|string|max:255',
                'facebook'              => 'nullable|string|max:255',
                'websitelink'           => 'nullable|string|max:255',
            ]);

            Log::info('COUNSELLOR VALIDATION PASSED');

            $profilePhotoPath = null;
            if ($request->hasFile('profile_photo')) {
                $profilePhotoPath = $request->file('profile_photo')->store('profile_photos', 'public');
                Log::info('COUNSELLOR PHOTO UPLOADED: ' . $profilePhotoPath);
            }

            $user = User::create([
                'name'          => $request->name,
                'email'         => $request->email,
                'phone'         => $request->phone,
                'password'      => Hash::make($request->password),
                'role'          => 'therapist',
                'is_active'     => 1,
                'full_name'     => $request->name,
                'address_line1' => $request->address_line1,
                'address_line2' => $request->address_line2,
                'city'          => $request->city,
                'state'         => $request->state,
                'country'       => $request->country,
                'postal_code'   => $request->postal_code,
            ]);

            Log::info('COUNSELLOR USER CREATED ID: ' . $user->id);

            UserDetail::create([
                'user_id'               => $user->id,
                'full_name'             => $request->name,
                'phone_number'          => $request->phone,
                'status'                => 1,
                'profile_photo'         => $profilePhotoPath,
                'gender'                => $request->gender,
                'dob'                   => $request->dob,
                'age'                   => $request->age,
                'city'                  => $request->city,
                'state'                 => $request->state,
                'country'               => $request->country,
                'language_preference'   => $request->language,
            ]);

            Log::info('COUNSELLOR USER DETAIL CREATED');

           $therapist = TherapistDetails::create([
                'user_id'           => $user->id,
                'first_name'        => $request->name,
                'full_name'         => $request->name,
                'email'             => $request->email,
                'phone_number'      => $request->phone,
                'gender'            => $request->gender,
                'dob'               => $request->dob,
                'profile_photo'     => $profilePhotoPath,
                'address_line1'     => $request->address_line1,
                'address_line2'     => $request->address_line2,
                'city'              => $request->city,
                'state'             => $request->state,
                'country'           => $request->country,
                'postal_code'       => $request->postal_code,
                'specialization'    => $request->specialization,
                'qualification'     => $request->qualification,
                'experience'        => $request->experience,
                'reg_no'            => $request->reg_no,
                'fee'               => $request->fee,
                'currency'          => $request->currency,
                'mode_session'      => $request->mode_session,
                'session_duration'  => $request->session_duration,
                'online_method'     => $request->online_method,
                'language'          => $request->language,
                'bio'               => $request->bio,
                'therapy_style'     => $request->therapy_style,
                'achievements'      => $request->achievements,
                'certificates'      => $request->certificates,
                'linkedin'          => $request->linkedin,
                'instagram'         => $request->instagram,
                'facebook'          => $request->facebook,
                'websitelink'       => $request->websitelink,
                'status'            => 1,
                'aproovestatus'     => '0',
                'wallet'            => 0,
            ]);

            Log::info('COUNSELLOR THERAPIST DETAILS CREATED');

            Auth::login($user);

            AdminNotificationService::counsellorRegistered($therapist);

            return redirect()->route('counsellor.dashboard')
                ->with('success', 'Application submitted! Your profile is under review.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('COUNSELLOR VALIDATION FAILED: ' . json_encode($e->errors()));
            throw $e;
        } catch (\Exception $e) {
            Log::error('COUNSELLOR EXCEPTION: ' . $e->getMessage());
            Log::error('COUNSELLOR TRACE: ' . $e->getTraceAsString());
            return back()->withErrors(['general' => 'Server Error: ' . $e->getMessage()])->withInput();
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('counsellor.login') 
            ->with('success', 'You have been logged out.');
    }

    public function dashboard()
    {
        $therapist = TherapistDetails::where('user_id', Auth::id())->first();

        $totalBookings     = TherapyBooking::where('therapist_id', Auth::id())->count();
        $pendingBookings   = TherapyBooking::where('therapist_id', Auth::id())->where('status', 'pending')->count();
        $confirmedBookings = TherapyBooking::where('therapist_id', Auth::id())->where('status', 'confirmed')->count();
        $paidBookings      = TherapyBooking::where('therapist_id', Auth::id())->where('status', 'paid')->count();
        $upcomingBookings  = TherapyBooking::where('therapist_id', Auth::id())
            ->whereIn('status', ['confirmed', 'paid'])
            ->where('meeting_date', '>=', date('Y-m-d'))
            ->count();

            //rating stats

            $therapistrt = TherapistDetails::where('user_id', Auth::id())
            ->with(['user.receivedTherapistReviews' => function($q) {
                $q->where('is_visible', 1)
                  ->with('customer')
                  ->latest()
                  ->limit(10);
            }])
            ->firstOrFail();

        $reviews = TherapistReview::where('therapist_id', Auth::id())
            ->where('is_visible', 1)
            ->with('customer')
            ->latest()
            ->paginate(10);

        $avgRating = TherapistReview::where('therapist_id', Auth::id())
            ->where('is_visible', 1)
            ->avg('rating');

        $totalReviews = TherapistReview::where('therapist_id', Auth::id())
            ->where('is_visible', 1)
            ->count();

        // Rating distribution
        $ratingStats = [];
        for ($i = 5; $i >= 1; $i--) {
            $ratingStats[$i] = TherapistReview::where('therapist_id', Auth::id())
                ->where('rating', $i)
                ->where('is_visible', 1)
                ->count();
        } 


        return view('counsellor.dashboard', compact(
            'therapist', 'totalBookings', 'pendingBookings', 'confirmedBookings', 'paidBookings', 'upcomingBookings', 'therapistrt', 'reviews', 'avgRating', 'totalReviews', 'ratingStats'
        ));
    }

    /**
     * Show Profile Edit Form
     */
    public function profile()
    {
        $therapist = TherapistDetails::where('user_id', Auth::id())->firstOrFail();

        $userDetail = UserDetail::where('user_id', Auth::id())->first();
        return view('counsellor.profile', compact('therapist'));
    }

    //     public function publicProfile($therapist_id)
    // {
    //     $therapist = TherapistDetails::where('user_id', $therapist_id)
    //         ->with(['user.receivedTherapistReviews' => function($q) {
    //             $q->where('is_visible', 1)
    //               ->with('customer')
    //               ->latest()
    //               ->limit(10);
    //         }])
    //         ->firstOrFail();

    //     $reviews = TherapistReview::where('therapist_id', $therapist_id)
    //         ->where('is_visible', 1)
    //         ->with('customer')
    //         ->latest()
    //         ->paginate(10);

    //     $avgRating = TherapistReview::where('therapist_id', $therapist_id)
    //         ->where('is_visible', 1)
    //         ->avg('rating');

    //     $totalReviews = TherapistReview::where('therapist_id', $therapist_id)
    //         ->where('is_visible', 1)
    //         ->count();

    //     // Rating distribution
    //     $ratingStats = [];
    //     for ($i = 5; $i >= 1; $i--) {
    //         $ratingStats[$i] = TherapistReview::where('therapist_id', $therapist_id)
    //             ->where('rating', $i)
    //             ->where('is_visible', 1)
    //             ->count();
    //     } 

    //     return view('counsellor.dashboard', compact(
    //         'therapist', 'reviews', 'avgRating', 'totalReviews', 'ratingStats'
    //     ));
    // }

    /**
     * Update Profile
     */
    public function updateProfile(Request $request)
    {
        Log::info('COUNSELLOR PROFILE UPDATE CALLED', [
            'user_id' => Auth::id(),
            'all' => $request->except(['_token', '_method'])
        ]);

        try {
            $therapist = TherapistDetails::where('user_id', Auth::id())->firstOrFail();
            $user = Auth::user();

            $validated = $request->validate([
                'first_name'        => 'required|string|max:100',
                'middle_name'       => 'nullable|string|max:100',
                'last_name'         => 'nullable|string|max:100',
                'phone_number'      => 'required|string|max:20',
                'gender'            => 'nullable|string|in:male,female,other,prefer_not_to_say',
                'dob'               => 'nullable|date|before:today',
                'age'               => 'nullable|integer|min:18|max:120',
                'profile_photo'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'remove_photo'      => 'nullable|in:0,1',

                // Address
                'address_line1'     => 'nullable|string|max:255',
                'address_line2'     => 'nullable|string|max:255',
                'city'              => 'nullable|string|max:100',
                'state'             => 'nullable|string|max:100',
                'country'           => 'nullable|string|max:100',
                'postal_code'       => 'nullable|string|max:20',

                // Professional
                'specialization'    => 'required|string|max:200',
                'qualification'     => 'required|string|max:200',
                'experience'        => 'required|string|max:50',
                'reg_no'            => 'nullable|string|max:100',
                'fee'               => 'nullable|string|max:50',
                'currency'          => 'nullable|string|max:10',
                'mode_session'      => 'nullable|string|max:100',
                'session_duration'  => 'nullable|string|max:50',
                'online_method'     => 'nullable|string|max:50',
                'language'          => 'nullable|string|max:100',

                // Profile
                'bio'               => 'nullable|string|max:2000',
                'therapy_style'     => 'nullable|string|max:1000',
                'achievements'      => 'nullable|string|max:1000',
                'certificates'      => 'nullable|string|max:1000',

                // Social
                'linkedin'          => 'nullable|string|max:255',
                'instagram'         => 'nullable|string|max:255',
                'facebook'          => 'nullable|string|max:255',
                'websitelink'       => 'nullable|string|max:255',
                'current_password'      => 'required_with:new_password',
                'new_password'          => 'nullable|min:6|confirmed',
            ]);

            // Handle Profile Photo
            $profilePhotoPath = $therapist->profile_photo;

            if ($request->input('remove_photo') == '1') {
                if ($therapist->profile_photo && Storage::disk('public')->exists($therapist->profile_photo)) {
                    Storage::disk('public')->delete($therapist->profile_photo);
                }
                $profilePhotoPath = null;
            }

            if ($request->hasFile('profile_photo')) {
                // Delete old photo
                if ($therapist->profile_photo && Storage::disk('public')->exists($therapist->profile_photo)) {
                    Storage::disk('public')->delete($therapist->profile_photo);
                }
                $profilePhotoPath = $request->file('profile_photo')->store('profile_photos', 'public');
            }

            // Build full name
            $fullName = trim(implode(' ', array_filter([
                $request->first_name,
                $request->middle_name,
                $request->last_name
            ])));

            // Update User
            $user->update([
                'name'          => $fullName ?: $request->first_name,
                'full_name'     => $fullName ?: $request->first_name,
                'phone'         => $request->phone_number,
                'address_line1' => $request->address_line1,
                'address_line2' => $request->address_line2,
                'city'          => $request->city,
                'state'         => $request->state,
                'country'       => $request->country,
                'postal_code'   => $request->postal_code,
            ]);

                        // Handle Password Change
            if ($request->filled('new_password')) {
                if (!Hash::check($request->current_password, $user->password)) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'current_password' => ['Current password is incorrect.']
                    ]);
                }
                $user->update(['password' => Hash::make($request->new_password)]);
            }

            // Update UserDetail
            UserDetail::where('user_id', $user->id)->update([
                'full_name'             => $fullName ?: $request->first_name,
                'phone_number'          => $request->phone_number,
                'profile_photo'         => $profilePhotoPath,
                'gender'                => $request->gender,
                'dob'                   => $request->dob,
                'age'                   => $request->age,
                'city'                  => $request->city,
                'state'                 => $request->state,
                'country'               => $request->country,
                'language_preference'   => $request->language,
            ]);

            // Update TherapistDetails
            $therapist->update([
                'first_name'        => $request->first_name,
                'middle_name'       => $request->middle_name,
                'last_name'         => $request->last_name,
                'full_name'         => $fullName ?: $request->first_name,
                'phone_number'      => $request->phone_number,
                'gender'            => $request->gender,
                'dob'               => $request->dob,
                'age'               => $request->age, 
                'profile_photo'     => $profilePhotoPath,
                'address_line1'     => $request->address_line1,
                'address_line2'     => $request->address_line2,
                'city'              => $request->city,
                'state'             => $request->state,
                'country'           => $request->country,
                'postal_code'       => $request->postal_code,
                'specialization'    => $request->specialization,
                'qualification'     => $request->qualification,
                'experience'        => $request->experience,
                'reg_no'            => $request->reg_no,
                'fee'               => $request->fee,
                'currency'          => $request->currency,
                'mode_session'      => $request->mode_session,
                'session_duration'  => $request->session_duration,
                'online_method'     => $request->online_method,
                'language'          => $request->language,
                'bio'               => $request->bio,
                'therapy_style'     => $request->therapy_style,
                'achievements'      => $request->achievements,
                'certificates'      => $request->certificates,
                'linkedin'          => $request->linkedin,
                'instagram'         => $request->instagram,
                'facebook'          => $request->facebook,
                'websitelink'       => $request->websitelink,
            ]);

            Log::info('COUNSELLOR PROFILE UPDATED ID: ' . $therapist->id);

            return redirect()->route('counsellor.profile')
                ->with('success', 'Profile updated successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('PROFILE UPDATE VALIDATION FAILED: ' . json_encode($e->errors()));
            throw $e;
        } catch (\Exception $e) {
            Log::error('PROFILE UPDATE EXCEPTION: ' . $e->getMessage());
            return back()->withErrors(['general' => 'Server Error: ' . $e->getMessage()])->withInput();
        }
    }

//    public function bookings()
//    {
//        $bookings = TherapyBooking::with(['customer', 'service'])
//            ->where('therapist_id', Auth::id())
//            ->latest()
//            ->paginate(10);
//
//        return view('counsellor.bookings', compact('bookings'));
//    }

    public function bookings(Request $request)
    {
        $query = TherapyBooking::with(['customer', 'service'])
            ->where('therapist_id', Auth::id());

        if ($request->filled('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $bookings = $query->latest()->paginate(10);

        return view('counsellor.bookings', compact('bookings'));
    }

    public function confirmBooking($booking_id)
    {
        $booking = TherapyBooking::where('therapist_id', Auth::id())
            ->where('id', $booking_id)
            ->where('status', 'pending')
            ->first();

        if (!$booking) {
            return back()->with('error', 'Booking not found or already processed.');
        }

        $booking->update([
            'status' => 'confirmed',
            'pay_link_date_time' => now(),
        ]);

        return back()->with('success', 'Booking confirmed! Customer can now make payment.');
    }

    public function rejectBooking($booking_id)
    {
        $booking = TherapyBooking::where('therapist_id', Auth::id())
            ->where('id', $booking_id)
            ->where('status', 'pending')
            ->first();

        if (!$booking) {
            return back()->with('error', 'Booking not found or already processed.');
        }

        $booking->update(['status' => 'rejected']);

        return back()->with('success', 'Booking rejected.');
    }

    public function completeBooking($booking_id)
{
    $booking = TherapyBooking::where('therapist_id', Auth::id())
        ->where('id', $booking_id)
        ->whereIn('status', ['paid', 'scheduled'])
        ->first();

    if (!$booking) { 
        return back()->with('error', 'Booking not found or cannot be completed.');
    }

    if ($booking->meeting_date > date('Y-m-d')) {
        return back()->with('error', 'Booking cannot be completed until the meeting date.');
    }

    $therapist = TherapistDetails::where('user_id', Auth::id())->first();
    $amount = $booking->price ?? $therapist->fee ?? 0;

    $booking->update(['status' => 'completed']);

    if ($therapist && $amount > 0) {
        // Add to wallet
        $therapist->wallet += $amount;
        $therapist->save();

        // Log credit transaction
        TherapistEarning::create([
            'rel_id'          => $booking->id,
            'therapist_id'    => Auth::id(),
            'therapist_fee'   => $therapist->fee,
            'user_id'         => $booking->customer_id,
            'service_id'      => $booking->service_id,
            'amount'          => $amount,
            'currency'        => $booking->currency ?? 'INR',
            'keyword'         => 'session_complete',
            'payment_type'    => 'credit',
        ]);
    }

    return back()->with('success', 'Booking completed! ₹' . number_format($amount, 2) . ' added to your wallet.');
}

//     public function completeBooking($booking_id)
//     {
//         $booking = TherapyBooking::where('therapist_id', Auth::id())
//             ->where('id', $booking_id)
//             ->whereIn('status', ['paid', 'scheduled'])
//             ->first();

//         if (!$booking) { 
//             return back()->with('error', 'Booking not found or cannot be completed.');
//         }

//         if ($booking->meeting_date > date('Y-m-d')) {
//             return back()->with('error', 'Booking cannot be completed until the meeting date.');
//         }

//         $booking->update([
//             'status' => 'completed'
//         ]);

//         // Ab therapist ke wallet me amount add karo
//     $therapist = TherapistDetails::where('user_id', Auth::id())->first();
    
//     if ($therapist) {
//         // Agar booking me price set hai toh wahi use karo, warna therapist ka fee
//         $amount = $booking->price ?? $therapist->fee ?? 0;
        
//         if ($amount > 0) {
//             $therapist->wallet += $amount;
//             $therapist->save();
//         }
//     }

//     return back()->with('success', 'Booking marked as completed. Session fee added to your wallet.');
// }

    //     return back()->with('success', 'Booking marked as completed.');
    // }

    public function startMeeting($booking_id)
    {
        $booking = TherapyBooking::where('therapist_id', Auth::id())
            ->where('id', $booking_id)
            ->where('status', 'paid')
            ->first();

        if (!$booking) {
            return back()->with('error', 'Booking not found or payment not completed.');
        }

        $existingMeeting = ZoomMeeting::where('booking_id', $booking->id)->first();
        if ($existingMeeting) {
            return redirect($existingMeeting->start_url);
        }

        $zoomController = app(\App\Http\Controllers\ZoomController::class);

        $slotParts = explode(' - ', $booking->meeting_slot);
        $startTime = $booking->meeting_date . ' ' . trim($slotParts[0]);
        $startTimeFormatted = Carbon::parse($startTime)->format('Y-m-d\TH:i:s');

        $meetingData = [
            'topic'      => 'Therapy Session with ' . $booking->customer->name,
            'startTime'  => $startTimeFormatted,
            'duration'   => 50,
            'booking_id' => $booking->id,
            'user_id'    => Auth::id(),
        ];

        $zoomData = $zoomController->createZoomMeetingwithParams($meetingData);

        if ($zoomData) {
            $booking->update(['status' => 'scheduled']);
            return redirect($zoomData->start_url ?? route('counsellor.bookings'))
                ->with('success', 'Meeting started!');
        }

        return back()->with('error', 'Failed to create Zoom meeting. Please try again.');
    }

    public function availability()
    {
        $therapist = TherapistDetails::where('user_id', Auth::id())->firstOrFail();
        $availabilities = \App\Models\TherapistAvailability::where('therapist_id', $therapist->id)
            ->orderBy('day_name')
            ->get();

        return view('counsellor.availability', compact('therapist', 'availabilities'));
    }

    public function storeAvailability(Request $request)
    {
        $request->validate([
            'day_name'   => 'required',
            'start_time' => 'required',
            'end_time'   => 'required',
        ]);

        $therapist = TherapistDetails::where('user_id', Auth::id())->firstOrFail();

        $slot = TherapistAvailability::create([
            // 'therapist_id'  => Auth::id(),
            'therapist_id' => $therapist->id,
            'day_name'      => $request->day_name,
            'start_time'    => $request->start_time,
            'end_time'      => $request->end_time,
            'is_available'  => 1,
        ]);

        return response()->json([
            'success' => true,
            'slot'    => $slot
        ]);
    }

    public function deleteAvailability($id)
    {
        $therapist = TherapistDetails::where('user_id', Auth::id())->firstOrFail();
        $slot = TherapistAvailability::where('therapist_id', $therapist->id)->findOrFail($id);
        $slot->delete();

        return response()->json([
            'success' => true
        ]);
    }

    /**
 * Show single booking detail (counsellor view)
 */
public function showBooking($booking_id)
{
    $booking = TherapyBooking::with([
        'customer', 
        'customerDetails', 
        'service', 
        'therapist', 
        'therapistDetails',
        'payment',
        'stripeTransaction',
        'zoommetting',
        'review',
        'customerReview'
    ])
    ->where('therapist_id', Auth::id())
    ->where('id', $booking_id)
    ->firstOrFail();

    return view('counsellor.bookings.show', compact('booking'));
}

/**
 * Therapist Withdrawal History
 */
public function withdrawals()
{
    $therapist = TherapistDetails::where('user_id', Auth::id())->first();
    $pendingWithdrawal = WithdrawalRequest::where('therapist_id', Auth::id())
    ->where('status', 'pending')
    ->exists();
    $withdrawals = WithdrawalRequest::where('therapist_id', Auth::id())
        ->latest()
        ->paginate(10);

    return view('counsellor.withdrawals.index', compact('therapist', 'withdrawals', 'pendingWithdrawal'));
}

/**
 * Show Withdrawal Request Form
 */
public function createWithdrawal()
{
    $therapist = TherapistDetails::where('user_id', Auth::id())->firstOrFail();
    return view('counsellor.withdrawals.create', compact('therapist'));
}

/**
 * Store Withdrawal Request 
 */
public function storeWithdrawal(Request $request)
{
    $therapist = TherapistDetails::where('user_id', Auth::id())->firstOrFail();

    $validated = $request->validate([
        'amount' => [ 
            'required',
            'numeric',
            'min:100',
            function ($attribute, $value, $fail) use ($therapist) {
                if ($value > $therapist->wallet) {
                    $fail('Insufficient wallet balance. Available: ₹' . number_format($therapist->wallet, 2));
                }
            },
        ],
        'bank_name'             => 'required|string|max:255',
        'bank_account_number'   => 'required|string|max:50',
        'account_holder_name'   => 'required|string|max:255',
        'bank_ifsc_code'        => 'required|string|regex:/^[A-Z]{4}0[A-Z0-9]{6}$/|max:11',
        'branch_name'           => 'required|string|max:255',
        'swift_code'            => 'nullable|string|max:20',
    ], [
        'bank_ifsc_code.regex' => 'Invalid IFSC code format. Example: SBIN0001234',
        'amount.min'           => 'Minimum withdrawal amount is ₹100',
    ]);

     $withdrawal = WithdrawalRequest::create([
        'therapist_id'          => Auth::id(),
        'amount'                => $request->amount,
        'bank_name'             => $request->bank_name,
        'bank_account_number'   => $request->bank_account_number,
        'account_holder_name'   => $request->account_holder_name,
        'bank_ifsc_code'        => strtoupper($request->bank_ifsc_code),
        'branch_name'           => $request->branch_name,
        'swift_code'            => $request->swift_code,
        'status'                => 0, // pending
    ]);

     AdminNotificationService::withdrawalRequest($withdrawal);

    return redirect()->route('counsellor.withdrawals')
        ->with('success', 'Withdrawal request submitted successfully! It will be processed within 24-48 hours.');
}


/**
 * Therapist: My Transaction History
 */
public function transactions()
{
    $therapist = TherapistDetails::where('user_id', Auth::id())->firstOrFail();

    // $transactions = TherapistEarning::with(['userDetail', 'booking'])
    //     ->where('therapist_id', Auth::id());
    //     ->latest()
    //     ->paginate(15);

    $transactions = TherapistEarning::with(['userDetail', 'booking'])
    ->where('therapist_id', Auth::id())
    ->when(request('type') === 'credit', function ($q) {
        $q->where('amount', '>', 0);
    })
    ->when(request('type') === 'debit', function ($q) {
        $q->where('amount', '<', 0);
    })
    ->latest()
    ->paginate(15);

    $stats = [
        'total_earned'    => TherapistEarning::where('therapist_id', Auth::id())->where('amount', '>', 0)->sum('amount'),
        'total_withdrawn' => abs(TherapistEarning::where('therapist_id', Auth::id())->where('amount', '<', 0)->sum('amount')),
        'session_count'   => TherapistEarning::where('therapist_id', Auth::id())->where('keyword', 'session_complete')->count(),
        'withdrawal_count'=> TherapistEarning::where('therapist_id', Auth::id())->where('keyword', 'withdrawal')->count(),
    ];

    return view('counsellor.transactions', compact('therapist', 'transactions', 'stats'));
}

/**
     * Get all countries for dropdown
     */
    public function getCountries()
    {
        $countries = \App\Models\Country::select('id', 'name', 'iso2')
            ->orderBy('name')
            ->get();
        return response()->json($countries);
    }

    /**
     * Get states by country_id
     */
    public function getStates(Request $request)
    {
        $request->validate(['country_id' => 'required|integer']);
        $states = \App\Models\States::select('id', 'name', 'iso2')
            ->where('country_id', $request->country_id)
            ->orderBy('name')
            ->get();
        return response()->json($states);
    }

    /**
     * Get cities by state_id
     */
    public function getCities(Request $request)
    {
        $request->validate(['state_id' => 'required|integer']);
        $cities = \App\Models\Cities::select('id', 'name')
            ->where('state_id', $request->state_id)
            ->orderBy('name')
            ->get();
        return response()->json($cities);
    }

        /**
     * Store therapist review for customer
     */
    public function storeCustomerReview(Request $request, $booking_id)
    {
        $booking = TherapyBooking::where('id', $booking_id)
            ->where('therapist_id', Auth::id())
            ->where('status', 'completed')
            ->firstOrFail();

        if (CustomerReview::where('booking_id', $booking_id)->exists()) {
            return back()->with('error', 'You have already reviewed this session.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        CustomerReview::create([
            'booking_id'   => $booking_id,
            'customer_id'  => $booking->customer_id,
            'therapist_id' => Auth::id(),
            'rating'       => $request->rating,
            'review'       => $request->review,
        ]);

        return back()->with('success', 'Review submitted successfully!');
    }


    // ============ COUNSELLOR FORGOT PASSWORD WITH OTP ============

    /**
     * Step 1: Show forgot password form
     */
    public function showForgotPassword()
    {
        return view('counsellor.auth.forgot-password');
    }

    /**
     * Step 2: Send 6-digit OTP to email
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        // Verify user is a counsellor/therapist
        $user = User::where('email', $request->email)->where('role', 'therapist')->first();
        if (!$user) {
            return back()->withErrors(['email' => 'No counsellor account found with this email.'])->onlyInput('email');
        }

        $email = $request->email;
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Delete old OTPs
        DB::table('counsellor_password_otps')->where('email', $email)->delete();

        // Store new OTP
        DB::table('counsellor_password_otps')->insert([
            'email' => $email,
            'otp' => $otp,
            'expires_at' => Carbon::now()->addMinutes(10),
            'used' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Store email in session
        session(['counsellor_reset_email' => $email]);
        session()->save();

        // ===== MAIL SENDING =====
        try {
            Mail::to($email)->send(new CounsellorPasswordResetOtpMail($otp, $email));
            
            return redirect()->route('counsellor.password.verify', ['email' => $email])
                ->with('success', 'OTP sent to your email!');

        } catch (\Exception $e) {
            Log::error('Counsellor OTP mail failed: ' . $e->getMessage());
            
            // TEST MODE
            return redirect()->route('counsellor.password.verify', ['email' => $email])
                ->with([
                    'success' => 'OTP generated! (Mail not configured - see below)',
                    'test_otp' => $otp,
                    'test_email' => $email,
                ]);
        }
    }

    /**
     * Step 3: Show OTP verification form
     */
    public function showVerifyOtp(Request $request)
    {
        $email = session('counsellor_reset_email') ?? $request->query('email');
        
        if (!$email) {
            return redirect()->route('counsellor.password.request')
                ->with('error', 'Please request OTP first.');
        }

        if (!session('counsellor_reset_email')) {
            session(['counsellor_reset_email' => $email]);
            session()->save();
        }

        return view('counsellor.auth.verify-otp', compact('email'));
    }

    /**
     * Step 4: Verify OTP
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        $email = session('counsellor_reset_email');
        
        if (!$email) {
            return redirect()->route('counsellor.password.request')
                ->with('error', 'Session expired. Please request OTP again.');
        }

        $record = DB::table('counsellor_password_otps')
            ->where('email', $email)
            ->where('otp', $request->otp)
            ->where('used', false)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$record) {
            return back()->with('error', 'Invalid or expired OTP. Please try again.');
        }

        // Mark OTP as used
        DB::table('counsellor_password_otps')
            ->where('id', $record->id)
            ->update(['used' => true]);

        session(['counsellor_otp_verified' => true]);
        session()->save();

        return redirect()->route('counsellor.password.reset')
            ->with('success', 'OTP verified! Set your new password.');
    }

    /**
     * Step 5: Show reset password form
     */
    public function showResetPassword()
    {
        $email = session('counsellor_reset_email');
        $verified = session('counsellor_otp_verified');

        if (!$email || !$verified) {
            return redirect()->route('counsellor.password.request')
                ->with('error', 'Please complete OTP verification first.');
        }

        return view('counsellor.auth.reset-password', compact('email'));
    }

    /**
     * Step 6: Update password
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ]);

        $email = session('counsellor_reset_email');
        $verified = session('counsellor_otp_verified');

        if (!$email || !$verified) {
            return redirect()->route('counsellor.password.request')
                ->with('error', 'Session expired. Please start again.');
        }

        $user = User::where('email', $email)->where('role', 'therapist')->first();
        
        if (!$user) {
            return back()->with('error', 'Counsellor account not found.');
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Clear session
        session()->forget(['counsellor_reset_email', 'counsellor_otp_verified']);
        session()->save();

        // Delete used OTPs
        DB::table('counsellor_password_otps')->where('email', $email)->delete();

        return redirect()->route('counsellor.login')
            ->with('success', 'Password reset successfully! Please login with your new password.');
    }
}

