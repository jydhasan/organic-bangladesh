@extends('layouts.app')

@section('title', 'My Orders - Organic Bangladesh')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">My Orders</h1>
    
    @if($orders->count() > 0)
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td>
                                <strong>{{ $order->order_number }}</strong>
                            </td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>{{ $order->item_count }}</td>
                            <td>৳{{ $order->grand_total }}</td>
                            <td>
                                <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'processing' ? 'info' : ($order->status == 'cancelled' ? 'danger' : 'warning')) }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>
                                @if($order->payment_status)
                                <span class="badge bg-success">Paid</span>
                                @else
                                <span class="badge bg-danger">Unpaid</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-success">
                                    View Details
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-box-open fa-4x text-muted mb-4"></i>
        <h3>No orders yet</h3>
        <p class="text-muted mb-4">You haven't placed any orders yet</p>
        <a href="{{ route('products.index') }}" class="btn btn-success btn-lg">Start Shopping</a>
    </div>
    @endif
</div>
@endsection