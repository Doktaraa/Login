<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Produk | Toko Skincare Okta</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.navbar { background: linear-gradient(to right, #FBC7D4, #C3A1D1) !important; }
body { background-color: #FDF6FA; }
.card { border-radius: 12px; border: none; }
.btn-pink { background: linear-gradient(to right, #FBC7D4, #C3A1D1); color:white; border: none; }
.btn-pink:hover { background: linear-gradient(to right, #F8A7C0, #B38EC1); color: white; }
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
<a class="navbar-brand fw-bold" href="{{ route('beranda') }}">Toko Skincare Okta</a>
<div>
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
</div>
</div>
</nav>

<div class="container mt-5">

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<h2 class="text-center fw-bold">Daftar Produk Skincare</h2>
<div class="row justify-content-center mt-4">

@foreach($produk as $item)
<div class="col-md-3">
<div class="card shadow-sm mb-4">
<img src="{{ asset($item['foto']) }}" class="card-img-top" style="height:200px; object-fit:cover;">
<div class="card-body text-center">
<h5>{{ $item['nama'] }}</h5>
<p class="text-muted">{{ formatRupiah($item['harga']) }}</p>
<a class="btn btn-pink" href="{{ route('keranjang.tambah', $item['id']) }}">Tambah ke Keranjang</a>
<a class="btn btn-link btn-sm mt-1" href="{{ route('produk.detail', $item['id']) }}">Lihat Detail</a>
</div>
</div>
</div>
@endforeach

</div>
</div>

</body>
</html>