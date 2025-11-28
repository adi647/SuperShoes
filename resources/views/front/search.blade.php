@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="section-title mb-4">
        Search Results 
        @if($query)
        for "{{ $query }}"
        @endif
    </h2>

    @if(count($results) > 0)
        <div class="product-grid">
            @foreach($results as $shoe)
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
    @else
        <div class="text-center py-5">
            <i class="bi bi-search" style="font-size:64px; color:#cbd5e1"></i>
            <p class="text-muted mt-3">No products found</p>
            <a href="{{ route('front.index') }}" class="btn btn-primary">Back to Home</a>
        </div>
    @endif
</div>
@endsection
