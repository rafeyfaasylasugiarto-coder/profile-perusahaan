<?php

use Illuminate\Support\Facades\Route;
use App\Models\Produk;

// Halaman Home
Route::get('/', function () {
    return view('home');
});

// Halaman Tentang Kami
Route::get('/tentang-kami', function () {
    return view('tentang-kami');
});

// Halaman Produk (Menampilkan daftar produk dari database)
Route::get('/produk', function () {
    $produks = Produk::all();
    return view('produk', compact('produks'));
});

// Halaman Detail Produk & Form Pemesanan (Diperbarui agar mengambil data produk lengkap + gambar)
Route::get('/produk/{nama}', function ($nama) {
    // Cari produk di database berdasarkan nama yang diklik
    $produk = Produk::where('nama', urldecode($nama))->first();

    // Jika produk tidak ditemukan, kembalikan ke halaman produk
    if (!$produk) {
        return redirect('/produk');
    }

    return view('detail-produk', compact('produk'));
});

// Halaman Kontak
Route::get('/kontak', function () {
    return view('kontak');
});