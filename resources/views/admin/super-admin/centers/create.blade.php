@extends('admin.super-admin.layouts.main')

@section('main-container')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Add New Center</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home"><a href="{{ route('super.admin.dashboard') }}"><i class="icon-home"></i></a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><a href="{{ route('centers.index') }}">Centers</a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><span>Create</span></li>

                </ul>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Center Details Form</div>
                        </div>
                        <form action="{{ route('centers.store') }}" method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="row">
                                    <!-- Center Name -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">Center Name</label>
                                            <input type="text" name="name" class="form-control" id="name" 
                                                   value="{{ old('name') }}" placeholder="Enter center name" required>
                                            @error('name')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- City -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="city">City</label>
                                            <input type="text" name="city" class="form-control" id="city" 
                                                   value="{{ old('city') }}" placeholder="Enter city" required>
                                            @error('city')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Discount -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="discount">Discount (%)</label>
                                            <div class="input-group">
                                                <input type="number" name="discount" class="form-control" id="discount" 
                                                       value="{{ old('discount') }}" step="0.01" min="0" max="999.99" 
                                                       placeholder="0.00">
                                                <span class="input-group-text">%</span>
                                            </div>
                                            <small class="form-text text-muted">Value between 0.00 and 999.99</small>
                                            @error('discount')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="discount">Commission</label>
                                            <div class="input-group">
                                                <input type="number" name="commission" class="form-control" id="commission" 
                                                       value="{{ old('commission') }}" step="0.01" min="0" max="999.99" 
                                                       placeholder="0.00">
                                                <span class="input-group-text">%</span>
                                            </div>
                                            <small class="form-text text-muted">Value between 0.00 and 999.99</small>
                                            @error('commission')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-action">
                                <button type="submit" class="btn btn-primary">Save Center</button>
                                <a href="{{ route('centers.index') }}" class="btn btn-danger">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
