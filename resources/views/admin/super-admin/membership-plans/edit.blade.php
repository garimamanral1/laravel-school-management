@extends('admin.super-admin.layouts.main')
@section('main-container')
  <div class="container">
    <div class="page-inner">
      <div class="page-header">
        <h3 class="fw-bold mb-3">Edit Membership Plan</h3>
        <ul class="breadcrumbs mb-3">
          <li class="nav-home"><a href="{{ route('super.admin.dashboard') }}"><i class="icon-home"></i></a></li>
          <li class="separator"><i class="icon-arrow-right"></i></li>
          <li class="nav-item"><a href="{{ route('membership-plans.index') }}">Membership Plans</a></li>
          <li class="separator"><i class="icon-arrow-right"></i></li>
          <li class="nav-item"><span>Edit</span></li>
        </ul>
      </div>
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              <div class="card-title">Modify Membership Plan : {{ $membershipPlan->name }}</div>
            </div>    
            <form action="{{ route('membership-plans.update', $membershipPlan->id) }}" method="POST">
              @csrf 
              @method('PUT') 
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6 col-lg-6">  
                    <div class="form-group">
                      <label for="plan_name">Plan Name</label>
                      <input type="text" name="name" class="form-control" value="{{ old('name', $membershipPlan->name) }}" required>
                      @error('name')
                          <small class="text-danger">{{ $message }}</small>
                      @enderror
                    </div>
                    
                    <div class="form-group">
                      <label for="price">Price (₹)</label>
                      <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $membershipPlan->price) }}" required>
                      @error('price')
                          <small class="text-danger">{{ $message }}</small>
                      @enderror
                    </div>

                    <div class="form-group">
                      <label for="animal_type_id">Animal Type</label>
                      <select name="animal_type_id" class="form-control" required>
                          @foreach($animalTypes as $type)
                              <option value="{{ $type->id }}" {{ (old('animal_type_id', $membershipPlan->animal_type_id) == $type->id) ? 'selected' : '' }}>
                                  {{ $type->name }}
                              </option>
                          @endforeach
                      </select>
                      @error('animal_type_id')
                          <small class="text-danger">{{ $message }}</small>
                      @enderror
                    </div>
                  </div>

                  <div class="col-md-6 col-lg-6">
                    <div class="form-group">
                      <label for="interval">Interval</label>
                      <select name="interval" class="form-control">
                          <option value="year" {{ old('interval', $membershipPlan->interval) == 'year' ? 'selected' : '' }}>Yearly</option>
                      </select>
                      @error('interval')
                        <small class="text-danger">{{ $message }}</small>
                      @enderror
                    </div>

                    <div class="form-group">
                      <label for="is_active">Status</label>
                      <select name="is_active" class="form-control">
                          <option value="1" {{ old('is_active', $membershipPlan->is_active) == '1' ? 'selected' : '' }}>Active</option>
                          <option value="0" {{ old('is_active', $membershipPlan->is_active) == '0' ? 'selected' : '' }}>Deactive</option>
                      </select>
                      @error('is_active')
                          <small class="text-danger">{{ $message }}</small>
                      @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $membershipPlan->description) }}</textarea>
                        @error('description')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-action">
                  <button type="submit" class="btn btn-primary">Update Plan</button>
                  <a href="{{ route('membership-plans.index') }}" class="btn btn-danger">Cancel</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
