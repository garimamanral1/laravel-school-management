@extends('customer.layouts.main')
@section('main-container')

    <div class="container">
        <div class="page-inner">
            <h3 class="fw-bold mb-3">My Profile</h3>
            <div class="row">
                <!-- Left Column: Profile Card -->
                <div class="col-md-4">
                    <div class="card card-profile">
                        <div class="card-header" style="background-image: url('{{ asset('assets/img/blogpost.jpg') }}')">
                            <div class="profile-picture">
                                <div class="avatar avatar-xl">
                                    <img src="{{ Auth::user()->image ? asset('storage/' . Auth::user()->image) : asset('assets/img/profile.jpg') }}" alt="..." class="avatar-img rounded-circle">
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="user-profile text-center">
                                <div class="name">{{ Auth::user()->name }}</div>
                                <div class="job text-uppercase text-primary fw-bold">{{ str_replace('_', ' ', Auth::user()->role) }}</div>
                                <div class="desc">Member since {{ Auth::user()->created_at->format('M Y') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Details List -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Personal Information</div>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-sm-4"><h6 class="mb-0 fw-bold">Full Name:</h6></div>
                                <div class="col-sm-8 text-secondary">{{ Auth::user()->name }}</div>
                            </div>
                            <hr>
                            <div class="row mb-3">
                                <div class="col-sm-4"><h6 class="mb-0 fw-bold">Email Address:</h6></div>
                                <div class="col-sm-8 text-secondary">{{ Auth::user()->email }}</div>
                            </div>
                            <hr>
                            <div class="row mb-3">
                                <div class="col-sm-4"><h6 class="mb-0 fw-bold">Role:</h6></div>
                                <div class="col-sm-8 text-secondary text-capitalize">{{ str_replace('_', ' ', Auth::user()->role) }}</div>
                            </div>
                            <hr>
                            <div class="row mb-3">
                                <div class="col-sm-4"><h6 class="mb-0 fw-bold">Account Status:</h6></div>
                                <div class="col-sm-8">
                                    <span class="badge badge-success">Active</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="{{ route('customer.dashboard') }}" class="btn btn-primary btn-round">Back to Dashboard</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection