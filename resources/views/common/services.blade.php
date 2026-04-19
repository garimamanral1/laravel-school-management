@extends('common.layouts.app') {{-- Path to your layout file --}}

@section('main-container')
<!-- Page Header -->
<header class="bg-success text-white py-5 parallax-bg" 
        style="background-image: url('https://images.unsplash.com/photo-1595113316349-9fa4ee24f884?auto=format&fit=crop&w=1920&q=80');">
    <div class="carousel-overlay" style="background: rgba(46, 125, 50, 0.7);"></div>
    <div class="container text-center py-5 position-relative z-1">
        <h1 class="display-3 fw-bold">Our Services</h1>
        <p class="lead" style="transition-delay: 0.2s;">Expert agricultural solutions for every farming stage.</p>
    </div>
</header>

<!-- Detailed Services Section -->
<section>
    <div class="container">
        @if($services->isNotEmpty())
            @foreach($services as $service)
                <div class="row g-5 align-items-center mb-5 {{ $loop->iteration % 2 == 0 ? 'flex-lg-row-reverse' : '' }}">

                    <!-- Text Column -->
                    <div class="col-lg-6">
                        @if($service->category)
                            <span class="fw-bold text-uppercase">{{ $service->category }}</span>
                        @endif
                        
                        @if($service->title)
                            <h2 class="display-4 fw-bold mb-4">{{ $service->title }}</h2>
                        @endif
                        
                        @if($service->description)
                            <p class="fs-5 mb-4">{{ $service->description }}</p>
                        @endif

                        @php
                            // Filter out null or empty features
                            $features = is_array($service->features) ? array_filter($service->features, fn($f) => !empty($f)) : [];
                        @endphp

                        @if(!empty($features))
                            <ul class="list-unstyled">
                                @foreach($features as $feature)
                                    <li class="mb-3 d-flex align-items-center">
                                        <i class="fas fa-check-circle me-3 fa-lg text-success"></i>
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <!-- Image Column -->
                    <div class="col-lg-6">
                        <img src="{{ $service->icon ? asset('storage/' . $service->icon) : 'https://images.unsplash.com/photo-1595113316349-9fa4ee24f884?auto=format&fit=crop&w=800&q=80' }}" 
                             alt="{{ $service->title ?? 'Service Image' }}" 
                             class="img-fluid rounded-5 shadow-lg">
                    </div>
                </div>
            @endforeach
        @else
            <div class="row">
                <div class="col-12 text-center py-5">
                    <p class="lead text-muted">No services available at the moment.</p>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection