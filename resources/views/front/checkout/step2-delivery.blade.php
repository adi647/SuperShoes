@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row g-4">
        <!-- Main Checkout Form -->
        <div class="col-lg-7">
            <!-- Step Indicators -->
            <div class="d-flex justify-content-between mb-5">
                <div class="step-indicator completed">
                    <div class="step-number">✓</div>
                    <div class="step-label">Booking</div>
                </div>
                <div class="step-line completed"></div>
                <div class="step-indicator active">
                    <div class="step-number">2</div>
                    <div class="step-label">Delivery</div>
                </div>
                <div class="step-line"></div>
                <div class="step-indicator">
                    <div class="step-number">3</div>
                    <div class="step-label">Review</div>
                </div>
                <div class="step-line"></div>
                <div class="step-indicator">
                    <div class="step-number">4</div>
                    <div class="step-label">Payment</div>
                </div>
            </div>

            <!-- Delivery Form -->
            <form action="{{ route('front.checkout.step3', $shoe) }}" method="POST" class="bg-white p-4 rounded shadow-sm">
                @csrf
                <h4 class="mb-4">Delivery</h4>

                <!-- Customer Info Display -->
                <div class="mb-4 p-3 bg-light rounded">
                    <h6 class="mb-3">Customer Information</h6>
                    <div class="mb-2">
                        <small class="text-muted d-block">Name</small>
                        <strong>{{ session('booking_name') ?? 'N/A' }}</strong>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted d-block">Email</small>
                        <strong>{{ session('booking_email') ?? 'N/A' }}</strong>
                    </div>
                    <div>
                        <small class="text-muted d-block">Phone</small>
                        <strong>{{ session('booking_phone') ?? 'N/A' }}</strong>
                    </div>
                </div>

                <!-- Product Display -->
                <div class="mb-4 p-3 bg-light rounded">
                    <h6 class="mb-2">{{ $shoe->name }}</h6>
                    <small class="text-muted">Quantity: {{ session('booking_quantity') ?? 1 }} | Size: 45</small>
                </div>

                <!-- Shipping Address Section -->
                <div class="mb-4">
                    <h6 class="mb-3">Shipping Address</h6>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Full Address</label>
                        <textarea name="address" class="form-control" placeholder="Enter your full delivery address" rows="3" required></textarea>
                        <small class="text-success d-block mt-2">
                            <i class="bi bi-check-circle"></i> Your delivery information is secure and protected
                        </small>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Phone Number</label>
                            <input type="tel" name="phone" class="form-control" placeholder="Enter phone number for delivery" value="{{ session('booking_phone') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">City</label>
                            <input type="text" name="city" class="form-control" placeholder="Enter your city" required>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label small fw-bold">Postal Code</label>
                        <input type="text" name="postal" class="form-control" placeholder="Enter postal code" required>
                    </div>
                </div>

                <!-- Continue Button -->
                <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill">
                    Continue <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </form>
        </div>

        <!-- Order Summary Sidebar -->
        <div class="col-lg-5">
            <div class="bg-white p-4 rounded shadow-sm sticky-top" style="top: 100px;">
                <h5 class="mb-4">Your Order</h5>

                <!-- Product Card -->
                <div class="d-flex gap-3 mb-4">
                    @php
                        $photo = $shoe->thumbnail ?: optional($shoe->photos->first())->photo;
                        $img = $photo ? (\Illuminate\Support\Str::startsWith($photo, ['http://','https://']) ? $photo : asset('storage/'.$photo)) : 'https://via.placeholder.com/150x120?text='.urlencode($shoe->name);
                    @endphp
                    <img src="{{ $img }}" alt="{{ $shoe->name }}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                    <div>
                        <h6 class="mb-2">{{ $shoe->name }}</h6>
                        <small class="text-muted d-block">⭐ 4.5</small>
                        <small class="text-muted">Rp {{ number_format($shoe->price, 0, ',', '.') }}</small>
                    </div>
                </div>

                <hr>

                <!-- Order Details -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <small class="text-muted">Brand</small>
                        <small class="fw-bold">{{ optional($shoe->brand)->name ?? 'Nike Indonesia' }}</small>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <small class="text-muted">Price</small>
                        <small class="fw-bold">Rp {{ number_format($shoe->price, 0, ',', '.') }}</small>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <small class="text-muted">Quantity</small>
                        <small class="fw-bold">{{ session('booking_quantity') ?? '1' }} Pcs</small>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <small class="text-muted">Shoe Size</small>
                        <small class="fw-bold">45</small>
                    </div>
                    <div class="d-flex justify-content-between">
                        <small class="text-muted">Grand Total</small>
                        <h6 class="mb-0" style="color: var(--success)">Rp {{ number_format(($shoe->price ?? 0) * (session('booking_quantity') ?? 1), 0, ',', '.') }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.step-indicator {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    flex: 1;
}

.step-number {
    width: 40px;
    height: 40px;
    background: #e2e8f0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: #64748b;
    transition: all 0.3s;
}

.step-indicator.active .step-number {
    background: var(--success);
    color: #fff;
}

.step-indicator.completed .step-number {
    background: var(--success);
    color: #fff;
    font-size: 20px;
}

.step-label {
    font-size: 12px;
    color: #64748b;
    text-align: center;
}

.step-indicator.active .step-label,
.step-indicator.completed .step-label {
    color: var(--success);
    font-weight: 600;
}

.step-line {
    height: 2px;
    background: #e2e8f0;
    flex: 0.5;
}

.step-line.completed {
    background: var(--success);
}

.step-indicator.active ~ .step-line {
    background: var(--success);
}
</style>
@endsection
