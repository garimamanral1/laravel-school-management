@extends('common.layouts.app')

@section('main-container')
    <header class="bg-success text-white py-5 parallax-bg" style="background-image: url('https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?auto=format&fit=crop&w=1920&q=80');">
        <div class="carousel-overlay" style="background: rgba(46, 125, 50, 0.7);"></div>
        <div class="container text-center py-5 position-relative z-1">
            <h1 class="display-3 fw-bold">Our Marketplace</h1>
            <p class="lead">Quality agricultural supplies for sustainable growth.</p>
        </div>
    </header>
    <section class="py-5">
        <div class="container">
            <!-- Dynamic Category Filter -->
            @if(!empty($categories) && $categories->isNotEmpty())
            <div class="row mb-5 justify-content-center">
                <div class="col-lg-12 text-center">
                    <div class="category-filter shadow-sm p-3 bg-white rounded">
                        <button class="btn btn-primary active category-btn" data-category="all">All Products</button>
                        @foreach($categories as $category)
                            @if(!empty($category->name))
                                <button class="btn btn-outline-primary category-btn" data-category="{{ strtolower($category->name) }}">
                                    {{ $category->name }}
                                </button>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Dynamic Product List -->
            <div class="row g-4" id="product-list">
                @forelse($products as $index => $product)
                    @php
                        $categoryName = $product->category->name ?? 'uncategorized';
                    @endphp
                    <div class="col-lg-3 col-md-6 product-item" data-category="{{ strtolower($categoryName) }}" style="transition-delay: {{ $index * 0.1 }}s;">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-img-wrapper position-relative overflow-hidden">
                                <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/250x200?text=No+Image' }}" 
                                    class="card-img-top" alt="{{ $product->name ?? 'Product' }}" 
                                    style="height: 200px; object-fit: cover;">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-dark">{{ $product->name ?? 'Unnamed Product' }}</h5>
                                <p class="card-text text-muted small">{{ Str::limit($product->description ?? '', 50) }}</p>
                                <p class="text-success fw-bold h5 mb-3">
                                    ₹{{ number_format($product->price ?? 0, 2) }}
                                    @if(!empty($product->unit))
                                        <small class="text-muted fw-normal">/ {{ $product->unit }}</small>
                                    @endif
                                </p>
                                @if(!empty($product->id))
                                    <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary w-100 shadow-sm">View Details</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="lead text-muted">No products available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
