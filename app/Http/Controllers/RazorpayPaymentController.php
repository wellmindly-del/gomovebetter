<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\TherapyBooking;
use App\Models\Payments;
use App\Models\ZoomMeeting;
use App\Traits\TherapiestTrait;
use App\Traits\UserTrait;
use App\Traits\ServiceTrait;
use App\Traits\PaymentTrait;
use Carbon\Carbon;

class RazorpayPaymentController extends Controller
{
    use ServiceTrait, UserTrait, TherapiestTrait, PaymentTrait;

    // =========================================================
    // 1. SHOW PAYMENT PAGE  —  GET /razorpay-payment/{code}
    // =========================================================

    public function index(Request $request, $code)
    {
        $bookingid = $code ? decryptId($code) : '';

        if (!$bookingid) {
            return view('payments.invalid_payment');
        }

        $booking = TherapyBooking::find($bookingid);

        if (!$booking) {
            return view('payments.invalid_payment');
        }

        if ($booking->status != 'confirmed') {
            return view('payments.invalid_payment');
        }

        if ($this->isPayLinkExpired($booking->meeting_date)) {
            if (view()->exists('payments.expired')) {
                return view('payments.expired', compact('booking'));
            }
            return view('payments.invalid_payment');
        }

        $service     = $this->getService($booking->service_id);
        $therapist   = $this->getTherapiestSingleDetailformailnotification($booking->therapist_id);
        $userdata    = $this->getUserDetail($booking->customer_id);
        $paymentdata = $this->insertUpdatePayment($booking->id);
        $razorpayKey = env('RAZORPAY_KEY_ID');
        $freepay     = env('FREEPAY', 0);


        return view('customer.razorpay-payment', compact(
            'booking', 'service', 'therapist', 'userdata',
            'code', 'paymentdata', 'razorpayKey', 'freepay'
        ));
    }

    // =========================================================
    // 2. CREATE ORDER  —  POST /razorpay-payment/create-order/{code}
    // =========================================================

