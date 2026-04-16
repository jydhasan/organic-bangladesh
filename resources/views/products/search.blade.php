@extends('layouts.app')

@section('title', 'Search Results - Organic Bangladesh')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Search Results</li>
                </ol>
            </nav>
            
            <h1>Search Results</h1>
            <p class="lead">Showing results for: "<strong>{{ $query }}</strong>"</p>
        </div>
    </div>
    
    @if($products->count() > 0)
    <div class="row">
        @foreach($products as $product)
        <div class="col-md-3 mb-4">
            <div class="card product-card h-100">
                @if($product->sale_price)
                <span class="badge bg-danger position-absolute" style="top: 10px; left: 10px;">
                    {{ $product->discount_percentage }}% OFF
                </span>
                @endif
                @if($product->featured)
                <span class="badge bg-info position-absolute" style="top: 10px; right: 10px;">
                    Featured
                </span>
                @endif
                
                <img src="{{ asset('storage/' . $product->image) }}" 
                     class="card-img-top" 
                     alt="{{ $product->name }}" 
                     style="height: 250px; object-fit: cover;">
                
                <div class="card-body">
                    <h5 class="card-title">{{ Str::limit($product->name, 40) }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($product->short_description, 60) }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            @if($product->sale_price)
                            <span class="text-success fw-bold h5">৳{{ $product->sale_price }}</span>
                            <span class="text-muted text-decoration-line-through ms-2">৳{{ $product->regular_price }}</span>
                            @else
                            <span class="text-success fw-bold h5">৳{{ $product->regular_price }}</span>
                            @endif
                        </div>
                        <span class="badge badge-organic">Organic</span>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        @if($product->stock_status == 'in_stock')
                        <form action="{{ route('cart.add') }}" method="POST" class="w-100">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-success btn-sm w-100">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        </form>
                        @else
                        <button class="btn btn-danger btn-sm w-100" disabled>
                            Out of Stock
                        </button>
                        @endif
                    </div>
                </div>
                
                <div class="card-footer bg-white">
                    <a href="{{ route('products.show', $product->slug) }}" 
                       class="btn btn-outline-success btn-sm w-100">
                        View Details
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-5">
        {{ $products->links() }}
    </div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-search fa-4x text-muted mb-4"></i>
        <h3>No products found</h3>
        <p class="text-muted mb-4">We couldn't find any products matching "{{ $query }}"</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('products.index') }}" class="btn btn-success">Browse All Products</a>
            <a href="{{ route('home') }}" class="btn btn-outline-success">Back to Home</a>
        </div>
        
        <!-- Suggestions -->
        <div class="mt-5 pt-5 border-top">
            <h4 class="mb-4">You might be interested in:</h4>
            <div class="row">
                @php
                $featuredProducts = \App\Models\Product::where('featured', true)
                    ->where('stock_status', 'in_stock')
                    ->limit(4)
                    ->get();
                @endphp
                
                @foreach($featuredProducts as $product)
                <div class="col-md-3 mb-3">
                    <div class="card h-100">
                        <img src="{{ asset('storage/' . $product->image) }}" 
                             class="card-img-top" 
                             alt="{{ $product->name }}" 
                             style="height: 150px; object-fit: cover;">
                        <div class="card-body">
                            <h6 class="card-title">{{ Str::limit($product->name, 30) }}</h6>
                            <p class="card-text text-success fw-bold mb-2">৳{{ $product->price }}</p>
                            <a href="{{ route('products.show', $product->slug) }}" 
                               class="btn btn-outline-success btn-sm w-100">View</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>
@endsection