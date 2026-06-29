<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\WithdrawalRequest; 
use App\Models\TherapistEarning;
use Illuminate\Support\Facades\Storage;
use App\Models\UserDetail;
use App\Models\TherapistDetails;
use App\Models\TherapyBooking;
use App\Models\Coupan;
use App\Models\Payments;
use App\Models\SiteInfo;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\ContactUs;
use Carbon\Carbon;


class AdminAuthController extends Controller
{
    /**
     * Show Admin Login
     */
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    }

    /**
     * Admin Login Process
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'No admin account found.'])->onlyInput('email');
        }

        if ($user->role !== 'admin') {
            return back()->withErrors(['email' => 'Unauthorized access. Admins only.'])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard')
                ->with('success', 'Welcome back, Admin!');
        }

        return back()->withErrors(['email' => 'Invalid password.'])->onlyInput('email');
    }

    /**
     * Admin Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'You have been logged out.');
    }

    /**
     * Admin Dashboard
     */
    public function dashboard()
    {
        $totalUsers       = User::where('role', 'customer')->count();
        $totalTherapists  = TherapistDetails::count();
        $totalBookings    = TherapyBooking::count();
        $totalRevenue     = Payments::where('status', 'success')->sum('amount');
        
        $pendingApprovals = TherapistDetails::where('aproovestatus', 'pending')->count();
        $todayBookings    = TherapyBooking::whereDate('meeting_date', Carbon::today())->count();
        
        $recentBookings   = TherapyBooking::with(['customer', 'therapist', 'service'])
                            ->latest()
                            ->take(8)
                            ->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalTherapists', 'totalBookings', 'totalRevenue',
            'pendingApprovals', 'todayBookings', 'recentBookings'
        ));
    }

    public function updateUserStatus(Request $request, $id)
    {
        $request->validate([
            'is_active' => 'required|in:0,1'
        ]);

        $user = User::findOrFail($id);

        $user->update([
            'is_active' => $request->is_active
        ]);

        return back()->with('success', 'User status updated successfully.');
    }

    /**
     * Users List
     */
    // public function users(Request $request)
    // {
    //     $perPage = $request->get('entries', 10);

    //     $users = User::with('detail')
    //         ->where('role', 'customer')
    //         ->when($request->search, function ($q) use ($request) {
    //             $q->where(function ($query) use ($request) {
    //                 $query->where('name', 'like', '%' . $request->search . '%')
    //                     ->orWhere('email', 'like', '%' . $request->search . '%')
    //                     ->orWhere('phone', 'like', '%' . $request->search . '%');
    //             });
    //         })
    //         ->latest()
    //         ->paginate($perPage)
    //         ->appends($request->query());

    //     return view('admin.users.index', compact('users'));
    // }

     public function users(Request $request)
    {
        $perPage = $request->get('entries', 10);

        $users = User::with(['detail', 'therapyBookings'])
            ->where('role', 'customer')
            ->when($request->search, function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($query) use ($search) {
                    // Search in users table
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('phone', 'like', '%' . $search . '%')
                        // Search in user_details table (location, address, etc.)
                        ->orWhereHas('detail', function($qd) use ($search) {
                            $qd->where('full_name', 'like', '%' . $search . '%')
                               ->orWhere('phone_number', 'like', '%' . $search . '%')
                               ->orWhere('city', 'like', '%' . $search . '%')
                               ->orWhere('state', 'like', '%' . $search . '%')
                            //    ->orWhere('address', 'like', '%' . $search . '%')
                               ->orWhere('country', 'like', '%' . $search . '%');
                        })
                        // Search by booking count (if search is a number)
                        ->orWhereRaw('(SELECT COUNT(*) FROM therapy_bookings WHERE therapy_bookings.customer_id = users.id) = ?', [$search])
                        // Search by status
                        ->orWhereRaw("CASE WHEN is_active = 1 THEN 'active' ELSE 'inactive' END LIKE ?", ['%' . strtolower($search) . '%'])
                        // Search by date (joined date)
                        ->orWhereDate('created_at', '=', $search)
                        ->orWhereRaw("DATE_FORMAT(created_at, '%d %b %Y') LIKE ?", ['%' . $search . '%'])
                        ->orWhereRaw("DATE_FORMAT(created_at, '%d-%m-%Y') LIKE ?", ['%' . $search . '%'])
                        ->orWhereRaw("DATE_FORMAT(created_at, '%Y-%m-%d') LIKE ?", ['%' . $search . '%']);
                });
            })
            ->latest()
            ->paginate($perPage)
            ->appends($request->query());

        return view('admin.users.index', compact('users'));
    }


    // public function users()
    // {
    //     $users = User::with('detail')->where('role', 'customer')->latest()->paginate(15);
    //     return view('admin.users.index', compact('users'));
    // }

    /**
     * User Detail
     */
    public function userDetail($id)
    {
        $user = User::with(['detail', 'therapyBookings'])->findOrFail($id);
        return view('admin.users.detail', compact('user'));
    }

    /**
     * Therapists List
     */
//     public function therapists(Request $request)
// {
//     $perPage = $request->get('entries', 10);

//     $therapists = TherapistDetails::with('user')
//         ->when(
//             $request->status &&
//             $request->status != 'all',
//             function ($q) use ($request) {
//                 $q->where('aproovestatus', $request->status);
//             }
//         )
//         ->when($request->search, function ($q) use ($request) {
//             $q->where('full_name', 'like', '%' . $request->search . '%');
//         })
//         ->latest()
//         ->paginate($perPage)
//         ->appends($request->query());

//     return view('admin.therapists.index', compact('therapists'));
// }

