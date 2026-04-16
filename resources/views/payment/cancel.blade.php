@extends('layouts.app')

@section('title', 'Payment Cancelled - Organic Bangladesh')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card border-warning">
                <div class="card-body py-5">
                    <div class="mb-4">
                        <i class="fas fa-exclamation-triangle fa-5x text-warning"></i>
                    </div>
                    <h1 class="text-warning mb-4">Payment Cancelled</h1>
                    <p class="lead mb-4">
                        Your payment has been cancelled. No amount has been deducted from your account.
                    </p>
                    <p class="text-muted mb-4">
                        You can try again or contact us if you need assistance.
                    </p>
                    <div class="mt-5">
                        <a href="{{ route('home') }}" class="btn btn-success btn-lg me-3">
                            <i class="fas fa-home"></i> Back to Home
                        </a>
                        <a href="{{ route('orders.index') }}" class="btn btn-outline-success btn-lg">
                            <i class="fas fa-box"></i> View Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection