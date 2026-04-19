@extends('customer.layouts.main')

@section('main-container')
<div class="container">
    <div class="page-inner"><br>
        <section class="py-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <div class="card shadow-lg border-0 text-center p-5">

                            <!-- Success Icon -->
                            <div class="mb-4">
                                <i class="fas fa-check-circle text-success" style="font-size: 60px;"></i>
                            </div>

                            <!-- Heading -->
                            <h2 class="fw-bold text-success mb-3">Payment Successful!</h2>

                            <!-- Message -->
                           <p class="text-muted mb-4" style="font-size: 16px;">
                                Thank you! Your payment was successful and your membership is now active.
                                Click below to go to your dashboard.
                            </p>
                            <!-- Buttons -->
                            <div class="d-flex justify-content-center gap-3">
                                <a href="{{ route('customer.dashboard') }}" class="btn btn-primary px-4 rounded-pill">
                                    Go to Dashboard
                                </a>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

@endsection