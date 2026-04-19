@extends('admin.super-admin.layouts.main')

@section('main-container')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Edit Feature</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home"><a href="{{ route('super.admin.dashboard') }}"><i class="icon-home"></i></a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><a href="{{ route('features.index') }}">Features</a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><span>Edit</span></li>

                </ul>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <div class="card-title">Modify Feature: <strong>{{ $feature->name }}</strong></div>
                        </div>
                        <form action="{{ route('features.update', $feature->id) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">Feature Name</label>
                                        <input type="text" name="name" id="name" 
                                               class="form-control"
                                               value="{{ old('name', $feature->name) }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="icon" class="form-label">Feature Icon (FontAwesome Class)</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fas {{ $feature->icon ?? 'fa-question' }}"></i>
                                            </span>
                                            <input type="text" name="icon" id="icon" 
                                                   class="form-control" 
                                                   value="{{ old('icon', $feature->icon) }}" placeholder="e.g. fa-leaf" required>
                                        </div>
                                        <small class="text-muted mt-1 d-block">Current icon class: <code>{{ $feature->icon }}</code></small>
                                        @error('icon')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-12">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea name="description" id="description" rows="4"
                                                  class="form-control"
                                                  placeholder="Enter feature description">{{ old('description', $feature->description) }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                            <div class="card-action">
                                <button type="submit" class="btn btn-primary">Update Feature</button>
                                <a href="{{ route('features.index') }}" class="btn btn-danger">Cancel</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
