@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row g-4">
        <!-- Main Checkout Form -->
        <div class="col-lg-7">
            <!-- Step Indicators -->
            <div class="d-flex justify-content-between mb-5">
                <div class="step-indicator active">
                    <div class="step-number">1</div>
                    <div class="step-label">Booking</div>
                </div>
                <div class="step-line"></div>
                <div class="step-indicator">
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

            <!-- Booking Form -->
            <form action="{{ route('front.checkout.step2', $shoe) }}" method="POST" class="bg-white p-4 rounded shadow-sm">
                @csrf
                <h4 class="mb-4">Booking</h4>

                <!-- Complete Name -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Complete Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
                </div>

                <!-- Email Address -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="type your email address" required>
                </div>

                <!-- Phone Number -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Phone Number</label>
                    <input type="tel" name="phone" class="form-control" placeholder="Enter your phone number" required>
                </div>

                <!-- Quantity -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Quantity</label>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-dark btn-sm rounded-circle" onclick="decrementQuantity()">−</button>
                        <input type="number" id="quantityInput" name="quantity" class="form-control text-center" value="1" min="1" style="width:60px; border-radius:8px" onchange="updateTotal()">
                        <button type="button" class="btn btn-success btn-sm rounded-circle" onclick="incrementQuantity()">+</button>
                    </div>
                </div>

                <!-- Promo Code -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Promo Code</label>
                    <div class="d-flex gap-2">
                        <input type="text" id="promoCodeInput" name="promo_code" class="form-control" placeholder="input the promo code">
                        <button type="button" class="btn btn-outline-primary" onclick="applyPromoCode()">Apply</button>
                    </div>
                    <small id="promoMessage" class="text-danger d-block mt-2"></small>
                </div>

                <!-- Size Selection (Hidden but required) -->
                <input type="hidden" name="size" value="45">
                <input type="hidden" id="promoDiscount" name="promo_discount" value="0">

                <!-- Summary Box -->
                <div class="bg-dark text-white p-4 rounded mb-4" style="border-radius: 12px;">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Sub Total</span>
                        <span id="subTotal">Rp {{ number_format($shoe->price ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Discount</span>
                        <span class="text-danger" id="discount">- Rp 0</span>
                    </div>
                    <hr style="background:#fff; opacity:0.3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Grand Total</h5>
                        <h4 class="mb-0" id="grandTotal" style="color: #a6ff00">Rp {{ number_format($shoe->price ?? 0, 0, ',', '.') }}</h4>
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
                        <small class="fw-bold" id="sidebarQuantity">1 Pcs</small>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <small class="text-muted">Shoe Size</small>
                        <small class="fw-bold">45</small>
                    </div>
                    <div class="d-flex justify-content-between">
                        <small class="text-muted">Grand Total</small>
                        <h6 class="mb-0" id="sidebarTotal" style="color: var(--success)">Rp {{ number_format($shoe->price ?? 0, 0, ',', '.') }}</h6>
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

.step-label {
    font-size: 12px;
    color: #64748b;
    text-align: center;
}

.step-indicator.active .step-label {
    color: var(--success);
    font-weight: 600;
}

.step-line {
    height: 2px;
    background: #e2e8f0;
    flex: 0.5;
}

.step-indicator.active ~ .step-line {
    background: var(--success);
}
</style>

<script>
const shoePrice = {{ $shoe->price ?? 0 }};

function formatCurrency(value) {
    return 'Rp ' + value.toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0});
}

function decrementQuantity() {
    const quantityInput = document.getElementById('quantityInput');
    quantityInput.value = Math.max(1, parseInt(quantityInput.value) - 1);
    updateTotal();
}

function incrementQuantity() {
    const quantityInput = document.getElementById('quantityInput');
    quantityInput.value = parseInt(quantityInput.value) + 1;
    updateTotal();
}

function updateTotal() {
    const quantity = parseInt(document.getElementById('quantityInput').value) || 1;
    const subTotal = shoePrice * quantity;
    const discount = parseInt(document.getElementById('promoDiscount').value) || 0;
    const grandTotal = subTotal - discount;

    // Update main form summary
    document.getElementById('subTotal').textContent = formatCurrency(subTotal);
    document.getElementById('discount').textContent = '- ' + formatCurrency(discount);
    document.getElementById('grandTotal').textContent = formatCurrency(grandTotal);

    // Update sidebar
    document.getElementById('sidebarQuantity').textContent = quantity + ' Pcs';
    document.getElementById('sidebarTotal').textContent = formatCurrency(grandTotal);
}

function applyPromoCode() {
    const promoCode = document.getElementById('promoCodeInput').value.trim();
    const messageEl = document.getElementById('promoMessage');
    
    if (!promoCode) {
        messageEl.textContent = 'Please enter a promo code';
        messageEl.className = 'text-danger d-block mt-2';
        return;
    }

    // Send promo code to server for validation
    fetch('{{ route("front.validate-promo") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ promo_code: promoCode })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('promoDiscount').value = data.discount;
            messageEl.textContent = '✓ Promo code applied! Discount: ' + formatCurrency(data.discount);
            messageEl.className = 'text-success d-block mt-2';
            updateTotal();
        } else {
            document.getElementById('promoDiscount').value = 0;
            messageEl.textContent = data.message || 'Invalid promo code';
            messageEl.className = 'text-danger d-block mt-2';
        }
    })
    .catch(error => {
        messageEl.textContent = 'Error validating promo code';
        messageEl.className = 'text-danger d-block mt-2';
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', updateTotal);
</script>
@endsection
