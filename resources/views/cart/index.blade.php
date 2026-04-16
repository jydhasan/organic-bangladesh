@extends('layouts.app')

@section('title', 'Shopping Cart - Organic Bangladesh')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Shopping Cart</h1>
    
    @if($cartItems->count() > 0)
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('storage/' . $item->product->image) }}" 
                                                 alt="{{ $item->product->name }}" 
                                                 style="width: 80px; height: 80px; object-fit: cover; margin-right: 15px;">
                                            <div>
                                                <h6>{{ $item->product->name }}</h6>
                                                <p class="text-muted mb-0">{{ Str::limit($item->product->short_description, 50) }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>৳{{ $item->product->price }}</td>
                                    <td>
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="number" name="quantity" value="{{ $item->quantity }}" 
                                                   min="1" max="{{ $item->product->quantity }}" 
                                                   class="form-control form-control-sm" style="width: 80px;" 
                                                   onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td>৳{{ $item->subtotal }}</td>
                                    <td>
                                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Cart Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>৳{{ $total }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <span>৳{{ $total >= 1000 ? 0 : 100 }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total</strong>
                        <strong>৳{{ $total >= 1000 ? $total : $total + 100 }}</strong>
                    </div>
                    
                    <a href="{{ route('checkout.index') }}" class="btn btn-success btn-lg w-100">
                        Proceed to Checkout
                    </a>
                    
                    <div class="mt-3 text-center">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-success">
                            Continue Shopping
                        </a>
                    </div>
                    
                    @if($total < 1000)
                    <div class="alert alert-info mt-3">
                        <i class="fas fa-info-circle"></i> Add ৳{{ 1000 - $total }} more to get free shipping!
                    </div>
                    @else
                    <div class="alert alert-success mt-3">
                        <i class="fas fa-check-circle"></i> Congratulations! You get free shipping!
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-shopping-cart fa-4x text-muted mb-4"></i>
        <h3>Your cart is empty</h3>
        <p class="text-muted mb-4">Add some organic products to your cart</p>
        <a href="{{ route('products.index') }}" class="btn btn-success btn-lg">Start Shopping</a>
    </div>
    @endif
</div>
@endsection