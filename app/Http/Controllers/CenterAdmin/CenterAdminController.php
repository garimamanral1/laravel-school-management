<?php

namespace App\Http\Controllers\CenterAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Sale;
use Carbon\Carbon;
use App\Models\MembershipPlanSubscription;
class CenterAdminController extends Controller
{
    public function index(){
        
        $centerId = auth()->user()->assigned_center_id;
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
                
       $totalCustomers = Customer::whereHas('user', function ($q) use ($centerId) {
                            $q->where('assigned_center_id', $centerId)
                            ->where('role', 'customer'); 
                        })->count();

        $sales = Sale::with(['customer.user.center'])
        ->whereHas('customer.user', function ($q) use ($centerId) {
            $q->where('assigned_center_id', $centerId);
        })
        ->get();

        $todaySales = [
            'total_sales' => $sales->where('created_at', '>=', $today)->sum('total'),
            'total_qty'   => $sales->where('created_at', '>=', $today)->sum('quantity'),
        ];

        $monthlySales = [
            'total_sales' => $sales->where('created_at', '>=', $startOfMonth)->sum('total'),
            'total_qty'   => $sales->where('created_at', '>=', $startOfMonth)->sum('quantity'),
        ];

        $chartDataMonthly=$this->chartData($centerId);

        $expiredList = MembershipPlanSubscription::with(['customer.user.center','plan'])
            ->whereHas('customer.user', function ($q) use ($centerId) {
                $q->where('assigned_center_id', $centerId);
            })
            ->whereDate('ends_at', '<', $today) 
            ->get();

        return view('admin.center-admin.dashboard',compact('totalCustomers','todaySales','monthlySales','chartDataMonthly','expiredList'));
    }

    public function chartData($centerId)
    {
    // Get monthly sales (sum of total)
        $monthlySales = Sale::whereHas('customer.user', function ($q) use ($centerId) {
                $q->where('assigned_center_id', $centerId);
            })
            ->selectRaw('MONTH(created_at) as month, SUM(total) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // Month labels
        $months = [
            1 => "Jan", 2 => "Feb", 3 => "Mar", 4 => "Apr",
            5 => "May", 6 => "Jun", 7 => "Jul", 8 => "Aug",
            9 => "Sep", 10 => "Oct", 11 => "Nov", 12 => "Dec"
        ];

        $chartLabels = [];
        $chartData = [];

        for ($i = 1; $i <= 12; $i++) {
            $chartLabels[] = $months[$i];
            $chartData[] = $monthlySales[$i] ?? 0;
        }

        return [
            'label' => $chartLabels,
            'data'  => $chartData
        ];
    }
}
