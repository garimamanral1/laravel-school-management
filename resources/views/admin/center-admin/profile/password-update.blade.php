@extends('admin.center-admin.layouts.main')

@section('main-container')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Update Password</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home"><a href="{{ route('center.admin.dashboard') }}"><i class="icon-home"></i></a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><a href="{{ route('center.admin.profile') }}">profile</a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><span>Edit</span></li>
                </ul>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Password Details Form</div>
                        </div>
                        <form action="{{ route('center.admin.password.update') }}" method="POST">
                        @csrf
                         @method('PUT')
                            <div class="card-body">
                                <div class="row">
                                    <!-- Center Name -->
                                    <div class="col-md-6">
                                       <div class="form-group">
                                            <label>Current Password</label>
                                            <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror">
                                            @error('current_password') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>
                                    </div>

                                    <!-- City -->
                                    <div class="col-md-6">
                                       <div class="form-group">
                                            <label>New Password</label>
                                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                                            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>
                                    </div>

                                    <!-- Discount -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Confirm New Password</label>
                                            <input type="password" name="password_confirmation" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-action">
                                <button type="submit" class="btn btn-primary">Update Password</button>

                                <a href="{{ route('center.admin.dashboard') }}" class="btn btn-danger">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
