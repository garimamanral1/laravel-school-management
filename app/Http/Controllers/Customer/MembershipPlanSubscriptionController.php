<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MembershipPlanSubscription;
use App\Models\MembershipPlan;
use App\Models\Subscription;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Services\PaymentService;
class MembershipPlanSubscriptionController extends Controller
{
    public function index(){
        
        $subscription = auth()->user()->customer
                        ->membershipPlanSubscription()
                        ->with('plan')
                        ->latest()
                        ->first();
                        
        $subscriptions = MembershipPlanSubscription::with('plan')
                        ->where('customer_id', $subscription->customer_id)
                        ->latest('ends_at') 
                        ->get();
        return view('customer.membership-plan.index',compact('subscriptions'));
    }

    public function create(){
        $plans = MembershipPlan::with('animalType')->get();
        return view('customer.membership-plan.renew',compact('plans'));
    }

    public function paymentSuccess(){
        return view('customer.payment-success-page');
    }

    public function paymentFailed(){
       
        return view('customer.payment-failed-page');

    }

    public function store(Request $request, PaymentService $paymentService)
    {
        $request->validate([
            'membership_plan' => 'required|exists:membership_plans,id',
            'duration_type'   => 'required|string',
        ]);

        $customer = auth()->user()->customer;

        if (!$customer) {
            return back()->with('error', 'Customer not found.');
        }

        try {
            // Get Plan
            $plan = MembershipPlan::findOrFail($request->membership_plan);

            //  Create Payment via Service 
            $payment = $paymentService->createRazorpayOrder(
                $customer,
                $plan->price,
                $plan->id,
                'renewal' 
            );

            // 3. Return Razorpay View
            return view('payment.razorpay', [
                'order_id' => $payment->razorpay_order_id,
                'amount'   => $payment->amount * 100, // 
                'plan'     => $plan->name,
                'key'      => env('RAZORPAY_KEY'),
                'customer' => $customer,
            ]);

        } catch (\Exception $e) {
            \Log::error('Razorpay order creation failed: ' . $e->getMessage());
            return back()->with('error', 'Something went wrong.');
        }
    }
}

