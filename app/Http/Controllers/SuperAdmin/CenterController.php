<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CenterRequest;
use Illuminate\Http\Request;
use App\Models\Center;
use App\Models\Sale; 
use App\Models\Customer;
use Illuminate\Support\Facades\DB;

class CenterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {       
        $centers = Center::orderBy('id', 'desc')->get();
        return view('admin.super-admin.centers.index',compact('centers'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.super-admin.centers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CenterRequest $request)
    {
        $data = $request->validated();
        Center::create($data);
        return redirect()->route('centers.index')->with('success', 'Center created successfully!');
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
        $center = Center::findOrFail($id);
        return view('admin.super-admin.centers.edit',compact('center'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CenterRequest $request, string $id)
    {
        $center = Center::findOrFail($id);
        $center->update($request->validated());
        return redirect()->route('centers.index')->with('success', 'Center updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $center = Center::findOrFail($id);
        $center->delete();
        return redirect()->route('centers.index')->with('success', 'Center deleted successfully!');
    }


    // public function viewCenterPerformance($center_id)
    // {
    //     $center = Center::findOrFail($center_id);

    //     // Total Customers
    //     $totalCustomers = Customer::whereHas('user', function ($q) use ($center_id) {
    //         $q->where('assigned_center_id', $center_id);
    //     })->count();

    //     // Total Products, Sales, Discount, Commission
    //     $totalProducts = Sale::whereHas('customer.user', function ($q) use ($center_id) {
    //         $q->where('assigned_center_id', $center_id);
    //     })->sum('quantity');

    //     $totalSales = Sale::whereHas('customer.user', function ($q) use ($center_id) {
    //         $q->where('assigned_center_id', $center_id);
    //     })->sum('total');

    //     $totalDiscount = Sale::whereHas('customer.user', function ($q) use ($center_id) {
    //         $q->where('assigned_center_id', $center_id);
    //     })->sum('discount_amount');

    //     $totalCommission = Sale::whereHas('customer.user', function ($q) use ($center_id) {
    //         $q->where('assigned_center_id', $center_id);
    //     })->sum('commission_amount');

    //     // Monthly sales (all 12 months, zero if no sale)
    //     $monthlySales = Sale::whereHas('customer.user', function ($q) use ($center_id) {
    //         $q->where('assigned_center_id', $center_id);
    //     })
    //     ->selectRaw('MONTH(created_at) as month, SUM(total) as total')
    //     ->groupBy('month')
    //     ->orderBy('month')
    //     ->get();

    //     // Map DB result to [month => total]
    //     $monthlyArray = $monthlySales->pluck('total', 'month')->toArray();

    //     // All 12 months
    //     $allMonths = [
    //             1 => "Jan", 2 => "Feb", 3 => "Mar", 4 => "Apr",
    //             5 => "May", 6 => "Jun", 7 => "Jul", 8 => "Aug",
    //             9 => "Sep", 10 => "Oct", 11 => "Nov", 12 => "Dec"
    //         ];

    //     $months = [];
    //     $salesData = [];

    //     foreach ($allMonths as $num => $name) {
    //         $months[] = $name;
    //         $salesData[] = $monthlyArray[$num] ?? 0; 
    //     }

    //     return view('admin.super-admin.centers.center-performance', compact(
    //         'center',
    //         'totalCustomers',
    //         'totalProducts',
    //         'totalSales',
    //         'totalDiscount',
    //         'totalCommission',
    //         'months',
    //         'salesData'
    //     ));
    // }

//     public function viewCenterPerformance($center_id)
// {
//     dd(77);
//     $center = Center::findOrFail($center_id);

//     // -----------------------------
//     // Total Customers assigned to this center
//     // -----------------------------
//     $totalCustomers = Customer::whereHas('user', function ($q) use ($center_id) {
//         $q->where('assigned_center_id', $center_id);
//     })->count();

//     // -----------------------------
//     // Total Products, Sales, Discount, Commission
//     // -----------------------------
//     $salesQuery = Sale::with(['customer.user', 'product'])
//         ->whereHas('customer.user', function ($q) use ($center_id) {
//             $q->where('assigned_center_id', $center_id);
//         });

//     $totalProducts = $salesQuery->sum('quantity');
//     $totalSales = $salesQuery->sum('total');
//     $totalDiscount = $salesQuery->sum('discount_amount');
//     $totalCommission = $salesQuery->sum('commission_amount');

//     // -----------------------------
//     // Monthly Sales
//     // -----------------------------
//     $monthlySales = $salesQuery->selectRaw('MONTH(created_at) as month, SUM(total) as total')
//         ->groupBy('month')
//         ->orderBy('month')
//         ->get();

//     $monthlyArray = $monthlySales->pluck('total', 'month')->toArray();

//     $allMonths = [
//         1 => "Jan", 2 => "Feb", 3 => "Mar", 4 => "Apr",
//         5 => "May", 6 => "Jun", 7 => "Jul", 8 => "Aug",
//         9 => "Sep", 10 => "Oct", 11 => "Nov", 12 => "Dec"
//     ];

//     $months = [];
//     $salesData = [];
//     foreach ($allMonths as $num => $name) {
//         $months[] = $name;
//         $salesData[] = $monthlyArray[$num] ?? 0;
//     }

//     // -----------------------------
//     // Customer-wise Purchase History
//     // -----------------------------
//     $customerPurchases = Customer::with(['sales.product'])
//         ->whereHas('user', function ($q) use ($center_id) {
//             $q->where('assigned_center_id', $center_id);
//         })
//         ->get();

//     // -----------------------------
//     // Center-wise Product Sale History
//     // -----------------------------
//     $centerSales = Sale::with(['customer', 'product'])
//         ->whereHas('customer.user', function ($q) use ($center_id) {
//             $q->where('assigned_center_id', $center_id);
//         })
//         ->orderBy('created_at', 'desc')
//         ->get();

//     return view('admin.super-admin.centers.center-performance', compact(
//         'center',
//         'totalCustomers',
//         'totalProducts',
//         'totalSales',
//         'totalDiscount',
//         'totalCommission',
//         'months',
//         'salesData',
//         'customerPurchases',
//         'centerSales'
//     ));
// }
// public function viewCenterPerformance($center_id)
// {
//     $center = Center::findOrFail($center_id);

//     $totalCustomers = Customer::whereHas('user', function ($q) use ($center_id) {
//         $q->where('assigned_center_id', $center_id);
//     })->count();

//     $salesQuery = Sale::with(['customer.user', 'product'])
//         ->whereHas('customer.user', function ($q) use ($center_id) {
//             $q->where('assigned_center_id', $center_id);
//         });

//     $totalProducts = $salesQuery->sum('quantity');
//     $totalSales = $salesQuery->sum('total');
//     $totalDiscount = $salesQuery->sum('discount_amount');
//     $totalCommission = $salesQuery->sum('commission_amount');

//     $monthlySales = $salesQuery->selectRaw('MONTH(created_at) as month, SUM(total) as total')
//         ->groupBy('month')
//         ->orderBy('month')
//         ->get();

//     $monthlyArray = $monthlySales->pluck('total', 'month')->toArray();
//     $allMonths = range(1, 12);
//     $months = [];
//     $salesData = [];
//     foreach ($allMonths as $num) {
//         $months[] = date('M', mktime(0, 0, 0, $num, 1));
//         $salesData[] = $monthlyArray[$num] ?? 0;
//     }

//     $customerPurchases = Customer::with(['user', 'sales.product'])
//         ->whereHas('user', function ($q) use ($center_id) {
//             $q->where('assigned_center_id', $center_id);
//         })->get();

//     $centerSales = Sale::with(['customer.user', 'product'])
//         ->whereHas('customer.user', function ($q) use ($center_id) {
//             $q->where('assigned_center_id', $center_id);
//         })->orderBy('created_at', 'desc')->get();

//     return view('admin.super-admin.centers.center-performance', compact(
//         'center',
//         'totalCustomers',
//         'totalProducts',
//         'totalSales',
//         'totalDiscount',
//         'totalCommission',
//         'months',
//         'salesData',
//         'customerPurchases',
//         'centerSales'
//     ));
// }

public function viewCenterPerformance($center_id)
{
    $center = Center::findOrFail($center_id);

    // ✅ Center Day-wise Summary (with center name)
    $centerDayWise = Sale::whereHas('customer.user', function ($q) use ($center_id) {
            $q->where('assigned_center_id', $center_id);
        })
        ->selectRaw('DATE(created_at) as date, SUM(total) as total_sales, SUM(quantity) as total_quantity')
        ->groupBy('date')
        ->orderBy('date', 'DESC')
        ->get();

    // ✅ Customer Day-wise + Invoice ID
    $customerDayWise = Sale::with('customer.user')
        ->whereHas('customer.user', function ($q) use ($center_id) {
            $q->where('assigned_center_id', $center_id);
        })
        ->select(
            'id as invoice_id',
            'customer_id',
            DB::raw('DATE(created_at) as date'),
            'total as total_purchase',
            'quantity as total_quantity'
        )
        ->orderBy('created_at', 'DESC')
        ->get();

    return view('admin.super-admin.centers.center-performance', compact(
        'center',
        'centerDayWise',
        'customerDayWise'
    ));
}

    public function allCenterSale(Request $request)
    {
        //  Get all centers
        $centers = Center::all();
        $centerReports = [];

        //  Get filter inputs from request
        $startDate = $request->input('start_date'); // optional
        $endDate   = $request->input('end_date');   // optional
        $period    = $request->input('period');     // optional: daily, weekly, monthly


        //  Loop through each center to calculate aggregated sales
        foreach ($centers as $center) {

            // Base query for sales of this center
            $query = Sale::whereHas('customer.user', function ($q) use ($center) {
                $q->where('assigned_center_id', $center->id);
            });

            //  Apply date filters if provided
            if ($startDate) {
                $query->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $query->whereDate('created_at', '<=', $endDate);
            }

            //  Apply period filter only if start/end dates are not provided
            if (!$startDate && !$endDate || $period) {
                switch ($period) {
                    case 'daily':

                        $query->whereDate('created_at', today());
                        break;

                    case 'weekly':
                        $query->whereBetween('created_at', [
                            now()->startOfWeek(),
                            now()->endOfWeek()
                        ]);
                        break;

                    case 'monthly':
                        $query->whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year);
                        break;
                }
            }

            //  Aggregate totals for this center
            $salesData = $query->selectRaw('
                SUM(total) as total_sales,
                SUM(quantity) as total_qty,
                SUM(discount_amount) as total_discount,
                SUM(commission_amount) as total_commission,
                COUNT(DISTINCT customer_id) as total_customers,
                COUNT(DISTINCT product_id) as total_products
            ')->first();

            $centerReports[] = [
                'center_name'      => $center->name,
                'center_location'  => $center->city,
                'total_sales'      => $salesData->total_sales ?? 0,
                'total_qty'        => $salesData->total_qty ?? 0,
                'total_customers'  => $salesData->total_customers ?? 0,
                'total_products'   => $salesData->total_products ?? 0,
                'total_discount'   => $salesData->total_discount ?? 0,
                'total_commission' => $salesData->total_commission ?? 0,
                'center_id'        => $center->id
            ];
        }

        return view('admin.super-admin.centers.center-sale', compact('centerReports'));
    }
}
