<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// WAJIB ADA: Memulai session agar bisa login
session_start();

// Data Produk Skincare (Total 20)
// (Saya ubah harga dari 'Rp 85.000' menjadi angka 85000 agar bisa dihitung)
$daftarProduk = [
    1 => [ 'id' => 1, 'nama' => 'Serum Vitamin C Glow', 'harga' => 85000, 'foto' => 'img/serum.jpg', 'deskripsi' => 'Serum wajah dengan kandungan Vitamin C untuk mencerahkan dan meratakan warna kulit.' ],
    2 => [ 'id' => 2, 'nama' => 'Moisturizer Hydrating Gel', 'harga' => 95000, 'foto' => 'img/moisturizer.jpg', 'deskripsi' => 'Pelembab gel ringan yang cepat menyerap, cocok untuk kulit berminyak dan kombinasi.' ],
    3 => [ 'id' => 3, 'nama' => 'Sunscreen SPF 50 PA+++', 'harga' => 70000, 'foto' => 'img/sunscreen.jpg', 'deskripsi' => 'Tabir surya ringan yang tidak lengket, melindungi kulit dari sinar UVA dan UVB.' ],
    4 => [ 'id' => 4, 'nama' => 'Facial Wash Gentle Foam', 'harga' => 45000, 'foto' => 'img/facialwash.jpg', 'deskripsi' => 'Sabun pembersih wajah yang lembut, menjaga kelembapan dan menjaga skin barrier.' ],
    5 => [ 'id' => 5, 'nama' => 'Hydrating Toner', 'harga' => 65000, 'foto' => 'img/toner.jpg', 'deskripsi' => 'Toner untuk melembapkan kulit seketika setelah mencuci muka.' ],
    6 => [ 'id' => 6, 'nama' => 'Brightening Essence', 'harga' => 110000, 'foto' => 'img/essence.jpg', 'deskripsi' => 'Essence ringan untuk mencerahkan wajah kusam dan noda hitam.' ],
    7 => [ 'id' => 7, 'nama' => 'Anti-Aging Eye Cream', 'harga' => 130000, 'foto' => 'img/eyecream.jpg', 'deskripsi' => 'Krim mata untuk mengurangi kerutan halus dan lingkaran hitam.' ],
    8 => [ 'id' => 8, 'nama' => 'Clay Mask Purifying', 'harga' => 75000, 'foto' => 'img/claymask.jpg', 'deskripsi' => 'Masker lumpur untuk membersihkan pori-pori tersumbat dan komedo.' ],
    9 => [ 'id' => 9, 'nama' => 'Sheet Mask Aloe Vera', 'harga' => 15000, 'foto' => 'img/sheetmask.jpg', 'deskripsi' => 'Masker lembaran untuk menenangkan kulit iritasi dan kemerahan.' ],
    10 => [ 'id' => 10, 'nama' => 'Exfoliating Serum AHA/BHA', 'harga' => 120000, 'foto' => 'img/exfoliator.jpg', 'deskripsi' => 'Serum eksfoliasi untuk mengangkat sel kulit mati dan tekstur kulit.' ],
    11 => [ 'id' => 11, 'nama' => 'Acne Spot Treatment', 'harga' => 50000, 'foto' => 'img/acnespot.jpg', 'deskripsi' => 'Obat totol jerawat untuk meredakan radang dan mengempeskan jerawat.' ],
    12 => [ 'id' => 12, 'nama' => 'Cleansing Balm', 'harga' => 88000, 'foto' => 'img/balm.jpg', 'deskripsi' => 'Pembersih pertama (first cleanser) untuk meluruhkan makeup dan kotoran.' ],
    13 => [ 'id' => 13, 'nama' => 'Micellar Water', 'harga' => 35000, 'foto' => 'img/micellar.jpg', 'deskripsi' => 'Pembersih wajah ringan non-bilas untuk kotoran dan makeup tipis.' ],
    14 => [ 'id' => 14, 'nama' => 'Rosehip Face Oil', 'harga' => 150000, 'foto' => 'img/faceoil.jpg', 'deskripsi' => 'Minyak wajah untuk melembapkan, mengunci nutrisi, dan memperbaiki tekstur.' ],
    15 => [ 'id' => 15, 'nama' => 'Sleeping Lip Mask', 'harga' => 60000, 'foto' => 'img/lipmask.jpg', 'deskripsi' => 'Masker bibir untuk dipakai saat tidur, membuat bibir lembap dan cerah.' ],
    16 => [ 'id' => 16, 'nama' => 'Nourishing Hand Cream', 'harga' => 40000, 'foto' => 'img/handcream.jpg', 'deskripsi' => 'Krim tangan agar kulit tangan tidak kering dan kasar.' ],
    17 => [ 'id' => 17, 'nama' => 'Body Lotion Brightening', 'harga' => 55000, 'foto' => 'img/bodylotion.jpg', 'deskripsi' => 'Lotion tubuh untuk mencerahkan kulit badan dan melembapkan.' ],
    18 => [ 'id' => 18, 'nama' => 'Coffee Body Scrub', 'harga' => 70000, 'foto' => 'img/bodyscrub.jpg', 'deskripsi' => 'Lulur badan dengan aroma kopi untuk mengangkat sel kulit mati (daki).' ],
    19 => [ 'id' => 19, 'nama' => 'Gentle Shampoo', 'harga' => 90000, 'foto' => 'img/shampoo.jpg', 'deskripsi' => 'Shampo ringan tanpa SLS/SLES untuk membersihkan kulit kepala sensitif.' ],
    20 => [ 'id' => 20, 'nama' => 'Hydrating Conditioner', 'harga' => 95000, 'foto' => 'img/conditioner.jpg', 'deskripsi' => 'Kondisioner untuk melembutkan batang rambut agar mudah diatur.' ],
];

