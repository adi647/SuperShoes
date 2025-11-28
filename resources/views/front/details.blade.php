@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row g-4">
        <!-- Gallery Section -->
        <div class="col-lg-6">
            <div class="bg-white p-4 rounded shadow-sm">
                @php
                    $images = $shoe->photos->pluck('photo')->all();
                    $mainImg = $shoe->thumbnail ?: (count($images) ? $images[0] : null);
                @endphp
                <img id="mainImage" src="{{ $mainImg ? (\Illuminate\Support\Str::startsWith($mainImg, ['http://','https://']) ? $mainImg : asset('storage/'.$mainImg)) : 'https://via.placeholder.com/600x500?text='.urlencode($shoe->name) }}" 
                     alt="{{ $shoe->name }}" class="img-fluid rounded w-100" style="height:400px; object-fit:cover">

                @if(count($images) > 1 || $mainImg)
                <div class="d-flex gap-2 mt-4 flex-wrap">
                    @if($shoe->thumbnail)
                    <img src="{{ \Illuminate\Support\Str::startsWith($shoe->thumbnail, ['http://','https://']) ? $shoe->thumbnail : asset('storage/'.$shoe->thumbnail) }}" 
                         class="gallery-thumb active" alt="thumb" onclick="document.getElementById('mainImage').src=this.src">
                    @endif
                    @foreach($images as $img)
                    <img src="{{ \Illuminate\Support\Str::startsWith($img, ['http://','https://']) ? $img : asset('storage/'.$img) }}" 
                         class="gallery-thumb" alt="thumb" onclick="document.getElementById('mainImage').src=this.src">
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        <!-- Product Info Section -->
        <div class="col-lg-6">
            <div class="bg-white p-4 rounded shadow-sm">
                <h1 class="mb-2">{{ $shoe->name }}</h1>
                <div class="mb-3">
                    <span class="text-warning">⭐ 4.5 (245 reviews)</span>
                    <span class="text-muted ms-2">{{ $shoe->stock ?? 0 }} in stock</span>
                </div>

                <div class="mb-3">
                    <span class="card-product-price" style="font-size:32px">Rp {{ number_format($shoe->price ?? 0, 0, ',', '.') }}</span>
                </div>

                <p class="text-muted mb-4">{{ $shoe->about ?? 'Premium quality shoes designed for comfort and style.' }}</p>

                <!-- Size Selector -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Select Size</label>
                    <div class="size-selector">
                        @php
                            $sizes = $shoe->sizes ?? [];
                        @endphp
                        @forelse($sizes as $size)
                        <button class="size-btn" onclick="this.classList.add('active'); document.querySelectorAll('.size-btn').forEach(btn => btn !== this && btn.classList.remove('active'))" data-size="{{ $size->size ?? '' }}">
                            {{ $size->size ?? 'OS' }}
                        </button>
                        @empty
                        <button class="size-btn active" data-size="OS">One Size</button>
                        @endforelse
                    </div>
                </div>

                <!-- Brand Info -->
                @if($shoe->brand)
                <div class="mb-4">
                    <label class="form-label fw-bold">Brand</label>
                    <p>{{ $shoe->brand->name }}</p>
                </div>
                @endif

                <!-- Category Info -->
                @if($shoe->category)
                <div class="mb-4">
                    <label class="form-label fw-bold">Category</label>
                    <a href="{{ route('front.category', $shoe->category) }}" class="btn btn-sm btn-outline-primary">{{ $shoe->category->name }}</a>
                </div>
                @endif

                <!-- Action Buttons -->
                <div class="d-flex gap-2">
                    <a href="{{ route('front.checkout', $shoe) }}" class="btn btn-success btn-lg flex-grow-1">
                        <i class="bi bi-cart"></i> Add to Cart
                    </a>
                    <button class="btn btn-outline-primary btn-lg" onclick="alert('Added to wishlist!')">
                        <i class="bi bi-heart"></i>
                    </button>
                </div>

                <div class="mt-4 p-3 bg-light rounded">
                    <small class="text-muted">
                        <i class="bi bi-truck"></i> Free shipping for orders over Rp 500.000<br>
                        <i class="bi bi-shield-check"></i> 100% authentic products<br>
                        <i class="bi bi-arrow-repeat"></i> 30-day return policy
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <div class="mt-5">
        <h2 class="section-title">Related Products</h2>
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
                    <span class="card-product-price">Rp {{ number_format($item->price ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