public function therapists(Request $request)
    {
        $perPage = $request->get('entries', 10);

        $therapists = TherapistDetails::with('user')
            ->when(
                $request->status &&
                $request->status != 'all',
                function ($q) use ($request) {
                    $q->where('aproovestatus', $request->status);
                }
            )
            ->when($request->search, function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($query) use ($search) {
                    // Search in therapist_details table
                    $query->where('full_name', 'like', '%' . $search . '%')
                        ->orWhere('first_name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('specialization', 'like', '%' . $search . '%')
                        ->orWhere('experience', 'like', '%' . $search . '%')
                        ->orWhere('phone_number', 'like', '%' . $search . '%')
                        ->orWhere('city', 'like', '%' . $search . '%')
                        ->orWhere('state', 'like', '%' . $search . '%')
                        ->orWhere('country', 'like', '%' . $search . '%')
                        ->orWhere('qualification', 'like', '%' . $search . '%')
                        // Search by fee (if search is a number)
                        ->orWhere('fee', '=', $search)
                        // Search by currency
                        ->orWhere('currency', 'like', '%' . $search . '%')
                        // Search by status (active/inactive)
                        ->orWhereRaw("CASE WHEN status = 1 THEN 'active' ELSE 'inactive' END LIKE ?", ['%' . strtolower($search) . '%'])
                        // Search by approval status
                        ->orWhere('aproovestatus', 'like', '%' . $search . '%')
                        // Search in related users table
                        ->orWhereHas('user', function($qu) use ($search) {
                            $qu->where('name', 'like', '%' . $search . '%')
                               ->orWhere('email', 'like', '%' . $search . '%')
                               ->orWhere('phone', 'like', '%' . $search . '%');
                        })
                        // Search by joined date
                        ->orWhereDate('created_at', '=', $search)
                        ->orWhereRaw("DATE_FORMAT(created_at, '%d %b %Y') LIKE ?", ['%' . $search . '%'])
                        ->orWhereRaw("DATE_FORMAT(created_at, '%d-%m-%Y') LIKE ?", ['%' . $search . '%'])
                        ->orWhereRaw("DATE_FORMAT(created_at, '%Y-%m-%d') LIKE ?", ['%' . $search . '%']);
                });
            })
            ->latest()
            ->paginate($perPage)
            ->appends($request->query());

        return view('admin.therapists.index', compact('therapists'));
    }

    // public function therapists(Request $request)
    // {
    //     $perPage = $request->get('entries', 10);
    //     $therapists = TherapistDetails::with('user')->latest()->paginate($perPage);
    //     return view('admin.therapists.index', compact('therapists'));
    // }

public function toggleStatus(Request $request, $id)
{
    $request->validate([
            'status' => 'required|in:0,1'
        ]);

    $therapist =  TherapistDetails::findOrFail($id);

    $therapist->update([
        'status' => $request->status
    ]);

    return back()->with('success', 'Therapist status updated successfully.');
} 

    /**
     * Therapist Detail
     */
    public function therapistDetail($id)
    {
        
        $therapist = TherapistDetails::with(['user', 'availabilities', 'bookings'])->findOrFail($id);
        return view('admin.therapists.detail', compact('therapist'));
    }

    /**
     * All Bookings
     */
// public function bookings(Request $request)
// {
//     $perPage = $request->get('entries', 10);

//     $bookings = TherapyBooking::with([
//             'customer',
//             'therapist',
//             'service',
//             'therapistDetails'
//         ])
//         ->when(
//             $request->status && $request->status != 'all',
//             function ($query) use ($request) {
//                 $query->where('status', $request->status);
//             }
//         )
//         ->when($request->search, function ($query) use ($request) {
//             $search = $request->search;

//             $query->where(function ($q) use ($search) {
//                 $q->whereHas('customer', function ($c) use ($search) {
//                     $c->where('name', 'like', "%{$search}%")
//                       ->orWhere('email', 'like', "%{$search}%");
//                 })
//                 ->orWhereHas('therapist', function ($t) use ($search) {
//                     $t->where('name', 'like', "%{$search}%");
//                 });
//             });
//         })
//         ->latest()
//         ->paginate($perPage)
//         ->appends($request->query());

//     return view('admin.bookings.index', compact('bookings'));
// }

/**
 * AJAX: Search Customers for Booking Filter
 */
public function searchCustomers(Request $request)
{
    $q = trim($request->get('q', ''));
    if (strlen($q) < 3) {
        return response()->json([]);
    }

    // Sirf woh users jo therapy_bookings mein hain
    $bookedCustomerIds = TherapyBooking::distinct()->pluck('customer_id');

    $customers = User::where('role', 'customer')
        ->whereIn('id', $bookedCustomerIds)
        ->where('name', 'like', "%{$q}%")
        ->select('id', 'name', 'email')
        ->orderBy('name')
        ->limit(10)
        ->get();

    return response()->json($customers);
}
/**
 * All Bookings
 */
// public function bookings(Request $request)
// {
//     $perPage = $request->get('entries', 10);

//     $bookings = TherapyBooking::with([
//             'customer',
//             'therapist',
//             'service',
//             'therapistDetails'
//         ])
//         ->when(
//             $request->filled('status') && $request->status != 'all',
//             function ($query) use ($request) {
//                 $query->where('status', $request->status);
//             }
//         )
//         // ->when($request->filled('customer'), function ($query) use ($request) {
//         //     $customer = $request->customer;

//         //     $query->whereHas('customer', function ($c) use ($customer) {
//         //         $c->where('name', 'like', "%{$customer}%");
//         //     });
//         // })
//      ->when($request->filled('customer_id'), function ($query) use ($request) {
//     $query->where('customer_id', $request->customer_id);
// })

//         ->when($request->filled('from_date'), function ($query) use ($request) {
//             $query->whereDate('meeting_date', '>=', $request->from_date);
//         })
//         ->when($request->filled('to_date'), function ($query) use ($request) {
//             $query->whereDate('meeting_date', '<=', $request->to_date);
//         })
//         ->latest()
//         ->paginate($perPage)
//         ->appends($request->query());

