@extends('admin.super-admin.layouts.main')

@section('main-container')
<div class="container">
    <div class="page-inner"><br>

        <h3 class="fw-bold mb-3">Center Performance View ({{ $center->name }})</h3><br>

        {{-- CARDS --}}
        <div class="row">

            {{-- TOTAL SALES --}}
            <div class="col-sm-4 col-md-3">
                <div class="card card-stats card-primary card-round">
                    <div class="card-body">
                        <p>Total Sales</p>
                        <h4>₹{{ number_format($totalSales ?? 0, 2) }}</h4>
                    </div>
                </div>
            </div>

            {{-- TOTAL PRODUCTS --}}
            <div class="col-sm-4 col-md-3">
                <div class="card card-stats card-info card-round">
                    <div class="card-body">
                        <p>Total Products Sold</p>
                        <h4>{{ $totalProducts ?? 0 }}</h4>
                    </div>
                </div>
            </div>

            {{-- TOTAL CUSTOMERS --}}
            <div class="col-sm-4 col-md-3">
                <div class="card card-stats card-success card-round">
                    <div class="card-body">
                        <p>Total Customers</p>
                        <h4>{{ $totalCustomers ?? 0 }}</h4>
                    </div>
                </div>
            </div>

            {{-- TOTAL DISCOUNT --}}
            <div class="col-sm-4 col-md-3">
                <div class="card card-stats card-warning card-round">
                    <div class="card-body">
                        <p>Total Discount</p>
                        <h4>₹{{ number_format($totalDiscount ?? 0, 2) }}</h4>
                    </div>
                </div>
            </div>

            {{-- TOTAL COMMISSION --}}
            <div class="col-sm-4 col-md-3 mt-3">
                <div class="card card-stats card-danger card-round">
                    <div class="card-body">
                        <p>Total Commission</p>
                        <h4>₹{{ number_format($totalCommission ?? 0, 2) }}</h4>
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
                    <canvas id="centerSaleBarChart"></canvas>
                </div>
            </div>
        </div>

        <br><br>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    console.log(@json($months));
document.addEventListener("DOMContentLoaded", function () {

    const ctx = document.getElementById("centerSaleBarChart").getContext("2d");

    new Chart(ctx, {
        type: "bar",
        data: {
            labels:  @json($months),
            datasets: [{
                label: "Monthly Sales (₹)",
                backgroundColor: "#177dff",
                data: @json($salesData ?? [])
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

});
</script>


@endpush