<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Beranda | Toko Skincare Okta</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #FDF6FA; }
.navbar { background: linear-gradient(to right, #FBC7D4, #C3A1D1) !important; }
.text-gradient { background: linear-gradient(to right, #F8A7C0, #B38EC1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; color: transparent; }
.btn-gradient { background: linear-gradient(to right, #FBC7D4, #C3A1D1); color: white; border: none; padding: 10px 20px; font-weight: bold; }
.btn-gradient:hover { background: linear-gradient(to right, #F8A7C0, #B38EC1); color: white; }
</style>
</head>
<body>

@php
    // Hitung total item unik di keranjang
    $cart = session()->get('cart', []);
    $totalItems = 0;
    foreach ($cart as $id => $details) {
        $totalItems += $details['qty'];
    }
@endphp

<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">
<a class="navbar-brand fw-bold text-white" href="{{ route('beranda') }}">Toko Skincare Okta</a>

<div>
    @if(session('user_is_logged_in'))
        <a href="{{ route('keranjang.index') }}" class="btn btn-outline-light btn-sm me-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart-fill" viewBox="0 0 16 16">
                <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
            </svg>
            @if($totalItems > 0)
                <span class="badge bg-danger ms-1">{{ $totalItems }}</span>
            @endif
        </a>
        <span class="navbar-text text-white me-3">Halo, <b>{{ session('username') }}</b></span>
        <a href="{{ route('logout') }}" class="btn btn-light btn-sm">Logout</a>
    @else
        <a href="{{ route('login') }}" class="btn btn-light">Login</a>
    @endif
</div>

</div>
</nav>

<div class="container text-center mt-5">
<h1 class="fw-bold text-gradient">Cantik itu mudah ✨</h1>
<p class="lead">Rawat kulitmu dengan perawatan terbaik dari kami.</p>
<img src="https://cdn-icons-png.flaticon.com/512/2965/2965879.png" width="200" class="my-3">
<div class="mt-4">
    <a href="{{ route('produk') }}" class="btn btn-gradient btn-lg">Lihat Produk Kami</a>
</div>
</div>

</body>
</html>