//     return view('admin.bookings.index', compact('bookings'));
// }

public function bookings(Request $request)
    {
        $perPage = $request->get('entries', 10);

        $bookings = TherapyBooking::with([
                'customer',
                'therapist',
                'service',
                'therapistDetails',
                'customerDetails',
                'payment'
            ])
            ->when(
                $request->filled('status') && $request->status != 'all',
                function ($query) use ($request) {
                    $query->where('status', $request->status);
                }
            )
            ->when($request->filled('customer_id'), function ($query) use ($request) {
                $query->where('customer_id', $request->customer_id);
            })
            ->when($request->filled('therapist_id'), function ($query) use ($request) {
                $query->where('therapist_id', $request->therapist_id);
            })
            ->when($request->filled('from_date'), function ($query) use ($request) {
                $query->whereDate('meeting_date', '>=', $request->from_date);
            })
            ->when($request->filled('to_date'), function ($query) use ($request) {
                $query->whereDate('meeting_date', '<=', $request->to_date);
            })
            // GLOBAL SEARCH - searches across all columns
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    // Search by booking ID
                    $q->where('id', '=', $search)
                      // Search in customer
                      ->orWhereHas('customer', function($c) use ($search) {
                          $c->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                      })
                      // Search in therapist
                      ->orWhereHas('therapist', function($t) use ($search) {
                          $t->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                      })
                      // Search in therapist details
                      ->orWhereHas('therapistDetails', function($td) use ($search) {
                          $td->where('full_name', 'like', "%{$search}%")
                             ->orWhere('specialization', 'like', "%{$search}%")
                             ->orWhere('phone_number', 'like', "%{$search}%");
                      })
                      // Search in service
                      ->orWhereHas('service', function($s) use ($search) {
                          $s->where('service_name', 'like', "%{$search}%");
                      })
                      // Search by status text
                      ->orWhere('status', 'like', "%{$search}%")
                      // Search by amount/price
                      ->orWhere('price', '=', $search)
                      // Search by currency
                      ->orWhere('currency', 'like', "%{$search}%")
                      // Search by meeting slot
                      ->orWhere('meeting_slot', 'like', "%{$search}%")
                      // Search by meeting date
                      ->orWhereDate('meeting_date', '=', $search)
                      ->orWhereRaw("DATE_FORMAT(meeting_date, '%d %b %Y') LIKE ?", ['%' . $search . '%'])
                      ->orWhereRaw("DATE_FORMAT(meeting_date, '%d-%m-%Y') LIKE ?", ['%' . $search . '%'])
                      ->orWhereRaw("DATE_FORMAT(meeting_date, '%Y-%m-%d') LIKE ?", ['%' . $search . '%'])
                      // Search by created date
                      ->orWhereDate('created_at', '=', $search)
                      ->orWhereRaw("DATE_FORMAT(created_at, '%d %b %Y') LIKE ?", ['%' . $search . '%']);
                });
            })
            ->latest()
            ->paginate($perPage)
            ->appends($request->query());

        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Booking Detail
     */
    public function bookingDetail($id)
    {
        $booking = TherapyBooking::with([
            'customer', 'customerDetails', 'therapist', 'therapistDetails', 
            'service', 'payment', 'zoommetting', 'customerReviewadmin','therapistReviewForCustomeradmin'
        ])->findOrFail($id);
        
        return view('admin.bookings.detail', compact('booking'));
    }

    /**
     * Payments List
     */
    // public function payments(Request $request)
    // {
    //     $perPage = $request->get('entries', 10);
    //     $payments = Payments::with('booking')->latest()->paginate($perPage);
    //     return view('admin.payments.index', compact('payments'));
    // }

    /**
 * Payments List with Filters
 */
public function payments(Request $request)
{
    $perPage = $request->get('entries', 10);

    $query = Payments::with('booking');

    // ✅ Customer Filter
    if ($request->filled('customer_id')) {
        $query->where('user_id', $request->customer_id);
    }

    // ✅ Booking ID Filter
    if ($request->filled('booking_id')) {
        $query->where('booking_id', $request->booking_id); 
    }

    // ✅ Amount Filter (exact match + range)
    if ($request->filled('amount')) {
        $amount = $request->amount;
        
        // Range format check: "min-max" ya "min-above"
        if (str_contains($amount, '-')) {
            $parts = explode('-', $amount);
            $min = floatval($parts[0]);
            $max = $parts[1] === 'above' ? null : floatval($parts[1]);
            
            $query->where('amount', '>=', $min);
            if ($max) {
                $query->where('amount', '<=', $max); 
            }
        } else {
            // Exact match
            $query->where('amount', $amount);
        }
    }

    $payments = $query->latest()->paginate($perPage)->appends($request->query());

    // AJAX request hai toh sirf table wrapper return karo
    if ($request->ajax() || $request->header('X-Requested-With') == 'XMLHttpRequest') {
        return view('admin.payments.index', compact('payments'))->render();
    }

       

    return view('admin.payments.index', compact('payments'));
}

    /**
 * Payments List with Filters
 */


    /**
     * Contact Queries
     */
    public function contacts(Request $request)
    {
        $perPage = $request->get('entries', 10);
        $contacts = ContactUs::latest()->paginate($perPage);
        return view('admin.contacts.index', compact('contacts'));
    }

    /**
 * Admin: All Withdrawal Requests
 */
public function withdrawals(Request $request)
{
    $perPage = $request->get('entries', 10);
    $status = $request->get('status');

    $query = WithdrawalRequest::with('therapistdetail');

    if ($status !== null && in_array($status, [0,1,2])) {
        $query->where('status', $status);
    }

    $withdrawals = $query->latest()->paginate($perPage);

    $stats = [
        'pending'       => WithdrawalRequest::where('status', 0)->count(),
        'approved'      => WithdrawalRequest::where('status', 1)->count(),
        'rejected'      => WithdrawalRequest::where('status', 2)->count(),
        'total_paid'    => WithdrawalRequest::where('status', 1)->sum('amount'),
    ];

    return view('admin.withdrawals.index', compact('withdrawals', 'stats'));
}

