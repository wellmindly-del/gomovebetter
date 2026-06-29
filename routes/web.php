
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Mail;
use App\Models\SmtpSetting;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Auth\CounsellorAuthController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\RazorpayPaymentController;             
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StripePaymentController;
use App\Http\Controllers\Admin\NotificationController;


 
Route::get('/mail-test', function () {

    try {

        Mail::raw('Laravel Mail Test', function ($message) {
            $message->to('anshpatel00222@gmail.com')
                    ->subject('Mail Test');
        });

        return response()->json([
            'success' => true, 
            'message' => 'Mail sent successfully'
        ]);

    } catch (\Throwable $e) {

        return response()->json([ 
            'success' => false,
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ], 500);
    }
});

// Route::get('/mail-test', function () {

//     Mail::raw('Laravel Mail Test', function ($message) {
//         $message->to('anshpatel00222@gmail.com')
//                 ->subject('Mail Test');
//     });

//     return 'sent';
// });


// Route::get('/mail-test', function () {
//     try {
//         Mail::raw('SMTP Test', function ($message) {
//             $message->to('yourgmail@gmail.com')
//                     ->subject('SMTP Test');
//         });

//         return 'Success';
//     } catch (\Exception $e) {
//         return $e->getMessage();
//     }
// });


Route::get('/test-mail', function () {
    Mail::raw('Test Email', function ($message) {
        $message->to('anshpatel00222@gmail.com')
                ->subject('Laravel Test');
    });

    return 'Mail sent';
});

 

Route::get('/api/countries', [LoginController::class, 'getCountries']);
Route::get('/api/states', [LoginController::class, 'getStates']);
Route::get('/api/cities', [LoginController::class, 'getCities']);



// ============ FORGOT PASSWORD WITH OTP ============
Route::get('forgot-password', [LoginController::class, 'showForgotPassword'])->name('password.request');
Route::post('forgot-password', [LoginController::class, 'sendOtp'])->name('password.email');
Route::get('verify-otp', [LoginController::class, 'showVerifyOtp'])->name('password.verify');
Route::post('verify-otp', [LoginController::class, 'verifyOtp'])->name('password.verify.post');
Route::get('reset-password', [LoginController::class, 'showResetPassword'])->name('password.reset');
Route::post('reset-password', [LoginController::class, 'resetPassword'])->name('password.update');

Route::get('/healthcare', [MainController::class, 'healthcare'])->name('healthcare');
Route::get('/caregivers', [MainController::class, 'caregiver'])->name('caregiver');
Route::get('/about', [MainController::class, 'about'])->name('about');
// Route::get('/resources', [MainController::class, 'resource'])->name('resource');




// ============ COUNSELLOR FORGOT PASSWORD WITH OTP ============
Route::get('counsellor/forgot-password', [CounsellorAuthController::class, 'showForgotPassword'])
    ->name('counsellor.password.request');
Route::post('counsellor/forgot-password', [CounsellorAuthController::class, 'sendOtp'])
    ->name('counsellor.password.email');
Route::get('counsellor/verify-otp', [CounsellorAuthController::class, 'showVerifyOtp'])
    ->name('counsellor.password.verify');
Route::post('counsellor/verify-otp', [CounsellorAuthController::class, 'verifyOtp'])
    ->name('counsellor.password.verify.post');
Route::get('counsellor/reset-password', [CounsellorAuthController::class, 'showResetPassword'])
    ->name('counsellor.password.reset');
Route::post('counsellor/reset-password', [CounsellorAuthController::class, 'resetPassword'])
    ->name('counsellor.password.update');
    

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', [MainController::class, 'wellmindly'])->name('home');
Route::get('/counsellors', [MainController::class, 'allTherapists'])->name('therapists.all');
Route::get('/therapist/{id}', [MainController::class, 'therapistProfile'])->name('therapist.profile');
Route::get('/contact', [MainController::class, 'contact'])->name('contact');

Route::get('/resources', [MainController::class, 'resource'])->name('resource');
Route::get('/blog/{slug}', [MainController::class, 'blogDetail'])->name('blog.detail');

