@extends('common.layouts.app')

@section('main-container')

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-lg border-0 text-center p-5">

                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 60px;"></i>
                    </div>

                    <h2 class="fw-bold text-success mb-3">Payment Failed!</h2>
                   <p class="text-muted mb-4">
                        Unfortunately, your payment could not be processed. 
                        Please try again or contact support if the issue persists.
                    </p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('home') }}" class="btn btn-primary btn-lg rounded-pill px-4">
                            Go to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection