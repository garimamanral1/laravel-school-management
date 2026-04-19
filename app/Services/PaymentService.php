<?php

namespace App\Services;

use Razorpay\Api\Api;
use App\Models\Payment;
use App\Models\MembershipPlan;
use App\Models\MembershipPlanSubscription;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    protected $api;

    public function __construct()
    {
        $this->api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
    }

    /**
     * Create Razorpay order and store in DB
     */
    public function createRazorpayOrder($customer, $amount, $membershipPlanId = null, $type = 'registration')
    {
        $order = $this->api->order->create([
            'receipt'  => 'membership_' . time(),
            'amount'   => $amount * 100, // paise
            'currency' => 'INR',
        ]);

        return Payment::create([
            'customer_id'        => $customer->id,
            'center_id'          => optional($customer->user)->assigned_center_id,
            'membership_plan_id' => $membershipPlanId,
            'razorpay_order_id'  => $order['id'],
            'amount'             => $amount,
            'status'             => 'pending',
            'type'               => $type, // 
        ]);
    }

    /**
     * Verify Razorpay payment signature
     */
    public function verifyPayment($attributes)
    {
        try {
            $this->api->utility->verifyPaymentSignature($attributes);
            return true;
        } catch (\Exception $e) {
            Log::error('Razorpay signature verification failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Handle successful payment (COMMON LOGIC)
     */
    public function handleSuccessfulPayment($orderId, $paymentId)
    {
        $payment = Payment::where('razorpay_order_id', $orderId)->firstOrFail();

        // Prevent duplicate execution
        if ($payment->status === 'success') {
            return true;
        }

        // Update payment
        $payment->update([
            'razorpay_payment_id' => $paymentId,
            'status'              => 'success',
            'paid_at'             => now(),
        ]);

        $customerId = $payment->customer_id;
        $plan = MembershipPlan::findOrFail($payment->membership_plan_id);

        // Expire old subscriptions
        MembershipPlanSubscription::where('customer_id', $customerId)
            ->where('status', 'active')
            ->update(['status' => 'expired']);

        // Calculate dates
        $startDate = now();

        $endDate = strtolower($plan->interval) === 'year'
            ? $startDate->copy()->addYear()
            : $startDate->copy()->addMonth();

        // Create new subscription
        MembershipPlanSubscription::create([
            'customer_id'        => $customerId,
            'membership_plan_id' => $plan->id,
            'payment_id'         => $payment->id,
            'starts_at'          => $startDate,
            'ends_at'            => $endDate->endOfDay(),
            'status'             => 'active',
        ]);


        return true;
    }
}