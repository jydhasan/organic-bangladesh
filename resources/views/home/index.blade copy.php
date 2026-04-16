@extends('layouts.app')

@section('title', 'Home - Organic Bangladesh')

@section('content')
<!-- Hero Section -->
<div class="container-fluid bg-light py-5 mb-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 mb-3">Fresh Organic Products from Bangladesh</h1>
                <p class="lead mb-4">Experience the purity of nature with our certified organic products. Fresh from farm to your doorstep.</p>
                <a href="{{ route('products.index') }}" class="btn btn-success btn-lg">Shop Now</a>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                     alt="Organic Products" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</div>

<!-- Featured Categories -->
<div class="container py-5">
    <h2 class="text-center mb-5">Our Organic Categories</h2>
    <div class="row">
        @foreach($categories->take(4) as $category)
        <div class="col-md-3 mb-4">
            <div class="card product-card h-100 text-center">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="fas fa-seedling fa-3x text-success"></i>
                    </div>
                    <h5 class="card-title">{{ $category->name }}</h5>
                    <p class="card-text">{{ Str::limit($category->description, 100) }}</p>
                    <a href="{{ route('products.category', $category->slug) }}" class="btn btn-outline-success">View Products</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Featured Products -->
<div class="container py-5 bg-light">
    <h2 class="text-center mb-5">Featured Products</h2>
    <div class="row">
        @foreach($featuredProducts as $product)
        <div class="col-md-3 mb-4">
            <div class="card product-card h-100">
                @if($product->sale_price)
                <span class="badge bg-danger position-absolute" style="top: 10px; left: 10px;">
                    {{ $product->discount_percentage }}% OFF
                </span>
                @endif
                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text">{{ Str::limit($product->short_description, 60) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            @if($product->sale_price)
                            <span class="text-success fw-bold">৳{{ $product->sale_price }}</span>
                            <span class="text-muted text-decoration-line-through ms-2">৳{{ $product->regular_price }}</span>
                            @else
                            <span class="text-success fw-bold">৳{{ $product->regular_price }}</span>
                            @endif
                        </div>
                        <span class="badge badge-organic">Organic</span>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('products.show', $product->slug) }}" class="btn btn-sm btn-outline-success w-100">View Details</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="text-center mt-4">
        <a href="{{ route('products.index') }}" class="btn btn-success">View All Products</a>
    </div>
</div>

<!-- Why Choose Us -->
<div class="container py-5">
    <h2 class="text-center mb-5">Why Choose Organic Bangladesh?</h2>
    <div class="row">
        <div class="col-md-3 text-center mb-4">
            <div class="mb-3">
                <i class="fas fa-award fa-3x text-success"></i>
            </div>
            <h5>Certified Organic</h5>
            <p>All products are certified organic and chemical-free.</p>
        </div>
        <div class="col-md-3 text-center mb-4">
            <div class="mb-3">
                <i class="fas fa-shipping-fast fa-3x text-success"></i>
            </div>
            <h5>Fast Delivery</h5>
            <p>Quick and reliable delivery across Bangladesh.</p>
        </div>
        <div class="col-md-3 text-center mb-4">
            <div class="mb-3">
                <i class="fas fa-shield-alt fa-3x text-success"></i>
            </div>
            <h5>Secure Payment</h5>
            <p>100% secure payment with SSLCommerz.</p>
        </div>
        <div class="col-md-3 text-center mb-4">
            <div class="mb-3">
                <i class="fas fa-headset fa-3x text-success"></i>
            </div>
            <h5>24/7 Support</h5>
            <p>Customer support available round the clock.</p>
        </div>
    </div>
</div>
@endsection