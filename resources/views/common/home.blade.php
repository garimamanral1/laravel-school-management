@extends('common.layouts.app') 

@section('main-container')
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active" style="background-image: url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1920&q=80');">
                <div class="carousel-overlay"></div>
                <div class="carousel-caption text-start">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-7">
                                <h1 class="display-1">Smart Farming for a Better Future</h1>
                                <p class="lead mb-5">Harness the power of AI and IoT to transform your farming productivity and sustainability.</p>
                                <div class="d-flex gap-3">
                                    <a href="products.html" class="btn btn-primary btn-lg">Shop Now</a>
                                    <a href="services.html" class="btn btn-outline-light btn-lg">Our Services</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?auto=format&fit=crop&w=1920&q=80');">
                <div class="carousel-overlay"></div>
                <div class="carousel-caption">
                    <div class="container">
                        <h1 class="display-1">100% Organic Solutions</h1>
                        <p class="lead mb-5">Discover our range of eco-friendly seeds and fertilizers for healthier crops and a healthier planet.</p>
                        <a href="features.html" class="btn btn-primary btn-lg">Learn Organic Farming</a>
                    </div>
                </div>
            </div>
            <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1595113316349-9fa4ee24f884?auto=format&fit=crop&w=1920&q=80');">
                <div class="carousel-overlay"></div>
                <div class="carousel-caption text-end">
                    <div class="container">
                        <div class="row justify-content-end">
                            <div class="col-lg-7">
                                <h1 class="display-1">Expert Farmer Support</h1>
                                <p class="lead mb-5">Connect with agricultural experts and join a thriving community of modern farmers.</p>
                                <a href="register-member.html" class="btn btn-primary btn-lg">Join Community</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
<!-- About Section -->
<section>
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="{{ $about->image ?? 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?auto=format&fit=crop&w=800&q=80' }}" 
                         alt="About Us" class="img-fluid rounded-5 shadow-lg">
                    @if(!empty($about->years_experience))
                    <div class="position-absolute bottom-0 end-0 bg-success text-white p-4 rounded-4 m-4 floating shadow">
                        <h2 class="h1 fw-bold mb-0">{{ $about->years_experience }}+</h2>
                        <p class="mb-0">Years of Experience</p>
                    </div>
                    @endif
                </div>
            </div>
            <div class="col-lg-6">
                <span class="fw-bold text-uppercase letter-spacing-2">{{ $about->subtitle ?? 'About Our Company' }}</span>
                <h2 class="display-4 fw-bold mt-2 mb-4">{{ $about->title ?? 'Cultivating Innovation in Every Acre' }}</h2>
                <p class="fs-5">{{ $about->description ?? 'We are dedicated to revolutionizing agriculture through sustainable practices and modern technology.' }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="bg-light py-5">
    <div class="container">
        <div class="section-title text-center mb-5">
            <span class="fw-bold">WHAT WE OFFER</span>
            <h2 class="display-4 fw-bold">Our Professional Services</h2>
        </div>

        @if(isset($services) && $services->count() > 0)
        <div class="row g-4">
            @foreach($services as $service)
                <div class="col-lg-4 col-md-6">
                    <div class="icon-box h-100 p-4 bg-white shadow-sm border-0 rounded-4 transition-hover">
                        <div class="mb-4">
                            @if($service->icon)
                                <img src="{{ asset('storage/' . $service->icon) }}" alt="{{ $service->title }}" style="width:60px;height:60px;object-fit:contain;">
                            @else
                                <i class="fas fa-seedling fa-3x text-success"></i>
                            @endif
                        </div>
                        @if($service->category)
                            <span class="text-dark mb-3 px-3 py-3 fs-5 fw-bold" style="letter-spacing:1px; min-width:120px;">
                                {{ $service->category }}
                            </span>
                        @endif
                        <p class="text-muted">{{ Str::limit($service->description,120,'...') }}</p>
                        <div class="mt-auto">
                            <a href="{{ route('service') }}" class="btn btn-link p-0 mt-3">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @else
            <div class="text-center py-5">
                <p class="text-muted">No services available at the moment.</p>
            </div>
        @endif
    </div>
</section>

<!-- Features Section -->
@if(isset($features) && $features->count() > 0)
<section class="py-5">
    <div class="container">
        <div class="row g-4 text-center">
            @foreach($features as $index => $feature)
            <div class="col-lg-4 col-md-6" style="transition-delay: {{ $index * 0.1 }}s;">
                <div class="icon-box h-100 p-4 border rounded shadow-sm">
                    <i class="fas {{ $feature->icon ?? 'fa-leaf' }} fa-3x text-success mb-3"></i>
                    <h4 class="fw-bold">{{ $feature->name }}</h4>
                    <p class="text-muted">{{ $feature->description }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Team Section -->
@if(isset($users) && $users->count() > 0)
<section class="">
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
                        <img src="{{ $user->profile_image ? asset('storage/' . $user->profile_image) : 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=300&q=80' }}" 
                             alt="{{ $user->name }}" 
                             class="img-fluid rounded-circle shadow" 
                             style="width:180px;height:180px;object-fit:cover;">
                    </div>
                    <h4 class="fw-bold">{{ $user->name }}</h4>
                    <p class="fw-bold">{{ $user->center->name ?? 'N/A' }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Products Section -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <span class="fw-bold">BEST SELLING</span>
                <h2 class="display-4 fw-bold">Featured Products</h2>
            </div>
            <a href="{{ route('product') }}" class="btn btn-outline-primary rounded-pill mb-2 px-4">View All Products</a>
        </div>

        @if(isset($products) && $products->count() > 0)
        <div class="row g-4">
            @foreach($products as $product)
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm hover-shadow transition">
                    <div class="card-img-wrapper position-relative overflow-hidden rounded-top">
                        <img src="{{ asset('storage/' . $product->image) }}" 
                             class="card-img-top product-hover-zoom" 
                             alt="{{ $product->name }}"
                             style="height:250px;object-fit:cover;">
                    </div>
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold mb-1">{{ $product->name }}</h5>
                        <p class="text-success fw-bold h5 mb-3">₹{{ number_format($product->price, 2) }}</p>
                        <div class="d-grid">
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary rounded-pill">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
            <div class="col-12 text-center py-5">
                <p class="text-muted">No products available at the moment.</p>
            </div>
        @endif
    </div>
</section>
@endsection