    public function createOrder(Request $request, $code)
    {
        $bookingid = $code ? decryptId($code) : '';

        if (!$bookingid) {
            return response()->json(['error' => true, 'message' => 'Invalid booking code.']);
        }

        DB::beginTransaction();

        try {
            $booking = TherapyBooking::find($bookingid);

            if (!$booking) {
                DB::rollBack();
                return response()->json(['error' => true, 'message' => 'Invalid Payment requested.']);
            }

            if ($booking->status != 'confirmed' || $this->isPayLinkExpired($booking->meeting_date)) {
                DB::rollBack();
                return response()->json(['error' => true, 'message' => 'Payment link is invalid or expired.']);
            }

            $therapist = $this->getTherapiestSingleDetailformailnotification($booking->therapist_id);
            $userdata  = $this->getUserDetail($booking->customer_id);

            $amount   = round((float)($booking->price ?? $therapist->fee ?? 0), 2);
            $currency = strtoupper($booking->currency ?? 'INR');
            $receipt  = 'THERAPY_' . $booking->id . '_' . time();

            // ── FREEPAY dev mode ────────────────────────────────────────
            if (env('FREEPAY') == 1) {
                $fakeOrderId = 'order_test_' . Str::random(16);

                $this->insertUpdatePayment($booking->id, [
                    'receipt'  => $receipt,
                    'order_id' => $fakeOrderId,
                    'status'   => 'pending',
                    'name'     => $userdata->name    ?? Auth::user()->name,
                    'email'    => $userdata->email   ?? Auth::user()->email,
                    'phone'    => $userdata->phone   ?? '',
                    'currency' => $currency,
                    'method'   => 'razorpay',
                ]);

                DB::commit();

                return response()->json([
                    'success'     => true,
                    'order_id'    => $fakeOrderId,
                    'amount'      => (int)($amount * 100),
                    'currency'    => $currency,
                    'key'         => env('RAZORPAY_KEY_ID'),
                    'name'        => config('app.name'),
                    'description' => 'Therapy Session #' . $booking->id,
                    'prefill'     => [
                        'name'    => $userdata->name  ?? Auth::user()->name,
                        'email'   => $userdata->email ?? Auth::user()->email,
                        'contact' => $userdata->phone ?? '',
                    ],
                    'mode' => 'test',
                ]);
            }

            // ── LIVE Razorpay order ─────────────────────────────────────
            $api = new \Razorpay\Api\Api(
                env('RAZORPAY_KEY_ID'),
                env('RAZORPAY_KEY_SECRET')
            );

            $order = $api->order->create([
                'receipt'         => $receipt,
                'amount'          => (int)($amount * 100),   // paise
                'currency'        => $currency,
                'payment_capture' => 1,
            ]);

            $this->insertUpdatePayment($booking->id, [
                'receipt'  => $receipt,
                'order_id' => $order['id'],
                'status'   => 'pending',
                'name'     => $userdata->name    ?? Auth::user()->name,
                'email'    => $userdata->email   ?? Auth::user()->email,
                'phone'    => $userdata->phone   ?? '',
                'currency' => $currency,
                'method'   => 'razorpay',
            ]);

            DB::commit();

            Log::info('Razorpay order created', [
                'booking_id' => $booking->id,
                'order_id'   => $order['id'],
                'amount'     => $amount,
            ]);

            return response()->json([
                'success'     => true,
                'order_id'    => $order['id'],
                'amount'      => (int)($amount * 100),
                'currency'    => $currency,
                'key'         => env('RAZORPAY_KEY_ID'),
                'name'        => config('app.name'),
                'description' => 'Therapy Session #' . $booking->id,
                'prefill'     => [
                    'name'    => $userdata->name  ?? Auth::user()->name,
                    'email'   => $userdata->email ?? Auth::user()->email,
                    'contact' => $userdata->phone ?? '',
                ],
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Razorpay createOrder failed', [
                'error'      => $e->getMessage(),
                'booking_id' => $bookingid,
            ]);
            return response()->json([
                'error'   => true,
                'message' => 'Could not create order: ' . $e->getMessage(),
            ]);
        }
    }

    // =========================================================
    // 3. VERIFY PAYMENT  —  POST /razorpay-payment/verify/{code}
    // =========================================================

    public function verifyPayment(Request $request, $code)
    {
        $bookingid = $code ? decryptId($code) : null;

        if (!$bookingid) {
            return response()->json(['error' => true, 'message' => 'Invalid booking code.']);
        }

        $booking = TherapyBooking::find($bookingid);

        if (!$booking) {
            return response()->json(['error' => true, 'message' => 'Booking not found.']);
        }

        $razorpayPaymentId = $request->input('razorpay_payment_id');
        $razorpayOrderId   = $request->input('razorpay_order_id');
        $razorpaySignature = $request->input('razorpay_signature');

        DB::beginTransaction();

        try {
            // ── FREEPAY dev mode ────────────────────────────────────────
            if (env('FREEPAY') == 1) {
                $this->insertUpdatePayment($booking->id, [
                    'status'     => 'success',
                    'payment_id' => $razorpayPaymentId ?? 'dev_pay_' . Str::random(16),
                    'signature'  => 'dev_mode_signature_' . time(),
                ], 'pi');

                $booking->status = 'paid';
                $booking->save();

                updateMettingShoppingData($bookingid);

                DB::commit();

                return response()->json([
                    'success'  => true,
                    'message'  => 'Payment verified successfully (dev mode)!',
                    'redirect' => route('razorpay.payment.success', $code),
                ]);
            }

            // ── LIVE signature verification ─────────────────────────────
            if (empty($razorpayPaymentId) || empty($razorpayOrderId) || empty($razorpaySignature)) {
                DB::rollBack();
                return response()->json(['error' => true, 'message' => 'Missing payment details.']);
            }

            $api = new \Razorpay\Api\Api(
                env('RAZORPAY_KEY_ID'),
                env('RAZORPAY_KEY_SECRET')
            );

            $api->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $razorpayOrderId,
                'razorpay_payment_id' => $razorpayPaymentId,
                'razorpay_signature'  => $razorpaySignature,
            ]);

