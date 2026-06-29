<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\TherapyBooking;
use App\Models\Payments;
use App\Models\StripeTransaction;
use App\Traits\TherapiestTrait;
use App\Traits\UserTrait;
use App\Traits\ServiceTrait;
use App\Traits\PaymentTrait;
use Carbon\Carbon;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Charge;

class StripePaymentController extends Controller
{
    use ServiceTrait, UserTrait, TherapiestTrait, PaymentTrait;

    // =========================================================
    // 1. SHOW PAYMENT PAGE  —  GET /stripe-payment/{code}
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
        $stripeKey   = env('STRIPE_KEY');
        $freepay     = env('FREEPAY', 0);
     
        return view('customer.stripe-payment', compact(
            'booking', 'service', 'therapist', 'userdata',
            'code', 'paymentdata', 'stripeKey', 'freepay'
        ));
    }

    // =========================================================
    // 2. CREATE PAYMENT INTENT  —  POST /stripe-payment/create-intent/{code}
    // =========================================================

    public function createIntent(Request $request, $code)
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

           
            $currency = strtolower($booking->currency ?? 'inr');
            $receipt  = 'THERAPY_' . $booking->id . '_' . time();

            // ── FREEPAY dev mode ────────────────────────────────────────
            if (env('FREEPAY') == 1) {
                $fakeClientSecret = 'pi_test_' . Str::random(24) . '_secret_' . Str::random(24);


                $this->insertUpdatePayment($booking->id, [
                    'receipt'  => $receipt,
                    'order_id' => $fakeClientSecret,
                    'status'   => 'pending',
                    'name'     => $userdata->name    ?? Auth::user()->name,
                    'email'    => $userdata->email   ?? Auth::user()->email,
                    'phone'    => $userdata->phone   ?? '',
                    'currency' => strtoupper($currency),
                    'method'   => 'stripe',
                ]);


                // Save fake stripe transaction
                StripeTransaction::create([
                    'booking_id'     => $booking->id,
                    'stripe_id'      => 'pi_test_' . Str::random(24),
                    'type'           => 'payment_intent',
                    'amount'         => $amount,
                    'currency'       => $currency,
                    'status'         => 'requires_confirmation',
                    'client_secret'  => $fakeClientSecret,
                    'raw_response'   => json_encode(['mode' => 'test']),
                ]);

                DB::commit();

                return response()->json([
                    'success'      => true,
                    'clientSecret' => $fakeClientSecret,
                    'amount'       => (int)($amount * 100),
                    'currency'     => $currency,
                    'mode'         => 'test',
                ]);
            }

            // ── LIVE Stripe Payment Intent ─────────────────────────────
            Stripe::setApiKey(env('STRIPE_SECRET'));

            $paymentIntent = PaymentIntent::create([
                'amount'                    => (int)($amount * 100), // cents/paise
                'currency'                  => $currency,
                'automatic_payment_methods' => ['enabled' => true],
                'metadata'                  => [
                    'booking_id' => $booking->id,
                    'receipt'    => $receipt,
                ],
                'receipt_email'             => $userdata->email ?? Auth::user()->email,
                'description'               => 'Therapy Session #' . $booking->id,
            ]);

            // Save to stripe_transactions table
            $this->saveStripeResponse($booking->id, $paymentIntent);

            $this->insertUpdatePayment($booking->id, [
                'receipt'  => $receipt,
                'order_id' => $paymentIntent->id,
                'status'   => 'pending',
                'name'     => $userdata->name    ?? Auth::user()->name,
                'email'    => $userdata->email   ?? Auth::user()->email,
                'phone'    => $userdata->phone   ?? '',
                'currency' => strtoupper($currency),
                'method'   => 'stripe',
            ]);

            DB::commit();

            Log::info('Stripe PaymentIntent created', [
                'booking_id' => $booking->id,
                'pi_id'      => $paymentIntent->id,
                'amount'     => $amount,
            ]);

            return response()->json([
                'success'      => true,
                'clientSecret' => $paymentIntent->client_secret,
                'amount'       => (int)($amount * 100),
                'currency'     => $currency,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Stripe createIntent failed', [
                'error'      => $e->getMessage(),
                'booking_id' => $bookingid,
            ]);
            return response()->json([
                'error'   => true,
                'message' => 'Could not create payment intent: ' . $e->getMessage(),
            ]);
        }
    }

    // =========================================================
    // 3. VERIFY PAYMENT  —  POST /stripe-payment/verify/{code}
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

        $paymentIntentId = $request->input('payment_intent_id');

        DB::beginTransaction();

        try {
            // ── FREEPAY dev mode ────────────────────────────────────────
            if (env('FREEPAY') == 1) {
                $this->insertUpdatePayment($booking->id, [
                    'status'     => 'success',
                    'payment_id' => 'dev_pay_' . Str::random(16),
                    'signature'  => 'dev_mode_signature_' . time(),
                ], 'pi');

                $booking->status = 'paid';
                $booking->save();

                updateMettingShoppingData($bookingid);

                DB::commit();

                return response()->json([
                    'success'  => true,
                    'message'  => 'Payment verified successfully (dev mode)!',
                    'redirect' => route('stripe.payment.success', $code),
                ]);
            }

            // ── LIVE Stripe verification ─────────────────────────────
            if (empty($paymentIntentId)) {
                DB::rollBack();
                return response()->json(['error' => true, 'message' => 'Missing payment intent ID.']);
            }

            Stripe::setApiKey(env('STRIPE_SECRET'));

            $paymentIntent = PaymentIntent::retrieve($paymentIntentId);

            if ($paymentIntent->status !== 'succeeded') {
                DB::rollBack();
                return response()->json([
                    'error'   => true,
                    'message' => 'Payment not completed. Status: ' . $paymentIntent->status,
                ]);
            }

            // Update stripe transaction
            $this->updateStripeTransaction($paymentIntentId, $paymentIntent);

            // Update payment record
            $this->insertUpdatePayment($booking->id, [
                'status'         => 'success',
                'payment_id'     => $paymentIntent->latest_charge ?? $paymentIntent->id,
                'transaction_id' => $paymentIntent->id,
                'method'         => 'stripe',
            ], 'pi');

            // Update booking status
            $booking->status = 'paid';
            $booking->save();

            // Same post-payment hook
            updateMettingShoppingData($bookingid);

            DB::commit();

            Log::info('Stripe payment verified', [
                'booking_id' => $booking->id,
                'pi_id'      => $paymentIntentId,
            ]);

            return response()->json([
                'success'  => true,
                'message'  => 'Payment successful! Your session is scheduled.',
                'redirect' => route('stripe.payment.success', $code),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            $this->insertUpdatePayment($booking->id, ['status' => 'failed'], 'other');

            Log::error('Stripe verifyPayment error', [
                'error'      => $e->getMessage(),
                'booking_id' => $booking->id,
            ]);

            return response()->json([
                'error'   => true,
                'message' => 'Payment verification failed: ' . $e->getMessage(),
            ], 400);
        }
    }

    // =========================================================
    // 4. WEBHOOK  —  POST /stripe-webhook
    // =========================================================

    public function webhook(Request $request)
    {
        $payload    = $request->getContent();
        $sigHeader  = $request->header('Stripe-Signature');
        $secret     = env('STRIPE_WEBHOOK_SECRET');

        try {
            if ($secret) {
                $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $secret);
            } else {
                $event = json_decode($payload);
            }

            Log::info('Stripe webhook received', ['type' => $event->type ?? 'unknown']);

            switch ($event->type) {
                case 'payment_intent.succeeded':
                    $paymentIntent = $event->data->object;
                    $this->handlePaymentSuccess($paymentIntent);
                    break;

                case 'payment_intent.payment_failed':
                    $paymentIntent = $event->data->object;
                    $this->handlePaymentFailure($paymentIntent);
                    break;

                case 'charge.succeeded':
                    $charge = $event->data->object;
                    $this->handleChargeSuccess($charge);
                    break;
            }

            return response()->json(['status' => 'success']);

        } catch (\Exception $e) {
            Log::error('Stripe webhook error', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    // =========================================================
    // 5. SUCCESS PAGE  —  GET /stripe-payment/success/{code}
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

        // Fire notifications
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
            Log::warning('Notification failed on Stripe success', [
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

    private function handlePaymentSuccess($paymentIntent)
    {
        $bookingId = $paymentIntent->metadata->booking_id ?? null;
        if (!$bookingId) return;

        $booking = TherapyBooking::find($bookingId);
        if (!$booking || $booking->status === 'paid') return;

        $booking->status = 'paid';
        $booking->save();

        $this->updateStripeTransaction($paymentIntent->id, $paymentIntent);

        $this->insertUpdatePayment($bookingId, [
            'status'         => 'success',
            'payment_id'     => $paymentIntent->latest_charge ?? $paymentIntent->id,
            'transaction_id' => $paymentIntent->id,
            'method'         => 'stripe',
        ], 'pi');

        updateMettingShoppingData($bookingId);

        Log::info('Stripe webhook: Payment succeeded', [
            'booking_id' => $bookingId,
            'pi_id'      => $paymentIntent->id,
        ]);
    }

    private function handlePaymentFailure($paymentIntent)
    {
        $bookingId = $paymentIntent->metadata->booking_id ?? null;
        if (!$bookingId) return;

        $this->insertUpdatePayment($bookingId, ['status' => 'failed'], 'other');

        Log::warning('Stripe webhook: Payment failed', [
            'booking_id' => $bookingId,
            'pi_id'      => $paymentIntent->id,
        ]);
    }

    private function handleChargeSuccess($charge)
    {
        if (!empty($charge->payment_intent)) {
            $transaction = StripeTransaction::where('stripe_id', $charge->payment_intent)->first();
            if ($transaction) {
                $transaction->update([
                    'charge_id'   => $charge->id,
                    'receipt_url' => $charge->receipt_url ?? null,
                ]);
            }
        }
    }
}