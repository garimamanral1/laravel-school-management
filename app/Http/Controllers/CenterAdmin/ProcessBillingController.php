<?php

namespace App\Http\Controllers\CenterAdmin;

use App\Http\Controllers\Controller;
use App\Models\ProductStock;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Center;
use App\Models\MembershipPlan;
use App\Http\Requests\CustomerInputRequest;
use App\Models\MembershipPlanSubscription;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use App\Exports\InvoiceExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Jobs\SendInvoiceMailJob;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;


class ProcessBillingController extends Controller
{
   
    public function index(Request $request)
    {       
        $centerId = auth()->user()->assigned_center_id;

        $query = Sale::with(['customer.user.center', 'product'])
            ->whereHas('customer.user', function ($q) use ($centerId) {
                $q->where('assigned_center_id', $centerId);
            });

        // Get filters
        $startDate   = $request->start_date;
        $endDate     = $request->end_date;
        $quickFilter = $request->quick_filter;

        //  Date Range Filter
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        }

        //  Quick Filters (only if date range not used)
        elseif ($quickFilter) {
            switch ($quickFilter) {
                case 'today':
                    $query->whereDate('created_at', Carbon::today());
                    break;

                case 'week':
                    $query->whereBetween('created_at', [
                        Carbon::now()->startOfWeek(),
                        Carbon::now()->endOfWeek()
                    ]);
                    break;

                case 'month':
                    $query->whereBetween('created_at', [
                        Carbon::now()->startOfMonth(),
                        Carbon::now()->endOfMonth()
                    ]);
                    break;
            }
        }
        $sales = $query->orderBy('created_at', 'desc')->get()->groupBy('invoice_no');

        return view('admin.center-admin.process-billing.index', compact('sales'));
    }
                    
    // public function invoiceView(){

    //     $centerId = auth()->user()->assigned_center_id;
    //     $customers = Customer::with([
    //                 'user.center',
    //                 'membershipPlanSubscription.plan',
    //                 'membershipPlanSubscription.payments'
    //                 ])
    //                 ->whereHas('user', function ($q) use ($centerId) {
    //                     $q->where('assigned_center_id', $centerId);
    //                 })
    //                 ->whereDoesntHave('membershipPlanSubscription.payments', function ($q) {
    //                     $q->whereIn('status', ['failed', 'pending']);
    //                 })
    //                 ->get();

        
    //     // Products
    //      $items = Product::with(['productStock' => function ($q) use ($centerId) {
    //             $q->where('center_id', $centerId);
    //     }])
    //     ->whereHas('productStock', function ($q) use ($centerId) {
    //         $q->where('center_id', $centerId);
    //     })->get();

    //     //  Get Center (for discount + commission)
    //     $center = Center::find($centerId);

    //     //  Discount (if not found → 0)
    //     $discountPercent = $center->discount ?? 0;
    //     $commisionPercent = $center->commission ?? 0;


    //     return view('admin.center-admin.process-billing.create', compact(
    //         'customers',
    //         'items',
    //         'discountPercent'
    //     ));
    // }
//     public function invoiceView()
// {
//     $centerId = auth()->user()->assigned_center_id;

//     $customers = Customer::with([
//         'user.center',
//         'membershipPlanSubscription.plan',
//         'membershipPlanSubscription.payment' // ✅ FIXED
//     ])
//     ->whereHas('user', function ($q) use ($centerId) {
//         $q->where('assigned_center_id', $centerId);
//     })
//     ->whereDoesntHave('membershipPlanSubscription', function ($q) {
//         $q->whereHas('payment', function ($p) {
//             $p->whereIn('status', ['failed', 'pending']); // ✅ FIXED
//         });
//     })
//     ->get();

//     // Products
//     $items = Product::with(['productStock' => function ($q) use ($centerId) {
//         $q->where('center_id', $centerId);
//     }])
//     ->whereHas('productStock', function ($q) use ($centerId) {
//         $q->where('center_id', $centerId);
//     })->get();

//     // Center
//     $center = Center::find($centerId);

