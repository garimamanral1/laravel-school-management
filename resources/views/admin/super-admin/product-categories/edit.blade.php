@extends('admin.super-admin.layouts.main')
@section('main-container')
  <div class="container">
    <div class="page-inner">
      <div class="page-header">
        <h3 class="fw-bold mb-3">Edit Product Category </h3>
        <ul class="breadcrumbs mb-3">
          <li class="nav-home">
            <a href="{{ route('super.admin.dashboard') }}">
                <i class="icon-home"></i>
            </a>
          </li>
          <li class="separator"><i class="icon-arrow-right"></i></li>
          <li class="nav-item"><a href="{{ route('categories.index') }}">Categories</a></li>
          <li class="separator"><i class="icon-arrow-right"></i></li>
          <li class="nav-item"><span>Edit</span></li> 
        </ul>
      </div>
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
                <div class="card-title">Modify Category: <strong>{{ $category->name }}</strong></div>
            </div>    
            <form action="{{ route('categories.update', $category->id) }}" method="POST">
                  @csrf 
                  @method('PATCH')

                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6 col-lg-6">  
                      <div class="form-group">
                           <label for="name">Category Name</label>
                            <input type="text" name="name" 
                                  class="form-control" 
                                  value="{{ old('name', $category->name) }}" 
                                  placeholder="e.g. Seeds, Fertilizers" required>
                            
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            <small class="form-text text-muted">The slug will be updated automatically based on the name.</small>
                      </div>     
                    </div>
                  </div>
                </div>
                <div class="card-action">
                    <button type="submit" class="btn btn-primary">Update Category</button>
                  <a href="{{ route('categories.index') }}" class="btn btn-danger px-4">Cancel</a>
                </div>
              </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
