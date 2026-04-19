<nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('assets/img/company-logo.png') }}" 
                    alt="navbar brand"  
                    style="height: 40px; width: auto; margin-right: 10px;">

                <span class="fw-bold fs-4">Godhangram</span>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('product') }}">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('service') }}">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('feature') }}">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
                </ul>
                <div class="ms-lg-4">
                    <a href="{{ route('user.login') }}" class="btn btn-outline-primary btn-sm rounded-pill me-2">Sign In</a>
                    <a href="{{ route('customer.register') }}" class="btn btn-primary btn-sm rounded-pill shadow-sm">Join as Customer</a>
                </div>
            </div>
        </div>
    </nav>