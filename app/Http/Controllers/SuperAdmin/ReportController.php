<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Center;
use App\Models\Sale;
use App\Exports\CustomersExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\user;
use App\Exports\CenterAdminExport;


class ReportController extends Controller
{
    public function allSales()
    {
        $sales = Sale::with(['center','customer'])
                ->orderBy('id', 'desc')->get();

        return view('admin.super-admin.reports.sales', compact('sales'));
    }

    public function exportUsers()
    {
        return Excel::download(new CenterAdminExport, 'center_admin_users.xlsx');

    }

    public function exportCustomers()
    {
        return Excel::download(new CustomersExport, 'customers.xlsx');
    }

public function downloadSale($id)
    {
        $sale = Sale::with(['customer', 'product'])->findOrFail($id);

        return view('admin.super-admin.report.invoice', compact('sale'));
    }
    

}