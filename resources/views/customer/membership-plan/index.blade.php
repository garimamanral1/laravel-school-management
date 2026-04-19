@extends('customer.layouts.main')
@section('main-container')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Membership Plan Details</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home"><a href="{{ route('customer.dashboard') }}"><i class="icon-home"></i></a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><a href="#">Management</a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><a href="{{ route('customer.subscription.index') }}">Membership Plan</a></li>
                </ul>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Membership Plan</h4>
                                <a href="{{ route('customer.subscription.create') }}" class="btn btn-primary btn-round ms-auto">
                                    <i class="fa fa-plus"></i> Renew Membership Plan
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="membership-plan-table" class="display table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Plan Name</th>
                                            <th>Price</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Duration</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($subscriptions as $sub)
                                        <tr>
                                            <td>{{ $sub->plan->name }}</td>
                                            <td>₹{{ number_format($sub->paid_amount, 2) }}</td>
                                            <td>{{ \Carbon\Carbon::parse($sub->starts_at)->format('d-M-Y') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($sub->ends_at)->format('d-M-Y') }}</td>
                                            <td>{{ $sub->plan->interval }}</td>
                                            <td>
                                                @if(\Carbon\Carbon::parse($sub->ends_at)->isPast())
                                                    <span class="badge bg-danger">Expired</span>
                                                @else
                                                    <span class="badge bg-success">Active</span>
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
        $('#membership-plan-table').DataTable({
            "pageLength": 10,
        });
    });
</script>
@endpush
