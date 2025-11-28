@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Featured Products Carousel -->
    @if($featured && $featured->count() > 0)
    <div class="mb-5">
        <h2 class="section-title">Fresh From Great Designers</h2>
        <div class="swiper">
            <div class="swiper-wrapper">
                @foreach($featured as $shoe)
                @php
                    $photo = $shoe->thumbnail ?: optional($shoe->photos->first())->photo;
                    $img = $photo ? (\Illuminate\Support\Str::startsWith($photo, ['http://','https://']) ? $photo : asset('storage/'.$photo)) : 'https://via.placeholder.com/500x400?text='.urlencode($shoe->name);
                @endphp
                <div class="swiper-slide">
                    <div class="carousel-product">
                        <div class="carousel-product-img-wrapper">
                            <a href="{{ route('front.details', $shoe) }}">
                                <img src="{{ $img }}" alt="{{ $shoe->name }}">
                            </a>
                        </div>
                        <div class="carousel-product-info">
                            <div class="badge-featured">Featured</div>
                            <h5 class="carousel-product-title">{{ $shoe->name }}</h5>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="carousel-product-price">Rp {{ number_format($shoe->price ?? 0, 0, ',', '.') }}</span>
                                <a href="{{ route('front.checkout', $shoe) }}" class="btn btn-sm btn-success">Buy Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
    </div>
    @endif

    <!-- Latest Products Grid -->
    <div class="mb-5">
        <h2 class="section-title">Our Featured Collections</h2>
        <div class="product-grid">
            @foreach($shoes as $shoe)
            @php
                $photo = $shoe->thumbnail ?: optional($shoe->photos->first())->photo;
                $img = $photo ? (\Illuminate\Support\Str::startsWith($photo, ['http://','https://']) ? $photo : asset('storage/'.$photo)) : 'https://via.placeholder.com/400x300?text='.urlencode($shoe->name);
            @endphp
            <div class="card-product">
                <div class="card-product-img-wrapper">
                    <a href="{{ route('front.details', $shoe) }}" class="text-decoration-none">
                        <img src="{{ $img }}" alt="{{ $shoe->name }}">
                    </a>
                </div>
                <div class="card-product-body">
                    <h6 class="card-product-title">{{ $shoe->name }}</h6>
                    <div class="small text-muted mb-2">{{ optional($shoe->brand)->name ?? 'Brand' }}</div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="card-product-price">Rp {{ number_format($shoe->price ?? 0, 0, ',', '.') }}</span>
                        <small class="text-muted">⭐ 4.5</small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Categories Section -->
    <div class="mb-5">
        <h2 class="section-title">Browse Categories</h2>
        <div class="row">
            @foreach($categories as $category)
            <div class="col-md-4 mb-4">
                <a href="{{ route('front.category', $category) }}" class="text-decoration-none">
                    <div class="card-product">
                        <div style="background:linear-gradient(135deg, #667eea 0%, #764ba2 100%); height:150px; display:flex; align-items:center; justify-content:center">
                            <h5 class="text-white text-center">{{ $category->name }}</h5>
                        </div>
                        <div class="card-product-body text-center">
                            <small class="text-muted">{{ $category->shoes()->count() }} items</small>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>

<script>
const swiper = new Swiper('.swiper', {
    loop: true,
    spaceBetween: 20,
    autoplay: { delay: 5000 },
    pagination: { el: '.swiper-pagination' },
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    breakpoints: {
        640: { slidesPerView: 1 },
        768: { slidesPerView: 2 },
        1024: { slidesPerView: 3 },
    }
});
</script>
@endsection