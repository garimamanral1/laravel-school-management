
@extends('admin.super-admin.layouts.main')
@section('main-container')
<div class="container">
    <div class="page-inner">
        <h3 class="fw-bold mb-3">Super Admin Dashboard</h3>
        <div class="row">
            <div class="col-md-3">
                <div class="card card-primary">
                    <div class="card-body">
                        <p>Total Centers</p>
                        <h3>{{ $totalCenters }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-success">
                    <div class="card-body">
                        <p>Total Customers</p>
                        <h3>{{ $totalCustomers }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-info">
                    <div class="card-body">
                        <p>Total Sales</p>
                        <h3>₹{{ number_format($totalSales, 2) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-warning">
                    <div class="card-body">
                        <p>Total Discount</p>
                        <h3>₹{{ number_format($totalDiscount, 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <br>
        {{-- MEMBERSHIP STATUS --}}
        {{-- <div class="row">
            <div class="col-md-6">
                <div class="card card-success">
                    <div class="card-body">
                        <p>Active Members</p>
                        <h3>{{ $activeMembers }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-danger">
                    <div class="card-body">
                        <p>Expired Members</p>
                        <h3>{{ $expiredMembers }}</h3>
                    </div>
                </div>
            </div>
        </div> --}}
        <br>
        {{-- CENTER WISE REVENUE --}}
        <h3 class="fw-bold mb-3">Center Wise Revenue</h3>
        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-bordered" id="center-revenue-table">
                    <thead>
                        <tr>
                            <th>Center</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($centerRevenue as $center => $revenue)
                        <tr>
                            <td>{{ $center }}</td>
                            <td>₹{{ number_format($revenue, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div><br>

        {{-- Active/Expired Membership --}}
        <h3 class="fw-bold mb-3">Active/Expired Membership</h3>

        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-bordered" id="membership-status-table">
                <thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Center</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($memberships as $member)
                    <tr>
                        <td>{{ $member->customer->user->name ?? '-' }}</td>
                        <td>{{ $member->customer->user->center->name ?? '-' }}</td>
                        <td>{{ $member->ends_at }}</td>
                        <td>
                            @if($member->status == 'Active')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Expired</span>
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

@endsection
@push('scripts')
<script>
$(document).ready(function() {
    $('#center-revenue-table').DataTable({
        "pageLength": 10,
    });
    $('#membership-status-table').DataTable({
        "pageLength": 10,
    });
});
</script>
@endpush