            // Signature valid — update payment record
            $this->insertUpdatePayment($booking->id, [
                'status'     => 'success',
                'payment_id' => $razorpayPaymentId,
                'signature'  => $razorpaySignature,
                'method'     => 'razorpay',
            ], 'pi');

            // Update booking status
            $booking->status = 'paid';
            $booking->save();

            // Same post-payment hook as Stripe (creates Zoom, sends mails, etc.)
            updateMettingShoppingData($bookingid);

            DB::commit();

            Log::info('Razorpay payment verified', [
                'booking_id' => $booking->id,
                'payment_id' => $razorpayPaymentId,
            ]);

            return response()->json([
                'success'  => true,
                'message'  => 'Payment successful! Your session is scheduled.',
                'redirect' => route('razorpay.payment.success', $code),
            ]);

        } catch (\Razorpay\Api\Errors\SignatureVerificationError $e) {
            DB::rollBack();

            $this->insertUpdatePayment($booking->id, ['status' => 'failed'], 'other');

            Log::error('Razorpay signature mismatch', [
                'error'      => $e->getMessage(),
                'booking_id' => $booking->id,
            ]);

            return response()->json([
                'error'   => true,
                'message' => 'Payment verification failed. Please contact support.',
            ], 400);

        } catch (\Exception $e) {
            DB::rollBack();

            $this->insertUpdatePayment($booking->id, ['status' => 'failed'], 'other');

            Log::error('Razorpay verifyPayment error', [
                'error'      => $e->getMessage(),
                'booking_id' => $booking->id,
            ]);

            return response()->json([
                'error'   => true,
                'message' => 'Payment verification aa failed: ' . $e->getMessage(),
            ], 400);
        }
    }

    // =========================================================
    // 4. SUCCESS PAGE  —  GET /razorpay-payment/success/{code}
    // =========================================================

    public function success(Request $request, $code)
    {
        $bookingid = $code ? decryptId($code) : null;

        if (!$bookingid) {
            return view('payments.invalid_payment');
        }

        $booking = TherapyBooking::find($bookingid);

        if (!$booking) {
            return view('payments.invalid_payment');
        }

        if (!in_array($booking->status, ['paid', 'scheduled'])) {
            return view('payments.invalid_payment');
        }

        $service   = $this->getService($booking->service_id);
        $therapist = $this->getTherapiestSingleDetailformailnotification($booking->therapist_id);
        $userdata  = $this->getUserDetail($booking->customer_id);
        $payment   = Payments::where('booking_id', $bookingid)->first();

        // Fire notifications — same as Stripe PaymentSuccess()
        try {
            if ($booking->customer) {
                $booking->customer->notify(
                    new \App\Notifications\TherapyBookingPaid($booking, 'user')
                );
            }
            if ($booking->therapist) {
                $booking->therapist->notify(
                    new \App\Notifications\TherapyBookingPaid($booking, 'therapist')
                );
            }
        } catch (\Exception $e) {
            Log::warning('Notification failed on Razorpay success', [
                'error' => $e->getMessage(),
            ]);
        }

        return view('payments.sucess_payment', compact(
            'booking', 'service', 'therapist', 'userdata', 'payment'
        ));
    }

    // =========================================================
    // PRIVATE HELPERS
    // =========================================================

    private function isPayLinkExpired($datetime): bool
    {
        if (!$datetime) return true;

        try {
            $target = $datetime instanceof Carbon ? $datetime : Carbon::parse($datetime);
        } catch (\Exception $e) {
            return true;
        }

        return $target->diffInHours(Carbon::now(), false) >= 24;
    }
}