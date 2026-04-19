@extends('admin.center-admin.layouts.main')

@section('main-container')
<div class="container">
    <div class="page-inner">

        <div class="page-header">
            <h3 class="fw-bold mb-3">Customers</h3>
        </div>

        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4 class="card-title">Customers List</h4>

                <a href="{{ route('center.admin.customer.create') }}" 
                   class="btn btn-primary btn-round ms-auto">
                    <i class="fa fa-plus"></i> Add Customer
                </a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table id="customer-table" class="display table table-striped table-hover">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Mobile</th>
                                <th>Email</th>
                                <th>Plans</th>
                                <th>Payments</th>
                                <th>Subscriptions</th>
                                <th>Center</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                        @foreach($customers as $customer)
                        <tr>

                            <td>{{ $customer->customer_id }}</td>

                            <td>{{ $customer->user?->name ?? 'N/A' }}</td>

                            <td>{{ $customer->user?->mobile_number ?? 'N/A' }}</td>

                            <td>{{ $customer->user?->email ?? 'N/A' }}</td>

                            {{-- PLAN --}}
                            <td>
                                @php
                                    $subs = is_iterable($customer->membershipPlanSubscription)
                                        ? $customer->membershipPlanSubscription
                                        : collect();
                                @endphp

                                @if($subs->isNotEmpty())
                                    @foreach($subs as $sub)
                                        <div>{{ $sub->plan?->name ?? 'N/A' }}</div>
                                    @endforeach
                                @else
                                    <span class="text-muted">No Plan</span>
                                @endif
                            </td>

                            {{-- PAYMENT --}}
                            <td>
                                @if($subs->isNotEmpty())
                                    @foreach($subs as $sub)
                                        @php $status = $sub->payment?->status; @endphp

                                        @if($status == 'success')
                                            <div><span class="badge bg-success">Success</span></div>
                                        @elseif($status == 'failed')
                                            <div><span class="badge bg-danger">Failed</span></div>
                                        @elseif($status == 'pending')
                                            <div><span class="badge bg-warning">Pending</span></div>
                                        @else
                                            <div><span class="badge bg-secondary">No Payment</span></div>
                                        @endif
                                    @endforeach
                                @else
                                    <span class="text-muted">No Payment</span>
                                @endif
                            </td>

                            {{-- SUBSCRIPTION --}}
                            <td>
                                @if($subs->isNotEmpty())
                                    @foreach($subs as $sub)
                                        @if($sub->status == 'active')
                                            <div><span class="badge bg-success">Active</span></div>
                                        @elseif($sub->status == 'expired')
                                            <div><span class="badge bg-danger">Expired</span></div>
                                        @elseif($sub->status == 'cancelled')
                                            <div><span class="badge bg-warning">Cancelled</span></div>
                                        @endif
                                    @endforeach
                                @else
                                    <span class="text-muted">Not Subscribed</span>
                                @endif
                            </td>

                            {{-- CENTER --}}
                            <td>
                                {{ $customer->user?->center?->name ?? 'N/A' }}
                            </td>

                            {{-- ACTION --}}
                            <td>
                                <div class="form-button-action">

                                    <a href="{{ route('center.admin.customers.edit', $customer->id) }}"
                                       class="btn btn-link btn-primary">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <form action="{{ route('center.admin.customers.destroy', $customer->id) }}" 
                                          method="POST" 
                                          id="delete-form-{{ $customer->id }}"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="button"
                                                class="btn btn-link btn-danger delete-btn"
                                                data-id="{{ $customer->id }}">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </form>

                                </div>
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
@endsection


@push('scripts')
<script>
$(document).ready(function() {
    $('#customer-table').DataTable({
        pageLength: 10
    });
});

// SweetAlert Delete
$(document).on('click', '.delete-btn', function(e) {
    e.preventDefault();

    let id = $(this).data('id');
    let form = $('#delete-form-' + id);

    swal({
        title: 'Are you sure?',
        text: "You want to delete this customer. This action cannot be undone.",
        icon: 'warning',
        buttons: {
            cancel: { visible: true, text: 'Cancel', className: 'btn btn-secondary' },
            confirm: { text: 'Yes, Delete', className: 'btn btn-danger' }
        }
    }).then((willDelete) => {
        if (willDelete) {
            form.submit();
        }
    });
});
</script>
@endpush