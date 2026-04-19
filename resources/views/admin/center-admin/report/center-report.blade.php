
@extends('admin.center-admin.layouts.main')

@section('main-container')

<div class="container">
    <div class="page-inner">

        <h3 class="fw-bold mb-3">Center Report</h3>

        {{-- CARDS --}}
        <div class="row">

            <div class="col-md-3">
                <div class="card card-primary">
                    <div class="card-body">
                        <p>Total Customers</p>
                        <h3>{{ $totalCustomers }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-info">
                    <div class="card-body">
                        <p>Today Sales</p>
                        <h3>₹{{ number_format($todaySales, 2) }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-success">
                    <div class="card-body">
                        <p>Monthly Sales</p>
                        <h3>₹{{ number_format($monthlySales, 2) }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-warning">
                    <div class="card-body">
                        <p>Total Sales</p>
                        <h3>₹{{ number_format($totalSales, 2) }}</h3>
                    </div>
                </div>
            </div>

        </div>

        <br><br>

        {{-- SALES TABLE --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Sales Details</h4>
            </div>

            <div class="card-body table-responsive">

                <table class="table table-bordered" id="customer-sale-table">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($salesData as $sale)
                        <tr>
                            <td>{{ $sale->invoice_no }}</td>
                            <td>{{ $sale->customer->user->name ?? '' }}</td>
                            <td>{{ $sale->product->name ?? '' }}</td>
                            <td>{{ $sale->quantity }}</td>
                            <td>₹{{ $sale->total }}</td>
                            <td>{{ $sale->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>
        </div>

    </div>
</div>
@endsection
@push('scripts')
<script>
$(document).ready(function() {
    $('#customer-sale-table').DataTable({
        pageLength: 10
    });
});
</script>
@endpush