@extends('layouts.app')

@section('title', 'Order Details - Organic Bangladesh')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Order Details: {{ $order->order_number }}</h1>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Orders
        </a>
    </div>
    
    <div class="row">
        <div class="col-lg-8">
            <!-- Order Items -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Order Items</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('storage/' . $item->product->image) }}" 
                                                 alt="{{ $item->product->name }}" 
                                                 style="width: 60px; height: 60px; object-fit: cover; margin-right: 15px; border-radius: 5px;">
                                            <div>
                                                <strong>{{ $item->product->name }}</strong><br>
                                                <small class="text-muted">{{ Str::limit($item->product->short_description, 50) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>৳{{ $item->price }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>৳{{ $item->subtotal }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Order Notes -->
            @if($order->notes)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Order Notes</h5>
                </div>
                <div class="card-body">
                    <p>{{ $order->notes }}</p>
                </div>
            </div>
            @endif
        </div>
        
        <div class="col-lg-4">
            <!-- Order Summary -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Order Number:</strong>
                        </div>
                        <div class="col-6 text-end">
                            {{ $order->order_number }}
                        </div>
                    </div>
                    
                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Order Date:</strong>
                        </div>
                        <div class="col-6 text-end">
                            {{ $order->created_at->format('d M Y, h:i A') }}
                        </div>
                    </div>
                    
                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Order Status:</strong>
                        </div>
                        <div class="col-6 text-end">
                            <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'processing' ? 'info' : ($order->status == 'cancelled' ? 'danger' : 'warning')) }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Payment Status:</strong>
                        </div>
                        <div class="col-6 text-end">
                            @if($order->payment_status)
                            <span class="badge bg-success">Paid</span>
                            @else
                            <span class="badge bg-danger">Unpaid</span>
                            @endif
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Subtotal:</strong>
                        </div>
                        <div class="col-6 text-end">
                            ৳{{ $order->grand_total }}
                        </div>
                    </div>
                    
                    @if($order->grand_total >= 1000)
                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Shipping:</strong>
                        </div>
                        <div class="col-6 text-end">
                            ৳0 (Free Shipping)
                        </div>
                    </div>
                    @else
                    <div class="row mb-2">
                        <div class="col-6">
                            <strong>Shipping:</strong>
                        </div>
                        <div class="col-6 text-end">
                            ৳100
                        </div>
                    </div>
                    @endif
                    
                    <hr>
                    
                    <div class="row mb-3">
                        <div class="col-6">
                            <strong>Total Amount:</strong>
                        </div>
                        <div class="col-6 text-end">
                            <h5 class="text-success">৳{{ $order->grand_total + ($order->grand_total >= 1000 ? 0 : 100) }}</h5>
                        </div>
                    </div>
                    
                    <!-- Download Invoice Button -->
                    <a href="{{ route('orders.invoice', $order->id) }}" class="btn btn-outline-success w-100">
                        <i class="fas fa-download"></i> Download Invoice
                    </a>
                </div>
            </div>
            
            <!-- Shipping Information -->
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Shipping Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Name:</strong> {{ $order->shipping_fullname }}</p>
                    <p><strong>Email:</strong> {{ $order->shipping_email }}</p>
                    <p><strong>Phone:</strong> {{ $order->shipping_phone }}</p>
                    <p><strong>Address:</strong> {{ $order->shipping_address }}</p>
                    <p><strong>City:</strong> {{ $order->shipping_city }}</p>
                    @if($order->shipping_postal_code)
                    <p><strong>Postal Code:</strong> {{ $order->shipping_postal_code }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection