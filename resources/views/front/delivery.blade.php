@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h2 class="section-title mb-4">Delivery Tracking</h2>

            <div class="bg-white p-4 rounded shadow-sm mb-5">
                <h5 class="mb-4">Track Your Order</h5>
                <form>
                    <div class="input-group mb-4">
                        <input type="text" class="form-control" placeholder="Enter order ID or tracking number" value="">
                        <button class="btn btn-primary" type="submit">Track</button>
                    </div>
                </form>
            </div>

            <!-- Mock Tracking Steps -->
            <div class="delivery-step active">
                <h6>Order Confirmed</h6>
                <p class="text-muted small mb-0">Your order has been confirmed • 28 November 2025</p>
            </div>

            <div class="delivery-step active">
                <h6>Processing</h6>
                <p class="text-muted small mb-0">We're preparing your package • Est. 29 November 2025</p>
            </div>

            <div class="delivery-step">
                <h6>Shipped</h6>
                <p class="text-muted small mb-0">On the way to you • Est. 1 December 2025</p>
            </div>

            <div class="delivery-step">
                <h6>Out for Delivery</h6>
                <p class="text-muted small mb-0">Arriving today • Est. 1 December 2025</p>
            </div>

            <div class="delivery-step">
                <h6>Delivered</h6>
                <p class="text-muted small mb-0">Package delivered</p>
            </div>

            <!-- Shipping Address -->
            <!-- Removed per user request -->

        </div>
    </div>
</div>
@endsection
