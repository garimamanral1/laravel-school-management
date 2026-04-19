@extends('admin.super-admin.layouts.main')
@section('main-container')
  <div class="container">
    <div class="page-inner">
      <div class="page-header">
        <h3 class="fw-bold mb-3">Add Product Stock </h3>
        <ul class="breadcrumbs mb-3">
          <li class="nav-home"><a href="{{ route('super.admin.dashboard') }}"><i class="icon-home"></i></a></li>
          <li class="separator"><i class="icon-arrow-right"></i></li>
          <li class="nav-item"><a href="{{ route('product-stocks.index') }}">Product Stock</a></li>
          <li class="separator"><i class="icon-arrow-right"></i></li>
          <li class="nav-item"><span>Create</span></li>
      </ul>
      </div>
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
                <div class="card-title">Product Stock Form</div>
            </div>    
            <form action="{{ route('product-stocks.store') }}" method="POST">
                @csrf 
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6 col-lg-6">  
                    <div class="form-group">
                        <label for="product_id">Select Product</label>
                        <select name="product_id" class="form-control" required>
                            <option value="">-- Choose Product --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="center_id">Select Center</label>
                        <select name="center_id" class="form-control" required>
                            <option value="">-- Choose Center --</option>
                            @foreach($centers as $center)
                                <option value="{{ $center->id }}" {{ old('center_id') == $center->id ? 'selected' : '' }}>
                                    {{ $center->name }} ({{ $center->city }})
                                </option>
                            @endforeach
                        </select>
                        @error('center_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                  </div>
                  <div class="col-md-6 col-lg-6">
                    <div class="form-group">
                        <label for="quantity">Initial Quantity</label>
                        <input type="number" name="quantity" class="form-control" value="{{ old('quantity', 0) }}" min="0" required>
                        @error('quantity')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="low_stock_limit">Low Stock Alert Limit</label>
                        <input type="number" name="low_stock_limit" class="form-control" value="{{ old('low_stock_limit', 5) }}" min="1">
                        <small class="form-text text-muted">System will alert you when stock falls below this number.</small>
                        @error('low_stock_limit')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-action">
                  <button type="submit" class="btn btn-primary">Assign Stock</button>
                  <button type="button" class="btn btn-danger" onclick="window.history.back()">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
