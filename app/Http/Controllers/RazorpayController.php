<?php

namespace App\Http\Controllers;

use App\Models\PricingPlan;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Razorpay\Api\Api;

class RazorpayController extends Controller
{
    public function createOrder(Request $request)
    {
        $validated = $request->validate([
            'plan_id' => ['required', 'integer', 'exists:pricing_plans,id'],
        ]);

        $plan = PricingPlan::query()
            ->whereKey($validated['plan_id'])
            ->where('is_active', true)
            ->first();

        if (!$plan) {
            return response()->json(['error' => 'Selected plan is unavailable.'], 404);
        }

        [$rupees, $paise] = array_pad(explode('.', (string) $plan->price, 2), 2, '00');
        $amount = ((int) $rupees * 100) + (int) str_pad($paise, 2, '0');

        if ($amount <= 0) {
            return response()->json(['error' => 'Selected plan cannot be paid online.'], 422);
        }

        $settings = new Setting();
        $currency = strtoupper((string) ($settings->getOne('plans.currency') ?: 'USD'));

        if (!in_array($currency, ['INR', 'USD'], true)) {
            Log::error('Configured plans currency is not supported for Razorpay.', [
                'currency' => $currency,
            ]);

            return response()->json(['error' => 'The configured plan currency is not supported for online payment.'], 503);
        }

        [$key, $secret] = $this->razorpayCredentials();

        if (!$key || !$secret) {
            Log::error('Razorpay credentials are not configured.');

            return response()->json(['error' => 'Online payment is temporarily unavailable.'], 503);
        }

        try {
            $api = new Api($key, $secret);
            $order = $api->order->create([
                'receipt' => Str::uuid()->toString(),
                'amount' => $amount,
                'currency' => $currency,
                'notes' => [
                    'plan_id' => (string) $plan->id,
                    'plan_name' => $plan->plan_type,
                ],
            ]);

            return response()->json([
                'id' => $order['id'],
                'amount' => $order['amount'],
                'currency' => $currency,
                'key' => $key,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create Razorpay order.', ['exception' => $e]);

            return response()->json([
                'error' => 'Unable to start payment. Please try again.',
            ], 500);
        }
    }

    public function paymentSuccess(Request $request)
    {
        $validated = $request->validate([
            'razorpay_order_id' => ['required', 'string', 'max:100'],
            'razorpay_payment_id' => ['required', 'string', 'max:100'],
            'razorpay_signature' => ['required', 'string', 'regex:/\A[a-f0-9]{64}\z/i'],
        ]);

        [, $secret] = $this->razorpayCredentials();

        if (!$secret) {
            Log::error('Razorpay credentials are not configured.');

            return response()->json(['error' => 'Online payment verification is temporarily unavailable.'], 503);
        }

        $expectedSignature = hash_hmac(
            'sha256',
            $validated['razorpay_order_id'] . '|' . $validated['razorpay_payment_id'],
            $secret
        );

        if (!hash_equals($expectedSignature, strtolower($validated['razorpay_signature']))) {
            Log::warning('Razorpay payment signature verification failed.', [
                'order_id' => $validated['razorpay_order_id'],
                'payment_id' => $validated['razorpay_payment_id'],
            ]);

            return response()->json(['error' => 'Payment could not be verified.'], 422);
        }

        return response()->json([
            'status' => true,
            'payment_id' => $validated['razorpay_payment_id'],
        ]);
    }

    private function razorpayCredentials(): array
    {
        $settings = new Setting();
        $key = $settings->getOne('services.razorpay.key');
        $encryptedSecret = $settings->getOne('services.razorpay.secret');

        $key = $key !== false ? $key : config('services.razorpay.key');
        if ($encryptedSecret !== false) {
            try {
                $secret = Crypt::decryptString($encryptedSecret);
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                Log::error('Saved Razorpay secret could not be decrypted.', ['exception' => $e]);

                return [$key, null];
            }
        } else {
            $secret = config('services.razorpay.secret');
        }

        return [$key, $secret];
    }
}