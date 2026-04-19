<div class="sidebar sidebar-style-2" data-background-color="dark">
    <div class="sidebar-logo">
        <div class="logo-header" data-background-color="dark">
            <a href="{{ route('super.admin.dashboard') }}" class="logo">
                <img src="{{ asset('assets/img/company-logo.png') }}" alt="navbar brand" class="navbar-brand" height="20"/>
            </a>
            <span class="fw-bold text-white" style="text-shadow: 0 0 5px rgba(0,0,0,0.5);">
                Godhangram
            </span>          
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="fas fa-angle-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="fas fa-ellipsis-v"></i>
            </button>
        </div>
    </div>

    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a href="{{ route('super.admin.dashboard') }}" class="collapsed" aria-expanded="false">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                {{-- Center Management --}}
                <li class="nav-item">
                    <a href="{{ route('center.index') }}" class="collapsed" aria-expanded="false">
                        <i class="fas fa-building"></i>
                        <p>Centers</p>
                    </a>
                </li>

                {{-- Center Sales & Performance --}}
                <li class="nav-item">
                    <a href="{{ route('center.sale.list') }}" class="collapsed" aria-expanded="false">
                        <i class="fas fa-chart-line"></i>
                        <p>Center Sales & Performance</p>
                    </a>
                </li>

                {{-- Product Category --}}
                <li class="nav-item">
                    <a href="{{ route('categories.index') }}" class="collapsed" aria-expanded="false">
                        <i class="fas fa-tags"></i>
                        <p>Product Categories</p>
                    </a>
                </li>

                {{-- Product List --}}
                <li class="nav-item">
                    <a href="{{ route('products.index') }}" class="collapsed" aria-expanded="false">
                        <i class="fas fa-boxes"></i>
                        <p>Products</p>
                    </a>
                </li>

                {{-- Product Stock --}}
                <li class="nav-item">
                    <a href="{{ route('product-stocks.index') }}" class="collapsed" aria-expanded="false">
                        <i class="fas fa-warehouse"></i>
                        <p>Product Stock</p>
                    </a>
                </li>

                {{-- Animal Type --}}
                <li class="nav-item">
                    <a href="{{ route('animal-type.index') }}" class="collapsed" aria-expanded="false">
                        <i class="fas fa-tags"></i>
                        <p>Animal Types</p>
                    </a>
                </li>

                {{-- Membership Plans --}}
                <li class="nav-item">
                    <a href="{{ route('membership-plans.index') }}" class="collapsed" aria-expanded="false">
                        <i class="fas fa-id-card"></i>
                        <p>Membership Plans</p>
                    </a>
                </li>

                {{-- Customers --}}
                <li class="nav-item">
                    <a href="{{ route('customer.index') }}" class="collapsed" aria-expanded="false">
                        <i class="fas fa-users"></i>
                        <p>Customers</p>
                    </a>
                </li>

                {{-- Contact --}}
                <li class="nav-item">
                    <a href="{{ route('contact.index') }}" class="collapsed" aria-expanded="false">
                        <i class="fas fa-envelope"></i>
                        <p>Contacts</p>
                    </a>
                </li>

                {{-- Users --}}
                <li class="nav-item">
                    <a href="{{ route('users.index') }}" class="collapsed" aria-expanded="false">
                        <i class="fas fa-user-cog"></i>
                        <p>Users</p>
                    </a>
                </li>

                {{-- Services --}}
                <li class="nav-item">
                    <a href="{{ route('services.index') }}" class="collapsed" aria-expanded="false">
                        <i class="fas fa-concierge-bell"></i>
                        <p>Services</p>
                    </a>
                </li>

                {{-- Features --}}
                <li class="nav-item">
                    <a href="{{ route('features.index') }}" class="collapsed" aria-expanded="false">
                        <i class="fas fa-star"></i>
                        <p>Features</p>
                    </a>
                </li>

                {{-- Support --}}
                <li class="nav-item">
                    <a href="{{ route('features.index') }}" class="collapsed" aria-expanded="false">
                        <i class="fas fa-life-ring"></i>
                        <p>Support</p>
                    </a>
                </li>

            </ul>
        </div>
    </div>
</div>