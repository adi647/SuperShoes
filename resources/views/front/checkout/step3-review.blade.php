@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row g-4">
        <!-- Main Review Form -->
        <div class="col-lg-7">
            <!-- Step Indicators -->
            <div class="d-flex justify-content-between mb-5">
                <div class="step-indicator completed">
                    <div class="step-number">✓</div>
                    <div class="step-label">Booking</div>
                </div>
                <div class="step-line completed"></div>
                <div class="step-indicator completed">
                    <div class="step-number">✓</div>
                    <div class="step-label">Delivery</div>
                </div>
                <div class="step-line completed"></div>
                <div class="step-indicator active">
                    <div class="step-number">3</div>
                    <div class="step-label">Review</div>
                </div>
                <div class="step-line"></div>
                <div class="step-indicator">
                    <div class="step-number">4</div>
                    <div class="step-label">Payment</div>
                </div>
            </div>

            <form action="{{ route('front.checkout.step4', $shoe) }}" method="POST">
                @csrf

                <!-- Order Review -->
                <div class="accordion mb-4" id="reviewAccordion">
                    <!-- Your Order -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#orderCollapse">
                                <i class="bi bi-check-circle-fill text-success me-2"></i> Your Order
                            </button>
                        </h2>
                        <div id="orderCollapse" class="accordion-collapse collapse show" data-bs-parent="#reviewAccordion">
                            <div class="accordion-body">
                                <div class="d-flex justify-content-between mb-3">
                                    <div>
                                        <h6 class="mb-1">{{ $shoe->name }}</h6>
                                        <small class="text-muted">Brand: {{ optional($shoe->brand)->name ?? 'Nike Indonesia' }}</small>
                                    </div>
                                    <strong>Rp {{ number_format($shoe->price, 0, ',', '.') }}</strong>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between mb-2">
                                    <small>Price</small>
                                    <small>Rp {{ number_format($shoe->price, 0, ',', '.') }}</small>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <small>Quantity</small>
                                    <small>{{ session('booking_quantity') ?? '1' }} Pcs</small>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <small>Shoe Size</small>
                                    <small>45</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Customer -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#customerCollapse">
                                <i class="bi bi-check-circle-fill text-success me-2"></i> Customer
                            </button>
                        </h2>
                        <div id="customerCollapse" class="accordion-collapse collapse" data-bs-parent="#reviewAccordion">
                            <div class="accordion-body">
                                <div class="mb-2">
                                    <small class="text-muted">Name</small>
                                    <p class="mb-0">{{ session('booking_name') ?? 'Name' }}</p>
                                </div>
                                <div class="mb-2">
                                    <small class="text-muted">Phone No.</small>
                                    <p class="mb-0">{{ session('booking_phone') ?? '+62812345678' }}</p>
                                </div>
                                <div>
                                    <small class="text-muted">Email</small>
                                    <p class="mb-0">{{ session('booking_email') ?? 'email@example.com' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Details -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#paymentCollapse">
                                <i class="bi bi-circle me-2"></i> Payment Details
                            </button>
                        </h2>
                        <div id="paymentCollapse" class="accordion-collapse collapse" data-bs-parent="#reviewAccordion">
                            <div class="accordion-body">
                                <div class="d-flex justify-content-between mb-3">
                                    <span>Sub Total</span>
                                    <strong>Rp {{ number_format($shoe->price ?? 0, 0, ',', '.') }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-3">
                                    <span>Quantity</span>
                                    <strong>{{ session('booking_quantity') ?? '1' }} x</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-3">
                                    <span>Discount</span>
                                    <strong class="text-danger">- Rp 0</strong>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <strong>Grand Total</strong>
                                    <h5 class="mb-0" style="color: var(--success)">Rp {{ number_format(($shoe->price ?? 0) * (session('booking_quantity') ?? 1), 0, ',', '.') }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Continue Button -->
                <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill">
                    Confirm Now <i class="bi bi-arrow-right ms-2"></i>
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

.accordion-button::after {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%230b74de' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
}

.accordion-button:not(.collapsed)::after {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%230b74de' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 11l6-6 6 6'/%3e%3c/svg%3e");
}
</style>
@endsection
