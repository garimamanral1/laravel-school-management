@extends('layouts.customer')

@section('content')

<div class="container mt-4">
    <h3>My Purchase Report</h3>

    <table class="table table-bordered">
        <tr>
            <th>Total Purchase</th>
            <td>₹{{ number_format($report->total_purchase ?? 0, 2) }}</td>
        </tr>
        <tr>
            <th>Total Quantity</th>
            <td>{{ $report->total_quantity ?? 0 }}</td>
        </tr>
        <tr>
            <th>Total Discount</th>
            <td>₹{{ number_format($report->total_discount ?? 0, 2) }}</td>
        </tr>
        <tr>
            <th>Total Commission</th>
            <td>₹{{ number_format($report->total_commission ?? 0, 2) }}</td>
        </tr>
        <tr>
            <th>Total Invoices</th>
            <td>{{ $report->total_invoices ?? 0 }}</td>
        </tr>
    </table>

</div>

@endsection