//     $discountPercent = $center->discount ?? 0;
//     $commisionPercent = $center->commission ?? 0;

//     return view('admin.center-admin.process-billing.create', compact(
//         'customers',
//         'items',
//         'discountPercent'
//     ));
// }
    
public function invoiceView()
{   

    $centerId = auth()->user()->assigned_center_id;

    $customers = Customer::with([
        'user.center',
        'membershipPlanSubscription.plan',
        'membershipPlanSubscription.payment'
    ])
    ->whereHas('user', function ($q) use ($centerId) {
        $q->where('assigned_center_id', $centerId);
    })

    // ✅ Only customers who HAVE subscription
    ->whereHas('membershipPlanSubscription', function ($q) {

        // ✅ Subscription must be active (optional but recommended)
        $q->where('status', 'active')

          // ✅ AND payment must be success
          ->whereHas('payment', function ($p) {
              $p->where('status', 'success');
          });

    })
    ->get();

    // Products
    $items = Product::with(['productStock' => function ($q) use ($centerId) {
        $q->where('center_id', $centerId);
    }])
    ->whereHas('productStock', function ($q) use ($centerId) {
        $q->where('center_id', $centerId);
    })->get();

    // Center
    $center = Center::find($centerId);

    $discountPercent = $center->discount ?? 0;
    $commisionPercent = $center->commission ?? 0;

    return view('admin.center-admin.process-billing.create', compact(
        'customers',
        'items',
        'discountPercent'
    ));
}
    public function downloadPdf($invoiceNo)
    {
        $salesData = Sale::where('invoice_no', $invoiceNo)
            ->with('product', 'customer.user')
            ->get();

        if ($salesData->isEmpty()) {
            return back()->with('error', 'Invoice not found!');
        }

        $customer = $salesData->first()->customer;


        $pdf = Pdf::loadView('admin.center-admin.invoices.invoice_pdf', [
            'items' => $salesData,
            'customer' => $customer,
            'subtotal' => $salesData->sum('subtotal'),
            'discount' => $salesData->sum('discount_amount'),
            'gst'      => $salesData->sum('gst_amount'),
            'total'    => $salesData->sum('total'),
            'invoice_no' => $invoiceNo
        ])
         ->setPaper([0, 0, 216.77, 500], 'portrait'); 

        return $pdf->download('Invoice_' . $invoiceNo . '.pdf');
    }

    public function sendMail($invoiceNo)
    {
        $salesData = Sale::where('invoice_no', $invoiceNo)
                    ->with(['product','customer.user'])
                    ->get();

        if ($salesData->isEmpty()) {
            return back()->with('error', 'Invoice not found!');
        }

        $customer = $salesData->first()->customer;

        // folder exists
        Storage::makeDirectory('invoices');

        //  Generate PDF
        $pdf = Pdf::loadView('admin.center-admin.invoices.invoice_pdf', [
            'items' => $salesData,
            'customer' => $customer,
            'subtotal' => $salesData->sum('subtotal'),
            'discount' => $salesData->sum('discount_amount'),
            'gst'      => $salesData->sum('gst_amount'),
            'total'    => $salesData->sum('total'),
            'invoice_no' => $invoiceNo
        ]);

        //  Save PDF
        $filePath = 'invoices/Invoice_' . $invoiceNo . '.pdf';
        Storage::put($filePath, $pdf->output());

        // check file exists
        if (!Storage::exists($filePath)) {
            return back()->with('error', 'PDF not generated!');
        }

        //  Dispatch Job
        SendInvoiceMailJob::dispatch(
            $filePath,
            $customer->user->email,
            $invoiceNo
        );

        return back()->with('success', 'Invoice mail is being sent!');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id'      => 'required|exists:customers,id',
            'items'            => 'required|string',
            'payment_method'   => 'required|string',
            'gst'              => 'required|in:yes,no',
            'discount_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        $items = json_decode($validated['items'], true);

        if (empty($items)) {
            return back()->with('error', 'No items selected.');
        }

        // GET CUSTOMER & CENTER
        $customer = Customer::with('user.center')->findOrFail($validated['customer_id']);
        $center = $customer->user->center;
        $commissionPercent = $center->commission ?? 0;

        $invoiceNo = 'INV-' . time();

        // TOTALS INIT
        $totals = [
            'subtotal'   => 0,
            'discount'   => 0,
            'gst'        => 0,
            'total'      => 0,
            'commission' => 0,
        ];

        try {

            foreach ($items as $item) {

                $product = Product::find($item['id']);

                if (!$product) {
                    return back()->with('error', "Product not found (ID: {$item['id']})");
                }

                $stock = ProductStock::where('product_id', $product->id)
                            ->where('center_id', $center->id)
                            ->first();

                $lowStockLimit = $product->low_stock_limit ?? 5;

                // No stock
                if (!$stock) {
                    return back()->with('error', "Stock not available for {$product->name}");
                }

                // Insufficient stock
                if ($stock->quantity < $item['qty']) {
                    return back()->with('error', "Only {$stock->quantity} quantity available for {$product->name}");
                }

                //  LOW STOCK BLOCK
                if ($stock->quantity <= $lowStockLimit) {
                    return back()->with('error', "Low stock! Can not process billing for {$product->name}. Available Stock: {$stock->quantity}");
                }
            }

            DB::transaction(function () use ($items, $validated, $customer, $center, $commissionPercent, $invoiceNo, &$totals) {

                foreach ($items as $item) {

                    $product = Product::find($item['id']);

                    $stock = ProductStock::where('product_id', $product->id)
                                ->where('center_id', $center->id)
                                ->first();

                    $qty = $item['qty'];
                    $price = $item['price'];

                    // CALCULATIONS
                    $subtotal = $price * $qty;
                    $discount = ($subtotal * ($validated['discount_percent'] ?? 0)) / 100;
                    $afterDiscount = $subtotal - $discount;
                    $gst = $validated['gst'] === 'yes' ? $afterDiscount * 0.18 : 0;
                    $finalTotal = $afterDiscount + $gst;
                    $commission = ($afterDiscount * $commissionPercent) / 100;

                    // SAVE SALE
                    Sale::create([
                        'customer_id'       => $customer->id,
                        'product_id'        => $product->id,
                        'quantity'          => $qty,
                        'price'             => $price,
                        'subtotal'          => $subtotal,
                        'discount_percent'  => $validated['discount_percent'] ?? 0,
                        'discount_amount'   => $discount,
                        'gst'               => $validated['gst'],
                        'gst_amount'        => $gst,
                        'total'             => $finalTotal,
                        'payment_mode'      => $validated['payment_method'],
                        'invoice_no'        => $invoiceNo,
                        'bill_number'       => $invoiceNo,
                        'commission_percent'=> $commissionPercent,
                        'commission_amount' => $commission,
                    ]);

                    // DEDUCT STOCK
                    $stock->decrement('quantity', $qty);

                    // UPDATE TOTALS
                    $totals['subtotal']   += $subtotal;
                    $totals['discount']   += $discount;
                    $totals['gst']        += $gst;
                    $totals['total']      += $finalTotal;
                    $totals['commission'] += $commission;
                }
            });

            // FETCH DATA FOR PDF
            $salesData = Sale::where('invoice_no', $invoiceNo)
                            ->with(['product', 'customer.user'])
                            ->get();

            if ($salesData->isEmpty()) {
                return back()->with('error', 'Invoice not found.');
            }

            // GENERATE PDF
            $pdf = PDF::loadView('admin.center-admin.invoices.invoice_pdf', [
                'items'      => $salesData,
                'customer'   => $salesData->first()->customer,
                'subtotal'   => $totals['subtotal'],
                'discount'   => $totals['discount'],
                'gst'        => $totals['gst'],
                'total'      => $totals['total'],
                'invoice_no' => $invoiceNo
            ]);

            return $pdf->stream('Invoice_' . $invoiceNo . '.pdf');

        } catch (\Exception $e) {

            Log::error('Sale failed: ' . $e->getMessage());

            return back()->with('error', $e->getMessage());
        }
    }
    
}
