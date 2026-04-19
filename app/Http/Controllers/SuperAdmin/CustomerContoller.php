<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\MembershipPlanSubscription;

class CustomerContoller extends Controller
{
    public function index()
    {
       $subscriptions = MembershipPlanSubscription::with('plan','customer','customer.user.center')
                        ->orderBy('id', 'desc')
                        ->get();
        return view('admin.super-admin.customers.index',compact('subscriptions'));
    }

}
