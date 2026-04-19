<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Sale;
use App\Http\Requests\UpdateProfileRequest;
use App\Services\ProfileService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use App\Models\MembershipPlanSubscription;


class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customer_id = auth()->user()->customer()->first();
        $memberShipData = MembershipPlanSubscription::with(['customer.user','plan'])
            ->where('customer_id', $customer_id->id)
            ->latest()
            ->first();
        return view('customer.dashboard', compact('memberShipData'));        
    }

    public function downloadInvoice($invoice_no)
    {
        $customer = auth()->user()->customer;

        if (!$customer) {
            abort(403, 'Unauthorized');
        }

        // Get invoice data
        $sales = Sale::where('invoice_no', $invoice_no)
            ->where('customer_id', $customer->id)
            ->with('product', 'customer.user')
            ->get();

        if ($sales->isEmpty()) {
            abort(404, 'Invoice not found');
        }

        // Calculate totals
        $subtotal = $sales->sum('subtotal');
        $discount = $sales->sum('discount_amount');
        $gst      = $sales->sum('gst_amount');
        $total    = $sales->sum('total');

        $customer = $sales->first()->customer;

        // Generate PDF
        $pdf = PDF::loadView('customer.report.invoice-pdf', [
            'items'      => $sales,
            'customer'   => $customer,
            'invoice_no' => $invoice_no,
            'subtotal'   => $subtotal,
            'discount'   => $discount,
            'gst'        => $gst,
            'total'      => $total,
        ])
        ->setPaper([0, 0, 416.77, 1000], 'portrait'); 


        return $pdf->download("Invoice_{$invoice_no}.pdf");
    }

    public function purchaseHistory(Request $request)
    {
        $customer = auth()->user()->customer;
        if (!$customer) {
            abort(403);
        }

        $query = Sale::where('customer_id', $customer->id)
                    ->with(['customer.user.center']);

        // Quick Filter
        if ($request->filter_type) {
            $today = now();
            switch ($request->filter_type) {
                case 'today':
                    $query->whereDate('created_at', $today->toDateString());
                    break;

                case 'week':
                    $query->whereBetween('created_at', [
                        $today->startOfWeek()->startOfDay(),
                        $today->endOfWeek()->endOfDay()
                    ]);
                    break;

                case 'month':
                    $query->whereMonth('created_at', $today->month)
                        ->whereYear('created_at', $today->year);
                    break;
            }
        }

        // Custom Date Range (start_date & end_date)
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        // Fetch and group data
        $sales = $query->get();
        $invoices = $sales->groupBy('invoice_no')
                    ->map(function ($group) {
                        $first = $group->first();
                        return (object) [
                            'invoice_no'     => $first->invoice_no,
                            'created_at'     => $group->max('created_at'),
                            'total_amount'   => $group->sum('total'),
                            'total_discount' => $group->sum('discount_amount'),
                            'total_gst'      => $group->sum('gst_amount'),
                            'customer'       => $first->customer,
                        ];
                    })
                    ->values();
        return view('customer.report.purchase-history', [
            'invoices' => $invoices,
            'filter_type' => $request->filter_type,
            'start_date'  => $request->start_date,
            'end_date'    => $request->end_date,
        ]);
    }
}




