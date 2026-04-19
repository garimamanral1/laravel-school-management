@extends('admin.center-admin.layouts.main')

@section('main-container')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Edit Personal Information</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home">
                        <a href="{{ route('center.admin.dashboard') }}">
                            <i class="icon-home"></i>
                        </a>
                    </li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    
                    <li class="nav-item">
                        <a href="{{ route('center.admin.profile') }}">Profile</a>
                    </li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    
                    <li class="nav-item">
                       <span>Edit</span> 
                    </li>
                </ul>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Modify Profile: {{ Auth::user()->name }}</div>
                        </div>
                        <form action="{{ route('center.admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')
                            
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">Name </label>
                                            <input type="text" name="name" class="form-control" id="name" 
                                                   value="{{ old('name', Auth::user()->name) }}" required>
                                            @error('name')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">Email </label>
                                            <input type="email" name="email" class="form-control" id="email" 
                                                   value="{{ old('email', Auth::user()->email) }}" required>
                                            @error('email')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">Mobile Number </label>
                                            <input type="text" name="mobile_number"  value="{{ old('mobile_number', Auth::user()->mobile_number) }}" class="form-control" required>
                                            @error('mobile_number')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                      
                                    <div class="col-md-6">
                                        <div class="form-group">
                                             <label>Profile Image</label>
                                            <input type="file" name="profile_image" class="form-control" onchange="previewImage(this)">
                                            @error('profile_image')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                         <div class="mt-3">
                                            <img id="image-preview"
                                                src="{{ auth()->user()->profile_image ? asset('storage/' . auth()->user()->profile_image) : asset('assets/img/blogpost.jpg') }}"
                                                style="width:120px;height:120px;border-radius:50%;object-fit:cover;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-action">
                                <button type="submit" class="btn btn-primary">Update Profile</button>
                                <a href="{{ route('center.admin.dashboard') }}" class="btn btn-danger">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
