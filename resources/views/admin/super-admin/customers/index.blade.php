@extends('admin.super-admin.layouts.main')

@section('main-container')
<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Customers</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                    <a href="{{ route('super.admin.dashboard') }}">
                        <i class="icon-home"></i>
                    </a>
                </li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item">Management</li>
                <li class="separator"><i class="icon-arrow-right"></i></li>
                <li class="nav-item">Customers</li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    {{--EXPORT BUTTON --}}
                    <div class="card-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <h4 class="card-title">Customer List</h4>

                            <a href="{{ route('customers.export') }}" 
                               class="btn btn-success btn-sm">
                                <i class="fa fa-download"></i> Export Customers
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">

                            <table id="admin-customer-table" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Customer Id</th>
                                        <th>Name</th>
                                        <th>Father Name</th> 
                                        <th>Mobile Number</th>
                                        <th>Email</th> 
                                        <th>Dob</th>
                                        <th>Membership Plan</th> 
                                        <th>Assigned Center</th>
                                        <th>State</th> 
                                        <th>District</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($subscriptions as $subscription)
                                    <tr>
                                        <td>{{ $subscription->customer?->customer_id ?? 'N/A' }}</td>
                                        <td>{{ $subscription->customer?->user?->name ?? 'N/A' }}</td>
                                        <td>{{ $subscription->customer?->father_name ?? 'N/A' }}</td>
                                        <td>{{ $subscription->customer?->user?->mobile_number ?? 'N/A' }}</td>
                                        <td>{{ $subscription->customer?->user?->email ?? 'N/A' }}</td>
                                        <td>{{ $subscription->customer?->dob ?? 'N/A' }}</td>
                                        <td>{{ $subscription->plan?->name ?? 'N/A' }}</td>
                                        <td>{{ $subscription->customer?->user?->center?->name ?? 'N/A' }}</td>
                                        <td>{{ $subscription->customer?->state ?? 'N/A' }}</td>
                                        <td>{{ $subscription->customer?->district ?? 'N/A' }}</td>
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
    $('#admin-customer-table').DataTable({
        pageLength: 10,
        ordering: false,
    });
});
</script>
@endpush