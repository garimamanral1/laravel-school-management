@extends('admin.super-admin.layouts.main')
@section('main-container')
  <div class="container">
    <div class="page-inner">
      <div class="page-header">
        <h3 class="fw-bold mb-3">Add Product Categories</h3>
        <ul class="breadcrumbs mb-3">
          <li class="nav-home">
            <a href="{{ route('super.admin.dashboard') }}">
                <i class="icon-home"></i>
            </a>
          </li>
          <li class="separator"><i class="icon-arrow-right"></i></li>
          <li class="nav-item"><a href="{{ route('categories.index') }}">Categories</a></li>
          <li class="separator"><i class="icon-arrow-right"></i></li>
          <li class="nav-item"><span>Create</span></li> 
        </ul>
      </div>
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
                <div class="card-title">Product Category Form</div>
            </div>    
              <form action="{{ route('categories.store') }}" method="POST">
                  @csrf 
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6 col-lg-6">  
                      <div class="form-group">
                          <label for="name">Category Name</label>
                          <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. Dog Shampoo" required>
                          @error('name')
                              <small class="text-danger">{{ $message }}</small>
                          @enderror
                      </div>     
                    </div>
                  </div>
                </div>
                <div class="card-action">
                    <button type="submit" class="btn btn-primary">Save Category</button>
                    <button type="button" class="btn btn-danger" onclick="window.history.back()">Cancel</button>
                </div>
              </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
