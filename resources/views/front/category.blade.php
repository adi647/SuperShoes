@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-5">
        <h1 class="mb-0">{{ $category->name }}</h1>
        <p class="text-muted">{{ $shoes->total() }} products available</p>
    </div>

    <div class="product-grid mb-5">
        @foreach($shoes as $shoe)
        @php
            $photo = $shoe->thumbnail ?: optional($shoe->photos->first())->photo;
            $img = $photo ? (\Illuminate\Support\Str::startsWith($photo, ['http://','https://']) ? $photo : asset('storage/'.$photo)) : 'https://via.placeholder.com/400x300?text='.urlencode($shoe->name);
        @endphp
        <div class="card-product">
            <a href="{{ route('front.details', $shoe) }}" class="text-decoration-none">
                <img src="{{ $img }}" alt="{{ $shoe->name }}">
            </a>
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

    <!-- Pagination -->
    @if($shoes->hasPages())
    <nav class="d-flex justify-content-center mb-5">
        {{ $shoes->links('pagination::bootstrap-5') }}
    </nav>
    @endif

    <div class="mt-4 text-center">
        <a href="{{ route('front.index') }}" class="btn btn-outline-primary">Back to home</a>
    </div>
</div>
@endsection