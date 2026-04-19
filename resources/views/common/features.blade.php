@extends('common.layouts.app')

@section('main-container')

    <!-- Page Header -->
    <header class="bg-success text-white py-5 parallax-bg" style="background-image: url('https://images.unsplash.com/photo-1558449028-b53a39d100fc?auto=format&fit=crop&w=1920&q=80');">
        <div class="carousel-overlay" style="background: rgba(46, 125, 50, 0.7);"></div>
        <div class="container text-center py-5 position-relative z-1">
            <h1 class="display-3 fw-bold reveal">Smart Features</h1>
            <p class="lead reveal" style="transition-delay: 0.2s;">Harnessing technology for a smarter agricultural era.</p>
        </div>
    </header>

    <!-- Key Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4 text-center">
                @forelse($features as $index => $feature)
                    <div class="col-lg-4 col-md-6" style="transition-delay: {{ $index * 0.1 }}s;">
                        <div class="icon-box h-100 p-4 border rounded shadow-sm">
                            <i class="fas {{ $feature->icon ?? 'fa-leaf' }} fa-3x text-success mb-3"></i>
                            <h4 class="fw-bold">{{ $feature->name ?? 'Feature Name' }}</h4>
                            <p class="text-muted">{{ $feature->description ?? 'No description available.' }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="lead text-muted">No features available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    @if(isset($features) && count($features) > 0)
        <!-- Technology Showcase -->
        <section class="bg-light py-5">
            <div class="container">
                <div class="row align-items-center g-5">
                    
                    <div class="col-lg-6">
                        <span class="text-success fw-bold text-uppercase">INNOVATION</span>
                        <h2 class="display-4 fw-bold mb-4">Embracing Modern Agriculture</h2>
                        <p class="fs-5 mb-5">
                            Our platform integrates the latest agricultural technologies to provide you with a competitive edge.
                        </p>

                        @foreach($features as $index => $feature)
                            <div class="card p-4 mb-3 border-0 shadow-sm" style="transition-delay: {{ $index * 0.1 }}s;">
                                <div class="d-flex align-items-center">
                                    <div class="icon-circle bg-success text-white p-3 rounded-circle me-4">
                                        <i class="fas {{ $feature->icon ?? 'fa-robot' }}"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-1">{{ $feature->name ?? 'Feature Name' }}</h5>
                                        <p class="mb-0 text-muted">{{ $feature->description ?? 'Advanced data-driven solutions.' }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="col-lg-6">
                        <img src="https://images.unsplash.com/photo-1558449028-b53a39d100fc?auto=format&fit=crop&w=800&q=80" 
                            alt="Solar Agriculture" 
                            class="img-fluid rounded-5 shadow-lg">
                    </div>

                </div>
            </div>
        </section>
    @endif
@endsection