@extends('admin.super-admin.layouts.main')

@section('main-container')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Add Feature </h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home"><a href="{{ route('super.admin.dashboard') }}"><i class="icon-home"></i></a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><a href="{{ route('features.index') }}">Features</a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><span>Create</span></li>
                </ul>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <div class="card-title">Feature Details Form</div>
                        </div>
                        <form action="{{ route('features.store') }}" method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">Feature Name</label>
                                        <input type="text" name="name" id="name" 
                                               class="form-control"
                                               value="{{ old('name') }}" placeholder="e.g. Customized crop plans" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="icon" class="form-label">Feature Icon (FontAwesome Class)</label>
                                        <input type="text" name="icon" id="icon"
                                               class="form-control"
                                               value="{{ old('icon') }}" placeholder="e.g. fa-microchip" required>
                                        <small class="form-text text-muted">Enter a <a href="https://fontawesome.com" target="_blank">FontAwesome class</a> like <code>fa-leaf</code> or <code>fa-robot</code>.</small>
                                        @error('icon')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-12">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea required name="description" id="description" rows="3"
                                                  class="form-control"
                                                  placeholder="Briefly explain this point...">{{ old('description') }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="card-action">
                                <button type="submit" class="btn btn-primary">Save Feature </button>
                                <a href="{{ route('features.index') }}" class="btn btn-danger">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
