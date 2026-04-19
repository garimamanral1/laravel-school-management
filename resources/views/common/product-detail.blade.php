@extends('common.layouts.app')

@section('main-container')
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="product-gallery">
                    <div class="main-image mb-3">
                        {{-- Dynamic Product Image --}}
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                             class="img-fluid rounded-4 shadow-lg w-100" id="mainProductImage"
                             style="height: 500px; object-fit: cover;">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="product-details">
                    {{-- Dynamic Badge & Category --}}
                    <span class="badge bg-primary rounded-pill mb-2">{{ $product->category->name ?? 'General' }}</span>
                    <h1 class="display-5 fw-bold mb-3">{{ $product->name }}</h1>
                    <p class="text-muted fs-5">{{ $product->description }}</p>
                    
                </div>
            </div>
        </div>
        <!-- Description, Specs, Reviews Tabs -->
        <div class="mt-5 pt-5">
            <ul class="nav nav-tabs nav-pills nav-fill" id="productTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button">Description</button>
                </li>
            </ul>
            <div class="tab-content card border-0 shadow-sm p-4 mt-3" id="productTabContent">
                <div class="tab-pane fade show active p-3" id="description">
                    <h4 class="fw-bold mb-3">Product Overview</h4>
                    <p>{{ $product->description }}</p>
                </div>
            </div>
        </div>
        <!-- Dynamic Related Products -->
        @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <div class="mt-5 pt-5">
            <h2 class="display-5 fw-bold mb-5 text-center">Related Products</h2>
            <div class="row g-4">
                @foreach($relatedProducts as $related)
                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-img-wrapper">
                            <img src="{{ asset('storage/' . $related->image) }}" class="card-img-top" alt="{{ $related->name }}" style="height: 180px; object-fit: cover;">
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">{{ $related->name }}</h5>
                            <p class="text-success fw-bold h5 mb-3">₹{{ number_format($related->price, 2) }}</p>
                            <a href="{{ route('products.show', $related->id) }}" class="btn btn-outline-primary w-100">View Details</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