// Auth Routes (accessible without login)
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [LoginController::class, 'showRegister'])->name('register');
Route::post('/register', [LoginController::class, 'register']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::post('/my-bookings/{booking_id}/review', [LoginController::class, 'storeTherapistReview'])
    ->name('customer.booking.review');

Route::post('/contact/store', [ContactController::class, 'store'])  
        ->name('contact.store');

 Route::get('/contacts/{id}', [ContactController::class, 'show'])->name('admin.contacts.show');       

// AJAX (public - no auth needed for slot fetching)
Route::get('/api/get-slots', [BookingController::class, 'getSlots']);

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (Login Required)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/book/{therapist_id}', [BookingController::class, 'create'])->name('booking.create')->middleware('auth');
    Route::post('/book', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/success/{id}', [BookingController::class, 'success'])->name('booking.success');
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('my.bookings');
    Route::get('/customer-dashboard', [MainController::class, 'patientDashboard'])->name('patient');

    // Apply coupon on booking
// ── CUSTOMER COUPON ROUTES ──
    Route::post('/apply-coupon', [BookingController::class, 'applyCoupon'])->name('coupon.apply');
    Route::post('/remove-coupon', [BookingController::class, 'removeCoupon'])->name('coupon.remove');

    Route::get('/my-bookings/{id}', [BookingController::class, 'show'])->name('my.bookings.show'); 

        // Customer Profile Routes
    Route::get('/profile/edit', [LoginController::class, 'editProfile'])->name('customer.profile.edit');
    Route::put('/profile/update', [LoginController::class, 'updateProfile'])->name('customer.profile.update');
});



// ── COUNSELLOR AUTH ROUTES ──
Route::prefix('counsellor')->group(function () {
    Route::get('/login', [CounsellorAuthController::class, 'showLogin'])->name('counsellor.login');
    Route::post('/login', [CounsellorAuthController::class, 'login']);
    Route::get('/register', [CounsellorAuthController::class, 'showRegister'])->name('counsellor.register');
    Route::post('/register', [CounsellorAuthController::class, 'register']);
    Route::post('/logout', [CounsellorAuthController::class, 'logout'])->name('counsellor.logout');

    Route::post('/counsellor/bookings/{booking_id}/review', [CounsellorAuthController::class, 'storeCustomerReview'])
    ->name('counsellor.booking.review');

    Route::get('/booking/{booking_id}/detail', [CounsellorAuthController::class, 'showBooking'])->name('counsellor.booking.detail');

    Route::post('/availability/store',
    [CounsellorAuthController::class,'storeAvailability'])
    ->name('counsellor.availability.store');

Route::delete('/availability/{id}',
    [CounsellorAuthController::class,'deleteAvailability']) 
    ->name('counsellor.availability.delete');
});

// ── COUNSELLOR PROTECTED ROUTES ──
Route::prefix('counsellor')->middleware(['auth', 'role:therapist'])->group(function () {
    Route::get('/dashboard', [CounsellorAuthController::class, 'dashboard'])->name('counsellor.dashboard');
    Route::get('/profile', [CounsellorAuthController::class, 'profile'])->name('counsellor.profile');
    Route::get('/profile/{therapist_id}', [CounsellorAuthController::class, 'publicProfile'])
    ->name('counsellor.publicProfile');
    Route::put('/profile', [CounsellorAuthController::class, 'updateProfile'])->name('counsellor.profile.update');
    Route::get('/bookings', [CounsellorAuthController::class, 'bookings'])->name('counsellor.bookings');
    Route::get('/availability', [CounsellorAuthController::class, 'availability'])->name('counsellor.availability');

    // Booking Actions
    Route::post('/booking/{booking_id}/confirm', [CounsellorAuthController::class, 'confirmBooking'])->name('counsellor.booking.confirm');
    Route::post('/booking/{booking_id}/reject', [CounsellorAuthController::class, 'rejectBooking'])->name('counsellor.booking.reject');
    Route::post('/counsellor/booking/{booking_id}/complete',[CounsellorAuthController::class, 'completeBooking'])->name('counsellor.booking.complete');
    Route::get('/booking/{booking_id}/start-meeting', [CounsellorAuthController::class, 'startMeeting'])->name('counsellor.booking.start.meeting');

    // ── COUNSELLOR WITHDRAWAL ROUTES ──
    Route::get('/withdrawals', [CounsellorAuthController::class, 'withdrawals'])->name('counsellor.withdrawals');
    Route::get('/withdrawal/create', [CounsellorAuthController::class, 'createWithdrawal'])->name('counsellor.withdrawal.create');
    Route::post('/withdrawal/store', [CounsellorAuthController::class, 'storeWithdrawal'])->name('counsellor.withdrawal.store');

    // Therapist: My Transaction History
    Route::get('/transactions', [CounsellorAuthController::class, 'transactions'])->name('counsellor.transactions');

});

