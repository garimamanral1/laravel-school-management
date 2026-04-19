<div class="sidebar sidebar-style-2" data-background-color="dark">
  <div class="sidebar-logo">
    
    <!-- Logo Header -->
    <div class="logo-header" data-background-color="dark">
      <a href="{{ route('customer.dashboard') }}" class="logo">
        <img src="{{ asset('assets/img/company-logo.png') }}" 
             alt="navbar brand" class="navbar-brand" height="20"/>
      </a>

      <span class="fw-bold text-white ms-2">Godhangram</span>

      <div class="nav-toggle">
        <button class="btn btn-toggle toggle-sidebar">
          <i class="gg-menu-right"></i>
        </button>
        <button class="btn btn-toggle sidenav-toggler">
          <i class="gg-menu-left"></i>
        </button>
      </div>
    </div>
  </div>

  <div class="sidebar-wrapper scrollbar scrollbar-inner">
    <div class="sidebar-content">

      <!-- USER INFO -->
      <div class="text-center p-3">
        <div class="avatar-sm mb-2">
          <img src="{{ auth()->user()->profile_image 
              ? asset('storage/' . auth()->user()->profile_image) 
              : asset('assets/img/blogpost.jpg') }}" 
              class="avatar-img rounded-circle" />
        </div>

        <div class="info">
          <span class="fw-bold text-white d-block">
            {{ auth()->user()->name }}
          </span>
          <small class="text-muted">
            {{ auth()->user()->email }}
          </small>
        </div>
      </div>

      <ul class="nav nav-secondary">

        <!-- DASHBOARD -->
        <li class="nav-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
          <a href="{{ route('customer.dashboard') }}">
            <i class="fas fa-home"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <!-- PURCHASE -->
        <li class="nav-item {{ request()->routeIs('customer.purchase.*') ? 'active' : '' }}">
          <a href="{{ route('customer.purchase.history') }}">
            <i class="fas fa-chart-line"></i>
            <p>Purchase List & Report</p>
          </a>
        </li>

        <!-- PROFILE -->
        <li class="nav-item {{ request()->routeIs('customer.profile.*') ? 'active' : '' }}">
          <a href="{{ route('customer.profile.index') }}">
            <i class="fas fa-user-cog"></i>
            <p>Update Profile</p>
          </a>
        </li>

        <!-- MEMBERSHIP RENEWAL -->
        @php
            $subscription = auth()->user()->customer
                ->membershipPlanSubscription()
                ->latest('ends_at')
                ->first();
        @endphp

        @if($subscription && $subscription->ends_at < now())
        <li class="nav-item">
          <a href="{{ route('customer.subscription.index') }}">
            <i class="fas fa-sync-alt text-danger"></i>
            <p>
              Membership Renewal <br>
              <span class="text-danger small">
                Expired on {{ $subscription->ends_at->format('d M Y') }}
              </span>
            </p>
          </a>
        </li>
        @endif


        <!-- SETTINGS SECTION -->
        <li class="nav-section">
          <span class="sidebar-mini-icon">
            <i class="fa fa-ellipsis-h"></i>
          </span>
          <h4 class="text-section">My Account</h4>
        </li>

        <!-- MY PROFILE -->
        <li class="nav-item">
          <a href="{{ route('customer.profile.index') }}">
            <i class="fas fa-user"></i>
            <p>My Profile</p>
          </a>
        </li>

        <!-- CHANGE PASSWORD -->
        <li class="nav-item">
          <a href="{{ route('customer.password.update') }}">
            <i class="fas fa-key"></i>
            <p>Update Password</p>
          </a>
        </li>

        <!-- LOGOUT -->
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

      </ul>
    </div>
  </div>
</div>