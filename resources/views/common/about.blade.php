@extends('common.layouts.app') 

@section('main-container')
<header class="bg-success text-white py-5 parallax-bg" style="background-image: url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1920&q=80');">
    <div class="carousel-overlay" style="background: rgba(46, 125, 50, 0.7);"></div>
    <div class="container text-center py-5 position-relative z-1">
        <h1 class="display-3 fw-bold reveal">About AgriLife</h1>
        <p class="lead reveal" style="transition-delay: 0.2s;">Pioneering the future of sustainable and smart agriculture.</p>
    </div>
</header>
<section>
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <span class=" fw-bold text-uppercase">OUR PURPOSE</span>
                <h2 class="display-4 fw-bold mb-4">Mission & Vision</h2>
                <div class="mb-5">
                    <div class="d-flex mb-3">
                        <div class="icon-circle text-dark me-3">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h4 class="fw-bold mb-0">Our Mission</h4>
                    </div>
                    <p class=" fs-5">To provide farmers with high-quality organic resources, cutting-edge technology, and expert guidance to achieve sustainable agriculture and improved yields worldwide.</p>
                </div>
                <div>
                    <div class="d-flex mb-3">
                        <div class="icon-circle text-dark me-3">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h4 class="fw-bold mb-0">Our Vision</h4>
                    </div>
                    <p class=" fs-5">To become a global leader in agricultural innovation, creating a world where every farmer has the tools and knowledge to cultivate a healthier and greener planet.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="https://www.neefusa.org/sites/default/files/styles/image_for_basic_page_846x477_/public/field/image/WEB18-WeatherClimate-USAgriculture-TractorFarming-4594x2584.jpg.webp?h=1e401ee8&itok=BWsrAhaz" alt="Mission" class="img-fluid rounded-5 shadow-lg">
                </div>
            </div>
        </div>
    </div>
</section> 
@if($users->isNotEmpty())
<section>
    <div class="container">
        <div class="section-title text-center mb-5">
            <span class="fw-bold">MEET THE EXPERTS</span>
            <h2 class="display-4 fw-bold">Our Center Team</h2>
        </div>
        <div class="row g-4 text-center">
            @foreach($users as $user)
                <div class="col-lg-3 col-md-6">
                    <div class="team-card p-4">
                        <div class="card-img-wrapper mb-4">
                            <img src="{{ $user->profile_image 
                                ? asset('storage/' . $user->profile_image) 
                                : 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=300&q=80' }}" 
                                alt="{{ $user->name ?? 'Expert' }}" 
                                class="img-fluid rounded-circle shadow" 
                                style="width: 180px; height: 180px; object-fit: cover;">
                        </div>
                        <h4 class="fw-bold">{{ $user->name ?? 'N/A' }}</h4>
                        <p class="fw-bold">{{ $user->center->name ?? 'N/A' }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif     
@endsection