@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row g-4">
        <!-- Booking Form -->
        <div class="col-lg-8">
            <div class="bg-white p-4 rounded shadow-sm">
                <h2 class="mb-4">Booking Details</h2>

                <form action="{{ route('front.save_order') }}" method="POST">
                    @csrf

                    <!-- Product Info -->
                    <div class="mb-4 p-3 bg-light rounded">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6>{{ $shoe->name }}</h6>
                                <small class="text-muted">{{ optional($shoe->brand)->name ?? 'Brand' }}</small>
                            </div>
                            <strong>Rp {{ number_format($shoe->price ?? 0, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <!-- Quantity -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Quantity</label>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-outline-secondary" onclick="document.querySelector('input[name=quantity]').value = Math.max(1, parseInt(document.querySelector('input[name=quantity]').value) - 1)">−</button>
                            <input type="number" name="quantity" class="form-control text-center" value="1" min="1" style="width:80px">
                            <button type="button" class="btn btn-outline-secondary" onclick="document.querySelector('input[name=quantity]').value = parseInt(document.querySelector('input[name=quantity]').value) + 1">+</button>
                        </div>
                    </div>

                    <!-- Size Selection -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Size</label>
                        <div class="size-selector">
                            @php $sizes = $shoe->sizes ?? []; @endphp
                            @forelse($sizes as $size)
                            <input type="radio" name="size" value="{{ $size->size ?? 'OS' }}" id="size{{ $size->id ?? 0 }}" class="d-none">
                            <label for="size{{ $size->id ?? 0 }}" class="size-btn" onclick="document.getElementById('size{{ $size->id ?? 0 }}').checked=true">
                                {{ $size->size ?? 'OS' }}
                            </label>
                            @empty
                            <input type="radio" name="size" value="OS" id="size_os" class="d-none" checked>
                            <label for="size_os" class="size-btn active">One Size</label>
                            @endforelse
                        </div>
                    </div>

                    <!-- Customer Name -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                    </div>

                    <!-- Phone -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Phone Number</label>
                        <input type="tel" name="phone" class="form-control" placeholder="+62812345678" required>
                    </div>

                    <!-- Promo Code -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Promo Code (Optional)</label>
                        <div class="input-group">
                            <input type="text" name="promo_code" class="form-control" placeholder="Enter promo code">
                            <button type="button" class="btn btn-outline-secondary" onclick="alert('Promo code applied!')">Apply</button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100">Continue to Payment</button>
                </form>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="bg-white p-4 rounded shadow-sm sticky-top" style="top:100px">
                <h5 class="mb-4">Order Summary</h5>

                <div class="mb-3 d-flex justify-content-between">
                    <span>Product Price</span>
                    <strong id="subtotal">Rp {{ number_format($shoe->price ?? 0, 0, ',', '.') }}</strong>
                </div>

                <div class="mb-3 d-flex justify-content-between">
                    <span>Quantity</span>
                    <strong id="qty">1</strong>
                </div>

                <div class="mb-3 d-flex justify-content-between">
                    <span>Shipping Cost</span>
                    <strong id="shipping">Rp 50.000</strong>
                </div>

                <div class="mb-3 d-flex justify-content-between">
                    <span>Discount</span>
                    <strong class="text-success" id="discount">- Rp 0</strong>
                </div>

                <hr>

                <div class="d-flex justify-content-between mb-4">
                    <strong>Total</strong>
                    <strong class="card-product-price" style="font-size:20px" id="total">Rp {{ number_format(($shoe->price ?? 0) + 50000, 0, ',', '.') }}</strong>
                </div>

                <div class="p-3 bg-light rounded small text-muted">
                    <i class="bi bi-info-circle"></i> Free shipping for orders over Rp 500.000
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const price = {{ $shoe->price ?? 0 }};
const shipping = 50000;

document.querySelector('input[name=quantity]').addEventListener('change', updateTotal);
document.querySelectorAll('input[name=quantity]').forEach(el => el.addEventListener('input', updateTotal));

function updateTotal() {
    const qty = parseInt(document.querySelector('input[name=quantity]').value) || 1;
    const subtotal = price * qty;
    const total = subtotal + shipping;
    
    document.getElementById('qty').textContent = qty;
    document.getElementById('subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID', {minimumFractionDigits: 0});
    document.getElementById('total').textContent = 'Rp ' + total.toLocaleString('id-ID', {minimumFractionDigits: 0});
}
</script>
@endsection
