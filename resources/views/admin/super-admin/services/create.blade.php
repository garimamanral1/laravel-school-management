@extends('admin.super-admin.layouts.main')

@section('main-container')
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Add Service</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home"><a href="{{ route('super.admin.dashboard') }}"><i class="icon-home"></i></a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><a href="{{ route('services.index') }}">Services</a></li>
                    <li class="separator"><i class="icon-arrow-right"></i></li>
                    <li class="nav-item"><span>Create</span></li>
                </ul>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Service Details Form</div>
                        </div>

                        <form action="{{ route('services.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="category">Category</label>
                                            <input type="text" name="category" class="form-control" id="category"
                                                value="{{ old('category') }}" placeholder="e.g. CONSULTANCY" required>
                                            @error('category')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="title">Service Title</label>
                                            <input type="text" name="title" class="form-control" id="title"
                                                value="{{ old('title') }}" placeholder="Enter service title" required>
                                            @error('title')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="icon">Service Icon</label>
                                            <input type="file" name="icon" class="form-control" id="icon" required>
                                            @error('icon')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="description">Description</label>
                                            <textarea name="description" class="form-control" id="description"
                                                rows="3" placeholder="Enter service description" required>{{ old('description') }}</textarea>
                                            @error('description')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <label class="fw-bold mb-2">Service Features / Bullet Points</label>
                                        <div id="feature-container">
                                            @if(old('features'))
                                                @foreach(old('features') as $feature)
                                                    <div class="input-group mb-2">
                                                        <input type="text" name="features[]" class="form-control" value="{{ $feature }}" placeholder="Enter feature point">
                                                        <button type="button" class="btn btn-danger remove-feature"><i class="fas fa-times"></i></button>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="input-group mb-2">
                                                    <input type="text" name="features[]" class="form-control" placeholder="e.g. Customized crop plans">
                                                    <button type="button" class="btn btn-danger remove-feature"><i class="fas fa-times"></i></button>
                                                </div>
                                            @endif
                                        </div>
                                        <button type="button" id="add-feature" class="btn btn-sm btn-info mt-2">
                                            <i class="fas fa-plus"></i> Add More Points
                                        </button>
                                        @error('features.*')
                                            <div class="text-danger mt-1 small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                            </div>

                            <div class="card-action">
                                <button type="submit" class="btn btn-primary">Save Service</button>
                                <a href="{{ route('services.index') }}" class="btn btn-danger">Cancel</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

{{-- Add the dynamic input logic --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('feature-container');
    const addButton = document.getElementById('add-feature');

    // Add New Feature Input
    addButton.addEventListener('click', function() {
        const div = document.createElement('div');
        div.className = 'input-group mb-2';
        div.innerHTML = `
            <input type="text" name="features[]" class="form-control" placeholder="Enter feature point">
            <button type="button" class="btn btn-danger remove-feature"><i class="fas fa-times"></i></button>
        `;
        container.appendChild(div);
    });

    // Remove Feature Input
    container.addEventListener('click', function(e) {
        if (e.target.closest('.remove-feature')) {
            const row = e.target.closest('.input-group');
            if (container.children.length > 1) {
                row.remove();
            } else {
                row.querySelector('input').value = '';
            }
        }
    });
});
</script>
@endsection
