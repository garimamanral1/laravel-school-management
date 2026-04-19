<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MembershipPayment;
use Illuminate\Support\Facades\Log;

class RazorpayWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('X-Razorpay-Signature');
        $secret = env('RAZORPAY_WEBHOOK_SECRET');

        // Verify signature
        $generatedSignature = hash_hmac('sha256', $payload, $secret);
        if ($generatedSignature !== $signature) {
            Log::warning('Invalid Razorpay webhook signature');
            return response()->json(['status' => 'invalid signature'], 400);
        }

        $data = json_decode($payload, true);

        if ($data['event'] === 'payment.captured') {
            $paymentId = $data['payload']['payment']['entity']['id'];
            $orderId   = $data['payload']['payment']['entity']['order_id'];
            $amount    = $data['payload']['payment']['entity']['amount'] / 100;

            $payment = MembershipPayment::where('razorpay_order_id', $orderId)->first();
            if ($payment) {
                $payment->update([
                    'status' => 'success',
                    'razorpay_payment_id' => $paymentId,
                    'paid_at' => now(),
                ]);

                // Create subscription
                $customer = $payment->customer;
                $plan = $payment->plan;
                $startDate = now();
                $endDate = now()->addMonths($plan->interval_count ?? 1);

                \App\Models\MembershipPlanSubscription::create([
                    'customer_id' => $customer->id,
                    'membership_plan_id' => $plan->id,
                    'starts_at' => $startDate,
                    'ends_at' => $endDate,
                    'status' => 'active',
                    'paid_amount' => $payment->amount,
                ]);
            }
        }

        if ($data['event'] === 'payment.failed') {
            $orderId = $data['payload']['payment']['entity']['order_id'] ?? null;
            if ($orderId) {
                $payment = MembershipPayment::where('razorpay_order_id', $orderId)->first();
                if ($payment) {
                    $payment->update([
                        'status' => 'failed',
                    ]);
                }
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
