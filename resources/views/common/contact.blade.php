@extends('common.layouts.app')

@section('main-container')

   <!-- Page Header -->
    <header class="bg-success text-white py-5 parallax-bg" style="background-image: url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1920&q=80');">
        <div class="carousel-overlay" style="background: rgba(46, 125, 50, 0.7);"></div>
        <div class="container text-center py-5 position-relative z-1">
            <h1 class="display-3 fw-bold reveal">Get in Touch</h1>
            <p class="lead reveal" style="transition-delay: 0.2s;">We're here to help you grow. Reach out to our experts today.</p>
        </div>
    </header>

    <!-- Contact Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-5 ">
                <!-- Contact Form -->
                <div class="col-lg-7">
                    <div class="card border-0 shadow-lg p-4 p-md-5">
                        <h2 class="fw-bold mb-4">Send a Message</h2>

                        {{-- 1. Success Message Alert --}}
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                                <strong>Success!</strong> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        {{-- 2. Validation Errors List --}}
                        @if ($errors->any())
                            <div class="alert alert-danger mb-4">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Your Name</label>
                                    {{-- Added old('name') to persist data on error --}}
                                    <input type="text" class="form-control rounded-pill" name="name" value="{{ old('name') }}" placeholder="Full name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Email Address</label>
                                    <input type="email" class="form-control rounded-pill" name="email" value="{{ old('email') }}" placeholder="Email" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Subject</label>
                                    <input type="text" class="form-control rounded-pill" name="subject" value="{{ old('subject') }}" placeholder="How can we help?">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Message</label>
                                    <textarea class="form-control rounded-4" rows="5" name="message" placeholder="Write your message here..." required>{{ old('message') }}</textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg rounded-pill w-100 shadow">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Contact Details -->
                <div class="col-lg-5">
                    <div class="ps-lg-4">
                        <h2 class="fw-bold mb-4">Contact Information</h2>
                        <p class=" mb-5">Our team is available 24/7 to answer your agricultural queries and provide technical support.</p>
                        
                        <div class="d-flex mb-4">
                            <div class="icon-circle text-dark me-4">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Our Headquarters</h5>
                                <p class=" mb-0">123 Farm Road, Nature Valley, NV 89012</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="icon-circle text-dark me-4">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Phone Support</h5>
                                <p class=" mb-0">+1 (234) 567-890</p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="icon-circle text-dark me-4">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Email Us</h5>
                                <p class=" mb-0">support@agrilife.com</p>
                            </div>
                        </div>

                        <div class="mt-5">
                            <h5 class="fw-bold mb-3">Follow Our Growth</h5>
                            <div class="social-links">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