/**
 * Admin: Approve Withdrawal
 */
public function approveWithdrawal(Request $request, $id)
{
    $withdrawal = WithdrawalRequest::findOrFail($id);

    if ($withdrawal->status !== 0) {
        return back()->with('error', 'This request has already been processed.');
    }

    $therapist = TherapistDetails::where('user_id', $withdrawal->therapist_id)->first();

    if (!$therapist) {
        return back()->with('error', 'Therapist not found.');
    }

    if ($therapist->wallet < $withdrawal->amount) {
        return back()->with('error', 'Therapist has insufficient wallet balance.');
    }

    // Upload payment receipt if provided
    $receiptPath = null;
    if ($request->hasFile('payment_receipt')) {
        $receiptPath = $request->file('payment_receipt')->store('withdrawal_receipts', 'public');
    }

    // Deduct from wallet
    $therapist->wallet -= $withdrawal->amount;
    $therapist->save();

    // Update withdrawal
    $withdrawal->update([
        'status'          => 1,
        'payment_receipt' => $receiptPath,
        'action_at'       => now(),
    ]);

    // Log transaction history
    TherapistEarning::create([
        'rel_id'          => $withdrawal->id,
        'therapist_id'      => $withdrawal->therapist_id,
        'therapist_fee'     => $therapist->fee,
        'user_id'           => null,
        'service_id'        => null,
        'amount'            => -$withdrawal->amount,
        'currency'          => 'INR',
        'keyword'           => 'withdrawal',
        'payment_type'      => 'debit',
    ]);

    return back()->with('success', 'Withdrawal approved! ₹' . number_format($withdrawal->amount, 2) . ' deducted from therapist wallet.');
}

/**
 * Admin: Reject Withdrawal
 */
public function rejectWithdrawal(Request $request, $id)
{
    $withdrawal = WithdrawalRequest::findOrFail($id);

    if ($withdrawal->status !== 0) {
        return back()->with('error', 'This request has already been processed.');
    }

    $request->validate([
        'reject_reason' => 'required|string|max:500',
    ]);

    $withdrawal->update([
        'status'        => 2,
        'reject_reason' => $request->reject_reason,
        'action_at'     => now(),
    ]);

    return back()->with('success', 'Withdrawal request rejected.');
}

/**
 * Admin: All Therapist Transactions (Credits + Debits)
 */
public function therapistTransactions(Request $request)
{
    $perPage = $request->get('entries', 10);
    
    $query = TherapistEarning::with(['therapist', 'userDetail', 'booking'])
        ->latest();

    // Filter by type
    if ($request->has('type')) {
        if ($request->payment_type === 'credit') {
            $query->where('amount', '>', 0);
        } elseif ($request->payment_type === 'debit') {
            $query->where('amount', '<', 0);
        }
    }

    // Filter by therapist
    if ($request->has('therapist_id')) {
        $query->where('therapist_id', $request->therapist_id);
    }

    // Search
    if ($request->has('search')) {
        $search = $request->search;
        $query->whereHas('therapist', function($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    $transactions = $query->paginate($perPage);

    // Stats
    $stats = [
        'total_credit' => TherapistEarning::where('amount', '>', 0)->sum('amount'),
        'total_debit'  => abs(TherapistEarning::where('amount', '<', 0)->sum('amount')),
        'net_payout'   => TherapistEarning::sum('amount'),
        'total_count'  => TherapistEarning::count(),
    ];

    // All therapists for filter dropdown
    $therapists = \App\Models\TherapistDetails::where('aproovestatus', 'approved')
        ->select('user_id', 'full_name', 'email')
        ->get();

    return view('admin.transactions.index', compact('transactions', 'stats', 'therapists'));
}

/**
 * Admin: Single Therapist Transaction Detail
 */
public function therapistTransactionDetail($therapist_id)
{
    $therapist = TherapistDetails::where('user_id', $therapist_id)->firstOrFail();
    
    $transactions = TherapistEarning::with(['userDetail', 'booking'])
        ->where('therapist_id', $therapist_id)
        ->latest()
        ->paginate(20); 

    $stats = [
        'total_earned'   => TherapistEarning::where('therapist_id', $therapist_id)->where('amount', '>', 0)->sum('amount'),
        'total_withdrawn'=> abs(TherapistEarning::where('therapist_id', $therapist_id)->where('amount', '<', 0)->sum('amount')),
        'current_balance'=> $therapist->wallet,
        'session_count'  => TherapistEarning::where('therapist_id', $therapist_id)->where('keyword', 'session_complete')->count(),
    ];

    return view('admin.transactions.detail', compact('therapist', 'transactions', 'stats'));
}


/**
 * Admin: All Coupons
 */
public function coupons(Request $request)
{
    $perPage = $request->get('entries', 10);
    
    $coupons = Coupan::withCount('orders') 
        ->latest()
        ->paginate($perPage);

    $stats = [
        'total'     => Coupan::count(),
        // 'active'    => Coupan::where('status', 1)->count(),
        'active' => Coupan::where('status', 1) 
        ->where('end_date', '>=', now())
        ->whereColumn('used_count', '<', 'usage_limit')
        ->count(),
        'expired'   => Coupan::where('end_date', '<', now())->orWhere('used_count', '>=', DB::raw('usage_limit'))->count(),
        'total_used'=> Coupan::sum('used_count'),
    ];

    return view('admin.coupons.index', compact('coupons', 'stats'));
}

/**
 * Admin: Show Create Coupon Form
 */
public function createCoupon()
{
    return view('admin.coupons.create');   
    
}

/**
 * Admin: Store New Coupon
 */
public function storeCoupon(Request $request)
{
    $validated = $request->validate([
        'code'              => 'required|string|max:50|unique:coupons,code',
        'discount_percent'  => 'required|numeric|min:1|max:100',
        'usage_limit'       => 'required|integer|min:1',
        'start_date'        => 'nullable|date',
        'end_date'          => 'nullable|date|after_or_equal:start_date',
        'once_per_user'     => 'nullable|boolean',
    ], [
        'code.unique' => 'This coupon code already exists.',
        'end_date.after_or_equal' => 'End date must be after start date.',
    ]);

    Coupan::create([
        'user_id'           => null, // global coupon
        'code'              => strtoupper($validated['code']),
        'discount_percent'  => $validated['discount_percent'],
        'usage_limit'       => $validated['usage_limit'],
        'used_count'        => 0,
        'start_date'        => $validated['start_date'] ?? now(),
        'end_date'          => $validated['end_date'],
        'created_by'        => Auth::id(),
        'status'            => 1,
        'once_per_user'     => $request->boolean('once_per_user'),
    ]);

    return redirect()->route('admin.coupons')
        ->with('success', 'Coupon ' . strtoupper($validated['code']) . ' created successfully!');
}

/**
 * Admin: Toggle Coupon Status
 */
public function toggleCoupon($id)
{
    $coupon = Coupan::findOrFail($id);
    $coupon->update(['status' => $coupon->status ? 0 : 1]);
    
    return back()->with('success', 'Coupon status updated.');
}

/**
 * Admin: Delete Coupon
 */
public function deleteCoupon($id)
{
    $coupon = Coupan::findOrFail($id);
    
    // Don't delete if used
    if ($coupon->used_count > 0) {
        return back()->with('error', 'Cannot delete coupon that has been used.');
    }
    
    $coupon->delete();
    return back()->with('success', 'Coupon deleted.');
}

public function reviews(Request $request)
    { 
        $perPage = $request->get('entries', 10);
        $type = $request->get('type', 'all'); // all, customer_to_therapist, therapist_to_customer
        $ratingFilter = $request->get('rating');
        $search = $request->get('search');

        // Customer → Therapist Reviews
        $therapistReviewsQuery = \App\Models\TherapistReview::with(['booking', 'therapist', 'customer'])
            ->select('*', DB::raw("'customer_to_therapist' as review_type"));

        // Therapist → Customer Reviews  
        $customerReviewsQuery = \App\Models\CustomerReview::with(['booking', 'customer', 'therapist'])
            ->select('*', DB::raw("'therapist_to_customer' as review_type"));

        // Apply filters
        if ($ratingFilter) {
            $therapistReviewsQuery->where('rating', $ratingFilter);
            $customerReviewsQuery->where('rating', $ratingFilter);
        }

        if ($search) {
            $therapistReviewsQuery->where(function($q) use ($search) {
                $q->whereHas('customer', fn($c) => $c->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('therapist', fn($t) => $t->where('name', 'like', "%{$search}%"))
                  ->orWhere('review', 'like', "%{$search}%");
            });
            
            $customerReviewsQuery->where(function($q) use ($search) {
                $q->whereHas('therapist', fn($t) => $t->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('customer', fn($c) => $c->where('name', 'like', "%{$search}%"))
                  ->orWhere('review', 'like', "%{$search}%");
            });
        }

        // Union based on type filter
        // if ($type === 'customer_to_therapist') {
        //     $reviews = $therapistReviewsQuery->latest()->paginate($perPage);
        // } elseif ($type === 'therapist_to_customer') {
        //     $reviews = $customerReviewsQuery->latest()->paginate($perPage);
        // } else {
        //     $reviews = $therapistReviewsQuery->union($customerReviewsQuery)->latest()->paginate($perPage);
        // }

        if ($type === 'customer_to_therapist') {
    $reviews = $therapistReviewsQuery->latest()->paginate($perPage);

} elseif ($type === 'therapist_to_customer') {
    $reviews = $customerReviewsQuery->latest()->paginate($perPage);

} else {
    $reviews = $therapistReviewsQuery
        ->union($customerReviewsQuery)
        ->latest()
        ->paginate($perPage);
}

// 🔥 IMPORTANT FIX: correct review_type set karna
$reviews->getCollection()->transform(function ($review) {

    if ($review instanceof \App\Models\TherapistReview) {
        $review->review_type = 'customer_to_therapist';
    } else {
        $review->review_type = 'therapist_to_customer';
    }

    return $review;
});

        
 
        // Stats
        $stats = [
            'total' => \App\Models\TherapistReview::count() + \App\Models\CustomerReview::count(),
            'customer_to_therapist' => \App\Models\TherapistReview::count(),
            'therapist_to_customer' => \App\Models\CustomerReview::count(),
            'avg_rating_customer' => round(\App\Models\TherapistReview::avg('rating') ?? 0, 1),
            'avg_rating_therapist' => round(\App\Models\CustomerReview::avg('rating') ?? 0, 1),
            'five_star' => \App\Models\TherapistReview::where('rating', 5)->count() + \App\Models\CustomerReview::where('rating', 5)->count(),
            'one_star' => \App\Models\TherapistReview::where('rating', 1)->count() + \App\Models\CustomerReview::where('rating', 1)->count(),
            'hidden' => \App\Models\TherapistReview::where('is_visible', 0)->count() + \App\Models\CustomerReview::where('is_visible', 0)->count(),
        ];

        return view('admin.reviews.index', compact('reviews', 'stats', 'type', 'ratingFilter'));
    }

    /**
     * Admin: Toggle Review Visibility
     */
    public function toggleReviewVisibility(Request $request, $id)
    {
        $type = $request->get('review_type');
        
        if ($type === 'customer_to_therapist') {
            $review = \App\Models\TherapistReview::findOrFail($id);
        } else {
            $review = \App\Models\CustomerReview::findOrFail($id);
        }

        $review->update(['is_visible' => !$review->is_visible]);

        return back()->with('success', 'Review visibility updated.');
    }

    /**
     * Admin: Delete Review
     */
    public function deleteReview($id)
    {
        $type = request('review_type');
        
        if ($type === 'customer_to_therapist') {
            \App\Models\TherapistReview::findOrFail($id)->delete();
        } else {
            \App\Models\CustomerReview::findOrFail($id)->delete();
        }

        return back()->with('success', 'Review deleted successfully.');
    }

    /**
 * Show Therapist Availability Page (Admin)
 */
    // public function therapistAvailability($therapist_id = null)
    // {
    //     // Agar specific therapist ka page khola hai
    //     if ($therapist_id) {
    //         $therapists = TherapistDetails::where('user_id', $therapist_id)
    //             ->with(['availabilities'])
    //             ->paginate(1);
    //     } else {
    //         // Sare therapists ki availability
    //         $therapists = TherapistDetails::with(['availabilities'])
    //             ->where('status', 1)
    //             ->paginate(10);
    //     }

    //     $totalAvailableSlots = \App\Models\TherapistAvailability::where('is_available', 1)->count();

    //     return view('admin.therapists.availability', compact('therapists', 'totalAvailableSlots'));
    // }

    /**
 * Show Therapist Availability Page (Admin)
 */
public function therapistAvailability(Request $request, $therapist_id = null)
{
    $perPage = $request->get('entries', 10);
    
    // Base query
    $query = TherapistDetails::with(['availabilities'])
        ->where('status', 1);
    
    // Specific therapist filter
    if ($therapist_id) {
        $query->where('user_id', $therapist_id);
    }
    
    // Search by name
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('full_name', 'like', "%{$search}%")
              ->orWhere('first_name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }
    
    // Filter by day (has availability on specific day)
    if ($request->filled('day')) {
        $day = $request->day;
        $query->whereHas('availabilities', function($q) use ($day) {
            $q->where('day_name', $day);
        });
    }
    
    // Filter by availability status (has at least one slot with this status)
    if ($request->filled('status')) {
        $status = $request->status;
        $query->whereHas('availabilities', function($q) use ($status) {
            $q->where('is_available', $status);
        });
    }
    
    $therapists = $query->latest()->paginate($perPage)->appends($request->query());
    
    // Stats - only for therapists matching current filters
    $totalAvailableSlots = \App\Models\TherapistAvailability::where('is_available', 1)
        ->whereIn('therapist_id', $therapists->pluck('id'))
        ->count();

        

    return view('admin.therapists.availability', compact('therapists', 'totalAvailableSlots'));
}

/**
 * Show Admin Profile Page
 */
public function profile()
{
    $user = Auth::user();

    $userDetail = UserDetail::where('user_id', $user->id)->first();
    
    return view('admin.profile.index', compact('userDetail'));
}

/**
 * Update Admin Profile
 */
public function updateProfile(Request $request)
{
    $user = Auth::user();

    $validated = $request->validate([
        'name'          => 'required|string|max:100',
        'email'         => 'required|email|unique:users,email,' . $user->id,
        'phone'         => 'nullable|string|max:20',
        'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // User table update
    $user->update([
        'name'  => $validated['name'],
        'email' => $validated['email'],
        'phone' => $validated['phone'] ?? null,
    ]);

    // UserDetail update ya create
    $userDetail = UserDetail::firstOrCreate(
        ['user_id' => $user->id],
        ['full_name' => $user->name]
    );

    // Profile Photo Handle
    if ($request->hasFile('profile_photo')) {
        // Purani photo delete karo agar hai
        if ($userDetail->profile_photo && file_exists(public_path('storage/' . $userDetail->profile_photo))) {
            unlink(public_path('storage/' . $userDetail->profile_photo));
        }

        $photo = $request->file('profile_photo');
        $filename = time() . '_' . $photo->getClientOriginalName();
        $path = $photo->storeAs('profile_photos', $filename, 'public');
        
        $userDetail->profile_photo = $path; 
    }

    $userDetail->update([
        'full_name'    => $validated['name'],
        'phone_number' => $validated['phone'] ?? $userDetail->phone_number,
    ]);

    return back()->with('success', 'Profile updated successfully!');
}
/**
 * Change Admin Password
 */
public function changePassword(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'current_password' => 'required',
        'new_password'     => 'required|string|min:6|confirmed',
    ]);

    if (!Hash::check($request->current_password, $user->password)) {
        throw ValidationException::withMessages([
            'current_password' => ['Current password is incorrect.']
        ]);
    }

    $user->update([
        'password' => Hash::make($request->new_password),
    ]);

    return back()->with('success', 'Password changed successfully!');
}

/**
 * Show Site Info Page
 */
public function siteInfo()
{ 
    $settings = SiteInfo::all();
    $lastUpdated = $settings->max('updated_at');
    
    return view('admin.site-info.index', compact('settings', 'lastUpdated'));
}

/**
 * Update Site Info
 */
public function updateSiteInfo(Request $request)
{
    $settings = $request->input('settings', []);

    foreach ($settings as $key => $value) {
        SiteInfo::updateOrCreate(
            ['data_key' => $key],
            ['data_value' => $value]
        );
    }

    return back()->with('success', 'Site settings updated successfully!');
}


public function blogs(Request $request)
{
    $perPage  = $request->get('entries', 10);
    $status   = $request->get('status');
    $category = $request->get('category');

    $query = \App\Models\Blog::with(['category', 'author'])
        ->latest();

    if ($status && $status !== 'all') {
        $query->where('status', $status);
    }

    if ($category) {
        $query->where('category_id', $category);
    }

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('headline', 'like', "%{$search}%");
        });
    }

    $blogs = $query->paginate($perPage)->appends($request->query());

    $categories = \App\Models\BlogCategory::active()
        ->orderBy('sort_order')
        ->get();

    $stats = [
        'total'       => \App\Models\Blog::count(),
        'published'   => \App\Models\Blog::published()->count(),
        'draft'       => \App\Models\Blog::draft()->count(),
        'total_views' => \App\Models\Blog::sum('views'),
    ];

    return view('admin.blogs.index', compact(
        'blogs',
        'categories',
        'stats',
        'status',
        'category'
    ));
}

public function createBlog()
{
    $categories = \App\Models\BlogCategory::active()
        ->orderBy('sort_order')
        ->get();

    return view('admin.blogs.create', compact('categories'));
}

public function storeBlog(Request $request)
{
    // dd($request->all());
    $validated = $request->validate([
        'title'          => 'required|string|max:255',
        'headline'       => 'nullable|string|max:500',
        'category_id'    => 'required|exists:blog_categories,id',
        'content' => 'required|string|min:10',
        'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'status'         => 'required|in:draft,published',
    ]);

    // Unique slug
    $slug = \Illuminate\Support\Str::slug($validated['title']);
    $baseSlug = $slug;
    $count = 1;

    while (\App\Models\Blog::where('slug', $slug)->exists()) {
        $slug = $baseSlug . '-' . $count++;
    }

    // Upload image
    $imagePath = null;
    if ($request->hasFile('featured_image')) {
        $imagePath = $request->file('featured_image')
            ->store('blog_images', 'public');
    }

    \App\Models\Blog::create([
        'title'          => $validated['title'],
        'headline'       => $validated['headline'] ?? null,
        'slug'           => $slug,
        'category_id'    => $validated['category_id'],
        'content'        => $validated['content'],
        'featured_image' => $imagePath,
        'status'         => $validated['status'],
        'created_by'     => auth()->id(),
    ]);

    return redirect()
        ->route('admin.blogs')
        ->with('success', "Blog '{$validated['title']}' created successfully!");
}

// public function editBlog($id)
// {
//     $blog = \App\Models\Blog::findOrFail($id);

//     $categories = \App\Models\BlogCategory::active()
//         ->orderBy('sort_order')
//         ->get();
        

//     return view('admin.blogs.edit', compact('blog', 'categories'));
// }

// public function updateBlog(Request $request, $id)
// {
//     $blog = \App\Models\Blog::findOrFail($id);

//     $validated = $request->validate([
//         'title'          => 'required|string|max:255',
//         'headline'       => 'nullable|string|max:500',
//         'category_id'    => 'required|exists:blog_categories,id',
//         'content'        => 'required|string',
//         'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
//         'status'         => 'required|in:draft,published',
//     ]);

//     // slug update if title changes
//     if ($blog->title !== $validated['title']) {
//         $slug = \Illuminate\Support\Str::slug($validated['title']);
//         $baseSlug = $slug;
//         $count = 1;

//         while (
//             \App\Models\Blog::where('slug', $slug)
//                 ->where('id', '!=', $id)
//                 ->exists()
//         ) {
//             $slug = $baseSlug . '-' . $count++;
//         }

//         $blog->slug = $slug;
//     }

//     // image replace safely
//     if ($request->hasFile('featured_image')) {

//         if ($blog->featured_image) {
//             $oldPath = storage_path('app/public/' . $blog->featured_image);
//             if (file_exists($oldPath)) {
//                 unlink($oldPath);
//             }
//         }

//         $blog->featured_image = $request->file('featured_image')
//             ->store('blog_images', 'public');
//     }

//     $blog->update([
//         'title'       => $validated['title'],
//         'headline'    => $validated['headline'] ?? null,
//         'category_id' => $validated['category_id'],
//         'content'     => $validated['content'],
//         'status'      => $validated['status'],
//     ]);

//     return redirect()
//         ->route('admin.blogs')
//         ->with('success', 'Blog updated successfully!');
// }

public function editBlog($id)
{
    $blog = \App\Models\Blog::findOrFail($id);

    $categories = \App\Models\BlogCategory::active()
        ->orderBy('sort_order')
        ->get();

    return view('admin.blogs.edit', compact('blog', 'categories'));
}

public function updateBlog(Request $request, $id)
{
    $blog = \App\Models\Blog::findOrFail($id);

    $validated = $request->validate([
        'title'          => 'required|string|max:255',
        'headline'       => 'nullable|string|max:500',
        'category_id'    => 'required|exists:blog_categories,id',
        'content'        => 'required|string',
        'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'status'         => 'required|in:draft,published',
    ]);

    if ($blog->title !== $validated['title']) {
        $slug      = \Illuminate\Support\Str::slug($validated['title']);
        $baseSlug  = $slug;
        $count     = 1;
        while (\App\Models\Blog::where('slug', $slug)->where('id', '!=', $id)->exists()) {
            $slug = $baseSlug . '-' . $count++;
        }
        $blog->slug = $slug;
    }

    if ($request->hasFile('featured_image')) {
        if ($blog->featured_image) {
            $oldPath = storage_path('app/public/' . $blog->featured_image);
            if (file_exists($oldPath)) unlink($oldPath);
        }
        $blog->featured_image = $request->file('featured_image')->store('blog_images', 'public');
    } elseif ($request->input('remove_image') == '1') {
        if ($blog->featured_image) {
            $oldPath = storage_path('app/public/' . $blog->featured_image);
            if (file_exists($oldPath)) unlink($oldPath);
        }
        $blog->featured_image = null;
    }

    $blog->title       = $validated['title'];
    $blog->headline    = $validated['headline'] ?? null;
    $blog->category_id = $validated['category_id'];
    $blog->content     = $validated['content'];
    $blog->status      = $validated['status'];
    $blog->save();

    return redirect()->route('admin.blogs')->with('success', 'Blog updated successfully!');
}

public function deleteBlog($id)
{
    $blog = \App\Models\Blog::findOrFail($id);

    if ($blog->featured_image) {
        $path = storage_path('app/public/' . $blog->featured_image);

        if (file_exists($path)) {
            unlink($path);
        }
    }

    $blog->delete();

    return back()->with('success', 'Blog deleted successfully.');
}

public function toggleBlogStatus($id)
{
    $blog = \App\Models\Blog::findOrFail($id);

    $blog->status = $blog->status === 'published'
        ? 'draft'
        : 'published';

    $blog->save();

    return back()->with('success', 'Blog status updated successfully.');
}

public function blogCategories(Request $request)
{
    $perPage = $request->get('entries', 10);

    $categories = \App\Models\BlogCategory::withCount('blogs')
        ->orderBy('sort_order')
        ->paginate($perPage);

    return view('admin.blogs.categories', compact('categories'));
}

public function storeBlogCategory(Request $request)
{
    $validated = $request->validate([
        'name'       => 'required|string|max:100|unique:blog_categories,name',
        'color'      => 'nullable|string|max:7',
        'sort_order' => 'nullable|integer|min:0',
    ]);

    \App\Models\BlogCategory::create([
        'name'       => $validated['name'],
        'slug'       => \Illuminate\Support\Str::slug($validated['name']),
        'color'      => $validated['color'] ?? '#4A7C59',
        'sort_order' => $validated['sort_order'] ?? 0,
    ]);

    return back()->with('success', 'Category created successfully!');
}

public function updateBlogCategory(Request $request, $id)
{
    $category = \App\Models\BlogCategory::findOrFail($id);

    $validated = $request->validate([
        'name'       => 'required|string|max:100|unique:blog_categories,name,' . $id,
        'color'      => 'nullable|string|max:7',
        'sort_order' => 'nullable|integer|min:0',
        'is_active'  => 'nullable|boolean',
    ]);

    $category->update([
        'name'       => $validated['name'],
        'slug'       => \Illuminate\Support\Str::slug($validated['name']),
        'color'      => $validated['color'] ?? $category->color,
        'sort_order' => $validated['sort_order'] ?? $category->sort_order,
        'is_active'  => $request->boolean('is_active'),
    ]);

    return back()->with('success', 'Category updated successfully!');
}

public function deleteBlogCategory($id)
{
    $category = \App\Models\BlogCategory::findOrFail($id);

    if ($category->blogs()->exists()) {
        return back()->with(
            'error',
            'Cannot delete category with blogs. Move or delete blogs first.'
        );
    }

    $category->delete();

    return back()->with('success', 'Category deleted successfully.');
}

public function searchPaymentCustomers(Request $request)
{
    $q = trim($request->get('q', ''));

    if (strlen($q) < 3) {
        return response()->json([]);
    }

    $paidCustomerIds = \App\Models\Payments::distinct()->pluck('user_id');

    $customers = User::where('role', 'customer')
        ->whereIn('id', $paidCustomerIds)
        ->where(function ($query) use ($q) {
            $query->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%")
                  ->orWhere('phone', 'like', "%{$q}%");
        })
        ->select('id', 'name', 'email')
        ->orderBy('name')
        ->limit(10)
        ->get();

    return response()->json($customers);
}

/**
 * AJAX: Search Booking IDs for Payment Filter
 */
public function searchBookingIds(Request $request)
{
    $q = trim($request->get('q', ''));
    
    if (strlen($q) < 1) {
        return response()->json([]);
    }

    $bookingIds = Payments::where('booking_id', 'like', "%{$q}%")
        ->distinct()
        ->pluck('booking_id')
        ->take(10)
        ->map(function ($id) {
            return [
                'id' => $id,
                'label' => '#' . $id,
                'sub' => 'Booking ID'
            ];
        });

    return response()->json($bookingIds);
}

/**
 * AJAX: Search Amounts for Payment Filter
 */
public function searchAmounts(Request $request)
{
    $q = trim($request->get('q', ''));
    
    if (strlen($q) < 1 || !is_numeric($q)) {
        return response()->json([]);
    }

    // Unique amounts jo search se match karein
    $amounts = Payments::where('amount', 'like', "%{$q}%")
        ->distinct()
        ->pluck('amount')
        ->take(10)
        ->map(function ($amount) {
            return [
                'id' => $amount,
                'label' => '₹' . number_format($amount, 2),
                'sub' => 'Exact Amount'
            ];
        });

    // Agar exact match nahi mila toh range suggestions bhi de do
    $qNum = floatval($q);
    $ranges = [
        ['min' => 0, 'max' => 100, 'label' => '₹0 - ₹100'],
        ['min' => 100, 'max' => 500, 'label' => '₹100 - ₹500'],
        ['min' => 500, 'max' => 1000, 'label' => '₹500 - ₹1,000'],
        ['min' => 1000, 'max' => 5000, 'label' => '₹1,000 - ₹5,000'],
        ['min' => 5000, 'max' => 10000, 'label' => '₹5,000 - ₹10,000'],
        ['min' => 10000, 'max' => null, 'label' => '₹10,000+'],
    ];

    $rangeSuggestions = collect($ranges)
        ->filter(function ($range) use ($qNum) {
            // Sirf woh ranges jo search se related hain
            return $qNum >= $range['min'] && ($range['max'] === null || $qNum <= $range['max'] * 2);
        })
        ->map(function ($range) {
            return [
                'id' => $range['min'] . '-' . ($range['max'] ?? 'above'),
                'label' => $range['label'],
                'sub' => 'Range Filter',
                'is_range' => true,
                'min' => $range['min'],
                'max' => $range['max']
            ];
        });

    return response()->json($amounts->merge($rangeSuggestions)->values());
}


}