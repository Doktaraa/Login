<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pembelian Berhasil | Toko Skincare Okta</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.navbar { background: linear-gradient(to right, #FBC7D4, #C3A1D1) !important; }
body { background-color: #FDF6FA; }
.btn-pink { background: linear-gradient(to right, #FBC7D4, #C3A1D1); color:white; border: none; }
.btn-pink:hover { background: linear-gradient(to right, #F8A7C0, #B38EC1); color: white; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">
<a class="navbar-brand fw-bold" href="{{ route('produk') }}">Toko Skincare Okta</a>
<div>
    <span class="navbar-text text-white me-3">Halo, <b>{{ session('username') }}</b></span>
    <a href="{{ route('logout') }}" class="btn btn-light btn-sm">Logout</a>
</div>
</div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            
            @if(isset($pesan))
                <img src="https://cdn-icons-png.flaticon.com/512/190/190411.png" width="150">
                <h1 class="mt-3">Pembelian Berhasil!</h1>
                
                <p class="lead">
                    Terima kasih, <b>{{ session('username') }}</b>.
                </p>
                <p>{{ $pesan }} Pesanan Anda akan segera kami proses.</p>
            @else
                <h1 class="mt-3">Oops!</h1>
                <p>Terjadi kesalahan pada proses checkout.</p>
            @endif

            <a href="{{ route('produk') }}" class="btn btn-pink mt-3">Belanja Produk Lain</a>

        </div>
    </div>
</div>

</body>
</html>