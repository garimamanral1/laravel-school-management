<?php

namespace App\Http\Controllers\CenterAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Center;
use App\Models\MembershipPlan;
use App\Http\Requests\CustomerInputRequest;
use App\Models\MembershipPlanSubscription;
use Illuminate\Support\Facades\Hash;
use App\Jobs\SendUserEmail;


class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function index()
{
    $centerId = auth()->user()->assigned_center_id;

    $customers = Customer::with([
        'user',
        'user.center',
        'membershipPlanSubscription.plan',
        'membershipPlanSubscription.payment'
    ])
    ->whereHas('user', function ($q) use ($centerId) {
        $q->where('assigned_center_id', $centerId)
          ->where('role', 'customer');
    })
    ->get();

    return view('admin.center-admin.customer.index', compact('customers'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $customer = Customer::with(['user', 'membershipPlanSubscription.plan', 'user.center'])->findOrFail($id);

        $plans = MembershipPlan::all();
        $centers = Center::all();

        return view('admin.center-admin.customer.edit', compact('customer', 'plans', 'centers'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(CustomerInputRequest $request, string $id)
    {
        $customer = Customer::findOrFail($id);
        $data = $request->validated();

        $user = $customer->user;
        $passwordChanged = false;
        $emailChanged = false;
        $newPassword = null;

        if ($user) {
            // Check if password is updated
            if (!empty($data['password'])) {
                $newPassword = $data['password'];
                $user->password = Hash::make($data['password']);
                $passwordChanged = true;
            }

            // Check if email is updated
            if ($data['email'] !== $user->email) {
                $emailChanged = true;
                $user->email = $data['email'];
            }

            // Update other fields
            $user->name = $data['full_name'];
            $user->mobile_number = $data['mobile_number'];
            $user->save();

            // Dispatch email if either password or email changed
            if ($passwordChanged || $emailChanged) {
                SendUserEmail::dispatch($user, $newPassword, true, $emailChanged);
            }
        }

        // Update customer info
        $customer->update([
            'father_name' => $data['father_name'],
            'dob'         => $data['dob'],
            'address'     => $data['address'],
            'state'       => $data['state'],
            'district'    => $data['district'],
        ]);

        return redirect()->route('center.admin.customers.index')
                        ->with('success', 'Customer updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $customer = Customer::findOrFail($id);
        if ($customer->user) {
            $customer->user->delete();
        }
        $customer->delete();
        return redirect()->route('center.admin.customers.index')->with('success', 'Customer deleted successfully!');
    }
}
