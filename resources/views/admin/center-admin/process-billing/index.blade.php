@extends('admin.center-admin.layouts.main')

@section('main-container')
<div class="container">
    <div class="page-inner">
       <div class="page-header">
            <h3 class="fw-bold mb-3">Invoice List</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home"><a href="{{ route('center.admin.dashboard') }}"><i class="icon-home"></i></a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><a href="#">Management</a></li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item"><span>Invoice</span></a></li>
            </ul>
        </div>
        
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    {{-- Card Header --}}
                    <div class="card-header">
                        <div class="d-flex align-items-center mb-3">
                            <h4 class="card-title" style="gap: 1rem;">All Invoice List</h4>

                            {{-- Filter Form --}}
                          <form method="GET" class="d-flex align-items-center" id="filter-form" style="gap: 1rem;">
                            <input type="date" name="start_date" class="form-control form-control-sm" 
                                value="{{ request('start_date') }}" placeholder="Start Date">
                            
                            <input type="date" name="end_date" class="form-control form-control-sm" 
                                value="{{ request('end_date') }}" placeholder="End Date">
                            
                            <select name="quick_filter" class="form-control form-control-sm" id="quick-filter">
                                <option value="">--Quick Filter--</option>
                                <option value="today" {{ request('quick_filter')=='today'?'selected':'' }}>Today</option>
                                <option value="week" {{ request('quick_filter')=='week'?'selected':'' }}>This Week</option>
                                <option value="month" {{ request('quick_filter')=='month'?'selected':'' }}>This Month</option>
                            </select>
                            
                            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                            
                            <a href="{{ route('center.admin.process.billing.index') }}" class="btn btn-secondary btn-sm">Reset</a>
                        </form>

                        {{-- Generate Invoice --}}
                        <a href="{{ route('center.admin.billing.invoice') }}" 
                            class="btn btn-primary btn-round ms-2">
                            <i class="fa fa-plus"></i> Generate Customer Invoice
                        </a>
                    </div>
                </div>

                {{-- Card Body --}}
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="invoice-table" class="display table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Invoice No</th>
                                    <th>Customer Name</th>
                                    <th>Mobile</th>
                                    <th>Email</th>
                                    <th>Products</th>
                                    <th>Total Qty</th>
                                    <th>Total Amount</th>
                                    <th>Payment</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sales as $invoiceNo => $items)
                                    @php
                                        $first = $items->first();
                                        $totalQty = $items->sum('quantity');
                                        $totalAmount = $items->sum('total');
                                    @endphp
                                    <tr>
                                        <td>{{ $invoiceNo }}</td>
                                        <td>{{ $first->customer->user->name ?? 'N/A' }}</td>
                                        <td>{{ $first->customer->user->mobile_number ?? 'N/A' }}</td>
                                        <td>{{ $first->customer->user->email ?? 'N/A' }}</td>

                                        <td>
                                            @foreach($items as $item)
                                                • {{ optional($item->product)->name ?? 'Deleted Product' }}<br>
                                            @endforeach
                                        </td>
                                        <td>{{ $totalQty }}</td>
                                        <td>₹{{ number_format($totalAmount, 2) }}</td>
                                        <td>{{ strtoupper($first->payment_mode ?? 'N/A') }}</td>
                                        <td>{{ $first->created_at ? $first->created_at->format('d-m-Y') : 'N/A' }}</td>
                                        <td>
                                            @if($first->customer)
                                                <a href="{{ route('center.admin.invoice.mail', $invoiceNo) }}" 
                                                    class="btn btn-warning btn-sm" title="Send Invoice Mail">
                                                    <i class="fa fa-envelope"></i>
                                                </a>

                                                <a href="{{ route('center.admin.invoice.pdf', $invoiceNo) }}" 
                                                    class="btn btn-danger btn-sm" title="Download PDF">
                                                    <i class="fa fa-file-pdf"></i>
                                                </a> 
                                            @else
                                                <button class="btn btn-secondary btn-sm" disabled title="Customer not available">
                                                    <i class="fa fa-ban"></i>
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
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

@push('scripts')
<script>
$(document).ready(function() {
    $('#invoice-table').DataTable({
        pageLength: 10
    });

    // Quick filter changes dates automatically
    $('#quick-filter').change(function() {
        let val = $(this).val();
        let today = new Date();
        let start, end;

        if (val === 'today') {
            start = end = today.toISOString().split('T')[0];
        } else if (val === 'week') {
            let firstDay = new Date(today.setDate(today.getDate() - today.getDay()));
            let lastDay = new Date(today.setDate(today.getDate() - today.getDay() + 6));
            start = firstDay.toISOString().split('T')[0];
            end = lastDay.toISOString().split('T')[0];
        } else if (val === 'month') {
            start = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().split('T')[0];
            end = new Date(today.getFullYear(), today.getMonth() + 1, 0).toISOString().split('T')[0];
        } else {
            start = end = '';
        }

        $('input[name="start_date"]').val(start);
        $('input[name="end_date"]').val(end);
    });
});
</script>
@endpush