@extends('layouts.app')

@section('title', $product->name . ' - Organic Bangladesh')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" id="mainImage">
                @if($product->images)
                <div class="row mt-3 px-3">
                    @foreach($product->images as $image)
                    <div class="col-3">
                        <img src="{{ asset('storage/' . $image) }}" class="img-thumbnail" style="cursor: pointer; height: 80px; object-fit: cover;" onclick="changeImage(this.src)">
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
        <div class="col-md-6">
            @if($product->sale_price)
            <span class="badge bg-danger">Save {{ $product->discount_percentage }}%</span>
            @endif
            <span class="badge badge-organic">Organic Certified</span>
            
            <h1 class="mt-3">{{ $product->name }}</h1>
            <p class="text-muted">SKU: {{ $product->sku }}</p>
            
            <div class="mb-3">
                @if($product->sale_price)
                <h2 class="text-success">৳{{ $product->sale_price }}</h2>
                <h5 class="text-muted text-decoration-line-through">৳{{ $product->regular_price }}</h5>
                @else
                <h2 class="text-success">৳{{ $product->regular_price }}</h2>
                @endif
            </div>
            
            <div class="mb-4">
                <h5>Product Description</h5>
                <p>{{ $product->description }}</p>
            </div>
            
            <div class="mb-4">
                <h5>Stock Status</h5>
                @if($product->stock_status == 'in_stock')
                <span class="badge bg-success">In Stock ({{ $product->quantity }} available)</span>
                @else
                <span class="badge bg-danger">Out of Stock</span>
                @endif
            </div>
            
            @if($product->stock_status == 'in_stock')
            <form action="{{ route('cart.add') }}" method="POST" class="row g-3 align-items-center">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                
                <div class="col-auto">
                    <label for="quantity" class="form-label">Quantity:</label>
                </div>
                <div class="col-auto">
                    <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" max="{{ $product->quantity }}" style="width: 100px;">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>

                    {{-- Add to Cart form-এর নিচে এই section টি যোগ করুন --}}
@if($product->stock_status == 'in_stock')
{{-- আপনার existing form --}}
</form>
@endif

{{-- Social Sharing Section --}}
<div class="mt-5 border-top pt-4">
    <h5>Share this product:</h5>
    <div class="d-flex gap-3">
        @php
            $shareUrl = urlencode(route('products.show', $product->slug));
            $shareText = urlencode("Check out '{$product->name}' from Organic Bangladesh");
            $shareTitle = urlencode($product->name);
            $imageUrl = urlencode(asset('storage/' . $product->image));
        @endphp
        
        {{-- Facebook --}}
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}&quote={{ $shareText }}" 
           target="_blank" 
           class="btn btn-outline-primary btn-sm d-flex align-items-center gap-2">
            <i class="bi bi-facebook"></i>
            <span>Facebook</span>
        </a>
        
        {{-- Twitter/X --}}
        <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareText }}" 
           target="_blank" 
           class="btn btn-outline-dark btn-sm d-flex align-items-center gap-2">
            <i class="bi bi-twitter-x"></i>
            <span>Twitter</span>
        </a>
        
        {{-- WhatsApp --}}
        <a href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" 
           target="_blank" 
           class="btn btn-outline-success btn-sm d-flex align-items-center gap-2">
            <i class="bi bi-whatsapp"></i>
            <span>WhatsApp</span>
        </a>
        
        {{-- Email --}}
        <a href="mailto:?subject={{ $shareTitle }}&body={{ $shareText }}%0A%0A{{ $shareUrl }}" 
           class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2">
            <i class="bi bi-envelope"></i>
            <span>Email</span>
        </a>
        
        {{-- LinkedIn --}}
        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" 
           target="_blank" 
           class="btn btn-outline-primary btn-sm d-flex align-items-center gap-2">
            <i class="bi bi-linkedin"></i>
            <span>LinkedIn</span>
        </a>
    </div>
</div>
                </div>
                
            </form>
            @endif
            
            <div class="mt-4">
                <p><i class="fas fa-truck text-success"></i> Free shipping on orders over ৳1000</p>
                <p><i class="fas fa-undo text-success"></i> 7-day return policy</p>
                <p><i class="fas fa-shield-alt text-success"></i> Secure payment with SSLCommerz</p>
            </div>
        </div>
    </div>
    
    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="mt-5">
        <h3>Related Products</h3>
        <div class="row">
            @foreach($relatedProducts as $relatedProduct)
            <div class="col-md-3 mb-4">
                <div class="card product-card h-100">
                    <img src="{{ asset('storage/' . $relatedProduct->image) }}" class="card-img-top" alt="{{ $relatedProduct->name }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ Str::limit($relatedProduct->name, 40) }}</h5>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-success fw-bold">৳{{ $relatedProduct->price }}</span>
                            <span class="badge badge-organic">Organic</span>
                        </div>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="{{ route('products.show', $relatedProduct->slug) }}" class="btn btn-sm btn-outline-success w-100">View Details</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
function changeImage(src) {
    document.getElementById('mainImage').src = src;
}
</script>
@endsection