@extends('customer.layouts.main')

@section('main-container')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Update Password</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home"><a href="{{ route('customer.dashboard') }}"><i class="icon-home"></i></a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><a href="{{ route('customer.profile.index') }}">profile</a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><a href="{{ route('customer.password.update.form') }}">Edit</a></li>
                </ul>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Password Details</div>
                        </div>
                        <form action="{{ route('customer.password.update') }}" method="POST">
                        @csrf
                         @method('PUT')
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                       <div class="form-group">
                                            <label>Current Password</label>
                                            <input type="password" name="current_password" class="form-control">
                                            @error('current_password') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="form-group">
                                            <label>New Password</label>
                                            <input type="password" name="password" class="form-control">
                                            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>
                                    </div>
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

                                <a href="{{ route('customer.dashboard') }}" class="btn btn-danger">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
