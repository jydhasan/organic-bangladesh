@extends('layouts.app')

@section('title', 'Checkout - Organic Bangladesh')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Checkout</h1>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Shipping Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="shipping_fullname" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="shipping_fullname" name="shipping_fullname" 
                                       value="{{ $user->name }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="shipping_email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="shipping_email" name="shipping_email" 
                                       value="{{ $user->email }}" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="shipping_phone" class="form-label">Phone Number *</label>
                                <input type="text" class="form-control" id="shipping_phone" name="shipping_phone" 
                                       value="{{ $user->phone }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="shipping_city" class="form-label">City *</label>
                                <input type="text" class="form-control" id="shipping_city" name="shipping_city" 
                                       value="{{ $user->city }}" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="shipping_address" class="form-label">Address *</label>
                            <textarea class="form-control" id="shipping_address" name="shipping_address" 
                                      rows="3" required>{{ $user->address }}</textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="shipping_postal_code" class="form-label">Postal Code</label>
                            <input type="text" class="form-control" id="shipping_postal_code" name="shipping_postal_code" 
                                   value="{{ $user->postal_code }}">
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Order Notes (Optional)</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" 
                                      placeholder="Any special instructions for delivery..."></textarea>
                        </div>
                        
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="same_as_shipping" name="same_as_shipping" checked>
                            <label class="form-check-label" for="same_as_shipping">
                                Billing address same as shipping address
                            </label>
                        </div>
                        
                        <!-- Billing Address Fields (Hidden by default) -->
                        <div id="billing_address" style="display: none;">
                            <h5 class="mb-3">Billing Address</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="billing_fullname" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="billing_fullname" name="billing_fullname">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="billing_email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="billing_email" name="billing_email">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="billing_phone" class="form-label">Phone Number</label>
                                    <input type="text" class="form-control" id="billing_phone" name="billing_phone">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="billing_city" class="form-label">City</label>
                                    <input type="text" class="form-control" id="billing_city" name="billing_city">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="billing_address" class="form-label">Address</label>
                                <textarea class="form-control" id="billing_address" name="billing_address" rows="3"></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="billing_postal_code" class="form-label">Postal Code</label>
                                <input type="text" class="form-control" id="billing_postal_code" name="billing_postal_code">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal ({{ $cartItems->count() }} items)</span>
                        <span>৳{{ $total }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <span>৳{{ $total >= 1000 ? 0 : 100 }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total</strong>
                        <strong>৳{{ $total >= 1000 ? $total : $total + 100 }}</strong>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-lock"></i>
                        <strong>Secure Payment</strong>
                        <p class="mb-0 small">Your payment will be processed securely through SSLCommerz</p>
                    </div>
                    
                    <button type="submit" form="checkoutForm" class="btn btn-success btn-lg w-100">
                        Place Order & Pay
                    </button>
                    
                    <div class="mt-3">
                        <a href="{{ route('cart.index') }}" class="btn btn-outline-success w-100">
                            Back to Cart
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('same_as_shipping').addEventListener('change', function() {
    const billingDiv = document.getElementById('billing_address');
    if (this.checked) {
        billingDiv.style.display = 'none';
    } else {
        billingDiv.style.display = 'block';
    }
});
</script>
@endsection