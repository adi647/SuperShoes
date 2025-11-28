@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Success Header -->
    <div class="text-center mb-5">
        <div class="d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: var(--success); border-radius: 50%; margin-bottom: 20px;">
            <i class="bi bi-check-lg" style="font-size: 40px; color: #fff;"></i>
        </div>
        <h2 class="mb-2">Order Success!</h2>
        <p class="text-muted">Your order has been confirmed and is ready for processing</p>
    </div>

    <!-- Three Cards Layout -->
    <div class="row g-4 mb-5">
        <!-- Card 1: Order Finished -->
        <div class="col-lg-4">
            <div class="bg-white p-4 rounded shadow-sm h-100">
                <h5 class="mb-4">Order Finished</h5>

                <!-- Product Image -->
                <div class="mb-4 text-center">
                    @php
                        $photo = $shoe->thumbnail ?: optional($shoe->photos->first())->photo;
                        $img = $photo ? (\Illuminate\Support\Str::startsWith($photo, ['http://','https://']) ? $photo : asset('storage/'.$photo)) : 'https://via.placeholder.com/250x200?text='.urlencode($shoe->name);
                    @endphp
                    <img src="{{ $img }}" alt="{{ $shoe->name }}" style="max-width: 100%; max-height: 200px; object-fit: cover; border-radius: 8px;">
                </div>

                <!-- Product Info -->
                <h6 class="mb-2">New Shoes Coming!</h6>
                <p class="text-muted small mb-3">Kami akan memberikan penawaran spesial untuk produk unggulan order secara berkala</p>

                <!-- Booking ID -->
                <div class="mb-4 d-flex align-items-center gap-2">
                    <i class="bi bi-info-circle" style="font-size: 14px;"></i>
                    <div>
                        <small class="text-muted d-block">Booking ID</small>
                        <strong>{{ $booking_id ?? 'N/A' }}</strong>
                    </div>
                    <i class="bi bi-check-circle-fill text-success ms-auto"></i>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-2">
                    <button class="btn btn-success flex-grow-1 rounded-pill">Order More</button>
                    <button class="btn btn-dark flex-grow-1 rounded-pill">View Booking</button>
                </div>
            </div>
        </div>

        <!-- Card 2: Check My Order -->
        <div class="col-lg-4">
            <div class="bg-white p-4 rounded shadow-sm h-100 d-flex flex-column">
                <h5 class="mb-4">Check My Order</h5>

                <!-- Check Icon -->
                <div class="text-center mb-4" style="flex: 1; display: flex; align-items: center; justify-content: center;">
                    <div style="width: 120px; height: 120px; background: var(--success); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-check-lg" style="font-size: 60px; color: #fff;"></i>
                    </div>
                </div>

                <h6 class="text-center mb-2">Check My Order</h6>
                <p class="text-muted text-center small mb-4">What's your booking ID</p>

                <!-- Booking ID Input -->
                <div class="mb-3">
                    <input type="text" class="form-control" placeholder="What's your booking ID" value="CST002">
                </div>

                <!-- Phone Number Input -->
                <div class="mb-4">
                    <input type="tel" class="form-control" placeholder="What's your phone">
                </div>

                <!-- Find Booking Button -->
                <button class="btn btn-success btn-lg w-100 rounded-pill">Find Booking</button>

                <!-- Bottom Navigation -->
                <div class="d-flex justify-content-center gap-3 mt-4 pt-3 border-top">
                    <button class="btn btn-sm btn-link" style="color: #64748b;"><i class="bi bi-share"></i></button>
                    <button class="btn btn-sm btn-link" style="color: #64748b;"><i class="bi bi-heart"></i></button>
                    <button class="btn btn-sm btn-link" style="color: #64748b;"><i class="bi bi-printer"></i></button>
                    <button class="btn btn-sm btn-link" style="color: #64748b;"><i class="bi bi-download"></i></button>
                </div>
            </div>
        </div>

        <!-- Card 3: Booking Details -->
        <div class="col-lg-4">
            <div class="bg-white p-4 rounded shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">Booking Details</h5>
                    <button class="btn btn-link p-0" style="color: #64748b;"><i class="bi bi-three-dots-vertical"></i></button>
                </div>

                <!-- Your Order Section -->
                <div class="mb-4 pb-4 border-bottom">
                    <small class="text-muted fw-bold d-block mb-3">Your Order</small>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Brand</span>
                        <strong>{{ optional($shoe->brand)->name ?? 'Nike Indonesia' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Price</span>
                        <strong>Rp {{ number_format($shoe->price, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Quantity</span>
                        <strong>19 Pcs</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shoe Size</span>
                        <strong>45</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Grand Total</span>
                        <strong style="color: var(--success);">Rp 554.231.032</strong>
                    </div>
                </div>

                <!-- Checkout Details -->
                <div class="mb-4 pb-4 border-bottom">
                    <small class="text-muted fw-bold d-block mb-3">Checkout At</small>
                    <p class="mb-0">12 January 2048</p>
                </div>

                <!-- Status Section -->
                <div class="mb-4 pb-4 border-bottom">
                    <small class="text-muted fw-bold d-block mb-2">Status</small>
                    <div class="d-flex gap-2 flex-wrap">
                        <span class="badge" style="background: #fed7aa; color: #92400e;">PENDING</span>
                        <span class="badge" style="background: #a6ff00; color: #22c55e;">SUCCESS</span>
                    </div>
                </div>

                <!-- Customer Section -->
                <div>
                    <small class="text-muted fw-bold d-block mb-3">Customer</small>
                    <div class="mb-2">
                        <small class="text-muted d-block">Booking ID</small>
                        <strong>S5196204684283</strong>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted d-block">Name</small>
                        <strong>Anggis Setiawan</strong>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted d-block">Phone No.</small>
                        <strong>6289382826883</strong>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted d-block">Email</small>
                        <strong>anggis@yestiawan@gmail.com</strong>
                    </div>
                    <div>
                        <small class="text-muted d-block">Delivery to</small>
                        <strong>Rumah telor merpati no 7 batu baru nircosya, Bandung, 40291</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Continue Shopping Button -->
    <div class="row mb-5">
        <div class="col-lg-12 text-center">
            <a href="{{ route('front.index') }}" class="btn btn-primary btn-lg px-5">
                Continue Shopping
            </a>
        </div>
    </div>

    <!-- Related Products Section -->
    <div class="mb-5">
        <h3 class="section-title mb-4">You Might Also Like</h3>
        <div class="product-grid">
            @php
                $related = $shoe->category->shoes()->where('id', '!=', $shoe->id)->take(4)->get();
            @endphp
            @foreach($related as $item)
            @php
                $photo = $item->thumbnail ?: optional($item->photos->first())->photo;
                $img = $photo ? (\Illuminate\Support\Str::startsWith($photo, ['http://','https://']) ? $photo : asset('storage/'.$photo)) : 'https://via.placeholder.com/400x300?text='.urlencode($item->name);
            @endphp
            <div class="card-product">
                <a href="{{ route('front.details', $item) }}" class="text-decoration-none">
                    <img src="{{ $img }}" alt="{{ $item->name }}">
                </a>
                <div class="card-product-body">
                    <h6 class="card-product-title">{{ $item->name }}</h6>
                    <div class="small text-muted mb-2">{{ optional($item->brand)->name ?? 'Brand' }}</div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="card-product-price">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                        <a href="{{ route('front.checkout', $item) }}" class="btn btn-sm btn-success">Buy</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<style>
.badge {
    font-size: 12px;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 20px;
}
</style>
@endsection
