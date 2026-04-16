@extends('layouts.app')

@section('title', 'About Us - Organic Bangladesh')

@section('content')
<div class="container py-5">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-lg-6">
            <h1 class="display-4 mb-4">About Organic Bangladesh</h1>
            <p class="lead">
                We are dedicated to bringing you the finest organic products from the heart of Bangladesh. 
                Our mission is to promote healthy living while supporting local farmers and sustainable agriculture.
            </p>
        </div>
        <div class="col-lg-6">
            <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                 alt="About Us" class="img-fluid rounded shadow">
        </div>
    </div>
    
    <!-- Our Story -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card">
                <div class="card-body p-5">
                    <h2 class="mb-4 text-center">Our Story</h2>
                    <p class="lead text-center mb-4">
                        Founded in 2023, Organic Bangladesh began with a simple idea: to make organic, 
                        healthy food accessible to everyone in Bangladesh while supporting local farmers.
                    </p>
                    <div class="row mt-5">
                        <div class="col-md-4 text-center mb-4">
                            <div class="mb-3">
                                <i class="fas fa-leaf fa-3x text-success"></i>
                            </div>
                            <h4>100% Organic</h4>
                            <p>All our products are certified organic and chemical-free.</p>
                        </div>
                        <div class="col-md-4 text-center mb-4">
                            <div class="mb-3">
                                <i class="fas fa-users fa-3x text-success"></i>
                            </div>
                            <h4>Supporting Farmers</h4>
                            <p>We work directly with local farmers to ensure fair prices.</p>
                        </div>
                        <div class="col-md-4 text-center mb-4">
                            <div class="mb-3">
                                <i class="fas fa-truck fa-3x text-success"></i>
                            </div>
                            <h4>Fast Delivery</h4>
                            <p>We deliver fresh products to your doorstep within 24-48 hours.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Our Values -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-5">Our Values</h2>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h4 class="card-title text-success">
                                <i class="fas fa-heart"></i> Health First
                            </h4>
                            <p class="card-text">
                                We believe that good health starts with what you eat. That's why we're committed 
                                to providing only the highest quality organic products, free from harmful chemicals 
                                and pesticides.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h4 class="card-title text-success">
                                <i class="fas fa-globe-asia"></i> Sustainability
                            </h4>
                            <p class="card-text">
                                We're committed to sustainable farming practices that protect our environment 
                                for future generations. Our packaging is eco-friendly and we minimize waste 
                                throughout our supply chain.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h4 class="card-title text-success">
                                <i class="fas fa-handshake"></i> Community Support
                            </h4>
                            <p class="card-text">
                                We work directly with local farmers and communities, providing fair prices 
                                and supporting sustainable livelihoods. Every purchase you make helps support 
                                Bangladesh's agricultural community.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h4 class="card-title text-success">
                                <i class="fas fa-award"></i> Quality Assurance
                            </h4>
                            <p class="card-text">
                                Every product in our store undergoes rigorous quality checks. We ensure 
                                that only the freshest, highest-quality organic products reach your table.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Contact Information -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-light">
                <div class="card-body p-5 text-center">
                    <h2 class="mb-4">Get in Touch</h2>
                    <p class="lead mb-4">
                        Have questions? We're here to help you make the best organic choices.
                    </p>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <i class="fas fa-phone fa-2x text-success mb-3"></i>
                            <h5>Call Us</h5>
                            <p>+880 1XXX-XXXXXX</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <i class="fas fa-envelope fa-2x text-success mb-3"></i>
                            <h5>Email Us</h5>
                            <p>info@organicbangladesh.com</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <i class="fas fa-map-marker-alt fa-2x text-success mb-3"></i>
                            <h5>Visit Us</h5>
                            <p>Dhaka, Bangladesh</p>
                        </div>
                    </div>
                    <a href="{{ route('contact') }}" class="btn btn-success btn-lg mt-3">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection