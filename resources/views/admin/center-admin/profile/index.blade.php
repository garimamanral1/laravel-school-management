@extends('admin.center-admin.layouts.main')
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
                                    <img src="{{ Auth::user()->profile_image ? asset('storage/' . Auth::user()->profile_image) : asset('assets/img/profile.jpg') }}" alt="..." class="avatar-img rounded-circle">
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

                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="card-title">Personal Information</div>
                            <a href="{{ route('center.admin.profile.edit',Auth::user()->id) }}" class="btn btn-primary btn-round">
                                <i class="fa fa-plus"></i> Update Personal Information
                            </a>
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
                                <div class="col-sm-4"><h6 class="mb-0 fw-bold">Assigned Center:</h6></div>
                                <div class="col-sm-8 text-secondary">{{ Auth::user()->center?->name ?? 'N/A' }}</div>
                            </div><hr>
                            <div class="row mb-3">
                                <div class="col-sm-4"><h6 class="mb-0 fw-bold">Account Status:</h6></div>
                                <div class="col-sm-8">
                                    <span class="badge badge-success">Active</span>
                                </div>
                            </div>
                            <hr>
                             <div class="card-footer">
                            <a href="{{ route('center.admin.dashboard') }}" class="btn btn-primary btn-round">Back to Dashboard</a>
                        </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection