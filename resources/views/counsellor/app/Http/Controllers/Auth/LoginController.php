<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\UserRegistered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;   
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Models\User; 
use App\Models\TherapyBooking; 
use App\Models\UserDetail;
use App\Models\TherapistReview;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Mail\PasswordResetOtpMail;
use App\Services\AdminNotificationService;

class LoginController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('customer.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email|exists:users,email',
            'password' => 'required', 
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        $user = User::where('email', $request->email)->first();

        if (!$user || $user->role !== 'customer') {
            return back()->withErrors(['email' => 'This portal is only for Users.'])->onlyInput('email');
        }

        // Check Active Status
        if (!$user->is_active) {
            return back()
                ->withErrors(['email' => 'Your account has been Inactive. Please contact support.'])
                ->onlyInput('email');
        }

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            if ($request->filled('redirect')) {
                return redirect($request->redirect)->with('success', 'Welcome back, ' . Auth::user()->name . '!');
            }
            return redirect()->intended(route('home'))->with('success', 'Welcome back, ' . Auth::user()->name . '!');
        }

        return back()->withErrors(['email' => 'These credentials do not match our records.'])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('customer.auth.register');
    }

    public function register(Request $request)
    {
        Log::info('REGISTER METHOD CALLED', ['method' => $request->method(), 'all' => $request->except(['password', 'password_confirmation'])]);

        try {
            $validated = $request->validate([
                'name'                  => 'required|string|max:100',
                'nick_name'             => 'nullable|string|max:50',
                'email'                 => 'required|email|unique:users,email',
                'phone'                 => 'required|string|max:20',
                'password'              => 'required|string|min:6|confirmed',
                'terms'                 => 'required|accepted',
                'gender'                => 'nullable|string|in:male,female,other,prefer_not_to_say',
                'dob'                   => 'nullable|date|before:today',
                'age'                   => 'nullable|integer|min:10|max:120',
                'preferred_contact'     => 'nullable|string|in:phone,email,whatsapp',
                'profile_photo'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'address_line1'         => 'nullable|string|max:255',
                'address_line2'         => 'nullable|string|max:255',
                'city'                  => 'nullable|string|max:100',
                'state'                 => 'nullable|string|max:100',
                'country'               => 'nullable|string|max:100',
                'looking_for'           => 'nullable|string|max:255',
                'concerns'              => 'nullable|string|max:500',
                'therapist_gender'      => 'nullable|string|in:male,female,any',
                'therapist_lang'        => 'nullable|string|max:100',
                'preferred_session_mode'=> 'nullable|string',
                'online_method'         => 'nullable|string',
                'budget'                => 'nullable|string|max:100',
                'preferred_days'        => 'nullable|string|max:100',
                'time_slot'             => 'nullable|string|max:100',
                'current_medications'   => 'nullable|string|max:1000',
                'prev_therapy_details'  => 'nullable|string|max:1000',
                'prev_therapy_experience'=> 'nullable|string|max:1000',
                'emergency_name'        => 'nullable|string|max:100',
                'emergency_phone'       => 'nullable|string|max:20',
                'emergency_relation'    => 'nullable|string|max:50',
            ]);

            Log::info('VALIDATION PASSED');

            $profilePhotoPath = null;
            if ($request->hasFile('profile_photo')) {
                $profilePhotoPath = $request->file('profile_photo')->store('profile_photos', 'public');
                Log::info('PHOTO UPLOADED: ' . $profilePhotoPath);
            }

            $user = User::create([
                'name'          => $request->name,
                'email'         => $request->email,
                'phone'         => $request->phone,
                'password'      => Hash::make($request->password),
                'role'          => 'customer',
                'is_active'     => 1,
                'full_name'     => $request->name,
                'nick_name'     => $request->nick_name,
                'address_line1' => $request->address_line1,
                'address_line2' => $request->address_line2,
                'city'          => $request->city,
                'state'         => $request->state,
                'country'       => $request->country,
            ]);

            Log::info('USER CREATED ID: ' . $user->id);

            UserDetail::create([
                'user_id'                   => $user->id,
                'full_name'                 => $request->name,
                'nick_name'                 => $request->nick_name,
                'phone_number'              => $request->phone,
                'status'                    => 1,
                'profile_photo'             => $profilePhotoPath,
                'gender'                    => $request->gender,
                'dob'                       => $request->dob,
                'age'                       => $request->age,
                'preferred_contact'         => $request->preferred_contact,
                'city'                      => $request->city,
                'state'                     => $request->state,
                'country'                   => $request->country,
                'online_method'             => $request->online_method,
                'looking_for'               => $request->looking_for,
                'concerns'                  => $request->concerns,
                'therapist_gender'          => $request->therapist_gender,
                'therapist_lang'            => $request->therapist_lang,
                'preferred_session_mode'    => $request->preferred_session_mode,
                'budget'                    => $request->budget,
                'preferred_days'            => $request->preferred_days,
                'time_slot'                 => $request->time_slot,
                'current_medications'       => $request->current_medications,
                'prev_therapy_details'      => $request->prev_therapy_details,
                'prev_therapy_experience'   => $request->prev_therapy_experience,
                'emergency_name'            => $request->emergency_name,
                'emergency_phone'           => $request->emergency_phone,
                'emergency_relation'        => $request->emergency_relation,
                'notifications'             => 0,
            ]);

            Log::info('USER DETAIL CREATED');

            AdminNotificationService::notify(
                'user_registration',
                'New User Registered',
                "{$user->name} has just signed up on the platform.",
                [
                    'icon' => 'fas fa-user-plus',
                    'icon_color' => '#3b82f6',
                    'link' => route('admin.users'),
                    'meta' => [
                        'user_id' => $user->id,
                        'user_name' => $user->name,
                        'email' => $user->email,
                        'phone' => $user->phone,
                        'city' => $request->city,
                    ],
                ]
            );

            // or AdminNotificationService::userRegistered($user);

            Auth::login($user);
            Log::info('USER LOGGED IN, REDIRECTING TO PATIENT DASHBOARD'); 

             // ✅ Send Welcome Email
    try {
        Mail::to($user->email)->send(new UserRegistered($user, [
            'login_url' => route('login'),
            'support_email' => 'support@asracircle.com', 
        ]));
        Log::info('WELCOME EMAIL SENT TO: ' . $user->email);
    } catch (\Exception $e) {
        Log::error('WELCOME EMAIL FAILED: ' . $e->getMessage());
        // Don't fail registration if email fails
    }

            return redirect()->route('patient')
                ->with('success', 'Account created successfully! Welcome to Asra Circle.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('VALIDATION FAILED: ' . json_encode($e->errors()));
            throw $e;
        } catch (\Exception $e) {
            Log::error('EXCEPTION: ' . $e->getMessage());
            Log::error('TRACE: ' . $e->getTraceAsString());
            return back()->withErrors(['general' => 'Server Error: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Show Customer Edit Profile Form
     */
    public function editProfile()
    {
        $user = Auth::user();
        $userDetail = UserDetail::where('user_id', $user->id)->first();
        return view('customer.profile', compact('user', 'userDetail'));
    }

    /**
     * Update Customer Profile
     */
    public function updateProfile(Request $request)
    {
        Log::info('CUSTOMER PROFILE UPDATE CALLED', [
            'user_id' => Auth::id(),
            'all' => $request->except(['_token', '_method'])
        ]);

        try {
            $user = Auth::user();
            $userDetail = UserDetail::where('user_id', $user->id)->firstOrFail();

            $validated = $request->validate([
                'name'                  => 'required|string|max:100',
                'nick_name'             => 'nullable|string|max:50',
                'phone'                 => 'required|string|max:20',
                'gender'                => 'nullable|string|in:male,female,other,prefer_not_to_say',
                'dob'                   => 'nullable|date|before:today',
                'age'                   => 'nullable|integer|min:10|max:120',
                'preferred_contact'     => 'nullable|string|in:phone,email,whatsapp',
                'profile_photo'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'remove_photo'          => 'nullable|in:0,1',
                'address_line1'         => 'nullable|string|max:255',
                'address_line2'         => 'nullable|string|max:255',
                'city'                  => 'nullable|string|max:100',
                'state'                 => 'nullable|string|max:100',
                'country'               => 'nullable|string|max:100',
                'looking_for'           => 'nullable|string|max:255',
                'concerns'              => 'nullable|string|max:500',
                'therapist_gender'      => 'nullable|string|in:male,female,any',
                'therapist_lang'        => 'nullable|string|max:100',
                'preferred_session_mode'=> 'nullable|string',
                'online_method'         => 'nullable|string',
                'budget'                => 'nullable|string|max:100',
                'preferred_days'        => 'nullable|string|max:100',
                'time_slot'             => 'nullable|string|max:100',
                'current_medications'   => 'nullable|string|max:1000',
                'prev_therapy_details'  => 'nullable|string|max:1000',
                'prev_therapy_experience'=> 'nullable|string|max:1000',
                'emergency_name'        => 'nullable|string|max:100',
                'emergency_phone'       => 'nullable|string|max:20',
                'emergency_relation'    => 'nullable|string|max:50',
                'current_password'      => 'required_with:new_password',
                'new_password'          => 'nullable|min:6|confirmed',
            ]);

            // Handle Profile Photo
            $profilePhotoPath = $userDetail->profile_photo;

            if ($request->input('remove_photo') == '1') {
                if ($userDetail->profile_photo && Storage::disk('public')->exists($userDetail->profile_photo)) {
                    Storage::disk('public')->delete($userDetail->profile_photo);
                }
                $profilePhotoPath = null;
            }

            if ($request->hasFile('profile_photo')) {
                if ($userDetail->profile_photo && Storage::disk('public')->exists($userDetail->profile_photo)) {
                    Storage::disk('public')->delete($userDetail->profile_photo);
                }
                $profilePhotoPath = $request->file('profile_photo')->store('profile_photos', 'public');
            }

            // Update User
            $user->update([
                'name'          => $request->name,
                'full_name'     => $request->name,
                'phone'         => $request->phone,
                'address_line1' => $request->address_line1,
                'address_line2' => $request->address_line2,
                'city'          => $request->city,
                'state'         => $request->state,
                'country'       => $request->country,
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
            $userDetail->update([
                'full_name'                 => $request->name,
                'nick_name'                 => $request->nick_name,
                'phone_number'              => $request->phone,
                'profile_photo'             => $profilePhotoPath,
                'gender'                    => $request->gender,
                'dob'                       => $request->dob,
                'age'                       => $request->age,
                'preferred_contact'         => $request->preferred_contact,
                'city'                      => $request->city,
                'state'                     => $request->state,
                'country'                   => $request->country,
                'online_method'             => $request->online_method,
                'looking_for'               => $request->looking_for,
                'concerns'                  => $request->concerns,
                'therapist_gender'          => $request->therapist_gender,
                'therapist_lang'            => $request->therapist_lang,
                'preferred_session_mode'    => $request->preferred_session_mode,
                'budget'                    => $request->budget,
                'preferred_days'            => $request->preferred_days,
                'time_slot'                 => $request->time_slot,
                'current_medications'       => $request->current_medications,
                'prev_therapy_details'      => $request->prev_therapy_details,
                'prev_therapy_experience'   => $request->prev_therapy_experience,
                'emergency_name'            => $request->emergency_name,
                'emergency_phone'           => $request->emergency_phone,
                'emergency_relation'        => $request->emergency_relation,
            ]);

            Log::info('CUSTOMER PROFILE UPDATED ID: ' . $user->id);

            return redirect()->route('customer.profile.edit')
                ->with('success', 'Profile updated successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('CUSTOMER PROFILE VALIDATION FAILED: ' . json_encode($e->errors()));
            throw $e;
        } catch (\Exception $e) {
            Log::error('CUSTOMER PROFILE EXCEPTION: ' . $e->getMessage());
            return back()->withErrors(['general' => 'Server Error: ' . $e->getMessage()])->withInput();
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'You have been logged out.');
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
     * Store customer review for therapist
     */
    public function storeTherapistReview(Request $request, $booking_id)
    {
        $booking = TherapyBooking::where('id', $booking_id)
            ->where('customer_id', Auth::id())
            ->where('status', 'completed')
            ->firstOrFail();

        // Check if already reviewed
        if (TherapistReview::where('booking_id', $booking_id)->exists()) {
            return back()->with('error', 'You have already reviewed this session.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        TherapistReview::create([
            'booking_id'   => $booking_id,
            'therapist_id' => $booking->therapist_id,
            'customer_id'  => Auth::id(),
            'rating'       => $request->rating,
            'review'       => $request->review,
        ]);

        return back()->with('success', 'Thank you! Your review has been submitted.');
    }



    // ============ FORGOT PASSWORD WITH OTP ============

/**
 * Step 1: Show forgot password form (enter email)
 */
public function showForgotPassword()
{
    return view('customer.auth.forgot-password');
}

/**
 * Step 2: Send 6-digit OTP to email
 */
public function sendOtp(Request $request)
{
    $request->validate([
        'email' => 'required|email|exists:users,email',
    ]);

    // ✅ ADD THIS: Sirf customer ka OTP is table se milega
    $user = User::where('email', $request->email)->where('role', 'customer')->first();
    if (!$user) {
        return back()->withErrors(['email' => 'No customer account found with this email.'])->onlyInput('email');
    }

    $email = $request->email;
    $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

    // Delete old OTPs for this email
    DB::table('password_otps')->where('email', $email)->delete();

    // Store new OTP
    DB::table('password_otps')->insert([
        'email' => $email,
        'otp' => $otp,
        'expires_at' => Carbon::now()->addMinutes(10),
        'used' => false,
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ]);

    // Store email in session
    session(['reset_email' => $email]);
    session()->save();

    // ===== MAIL SENDING =====
    try {
        Mail::to($email)->send(new PasswordResetOtpMail($otp, $email));
        
        return redirect()->route('password.verify', ['email' => $email])
            ->with('success', 'OTP sent to your email!');

    } catch (\Exception $e) {
        Log::error('OTP mail failed: ' . $e->getMessage());
        
        // TEST MODE
        return redirect()->route('password.verify', ['email' => $email])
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
    $email = session('reset_email') ?? $request->query('email');
    
    if (!$email) {
        return redirect()->route('password.request')
            ->with('error', 'Please request OTP first.');
    }

    // Restore session if missing
    if (!session('reset_email')) {
        session(['reset_email' => $email]);
        session()->save();
    }

    return view('customer.auth.verify-otp', compact('email'));
}

/**
 * Step 4: Verify OTP
 */
public function verifyOtp(Request $request)
{
    $request->validate([
        'otp' => 'required|string|size:6',
    ]);

    $email = session('reset_email');
    
    if (!$email) {
        return redirect()->route('password.request')
            ->with('error', 'Session expired. Please request OTP again.');
    }

    $record = DB::table('password_otps')
        ->where('email', $email)
        ->where('otp', $request->otp)
        ->where('used', false)
        ->where('expires_at', '>', Carbon::now())
        ->first();

    if (!$record) {
        return back()->with('error', 'Invalid or expired OTP. Please try again.');
    }

    // Mark OTP as used
    DB::table('password_otps')
        ->where('id', $record->id)
        ->update(['used' => true]);

    // Store verified flag
    session(['otp_verified' => true]);
    session()->save();

    return redirect()->route('password.reset')
        ->with('success', 'OTP verified! Set your new password.');
}

/**
 * Step 5: Show reset password form
 */
public function showResetPassword()
{
    $email = session('reset_email');
    $verified = session('otp_verified');

    if (!$email || !$verified) {
        return redirect()->route('password.request')
            ->with('error', 'Please complete OTP verification first.');
    }

    return view('customer.auth.reset-password', compact('email'));
}

/**
 * Step 6: Update password
 */
public function resetPassword(Request $request)
{
    $request->validate([
        'password' => 'required|string|min:6|confirmed',
    ]);

    $email = session('reset_email');
    $verified = session('otp_verified');

    if (!$email || !$verified) {
        return redirect()->route('password.request')
            ->with('error', 'Session expired. Please start again.');
    }

    $user = User::where('email', $email)->first();
    
    if (!$user) {
        return back()->with('error', 'User not found.');
    }

    $user->update([
        'password' => Hash::make($request->password),
    ]);

    // Clear all session data
    session()->forget(['reset_email', 'otp_verified']);
    session()->save();

    // Delete used OTPs
    DB::table('password_otps')->where('email', $email)->delete();

    return redirect()->route('login')
        ->with('success', 'Password reset successfully! Please login with your new password.');
}
    
}