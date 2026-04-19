@extends('admin.center-admin.layouts.main')

@section('main-container')
<div class="container">
    <div class="page-inner"><br>

        <h3 class="fw-bold mb-3">Dashboard</h3><br>

        {{-- CARDS --}}
        <div class="row">

            {{-- TODAY SALES --}}
            <div class="col-sm-4 col-md-3">
                <div class="card card-stats card-primary card-round">
                    <div class="card-body">
                        <p>Today Sale</p>
                        <h4>
                            ₹{{ number_format($todaySales['total_sales'] ?? 0, 2) }}
                            <br>
                            Qty: {{ $todaySales['total_qty'] ?? 0 }}
                        </h4>
                    </div>
                </div>
            </div>

            {{-- MONTHLY SALES --}}
            <div class="col-sm-4 col-md-3">
                <div class="card card-stats card-info card-round">
                    <div class="card-body">
                        <p>Monthly Sales</p>
                        <h4>
                            ₹{{ number_format($monthlySales['total_sales'] ?? 0, 2) }}
                            <br>
                            Qty: {{ $monthlySales['total_qty'] ?? 0 }}
                        </h4>
                    </div>
                </div>
            </div>

            {{-- CUSTOMERS --}}
            <div class="col-sm-4 col-md-3">
                <div class="card card-stats card-success card-round">
                    <div class="card-body">
                        <p>Customers</p>
                        <h4>{{ $totalCustomers }}</h4>
                    </div>
                </div>
            </div>

        </div>

        <br><br>

        {{-- CHART --}}
        <h3>Monthly Sales Chart</h3>

        <div class="card">
            <div class="card-body">
                <div style="height:300px;">
                    <canvas id="saleBarChart"></canvas>
                </div>
            </div>
        </div>

        <br><br>

        <h3 class="fw-bold mb-3 mt-4">Expired Memberships</h3>
        <div class="card">
            <div class="card-body table-responsive">

                <table class="table table-bordered" id="customer-renewal-table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Mobile</th>
                            <th>Plan</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Center</th>
                            <th>Status</th>
                        </tr>
                    </thead>

            <tbody>
                @foreach($expiredList as $item)
                <tr class="table-danger">

                    <td>{{ $item->customer->user->name ?? '' }}</td>
                    <td>{{ $item->customer->user->mobile_number ?? '' }}</td>
                    <td>{{ $item->plan->name ?? '' }}</td>
                    <td>{{ $item->starts_at }}</td>
                    <td>{{ $item->ends_at }}</td>
                    <td>{{ $item->customer->user->center->name ?? '' }}</td>

                    <td>
                        <span class="badge bg-danger">Expired</span>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const ctx = document.getElementById("saleBarChart").getContext("2d");

    new Chart(ctx, {
        type: "bar",
        data: {
            labels: @json($chartDataMonthly['label'] ?? []),
            datasets: [{
                label: "Monthly Sales",
                backgroundColor: "#177dff",
                data: @json($chartDataMonthly['data'] ?? [])
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

});
$(document).ready(function() {
    $('#customer-renewal-table').DataTable({
        pageLength: 10
    });
});
</script>
@endpush