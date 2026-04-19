 <footer>
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
            <a class="navbar-brand text-white d-block mb-4" href="{{ route('home') }}">
                <img src="{{ asset('assets/img/company-logo.png') }}" 
                    alt="navbar brand"  
                    style="height: 40px; width: auto; margin-right: 10px;">

                <span class="fw-bold fs-4">Godhangram</span>
            </a>
                <p class="mb-4">Cultivating innovation and sustainability. Join us in building a greener, smarter future for global agriculture.</p>
            </div>
            <div class="col-lg-2 col-md-6">
                <h5 class="mb-4">Company</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="{{ route('about') }}" target="_blank">About Us</a></li>
                    <li><a href="{{ route('service') }}" target="_blank">Services</a></li>
                    <li><a href="{{ route('product') }}" target="_blank">Products</a></li>
                    <li><a href="{{ route('feature') }}" target="_blank">Features</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6">
                <h5 class="mb-4">Resources</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="{{ route('contact') }}">Support</a></li>
                    <li><a href="https://godhangram.org/privacy-policy/" target="_blank">Privacy Policy</a></li>
                    <li><a href="https://godhangram.org/terms-conditions/" target="_blank">Terms of Service</a></li>
                    <li><a href="https://godhangram.org/refund-policy/" target="_blank">Refund Policy</a></li>
                </ul>
            </div>
        </div>
        <hr class="my-5 border-secondary opacity-25">
        <div class="text-center  small">
            <p>&copy; 2026 Godhangram . Crafted with <i class="fas fa-heart  mx-1"></i> by NetXperia</p>
        </div>
    </div>
</footer>