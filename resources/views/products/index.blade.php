@extends('layouts.app')

@section('title', 'All Products - Organic Bangladesh')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-3">
            <!-- Categories Sidebar -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Categories</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <a href="{{ route('products.index') }}" 
                               class="text-decoration-none d-flex justify-content-between 
                                      {{ request()->routeIs('products.index') && !request('category') ? 'text-success fw-bold' : 'text-dark' }}">
                                <span>All Products</span>
                                <span>({{ \App\Models\Product::where('stock_status', 'in_stock')->count() }})</span>
                            </a>
                        </li>
                        @foreach($categories as $category)
                        <li class="mb-2">
                            <a href="{{ route('products.category', $category->slug) }}" 
                               class="text-decoration-none d-flex justify-content-between 
                                      {{ request()->routeIs('products.category') && request()->category == $category->slug ? 'text-success fw-bold' : 'text-dark' }}">
                                <span>{{ $category->name }}</span>
                                <span>({{ $category->products()->where('stock_status', 'in_stock')->count() }})</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            
            <!-- Filter by Price -->
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Filter by Price</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('products.index') }}" id="priceFilter">
                        <div class="mb-3">
                            <label for="min_price" class="form-label">Min Price (৳)</label>
                            <input type="number" class="form-control" id="min_price" name="min_price" 
                                   value="{{ request('min_price') }}" min="0">
                        </div>
                        <div class="mb-3">
                            <label for="max_price" class="form-label">Max Price (৳)</label>
                            <input type="number" class="form-control" id="max_price" name="max_price" 
                                   value="{{ request('max_price') }}" min="0">
                        </div>
                        <button type="submit" class="btn btn-outline-success w-100">Filter</button>
                        @if(request('min_price') || request('max_price'))
                        <a href="{{ route('products.index') }}" class="btn btn-link w-100 mt-2">Clear Filter</a>
                        @endif
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-9">
            <!-- Products Grid -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h1>All Products</h1>
                    <p class="text-muted">Showing {{ $products->count() }} of {{ $products->total() }} products</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="dropdown">
                        <button class="btn btn-outline-success dropdown-toggle" type="button" 
                                data-bs-toggle="dropdown">
                            Sort by: 
                            @if(request('sort') == 'price_asc') Price: Low to High
                            @elseif(request('sort') == 'price_desc') Price: High to Low
                            @elseif(request('sort') == 'newest') Newest
                            @elseif(request('sort') == 'name') Name
                            @else Default
                            @endif
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => '']) }}">Default</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}">Price: Low to High</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}">Price: High to Low</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}">Newest</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'name']) }}">Name</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            @if($products->count() > 0)
            <div class="row">
                @foreach($products as $product)
                <div class="col-md-4 mb-4">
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
                <p class="text-muted">Try adjusting your search or filter criteria</p>
                <a href="{{ route('products.index') }}" class="btn btn-success">Clear Filters</a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection