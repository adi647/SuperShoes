<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SuperShoes') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --primary:#0b74de; --success:#16a34a; --danger:#dc2626; --light:#f7fafc; --text:#0f172a; --muted:#64748b }
        body { font-family:'Inter',system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial; background:#f7fafc; color:#0f172a; line-height:1.6 }
        .navbar { background:#fff; border-bottom:1px solid #e2e8f0; box-shadow:0 1px 3px rgba(15,23,42,0.1) }
        .navbar-brand { font-weight:700; font-size:20px; letter-spacing:-0.5px }
        .search-bar { background:#f1f5f9; border:1px solid #e2e8f0; border-radius:50px; padding:8px 20px; display:flex; align-items:center; gap:10px }
        .search-bar input { background:transparent; border:0; outline:0; flex:1 }
        .search-bar button { background:var(--success); color:#fff; border:0; border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center; cursor:pointer }
        .carousel-hero { background:linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height:400px; position:relative; overflow:hidden }
        .carousel-item { border-radius:12px; overflow:hidden }
        .carousel-product { position:relative; background:#fff; border-radius:12px; overflow:hidden; display:flex; flex-direction:column; height:100% }
        .carousel-product-img-wrapper { position:relative; width:100%; aspect-ratio:4/3; overflow:hidden; background:#f1f5f9 }
        .carousel-product img { width:100%; height:100%; object-fit:contain; padding:10px; background:#fff }
        .carousel-product-info { padding:15px; flex:1; display:flex; flex-direction:column; justify-content:space-between }
        .carousel-product-info h5 { font-weight:700; margin-bottom:5px; font-size:15px; line-height:1.4 }
        .carousel-product-info .price { color:var(--primary); font-weight:700; font-size:18px }
        .card-product { border:0; border-radius:12px; box-shadow:0 6px 18px rgba(15,23,42,0.06); overflow:hidden; transition:transform 0.2s,box-shadow 0.2s; display:flex; flex-direction:column }
        .card-product:hover { transform:translateY(-4px); box-shadow:0 12px 24px rgba(15,23,42,0.12) }
        .card-product-img-wrapper { position:relative; width:100%; aspect-ratio:1/1; overflow:hidden; background:#f1f5f9 }
        .card-product img { width:100%; height:100%; object-fit:contain; padding:10px; background:#fff }
        .card-product-body { padding:15px; flex:1; display:flex; flex-direction:column; justify-content:space-between }
        .card-product-title { font-weight:700; margin-bottom:8px }
        .card-product-price { color:var(--primary); font-weight:700 }
        .badge-featured { background:var(--success); color:#fff; padding:6px 12px; border-radius:999px; font-size:12px; display:inline-block; margin-bottom:10px }
        .product-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(250px, 1fr)); gap:20px }
        @media (max-width: 768px) { .product-grid { grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:15px } }
        .section-title { font-size:28px; font-weight:700; margin-bottom:30px }
        .btn-primary { background:var(--primary); border-color:var(--primary); border-radius:8px }
        .btn-primary:hover { background:#0955a0; border-color:#0955a0 }
        .btn-success { background:var(--success); border-color:var(--success); border-radius:8px }
        .btn-success:hover { background:#15803d; border-color:#15803d }
        .form-control { border-radius:8px; border:1px solid #e2e8f0 }
        .form-control:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(11,116,222,0.1) }
        .size-selector { display:flex; gap:10px; flex-wrap:wrap }
        .size-btn { background:#f1f5f9; border:2px solid #e2e8f0; border-radius:8px; padding:8px 12px; cursor:pointer; transition:all 0.2s }
        .size-btn.active { background:var(--primary); color:#fff; border-color:var(--primary) }
        .gallery-thumb { width:60px; height:60px; object-fit:cover; border-radius:6px; border:2px solid transparent; cursor:pointer }
        .gallery-thumb.active { border-color:var(--primary) }
        .footer { background:#1e293b; color:#e2e8f0; padding:40px 0; margin-top:60px }
        .delivery-step { position:relative; padding-left:50px; margin-bottom:30px }
        .delivery-step::before { content:''; position:absolute; left:0; top:0; width:36px; height:36px; background:var(--light); border:3px solid var(--primary); border-radius:50%; display:flex; align-items:center; justify-content:center; color:var(--primary); font-weight:700 }
        .delivery-step.active::before { background:var(--primary); color:#fff }
        .swiper { overflow:hidden }
        .swiper-button-next, .swiper-button-prev { width:44px; height:44px; background:#fff; border-radius:50%; box-shadow:0 2px 8px rgba(15,23,42,0.1) }
        .swiper-button-next::after, .swiper-button-prev::after { font-size:16px; color:var(--primary); font-weight:700 }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="{{ route('front.index') }}"><i class="bi bi-shoe"></i> {{ config('app.name', 'SuperShoes') }}</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <form class="search-bar ms-auto me-3" action="{{ route('front.search') }}" method="GET">
        <i class="bi bi-search"></i>
        <input type="text" name="q" placeholder="Search product..." value="{{ request('q') }}">
        <button type="submit"><i class="bi bi-search"></i></button>
      </form>
      <div class="nav-item">
        <a href="{{ route('front.delivery') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-box"></i> Tracking</a>
      </div>
    </div>
  </div>
</nav>

<main class="py-4">
    @yield('content')
</main>

<footer class="footer">
  <div class="container">
    <div class="row mb-4">
      <div class="col-md-3">
        <h6 class="mb-3">{{ config('app.name', 'SuperShoes') }}</h6>
        <p class="small">Your premium shoe destination. Quality and style for every occasion.</p>
      </div>
      <div class="col-md-3">
        <h6 class="mb-3">Quick Links</h6>
        <ul class="list-unstyled small">
          <li><a href="{{ route('front.index') }}" class="text-decoration-none" style="color:#e2e8f0">Home</a></li>
          <li><a href="#" class="text-decoration-none" style="color:#e2e8f0">Categories</a></li>
          <li><a href="#" class="text-decoration-none" style="color:#e2e8f0">About</a></li>
        </ul>
      </div>
      <div class="col-md-3">
        <h6 class="mb-3">Support</h6>
        <ul class="list-unstyled small">
          <li><a href="#" class="text-decoration-none" style="color:#e2e8f0">Contact</a></li>
          <li><a href="#" class="text-decoration-none" style="color:#e2e8f0">FAQ</a></li>
          <li><a href="#" class="text-decoration-none" style="color:#e2e8f0">Returns</a></li>
        </ul>
      </div>
      <div class="col-md-3 text-end">
        <p class="small">&copy; {{ date('Y') }} {{ config('app.name', 'SuperShoes') }}. All rights reserved.</p>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</body>
</html>