// Daftar pengguna yang valid
$validUsers = [
    'admin' => '12345',
    'okta' => 'okta123',
    'pembeli' => 'beli123',
];

// --- FUNGSI HELPER UNTUK MATA UANG ---
if (!function_exists('formatRupiah')) {
    function formatRupiah($angka) {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }
}


// --- RUTE PUBLIK ---
Route::get('/', fn() => view('welcome'))->name('beranda');
Route::get('/login', fn() => view('login'))->name('login');
Route::post('/login', function (Request $request) use ($validUsers) {
    $username = $request->username;
    $password = $request->password;
    if (array_key_exists($username, $validUsers) && $validUsers[$username] === $password) {
        session(['user_is_logged_in' => true, 'username' => $username]); 
        return redirect()->route('produk');
    }
    return back()->with('error', 'Username atau Password salah!');
})->name('login.process');

Route::get('/logout', function() {
    session()->forget('user_is_logged_in');
    session()->forget('username');
    session()->forget('cart');
    return redirect()->route('beranda');
})->name('logout');


// --- RUTE YANG DILINDUNGI (HARUS LOGIN) ---

// Halaman Daftar Produk
Route::get('/produk', function () use ($daftarProduk) {
    if (!session('user_is_logged_in')) return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu.');
    $produk = $daftarProduk;
    return view('produk', compact('produk'));
})->name('produk');

// Halaman Detail Produk (**TYPO DIPERBAIKI DI SINI**)
Route::get('/produk/{id}', function ($id) use ($daftarProduk) {
    if (!session('user_is_logged_in')) return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu.');
    if (!array_key_exists($id, $daftarProduk)) abort(404);
    $detail = $daftarProduk[$id];
    return view('detail', compact('detail'));
})->name('produk.detail');


// === RUTE KERANJANG BARU ===

// 1. Rute untuk MENAMBAH produk ke keranjang
Route::get('/keranjang/tambah/{id}', function ($id) use ($daftarProduk) {
    if (!session('user_is_logged_in')) return redirect()->route('login');
    if (!array_key_exists($id, $daftarProduk)) abort(404);

    $cart = session()->get('cart', []); 
    if (isset($cart[$id])) {
        $cart[$id]['qty']++;
    } else {
        $cart[$id] = [
            "data" => $daftarProduk[$id],
            "qty" => 1
        ];
    }
    session()->put('cart', $cart);
    return redirect()->route('produk')->with('success', 'Produk ditambahkan ke keranjang!');
})->name('keranjang.tambah');


// 2. Rute untuk MELIHAT halaman keranjang
Route::get('/keranjang', function () {
    if (!session('user_is_logged_in')) return redirect()->route('login');
    
    $cart = session()->get('cart', []);
    return view('keranjang', ['cartItems' => $cart]);
})->name('keranjang.index');


// 3. Rute untuk MENGHAPUS produk dari keranjang
Route::get('/keranjang/hapus/{id}', function ($id) {
    if (!session('user_is_logged_in')) return redirect()->route('login');

    $cart = session()->get('cart', []);
    if (isset($cart[$id])) {
        unset($cart[$id]);
    }
    
    session()->put('cart', $cart);
    return back()->with('success', 'Produk dihapus dari keranjang.');
})->name('keranjang.hapus');


// 4. Rute untuk CHECKOUT SEMUA keranjang
Route::get('/checkout-keranjang', function () {
    if (!session('user_is_logged_in')) return redirect()->route('login');

    $cart = session()->get('cart', []);
    if (empty($cart)) {
        return redirect()->route('produk')->with('error', 'Keranjang Anda kosong.');
    }
    
    session()->forget('cart');
    
    // Ini mengirim 'status_sukses' ke session
    return redirect()->route('pembelian.berhasil')->with('status_sukses', 'Pesanan Anda telah kami terima!');
})->name('keranjang.checkout');


// 5. Rute Halaman Sukses
Route::get('/pembelian-berhasil', function () {
    if (!session('user_is_logged_in')) return redirect()->route('login');
    
    // Ini mengecek 'status_sukses' dari session
    if (!session('status_sukses')) {
        return redirect()->route('produk');
    }
    
    // Ini mengirim 'status_sukses' sebagai variabel $pesan ke view
    return view('success', ['pesan' => session('status_sukses')]);
})->name('pembelian.berhasil');