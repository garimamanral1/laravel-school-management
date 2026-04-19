@extends('admin.super-admin.layouts.main')

@section('main-container')
<div class="container">
    <div class="page-inner">

        {{-- HEADER --}}
        <div class="page-header">
            <h3 class="fw-bold mb-3">Center Performance View</h3>
        </div>

        <h4 class="fw-bold mb-3">
            Center: {{ $center->name ?? 'N/A' }}
        </h4>

        {{-- SUMMARY CARDS --}}
        <div class="row">
            <div class="col-md-4">
                <div class="card card-primary">
                    <div class="card-body">
                        <p>Total Sales</p>
                        <h4>₹{{ number_format(collect($centerDayWise)->sum('total_sales'), 2) }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-info">
                    <div class="card-body">
                        <p>Total Quantity</p>
                        <h4>{{ collect($centerDayWise)->sum('total_quantity') }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-success">
                    <div class="card-body">
                        <p>Total Days</p>
                        <h4>{{ count($centerDayWise) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <br>

        {{-- CENTER DAY-WISE REPORT --}}
        <h3>Center Day-wise Sales</h3>
        <div class="card mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="center-day-wise" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Center</th>
                                <th>Date</th>
                                <th>Total Sales</th>
                                <th>Total Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($centerDayWise as $row)
                            <tr>
                                <td>{{ $center->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($row->date)->format('d M Y') }}</td>
                                <td>₹{{ number_format($row->total_sales, 2) }}</td>
                                <td>{{ $row->total_quantity }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">No Data Found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- CUSTOMER INVOICE-WISE REPORT --}}
        <h3>Customer Sales (Invoice-wise)</h3>
        <div class="card mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="customer-day-wise" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Invoice ID</th>
                                <th>Center</th>
                                <th>Customer ID</th>
                                <th>Name</th>
                                <th>Date</th>
                                <th>Total Purchase</th>
                                <th>Quantity</th>
                                <th>Invoice</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customerDayWise as $row)
                            <tr>
                                <td>#{{ $row->invoice_id }}</td>
                                <td>{{ $center->name }}</td>
                                <td>{{ $row->customer_id }}</td>
                                <td>{{ $row->customer->user->name ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($row->date)->format('d M Y') }}</td>
                                <td>₹{{ number_format($row->total_purchase, 2) }}</td>
                                <td>{{ $row->total_quantity }}</td>
                                <td>
                                    <a href="{{ route('invoice.download', $row->invoice_id) }}" 
                                       class="btn btn-sm btn-primary">
                                       Download
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">No Data Found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {

    $('#center-day-wise').DataTable({
        pageLength: 10,
        ordering: false
    });

    $('#customer-day-wise').DataTable({
        pageLength: 10,
        ordering: false
    });

});
</script>
@endpush