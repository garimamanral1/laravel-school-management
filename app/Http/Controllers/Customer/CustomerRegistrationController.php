<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Center;
use App\Services\CustomerIdGenerator;
use App\Models\Customer;
use App\Models\User;
use App\Http\Requests\CustomerInputRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\MembershipPlan;
use Illuminate\Support\Facades\Auth;
use App\Models\MembershipPlanSubscription;
use App\Jobs\SendOtpJob;
use App\Models\SendOtp;
use Razorpay\Api\Api;
use App\Models\Payment;
use Carbon\Carbon;
use App\Jobs\SendUserEmail;
use App\Services\PaymentService;

class CustomerRegistrationController extends Controller
{

    public function create(){

        $plans = MembershipPlan::with('animalType')->get();
        $centers = Center::all();
        
        // Check if the user is a logged-in Admin
        if (auth()->check() && auth()->user()->role === 'center_admin') {
            return view('admin.center-admin.customer.register', compact('plans', 'centers'));
        }

        // Show the public customer registration page
        return view('common.register', compact('plans', 'centers'));
    }

    public function store(CustomerInputRequest $request,CustomerIdGenerator $idService,PaymentService $paymentService){
        $uniqueId = $idService->generateCustomerId();

        try {
            DB::beginTransaction();

            // Create User
            $user = User::create([
                'name'               => $request->full_name,
                'email'              => $request->email,
                'password'           => Hash::make($request->password),
                'role'               => 'customer',
                'assigned_center_id' => $request->assigned_center,
                'mobile_number'      => $request->mobile_number,
            ]);

            // Create Customer Profile
            $customer = Customer::create([
                'user_id'     => $user->id,
                'customer_id' => $uniqueId,
                'father_name' => $request->father_name,
                'address'     => $request->address,
                'dob'         => $request->dob,
                'state'       => $request->state,
                'district'    => $request->district,
                'created_by'  => auth()->id(),
            ]);

            // OTP Logic
            $otp = rand(100000, 999999);

            SendOtp::updateOrInsert(
                ['mobile' => $user->mobile_number],
                [
                    'otp' => $otp,
                    'expires_at' => now()->addMinutes((int) env('TWILIO_OTP_EXPIRATION', 5)),
                    'updated_at' => now(),
                    'created_at' => now()
                ]
            );

            SendOtpJob::dispatch(
                $request->mobile_number,
                $otp,
                $request->full_name,
                env('TWILIO_OTP_EXPIRATION', 5)
            );

            // Get Membership Plan
            $plan = MembershipPlan::findOrFail($request->membership_plan);

            // CREATE PAYMENT USING SERVICE 
            $payment = $paymentService->createRazorpayOrder(
                $customer,
                $plan->price,
                $plan->id
            );

            DB::commit();

            // Send Email
            SendUserEmail::dispatch($user, $request->password, false);
            return view('payment.razorpay', [
                'order_id' => $payment->razorpay_order_id,
                'amount'   => $payment->amount * 100, // paise
                'plan'     => $plan->name,
                'key'      => env('RAZORPAY_KEY'),
                'customer' => $customer,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error("Registration & Payment Error: " . $e->getMessage());
            return back()->with('error', 'Something went wrong. Please try again.')->withInput();
        }
    }

    public function verifyPayment(Request $request, PaymentService $paymentService)
    {
        $request->validate([
            'razorpay_payment_id' => 'required|string',
            'razorpay_order_id'   => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        DB::beginTransaction();

        try {
            //  Verify Signature
            $isValid = $paymentService->verifyPayment([
                'razorpay_order_id'   => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature'  => $request->razorpay_signature
            ]);

            if (!$isValid) {
                throw new \Exception('Invalid payment signature');
            }

            // Handle Success
            $paymentService->handleSuccessfulPayment(
                $request->razorpay_order_id,
                $request->razorpay_payment_id
            );

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Payment verified and membership activated.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Razorpay Payment Verification Failed: ' . $e->getMessage());

            return response()->json([
                'status' => 'failed',
                'message' => 'Payment verification failed.'
            ]);
        }
    }
        
}
