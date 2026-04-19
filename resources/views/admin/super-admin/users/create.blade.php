@extends('admin.super-admin.layouts.main')

@section('main-container')
<div class="container">
  <div class="page-inner">
    <div class="page-header">
      <h3 class="fw-bold mb-3">Add User </h3>
      <ul class="breadcrumbs mb-3">
          <li class="nav-home"><a href="{{ route('super.admin.dashboard') }}"><i class="icon-home"></i></a></li>
          <li class="separator"><i class="icon-arrow-right"></i></li>
          <li class="nav-item"><a href="{{ route('users.index') }}">Users</a></li>
          <li class="separator"><i class="icon-arrow-right"></i></li>
          <li class="nav-item"><span>Create</span></li>
      </ul>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="card">
           <div class="card-header">
            <div class="card-title">User Details Form</div>
          </div>    
          <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf 

            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name"
                      class="form-control"
                      value="{{ old('name') }}"
                      placeholder="Enter Name" required>
                    @error('name')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email"
                      class="form-control"
                      value="{{ old('email') }}"
                      placeholder="Enter Email" required>
                    @error('email')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                      <option value="">Select Status</option>
                      <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active</option>
                      <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Deactive</option>
                    </select>
                    @error('status')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                  <label>Mobile Number</label>
                  <input type="tel" class="form-control" value="{{ old('mobile_number') }}" name="mobile_number" placeholder="Phone number" required>
                  @error('mobile_number')
                      <small class="text-danger">{{ $message }}</small>
                  @enderror
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Assigned Center</label>
                    <select name="assigned_center"
                      class="form-control" required>
                      <option value="">Select Center</option>
                      @foreach($centers as $center)
                        <option value="{{ $center->id }}"
                          {{ old('assigned_center') == $center->id ? 'selected' : '' }}>
                          {{ $center->name }}
                        </option>
                      @endforeach
                    </select>
                    @error('assigned_center')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password"
                      class="form-control"
                      placeholder="Enter Password" required>
                    @error('password')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Profile Image</label>
                    <input type="file" name="image"
                      class="form-control">
                    @error('image')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>
                </div>

              </div>
            </div>

            <div class="card-action">
              <button type="submit" class="btn btn-primary">Save User</button>
              <button type="button" class="btn btn-danger" onclick="window.history.back()">Cancel</button>
            </div>

          </form>

        </div>
      </div>
    </div>
  </div>
</div>
@endsection