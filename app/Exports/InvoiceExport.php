<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class InvoiceExport implements FromCollection
{
    protected $salesData;
    protected $totals;

    public function __construct($salesData, $totals)
    {
        $this->salesData = $salesData;
        $this->totals = $totals;
    }

    public function collection()
    {
        $rows = [];

        //  HEADER
        $rows[] = [
            'Invoice No',
            'Customer Name',
            'Product ID',
            'Product Name',
            'Quantity',
            'Price',
            'Total'
        ];

        //  DATA ROWS
        foreach ($this->salesData as $item) {
            $rows[] = [
                $item->invoice_no ?? '',
                $item->customer->user->name ?? '', // customer name
                $item->product_id ?? '',
                $item->product->name ?? '',
                $item->quantity,
                $item->price,
                $item->total,
            ];
        }

        // Empty row
        $rows[] = [];

        //  TOTALS
        $rows[] = ['Subtotal', '', '', $this->totals['subtotal']];
        $rows[] = ['Discount', '', '', $this->totals['discount']];
        $rows[] = ['GST', '', '', $this->totals['gst']];
        $rows[] = ['Total', '', '', $this->totals['total']];

        return new Collection($rows);
    }
}