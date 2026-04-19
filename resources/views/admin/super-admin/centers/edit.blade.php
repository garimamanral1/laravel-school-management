@extends('admin.super-admin.layouts.main')

@section('main-container')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Edit Center</h3>
                <ul class="breadcrumbs mb-3">
                     <ul class="breadcrumbs mb-3">
                    <li class="nav-home"><a href="{{ route('super.admin.dashboard') }}"><i class="icon-home"></i></a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><a href="{{ route('centers.index') }}">Centers</a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><span>Edit</span></li>
                </ul>
                </ul>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Modify Center : {{ $center->name }}</div>
                        </div>
                        <form action="{{ route('centers.update', $center->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            
                            <div class="card-body">
                                <div class="row">
                                    <!-- Center Name -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">Center Name</label>
                                            <input type="text" name="name" class="form-control" id="name" 
                                                   value="{{ old('name', $center->name) }}" required>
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
                                                   value="{{ old('city', $center->city) }}" required>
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
                                                       value="{{ old('discount', $center->discount) }}" 
                                                       step="0.01" min="0" max="999.99">
                                                <span class="input-group-text">%</span>
                                            </div>
                                            @error('discount')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- Commission -->

                                     <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="commission">Commission (%)</label>
                                            <div class="input-group">
                                                <input type="number" name="commission" class="form-control" id="commission" 
                                                       value="{{ old('commission', $center->commission) }}" 
                                                       step="0.01" min="0" max="999.99">
                                                <span class="input-group-text">%</span>
                                            </div>
                                            @error('commission')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-action">
                                <button type="submit" class="btn btn-primary">Update Center</button>
                                <a href="{{ route('centers.index') }}" class="btn btn-danger">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
