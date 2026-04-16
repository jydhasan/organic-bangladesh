@extends('layouts.app')

@section('title', 'Payment Successful - Organic Bangladesh')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-success">
                <div class="card-body py-5 text-center">
                    <div class="mb-4">
                        <i class="fas fa-check-circle fa-5x text-success"></i>
                    </div>
                    <h1 class="text-success mb-4">Payment Successful!</h1>
                    <p class="lead mb-4">
                        Thank you for your purchase. Your payment has been successfully processed.
                    </p>
                    <div class="alert alert-info mb-4">
                        <i class="fas fa-info-circle"></i>
                        We have sent an order confirmation to your email.
                    </div>
                    
                    <div class="row justify-content-center mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5>Order Information</h5>
                                    <p class="mb-1"><strong>Order Number:</strong> {{ session('order_number') ?? 'N/A' }}</p>
                                    <p class="mb-1"><strong>Amount Paid:</strong> ৳{{ session('amount') ?? 'N/A' }}</p>
                                    <p class="mb-0"><strong>Payment Method:</strong> SSLCommerz</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-5">
                        <a href="{{ route('orders.index') }}" class="btn btn-success btn-lg me-3">
                            <i class="fas fa-box"></i> View My Orders
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-success btn-lg">
                            <i class="fas fa-shopping-bag"></i> Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection