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
                                <img src="{{ auth()->user()->profile_image ? asset('storage/' . auth()->user()->profile_image) : asset('assets/img/blogpost.jpg') }}" alt="..." class="avatar-img rounded-circle" />
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="user-profile text-center">
                                <div class="name">{{ Auth::user()->name }}</div>
                                <div class="mb-0 fw-bold">
                                    Membership Card Name: {{ $memberShipData->plan->name ?? 'N/A' }}
                                </div>                                
                                <div class="mb-0 fw-bold">
                                    Membership since {{ optional($memberShipData)->created_at ? optional($memberShipData)->created_at->format('M Y') : 'N/A' }}
                                </div>                           
                            </div>
                            
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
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
                                    
                                 @if($memberShipData)
                                        @if(\Carbon\Carbon::parse($memberShipData->ends_at)->isPast())
                                            <span class="badge bg-danger">Expired</span>
                                        @else
                                            <span class="badge bg-success">Active</span>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary">No Membership</span>
                                    @endif
                                </div>

                            </div>
                            <hr>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
