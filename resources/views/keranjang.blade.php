<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Keranjang Belanja | Toko Skincare Okta</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.navbar { background: linear-gradient(to right, #FBC7D4, #C3A1D1) !important; }
body { background-color: #FDF6FA; }
.btn-pink { background: linear-gradient(to right, #FBC7D4, #C3A1D1); color:white; border: none; }
.btn-pink:hover { background: linear-gradient(to right, #F8A7C0, #B38EC1); color: white; }
.btn-grey { background-color: #f0f0f0; border-color: #ddd; }
.btn-grey:hover { background-color: #e0e0e0; }
.icon-trash { width: 20px; height: 20px; }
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
<h2 class="text-center fw-bold">🛒 Keranjang Belanja Anda</h2>
<div class="row justify-content-center mt-4">
<div class="col-md-10">

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(empty($cartItems))
    <div class="alert alert-info text-center">
        Keranjang Anda masih kosong. <a href="{{ route('produk') }}">Mulai belanja!</a>
    </div>
@else
    <div class="card shadow-sm border-0" style="border-radius: 12px;">
    <div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-light">
        <tr>
            <th class="py-3 ps-4">Produk</th>
            <th></th>
            <th class="text-center">Kuantitas</th>
            <th class="text-center">Harga Satuan</th>
            <th class="text-center">Subtotal</th>
            <th class="text-center pe-4">Aksi</th>
        </tr>
        </thead>
        <tbody>
        
        @php $totalBelanja = 0; @endphp
        
        @foreach($cartItems as $id => $item)
            @php
                $subtotal = $item['data']['harga'] * $item['qty'];
                $totalBelanja += $subtotal;
            @endphp
            <tr>
                <td class="ps-4">
                    <img src="{{ asset($item['data']['foto']) }}" style="width: 70px; height: 70px; object-fit: cover; border-radius: 8px;">
                </td>
                <td class="fw-semibold">
                    {{ $item['data']['nama'] }}
                </td>
                <td class="text-center">{{ $item['qty'] }}</td>
                <td class="text-center">{{ formatRupiah($item['data']['harga']) }}</td>
                <td class="text-center fw-bold">{{ formatRupiah($subtotal) }}</td>
                <td class="text-center pe-4">
                    <a href="{{ route('keranjang.hapus', $id) }}" class="btn btn-sm btn-outline-danger" title="Hapus item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                            <path d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5zm-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5zM4.5 5.024l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06zm3 0l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06zm3 0l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06z"/>
                        </svg>
                    </a>
                </td>
            </tr>
        @endforeach

        </tbody>
    </table>
    </div>
    </div> <div class="row mt-4">
        <div class="col-md-6">
            <a href="{{ route('produk') }}" class="btn btn-grey">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                </svg>
                Lanjut Belanja
            </a>
        </div>
        <div class="col-md-6 text-end">
            <div class="d-flex justify-content-end align-items-center">
                <h4 class="me-3 mb-0">Total: <span class="fw-bold text-success">{{ formatRupiah($totalBelanja) }}</span></h4>
                <a href="{{ route('keranjang.checkout') }}" class="btn btn-pink btn-lg fw-bold">
                    Checkout Sekarang
                </a>
            </div>
        </div>
    </div>
@endif

</div>
</div>
</div>

</body>
</html>