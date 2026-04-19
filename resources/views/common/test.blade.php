@extends('common.layouts.app') {{-- Path to your layout file --}}

@section('main-container')
    <div class="content-wrapper">

        <!-- Hero Slider -->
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
        <section class="reveal">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1500937386664-56d1dfef3854?auto=format&fit=crop&w=800&q=80" alt="Agriculture" class="img-fluid rounded-5 shadow-lg">
                            <div class="position-absolute bottom-0 end-0 bg-success text-white p-4 rounded-4 m-4 floating shadow">
                                <h2 class="h1 fw-bold mb-0">15+</h2>
                                <p class="mb-0">Years of Experience</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <span class=" fw-bold text-uppercase letter-spacing-2">About Our Company</span>
                        <h2 class="display-4 fw-bold mt-2 mb-4">Cultivating Innovation in Every Acre</h2>
                        <p class=" fs-5">We are dedicated to revolutionizing the agricultural landscape through sustainable practices and cutting-edge technology. Our mission is to empower farmers worldwide.</p>
                        <div class="row g-4 mt-2">
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle  fa-2x me-3"></i>
                                    <span class="fw-bold">Smart Irrigation</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle  fa-2x me-3"></i>
                                    <span class="fw-bold">Organic Growth</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle  fa-2x me-3"></i>
                                    <span class="fw-bold">24/7 Support</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle  fa-2x me-3"></i>
                                    <span class="fw-bold">Market Analysis</span>
                                </div>
                            </div>
                        </div>
                        <a href="about.html" class="btn btn-primary mt-5">Discover Our Story</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section class="bg-light reveal">
            <div class="container">
                <div class="section-title text-center mb-5">
                    <span class=" fw-bold">WHAT WE OFFER</span>
                    <h2 class="display-4 fw-bold">Our Professional Services</h2>
                </div>
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="icon-box h-100">
                            <i class="fas fa-microscope"></i>
                            <h3>Soil Testing</h3>
                            <p class="">Advanced scientific analysis of soil composition to optimize nutrient delivery and crop health.</p>
                            <a href="services.html" class="btn btn-link  p-0 mt-3">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="icon-box h-100">
                            <i class="fas fa-cloud-sun-rain"></i>
                            <h3>Weather Insights</h3>
                            <p class="">Hyper-local weather forecasting and climate alerts tailored specifically for your farm's location.</p>
                            <a href="services.html" class="btn btn-link  p-0 mt-3">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="icon-box h-100">
                            <i class="fas fa-seedling"></i>
                            <h3>Crop Guidance</h3>
                            <p class="">Expert agronomic advice on seed selection, planting schedules, and integrated pest management.</p>
                            <a href="services.html" class="btn btn-link  p-0 mt-3">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Products -->
        <section class="reveal">
            <div class="container">
                <div class="d-flex justify-content-between align-items-end mb-5">
                    <div>
                        <span class=" fw-bold">BEST SELLING</span>
                        <h2 class="display-4 fw-bold">Featured Products</h2>
                    </div>
                    <a href="products.html" class="btn btn-outline-primary rounded-pill mb-2">View All Products</a>
                </div>
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="card h-100">
                            <div class="card-img-wrapper">
                                <img src="https://images.unsplash.com/photo-1585314062340-f1a5a7c9328d?auto=format&fit=crop&w=400&q=80" class="card-img-top" alt="Product">
                                <span class="badge bg-success position-absolute top-0 start-0 m-3 rounded-pill">New</span>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold">Organic Wheat Seeds</h5>
                                <div class="text-warning mb-2 small">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <p class="text-success fw-bold h5 mb-3">$25.00</p>
                                <a href="product-detail.html" class="btn btn-primary w-100 add-to-cart">View Details</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card h-100">
                            <div class="card-img-wrapper">
                                <img src="https://images.unsplash.com/photo-1585314062340-f1a5a7c9328d?auto=format&fit=crop&w=400&q=80" class="card-img-top" alt="Product">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold">Bio-Fertilizer Mix</h5>
                                <div class="text-warning mb-2 small">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
                                </div>
                                <p class="text-success fw-bold h5 mb-3">$15.00</p>
                                <button class="btn btn-primary w-100 add-to-cart">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card h-100">
                            <div class="card-img-wrapper">
                                <img src="https://images.unsplash.com/photo-1585314062340-f1a5a7c9328d?auto=format&fit=crop&w=400&q=80" class="card-img-top" alt="Product">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold">Premium Hand Trowel</h5>
                                <div class="text-warning mb-2 small">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <p class="text-success fw-bold h5 mb-3">$12.00</p>
                                <button class="btn btn-primary w-100 add-to-cart">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card h-100">
                            <div class="card-img-wrapper">
                                <img src="https://images.unsplash.com/photo-1585314062340-f1a5a7c9328d?auto=format&fit=crop&w=400&q=80" class="card-img-top" alt="Product">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold">Garden Pruner</h5>
                                <div class="text-warning mb-2 small">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                </div>
                                <p class="text-success fw-bold h5 mb-3">$18.00</p>
                                <button class="btn btn-primary w-100 add-to-cart">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials -->
    </div>
@endsection