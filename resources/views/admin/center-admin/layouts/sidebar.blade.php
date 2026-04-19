<!-- Sidebar -->
<div class="sidebar sidebar-style-2" data-background-color="dark">

    <div class="sidebar-logo">
        <div class="logo-header" data-background-color="dark">
            <a href="{{ route('center.admin.dashboard') }}" class="logo">
                <img src="{{ asset('assets/img/company-logo.png') }}" height="20"/>
            </a>

            <span class="fw-bold text-white">Godhangram</span>

            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar"><i class="gg-menu-right"></i></button>
                <button class="btn btn-toggle sidenav-toggler"><i class="gg-menu-left"></i></button>
            </div>
        </div>
    </div>

    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">

            <ul class="nav nav-secondary">

                {{-- DASHBOARD --}}
                <li class="nav-item {{ request()->routeIs('center.admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('center.admin.dashboard') }}">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                {{-- CUSTOMER --}}
                <li class="nav-item {{ request()->routeIs('center.admin.customer.create') ? 'active' : '' }}">
                    <a href="{{ route('center.admin.customer.create') }}">
                        <i class="fas fa-user-plus me-2"></i>
                        <p>Register Customer</p>
                    </a>
                </li>

                <li class="nav-item {{ request()->routeIs('center.admin.customers.*') ? 'active' : '' }}">
                    <a href="{{ route('center.admin.customers.index') }}">
                        <i class="fas fa-list me-2"></i>
                        <p>Customer List</p>
                    </a>
                </li>

                {{-- PRODUCT --}}
                <li class="nav-item {{ request()->routeIs('center.admin.product.*') ? 'active' : '' }}">
                    <a href="{{ route('center.admin.product.index') }}">
                        <i class="fas fa-warehouse me-2"></i>
                        <p>Product Stock</p>
                    </a>
                </li>

                {{-- BILLING --}}
                <li class="nav-item {{ request()->routeIs('center.admin.process.billing.*') ? 'active' : '' }}">
                    <a href="{{ route('center.admin.process.billing.index') }}">
                        <i class="fas fa-file-invoice-dollar"></i>
                        <p>Process Billing</p>
                    </a>
                </li>

                {{-- REPORT --}}
                <li class="nav-item {{ request()->routeIs('center.admin.report.*') ? 'active' : '' }}">
                    <a href="{{ route('center.admin.report.center') }}">
                        <i class="fas fa-chart-bar"></i>
                        <p>Center Report</p>
                    </a>
                </li>

                {{-- ================= ACCOUNT SECTION ================= --}}
                <hr class="my-3">

                <li class="nav-section">
                    <span class="sidebar-mini-icon"><i class="fa fa-user"></i></span>
                    <h4 class="text-section">Account</h4>
                </li>

                {{-- PROFILE --}}
                <li class="nav-item {{ request()->routeIs('center.admin.profile') ? 'active' : '' }}">
                    <a href="{{ route('center.admin.profile') }}">
                        <i class="fas fa-user"></i>
                        <p>My Profile</p>
                    </a>
                </li>

                {{-- CHANGE PASSWORD --}}
                <li class="nav-item {{ request()->routeIs('center.admin.password.*') ? 'active' : '' }}">
                    <a href="{{ route('center.admin.password.update') }}">
                        <i class="fas fa-key"></i>
                        <p>Change Password</p>
                    </a>
                </li>

                {{-- LOGOUT --}}
                <li class="nav-item">
                    <a href="{{ route('user.logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();">
                        <i class="fas fa-sign-out-alt text-danger"></i>
                        <p class="text-danger">Logout</p>
                    </a>

                    <form id="logout-form-sidebar" action="{{ route('user.logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>

                {{-- ================= END ACCOUNT ================= --}}

            </ul>

        </div>
    </div>
</div>
<!-- End Sidebar -->