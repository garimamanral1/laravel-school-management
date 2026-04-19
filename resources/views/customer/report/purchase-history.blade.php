@extends('customer.layouts.main')

@section('main-container')
<div class="container">
    <div class="page-inner">

        <!-- HEADER -->
        <div class="page-header">
            <h3 class="fw-bold mb-3">Purchase List</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="#">Management</a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="#">Purchase</a></li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">

                    <!-- CARD HEADER -->
                    <div class="card-header">
                        <h4 class="card-title">Purchase Report</h4>
                    </div>

                    <!-- CARD BODY -->
                    <div class="card-body">

                        <!-- FILTER FORM -->
                        <form method="GET" action="{{ route('customer.purchase.history') }}" class="row mb-3">
                            <div class="col-md-2">
                                <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control" placeholder="Start Date">
                            </div>
                            <div class="col-md-2">
                                <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control" placeholder="End Date">
                            </div>
                            <div class="col-md-3">
                                <select name="quick_filter" class="form-control">
                                    <option value="">Quick Filter</option>
                                    <option value="today" {{ request('quick_filter')=='today'?'selected':'' }}>Today</option>
                                    <option value="week" {{ request('quick_filter')=='week'?'selected':'' }}>This Week</option>
                                    <option value="month" {{ request('quick_filter')=='month'?'selected':'' }}>This Month</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <a href="{{ route('customer.purchase.history') }}" class="btn btn-secondary">Reset</a>
                            </div>
                        </form>

                        <!-- TABLE -->
                        <div class="table-responsive">
                            <table class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Invoice</th>
                                        <th>Customer</th>
                                        <th>Center</th>
                                        <th>Location</th>
                                        <th>Date</th>
                                        <th>Discount</th>
                                        <th>GST</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($invoices as $invoice)
                                    <tr>
                                        <td>{{ $invoice->invoice_no }}</td>
                                        <td>{{ $invoice->customer->user->name ?? 'NA' }}</td>
                                        <td>
                                            {{ $invoice->customer->user->center->name ?? 'NA' }}
                                            (ID: {{ $invoice->customer->user->center->id ?? 'NA' }})
                                        </td>
                                        <td>{{ $invoice->customer->user->center->city ?? '-' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($invoice->created_at)->format('d-M-Y') }}</td>
                                        <td>₹{{ number_format($invoice->total_discount ?? 0, 2) }}</td>
                                        <td>₹{{ number_format($invoice->total_gst ?? 0, 2) }}</td>
                                        <td>₹{{ number_format($invoice->total_amount ?? 0, 2) }}</td>
                                        <td>
                                            <a href="{{ route('customer.download.invoice', $invoice->invoice_no) }}" class="btn btn-sm btn-primary">
                                                Download
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center">No purchases found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection