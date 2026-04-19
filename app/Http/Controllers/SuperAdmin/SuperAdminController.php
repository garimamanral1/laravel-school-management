<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\Center;
use App\Models\MembershipPlanSubscription;
use Carbon\Carbon;

class SuperAdminController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        //TOTAL CENTERS
        
        $totalCenters = Center::count();
        
        //TOTAL CUSTOMERS
    
        $totalCustomers = Customer::count();

        //SALES DATA

        $sales = Sale::with('customer.user.center')->get();

        $totalSales = $sales->sum('total');
        $totalDiscount = $sales->sum('discount_amount');

        //CENTER-WISE REVENUE
        $centerRevenue = $sales->groupBy(function ($sale) {
            return $sale->customer->user->center->name ?? 'Unknown';
        })->map(function ($group) {
            return $group->sum('total');
        });

        $today = Carbon::today();

        $memberships = MembershipPlanSubscription::with('customer.user.center')->get()
                        ->map(function ($item) use ($today) {
                            $item->status = Carbon::parse($item->ends_at)->gte($today)
                                ? 'Active'
                                : 'Expired';
                            return $item;
                    });

        return view('admin.super-admin.dashboard', compact(
            'totalCenters',
            'totalCustomers',
            'totalSales',
            'totalDiscount',
            'centerRevenue',
            'memberships',
        ));
    }
}