// Route::middleware(['auth'])->prefix('payment/razorpay')->group(function () {
//     Route::get( '/razorpay-payment/{code}',                [RazorpayPaymentController::class, 'index'])         ->name('razorpay.payment');
//     Route::post('/razorpay-payment/process/{code}',        [RazorpayPaymentController::class, 'createOrder'])   ->name('razorpay.payment.process');
//     Route::post('/razorpay-payment/verify/{code}',         [RazorpayPaymentController::class, 'verifyPayment']) ->name('razorpay.payment.verify_payment');
//     Route::get( '/razorpay-payment/success/{code}',        [RazorpayPaymentController::class, 'success'])       ->name('razorpay.payment.success');
// });

/*
|--------------------------------------------------------------------------
| ADMIN AUTH ROUTES (No Registration - Manual DB Entry)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});

/*
|--------------------------------------------------------------------------
| ADMIN PROTECTED ROUTES
|--------------------------------------------------------------------------
*/


Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    
    // ... existing routes ...
    
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('admin.notifications');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('admin.notifications.count');
    Route::get('/notifications/recent', [NotificationController::class, 'recent'])->name('admin.notifications.recent');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('admin.notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('admin.notifications.markAllRead');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('admin.notifications.delete');
    Route::post('/notifications/clear-all', [NotificationController::class, 'clearAll'])->name('admin.notifications.clearAll');
    
});

// Stripe Payment Routes (Replace Razorpay routes)
Route::prefix('stripe-payment')->group(function () {
    Route::get('/{code}', [StripePaymentController::class, 'index'])->name('stripe.payment');
    Route::post('/create-intent/{code}', [StripePaymentController::class, 'createIntent'])->name('stripe.payment.create-intent');
    Route::post('/verify/{code}', [StripePaymentController::class, 'verifyPayment'])->name('stripe.payment.verify');
    Route::get('/success/{code}', [StripePaymentController::class, 'success'])->name('stripe.payment.success');
});

// Stripe Webhook
Route::post('/stripe-webhook', [StripePaymentController::class, 'webhook'])->name('stripe.webhook');


Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminAuthController::class, 'dashboard'])->name('admin.dashboard');
    
    // Users Management
    Route::get('/users', [AdminAuthController::class, 'users'])->name('admin.users');
    Route::get('/users/{id}', [AdminAuthController::class, 'userDetail'])->name('admin.users.detail');
    Route::patch('/admin/users/{id}/status',[AdminAuthController::class,'updateUserStatus'])->name('admin.users.status');
    
    // Therapists Management
    Route::get('/therapists', [AdminAuthController::class, 'therapists'])->name('admin.therapists');
    Route::get('/therapists/{id}', [AdminAuthController::class, 'therapistDetail'])->name('admin.therapists.detail');
    Route::patch('/admin/therapists/{id}/toggle-status',[AdminAuthController::class, 'toggleStatus'])->name('admin.therapists.toggle-status');
    
    // Bookings Management
    Route::get('/bookings', [AdminAuthController::class, 'bookings'])->name('admin.bookings');
    Route::get('/bookings/{id}', [AdminAuthController::class, 'bookingDetail'])->name('admin.bookings.detail');
    
    // Payments & Transactions
    Route::get('/payments', [AdminAuthController::class, 'payments'])->name('admin.payments');

    //blogss

     Route::get('/blogs', [AdminAuthController::class, 'blogs'])->name('admin.blogs');
    Route::get('/blogs/create', [AdminAuthController::class, 'createBlog'])->name('admin.blog.create');
    Route::post('/blogs/store', [AdminAuthController::class, 'storeBlog'])->name('admin.blog.store');
    Route::get('/blogs/{id}/edit', [AdminAuthController::class, 'editBlog'])->name('admin.blog.edit');
    Route::put('/blogs/{id}/update', [AdminAuthController::class, 'updateBlog'])->name('admin.blog.update');
    Route::delete('/blogs/{id}', [AdminAuthController::class, 'deleteBlog'])->name('admin.blog.delete');
    Route::post('/blogs/{id}/toggle', [AdminAuthController::class, 'toggleBlogStatus'])->name('admin.blog.toggle');
    Route::post('/blogs/upload-image', [AdminAuthController::class, 'uploadBlogImage'])->name('admin.blog.upload-image');

    Route::get('/blog-categories', [AdminAuthController::class, 'blogCategories'])->name('admin.blog.categories');
    Route::post('/blog-categories/store', [AdminAuthController::class, 'storeBlogCategory'])->name('admin.blog.category.store');
    Route::put('/blog-categories/{id}', [AdminAuthController::class, 'updateBlogCategory'])->name('admin.blog.category.update');
    Route::delete('/blog-categories/{id}', [AdminAuthController::class, 'deleteBlogCategory'])->name('admin.blog.category.delete');
    
    // Contact Queries 
    Route::get('/contacts', [AdminAuthController::class, 'contacts'])->name('admin.contacts');

    // ── ADMIN WITHDRAWAL ROUTES ──
    Route::get('/withdrawals', [AdminAuthController::class, 'withdrawals'])->name('admin.withdrawals');
    Route::post('/withdrawal/{id}/approve', [AdminAuthController::class, 'approveWithdrawal'])->name('admin.withdrawal.approve');
    Route::post('/withdrawal/{id}/reject', [AdminAuthController::class, 'rejectWithdrawal'])->name('admin.withdrawal.reject');

    // Admin: Therapist Transactions
    Route::get('/therapist-transactions', [AdminAuthController::class, 'therapistTransactions'])->name('admin.therapist.transactions');
    Route::get('/therapist-transactions/{therapist_id}', [AdminAuthController::class, 'therapistTransactionDetail'])->name('admin.therapist.transactions.detail');

    // ── COUPON MANAGEMENT ──

    Route::get('/coupons', [AdminAuthController::class, 'coupons'])->name('admin.coupons');
    Route::get('/coupons/create', [AdminAuthController::class, 'createCoupon'])->name('admin.coupon.create');
    Route::post('/coupons/store', [AdminAuthController::class, 'storeCoupon'])->name('admin.coupon.store');
    Route::post('/coupons/{id}/toggle', [AdminAuthController::class, 'toggleCoupon'])->name('admin.coupon.toggle');
    Route::delete('/coupons/{id}', [AdminAuthController::class, 'deleteCoupon'])->name('admin.coupon.delete');

    // Admin Profile
