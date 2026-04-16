@extends('layouts.app')

@section('title', 'Payment Failed - Organic Bangladesh')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card border-danger">
                <div class="card-body py-5">
                    <div class="mb-4">
                        <i class="fas fa-times-circle fa-5x text-danger"></i>
                    </div>
                    <h1 class="text-danger mb-4">Payment Failed</h1>
                    <p class="lead mb-4">
                        We're sorry, but your payment could not be processed. Please try again.
                    </p>
                    <p class="text-muted mb-4">
                        If the problem persists, please contact our customer support.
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