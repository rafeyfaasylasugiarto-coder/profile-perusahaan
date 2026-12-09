@extends('layouts.app')

@section('content')

<!-- BANNER UTAMA DENGAN TEKS, TOMBOL DI TENGAH, & GRADASI PUTIH -->
<div class="mb-5" style="position: relative; overflow: hidden;">
    <!-- Efek gradasi putih lebih luas di bagian bawah -->
    <div style="position: absolute; bottom: 0; left: 0; width: 100%; height: 60%; background: linear-gradient(to bottom, rgba(253, 251, 247, 0) 0%, rgba(253, 251, 247, 0.4) 40%, rgba(253, 251, 247, 0.98) 100%); z-index: 2; pointer-events: none;"></div>

    <!-- Gambar Banner Utama -->
    <img src="{{ asset('images/banner.jpg') }}" alt="Banner Freshfood Nusantara" class="w-100 d-block" style="height: auto; position: relative; z-index: 1;">

    <!-- Konten Teks & Tombol di Tengah Banner -->
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 3; width: 100%; text-align: center; padding: 0 15px;">
        <h1 class="fw-bold text-dark mb-2" style="text-shadow: 0 2px 4px rgba(255,255,255,0.9); font-size: clamp(1.5rem, 3vw, 2.8rem);">
            Kelezatan Autentik Kuliner Nusantara
        </h1>
        <p class="text-secondary fw-semibold mb-4" style="text-shadow: 0 1px 2px rgba(255,255,255,0.9); font-size: clamp(0.9rem, 1.5vw, 1.2rem);">
            Nikmati berbagai pilihan frozen food berkualitas tinggi, higienis, dan kaya rasa di setiap gigitan.
        </p>
        <a href="{{ url('/produk') }}" class="btn btn-lg fw-bold px-5 py-3 rounded-pill shadow-lg" style="background-color: #4A3525; border-color: #4A3525; color: #FFFFFF;">
            <i class="bi bi-bag-heart-fill me-2"></i> Lihat Katalog Produk Lengkap
        </a>
    </div>
</div>

<!-- SECTION KEUNGGULAN -->
<div class="container py-4">
    <div class="row text-center g-4 mb-5">
        
        <div class="col-md-4">
            <div class="p-4 bg-white rounded shadow-sm border-0 h-100">
                <div class="text-success fs-1 mb-2" style="color: #4A3525 !important;"><i class="bi bi-shield-check"></i></div>
                <h5 class="fw-bold" style="color: #4A3525;">100% Halal & Higienis</h5>
                <p class="text-muted small mb-0">Dibuat dari daging sapi & ikan segar pilihan tanpa bahan pengawet.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-4 bg-white rounded shadow-sm border-0 h-100">
                <div class="text-success fs-1 mb-2" style="color: #4A3525 !important;"><i class="bi bi-truck"></i></div>
                <h5 class="fw-bold" style="color: #4A3525;">Pengiriman Cepat</h5>
                <p class="text-muted small mb-0">Aman sampai tujuan menggunakan layanan kurir Instant / Sameday.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-4 bg-white rounded shadow-sm border-0 h-100">
                <div class="text-success fs-1 mb-2" style="color: #4A3525 !important;"><i class="bi bi-patch-check"></i></div>
                <h5 class="fw-bold" style="color: #4A3525;">Rasa Terjamin</h5>
                <p class="text-muted small mb-0">Bumbu rempah khas Nusantara yang meresap sempurna di setiap gigitan.</p>
            </div>
        </div>

    </div>
</div>

@endsection