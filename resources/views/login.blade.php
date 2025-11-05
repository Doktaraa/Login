<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | Toko Skincare Okta</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background-color: #FDF6FA;
}
.card {
    border-radius: 14px;
    border: none;
}
.card-header {
    background: linear-gradient(to right, #FBC7D4, #C3A1D1);
    color: white;
    border-radius: 14px 14px 0 0;
}
.btn-pink {
    background: linear-gradient(to right, #FBC7D4, #C3A1D1);
    color: white;
    border: none;
}
.btn-pink:hover {
    background: linear-gradient(to right, #F8A7C0, #B38EC1);
    color: white;
}
</style>
</head>
<body>

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="card shadow-lg">
<div class="card-header text-center fw-bold">
LOGIN TOKO SKINCARE OKTA
</div>

<div class="card-body">

@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form action="{{ route('login.process') }}" method="POST">
@csrf
<div class="mb-3">
<label class="fw-semibold">Username</label>
<input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
</div>
<div class="mb-3">
<label class="fw-semibold">Password</label>
<input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
</div>
<div class="d-grid">
<button type="submit" class="btn btn-pink fw-bold">Login</button>
</div>
</form>

</div>

<div class="card-footer text-center">
<small>Gunakan username: <b>admin</b> dan password: <b>12345</b></small>
</div>

</div>

</div>
</div>
</div>
</body>
</html>