Route::get('/admin/profile', [AdminAuthController::class, 'profile'])->name('admin.profile');
Route::put('/admin/profile', [AdminAuthController::class, 'updateProfile'])->name('admin.profile.update');
Route::put('/admin/profile/password', [AdminAuthController::class, 'changePassword'])->name('admin.profile.password');

// Site Info
Route::get('/admin/site-info', [AdminAuthController::class, 'siteInfo'])->name('admin.site-info');
Route::put('/admin/site-info', [AdminAuthController::class, 'updateSiteInfo'])->name('admin.site-info.update');


Route::get('/admin/therapists/search', [AdminAuthController::class, 'searchTherapists'])
    ->name('admin.therapists.search');

    Route::get('/admin/customers/search', [AdminAuthController::class, 'searchCustomers'])
    ->name('admin.customers.search');

    Route::get('/payments/customers/search', [AdminAuthController::class, 'searchPaymentCustomers'])
    ->name('admin.payments.customers.search');

    Route::get('/payments/bookings/search', [AdminAuthController::class, 'searchBookingIds'])
    ->name('admin.payments.bookings.search');

Route::get('/payments/amounts/search', [AdminAuthController::class, 'searchAmounts'])
    ->name('admin.payments.amounts.search');

    
        // Reviews Management
    Route::get('/reviews', [AdminAuthController::class, 'reviews'])->name('admin.reviews');
    Route::get('/reviews/{id}', [AdminAuthController::class, 'reviewDetail'])->name('admin.reviews.detail');
    Route::patch('/reviews/{id}/toggle-visibility', [AdminAuthController::class, 'toggleReviewVisibility'])->name('admin.reviews.toggle');
    Route::delete('/reviews/{id}', [AdminAuthController::class, 'deleteReview'])->name('admin.reviews.delete');

    // Admin routes group mein
    Route::get('/admin/therapist/availability/{therapist_id?}', [AdminAuthController::class, 'therapistAvailability'])
        ->name('admin.therapist.availability');

     // Settings Routes
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/favicon', [SettingsController::class, 'updateFavicon'])->name('settings.favicon.update');
    Route::delete('/settings/favicon', [SettingsController::class, 'deleteFavicon'])->name('settings.favicon.delete');
    Route::post('/settings/title', [SettingsController::class, 'updateTitle'])->name('settings.title.update');
    Route::post('/settings/logo', [SettingsController::class, 'updateLogo'])->name('settings.logo.update');
    Route::delete('/settings/logo', [SettingsController::class, 'deleteLogo'])->name('settings.logo.delete');
});