<?php

namespace App\Http\Controllers\CenterAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Center;
use App\Models\Customer;
use Carbon\Carbon;
use App\Models\MembershipPlanSubscription;

class ReportController extends Controller
{
    public function centerReport(){
         $centerId = auth()->user()->assigned_center_id;

        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        //TOTAL CUSTOMER (CENTER)
        
        $totalCustomers = Customer::whereHas('user', function ($q) use ($centerId) {
            $q->where('assigned_center_id', $centerId);
        })->count();

        //SALES QUERY (CENTER)

        $sales = Sale::whereHas('customer.user', function ($q) use ($centerId) {
            $q->where('assigned_center_id', $centerId);
        });

    // TOTAL SALES
        $totalSales = $sales->sum('total');

        //TODAY SALES
        
        $todaySales = (clone $sales)
            ->whereDate('created_at', $today)
            ->sum('total');

        // MONTHLY SALES
        
        $monthlySales = (clone $sales)
            ->whereDate('created_at', '>=', $startOfMonth)
            ->sum('total');

        //SALES LIST
        
        $salesData = $sales->with('customer.user', 'product')
        ->latest()
        ->get();

        return view('admin.center-admin.report.center-report', compact(
            'totalCustomers',
            'totalSales',
            'todaySales',
            'monthlySales',
            'salesData'
        ));

    }
}


