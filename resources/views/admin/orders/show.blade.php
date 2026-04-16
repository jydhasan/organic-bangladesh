@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Order Details: {{ $order->order_number }}</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Orders
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row">
    <div class="col-md-8">
        <!-- Order Items -->
        <div class="card mb-4">
            <div class="card-header">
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
                                             style="width: 60px; height: 60px; object-fit: cover; margin-right: 10px; border-radius: 5px;">
                                        <div>
                                            <strong>{{ $item->product->name }}</strong><br>
                                            <small class="text-muted">SKU: {{ $item->product->sku }}</small>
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
    
    <div class="col-md-4">
        <!-- Order Summary -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Order Summary</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-6">
                        <strong>Order Number:</strong>
                    </div>
                    <div class="col-6 text-end">
                        {{ $order->order_number }}
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-6">
                        <strong>Order Date:</strong>
                    </div>
                    <div class="col-6 text-end">
                        {{ $order->created_at->format('d M Y, h:i A') }}
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-6">
                        <strong>Order Status:</strong>
                    </div>
                    <div class="col-6 text-end">
                        <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'processing' ? 'info' : ($order->status == 'cancelled' ? 'danger' : 'warning')) }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
                
                <div class="row mb-3">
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
                
                <div class="row mb-3">
                    <div class="col-6">
                        <strong>Items:</strong>
                    </div>
                    <div class="col-6 text-end">
                        {{ $order->item_count }}
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-6">
                        <strong>Subtotal:</strong>
                    </div>
                    <div class="col-6 text-end">
                        ৳{{ $order->grand_total }}
                    </div>
                </div>
                
                @if($order->grand_total >= 1000)
                <div class="row mb-3">
                    <div class="col-6">
                        <strong>Shipping:</strong>
                    </div>
                    <div class="col-6 text-end">
                        ৳0 (Free)
                    </div>
                </div>
                @else
                <div class="row mb-3">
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
                        <strong>Total:</strong>
                    </div>
                    <div class="col-6 text-end">
                        <strong>৳{{ $order->grand_total + ($order->grand_total >= 1000 ? 0 : 100) }}</strong>
                    </div>
                </div>
                
                <!-- Update Status Form -->
                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="mt-3">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="status" class="form-label">Update Order Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        Update Status
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Customer Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Customer Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $order->user->name }}</p>
                <p><strong>Email:</strong> {{ $order->user->email }}</p>
                <p><strong>Phone:</strong> {{ $order->user->phone }}</p>
            </div>
        </div>
        
        <!-- Shipping Information -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Shipping Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $order->shipping_fullname }}</p>
                <p><strong>Email:</strong> {{ $order->shipping_email }}</p>
                <p><strong>Phone:</strong> {{ $order->shipping_phone }}</p>
                <p><strong>Address:</strong> {{ $order->shipping_address }}</p>
                <p><strong>City:</strong> {{ $order->shipping_city }}</p>
                <p><strong>Postal Code:</strong> {{ $order->shipping_postal_code }}</p>
            </div>
        </div>
    </div>
</div>
@endsection