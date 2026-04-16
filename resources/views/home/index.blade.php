@extends('layouts.app')

@section('title', 'Home - Organic Bangladesh')

@section('content')
<!-- Hero Section -->
<div class="container-fluid bg-light py-5 mb-5 overflow-hidden">
    <div class="container">
        <div class="row align-items-center">
            <!-- Text -->
            <div class="col-lg-6 hero-text mb-4 mb-lg-0">
                <h1 class="display-4 mb-3 animate__animated animate__fadeInDown">
                    Fresh Organic Products <span class="text-success">from Bangladesh</span>
                </h1>
                <p class="lead mb-4 animate__animated animate__fadeInLeft">
                    Experience the purity of nature with our certified organic products.
                    Fresh from farm to your doorstep.
                </p>
                <div class="d-flex gap-3 animate__animated animate__fadeInUp">
                    <a href="{{ route('products.index') }}" class="btn btn-success btn-lg px-4 py-3">
                        <i class="fas fa-shopping-bag me-2"></i> Shop Now
                    </a>
                    <a href="#features" class="btn btn-outline-success btn-lg px-4 py-3">
                        <i class="fas fa-play-circle me-2"></i> Watch Video
                    </a>
                </div>
                <!-- Animated GIF Banner -->
                <div class="mt-5 animate__animated animate__fadeIn" data-delay="300">
                    <div class="gif-container">
                        <img src="https://media.giphy.com/media/jpbnoe3UIa8TU8LM13/giphy.gif" 
                             alt="Organic Farming Animation" 
                             class="img-fluid rounded shadow"
                             style="height: 120px; width: 100%; object-fit: cover;">
                        <div class="gif-overlay">
                            <h5 class="text-white mb-0">
                                <i class="fas fa-leaf me-2"></i> Farm Fresh Delivery
                            </h5>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Image -->
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="https://media.giphy.com/media/l0HlNQ03J5JxX6lva/giphy.gif"
                         alt="Organic Products"
                         class="img-fluid rounded shadow-lg hero-img animate__animated animate__fadeInRight">
                    <!-- Floating Badge -->
                    <div class="position-absolute top-0 start-0 mt-3 ms-3 animate__animated animate__bounceIn" style="animation-delay: 0.5s">
                        <span class="badge bg-success px-3 py-2 fs-6">
                            <i class="fas fa-award me-1"></i> Certified Organic
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Animated Stats Section -->
<div class="container py-4 mb-5">
    <div class="row g-4 text-center">
        <div class="col-md-3 col-6">
            <div class="p-4 bg-white rounded shadow-sm animate__animated" data-animation="fadeInUp">
                <div class="animated-counter" data-count="5000">0</div>
                <p class="text-muted mb-0">Happy Customers</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="p-4 bg-white rounded shadow-sm animate__animated" data-animation="fadeInUp" data-delay="100">
                <div class="animated-counter" data-count="250">0</div>
                <p class="text-muted mb-0">Products</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="p-4 bg-white rounded shadow-sm animate__animated" data-animation="fadeInUp" data-delay="200">
                <div class="animated-counter" data-count="50">0</div>
                <p class="text-muted mb-0">Local Farms</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="p-4 bg-white rounded shadow-sm animate__animated" data-animation="fadeInUp" data-delay="300">
                <div class="animated-counter" data-count="98">0</div>
                <p class="text-muted mb-0">% Satisfaction</p>
            </div>
        </div>
    </div>
</div>

<!-- Featured Categories -->
<div class="container py-5" id="categories">
    <h2 class="text-center mb-5 animate__animated" data-animation="fadeInDown">Our Organic Categories</h2>
    <div class="row">
        @foreach($categories->take(4) as $index => $category)
        <div class="col-md-3 col-sm-6 mb-4 animate__animated" data-animation="fadeInUp" data-delay="{{ $index * 100 }}">
            <div class="card product-card h-100 text-center border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex p-3">
                            <i class="fas fa-seedling fa-3x text-success"></i>
                        </div>
                    </div>
                    <h5 class="card-title fw-bold">{{ $category->name }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($category->description, 100) }}</p>
                    <a href="{{ route('products.category', $category->slug) }}" 
                       class="btn btn-outline-success px-4">
                       Explore <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Animated Banner -->
<div class="container-fluid py-5 my-5 bg-success bg-opacity-10">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3 class="fw-bold mb-3 animate__animated" data-animation="fadeInLeft">
                    Get 20% Off on Your First Order!
                </h3>
                <p class="text-muted mb-4 animate__animated" data-animation="fadeInLeft" data-delay="200">
                    Use code: <span class="badge bg-success text-white">ORGANIC20</span>
                </p>
                <button class="btn btn-success btn-lg animate__animated animate__pulse animate__infinite">
                    <i class="fas fa-tag me-2"></i> Grab Offer Now
                </button>
            </div>
            <div class="col-md-4 text-center">
                <div class="gif-container animate__animated" data-animation="zoomIn">
                    <img src="https://media.giphy.com/media/l0HU7JI1u9Ae2tTvW/giphy.gif" 
                         alt="Discount Offer" 
                         class="img-fluid rounded">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Featured Products -->
<div class="container py-5" id="featured">
    <h2 class="text-center mb-5 animate__animated" data-animation="fadeInDown">Featured Products</h2>
    <div class="row">
        @foreach($featuredProducts as $index => $product)
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4 animate__animated" 
             data-animation="fadeInUp" 
             data-delay="{{ ($index % 4) * 100 }}">
            <div class="card product-card h-100 border-0 shadow-sm">
                @if($product->sale_price)
                <span class="badge bg-danger position-absolute" style="top: 15px; left: 15px; z-index: 1;">
                    {{ $product->discount_percentage }}% OFF
                </span>
                @endif
                <div class="position-relative overflow-hidden" style="height: 200px;">
                    <img src="{{ asset('storage/' . $product->image) }}" 
                         class="card-img-top h-100" 
                         alt="{{ $product->name }}"
                         style="object-fit: cover;">
                    <div class="position-absolute bottom-0 start-0 end-0 bg-dark bg-opacity-50 text-white p-2 text-center">
                        <small>Click to view details</small>
                    </div>
                </div>
                <div class="card-body">
                    <h5 class="card-title fw-bold">{{ $product->name }}</h5>
                    <p class="card-text text-muted small">{{ Str::limit($product->short_description, 60) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            @if($product->sale_price)
                            <span class="text-success fw-bold fs-5">৳{{ $product->sale_price }}</span>
                            <span class="text-muted text-decoration-line-through ms-2">৳{{ $product->regular_price }}</span>
                            @else
                            <span class="text-success fw-bold fs-5">৳{{ $product->regular_price }}</span>
                            @endif
                        </div>
                        <span class="badge badge-organic px-3 py-2">
                            <i class="fas fa-leaf me-1"></i> Organic
                        </span>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 pt-0">
                    <a href="{{ route('products.show', $product->slug) }}" 
                       class="btn btn-outline-success w-100 py-2">
                       <i class="fas fa-eye me-2"></i> View Details
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="text-center mt-5 animate__animated" data-animation="fadeInUp">
        <a href="{{ route('products.index') }}" class="btn btn-success btn-lg px-5 py-3">
            <i class="fas fa-store me-2"></i> View All Products
        </a>
    </div>
</div>

<!-- Why Choose Us -->
<div class="container py-5" id="features">
    <h2 class="text-center mb-5 animate__animated" data-animation="fadeInDown">Why Choose Organic Bangladesh?</h2>
    <div class="row">
        @php
            $features = [
                ['icon' => 'award', 'title' => 'Certified Organic', 'desc' => 'All products are certified organic and chemical-free.'],
                ['icon' => 'shipping-fast', 'title' => 'Fast Delivery', 'desc' => 'Quick and reliable delivery across Bangladesh.'],
                ['icon' => 'shield-alt', 'title' => 'Secure Payment', 'desc' => '100% secure payment with SSLCommerz.'],
                ['icon' => 'headset', 'title' => '24/7 Support', 'desc' => 'Customer support available round the clock.']
            ];
        @endphp
        
        @foreach($features as $index => $feature)
        <div class="col-lg-3 col-md-6 mb-4 animate__animated" 
             data-animation="fadeInUp" 
             data-delay="{{ $index * 100 }}">
            <div class="text-center p-4 h-100">
                <div class="mb-3">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex p-3">
                        <i class="fas fa-{{ $feature['icon'] }} fa-3x text-success"></i>
                    </div>
                </div>
                <h5 class="fw-bold mb-2">{{ $feature['title'] }}</h5>
                <p class="text-muted">{{ $feature['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Testimonial Section -->
<div class="container-fluid bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-5 animate__animated" data-animation="fadeInDown">What Our Customers Say</h2>
        <div class="row">
            <div class="col-md-4 mb-4 animate__animated" data-animation="fadeInLeft">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success rounded-circle p-2 me-3">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Rahim Ahmed</h6>
                                <small class="text-muted">Dhaka</small>
                            </div>
                        </div>
                        <p class="card-text">
                            "The quality of organic vegetables is amazing! Fresh delivery every time."
                        </p>
                        <div class="text-warning">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4 animate__animated" data-animation="fadeInUp">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success rounded-circle p-2 me-3">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Fatima Begum</h6>
                                <small class="text-muted">Chittagong</small>
                            </div>
                        </div>
                        <p class="card-text">
                            "Best organic store in Bangladesh! Authentic products and great service."
                        </p>
                        <div class="text-warning">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4 animate__animated" data-animation="fadeInRight">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success rounded-circle p-2 me-3">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Karim Khan</h6>
                                <small class="text-muted">Sylhet</small>
                            </div>
                        </div>
                        <p class="card-text">
                            "Fast delivery and excellent packaging. Will definitely order again!"
                        </p>
                        <div class="text-warning">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Newsletter Section -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center animate__animated" data-animation="zoomIn">
            <div class="card border-0 shadow-lg bg-success text-white">
                <div class="card-body py-5">
                    <h2 class="mb-3">Stay Updated with Organic Bangladesh</h2>
                    <p class="mb-4">Subscribe to our newsletter for exclusive offers and updates</p>
                    <form class="row g-3 justify-content-center">
                        <div class="col-md-6">
                            <input type="email" class="form-control form-control-lg" placeholder="Your email address">
                        </div>
                        <div class="col-md-auto">
                            <button type="submit" class="btn btn-light btn-lg px-4">
                                Subscribe <i class="fas fa-paper-plane ms-2"></i>
                            </button>
                        </div>
                    </form>
                    <p class="mt-3 mb-0 small opacity-75">
                        We respect your privacy. Unsubscribe at any time.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection