@extends('layouts.app')

@section('content')

<!-- BANNER HEADER HERO (UKURAN & BENTUK PERSIS CONTOH FOTO) -->
<div class="mb-5" style="position: relative; overflow: hidden; height: 280px; width: 100%;">
    <!-- Overlay Gelap Transparan bertema Cokelat Kayu agar Teks Tampak Tajam -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, rgba(74, 53, 37, 0.75), rgba(74, 53, 37, 0.85)); z-index: 2; pointer-events: none;"></div>

    <!-- Gambar Background Makanan Siap Saji (Nuget, Kentang, Rolade) -->
    <img src="https://images.unsplash.com/photo-1562967914-608f82629710?q=80&w=1400&auto=format&fit=crop" alt="Makanan Siap Saji Freshfood Nusantara" class="w-100 d-block" style="height: 100%; object-fit: cover; object-position: center; position: relative; z-index: 1;">

    <!-- Teks Judul & Sub-judul Persis di Tengah Banner -->
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 3; width: 100%; text-align: center; padding: 0 20px;">
        <h1 class="fw-bold text-white mb-2" style="font-size: clamp(1.8rem, 3.2vw, 2.8rem); text-shadow: 0 2px 5px rgba(0,0,0,0.6);">
            Tentang Freshfood Nusantara
        </h1>
        <p class="text-light fw-normal mb-0" style="font-size: clamp(0.95rem, 1.4vw, 1.15rem); text-shadow: 0 1px 3px rgba(0,0,0,0.6); opacity: 0.95;">
            Komitmen kami dalam memberikan kualitas makanan siap saji terbaik untuk keluarga Anda
        </p>
    </div>
</div>

<!-- SECTION PROFIL PERUSAHAAN (LAYOUT DUA KOLOM DENGAN FOTO PRODUKSI/PABRIK HIGIENIS) -->
<div class="container py-2 mb-5">
    <div class="row align-items-center g-5">
        
        <!-- Kolom Kiri: Teks Profil Perusahaan -->
        <div class="col-lg-6">
            <h2 class="fw-bold mb-4" style="color: #4A3525; border-left: 5px solid #4A3525; padding-left: 15px;">
                Profil Perusahaan
            </h2>
            <p class="text-secondary mb-3" style="line-height: 1.8;">
                <strong>Freshfood Nusantara</strong> merupakan penyedia olahan makanan siap saji dan *frozen food* terdepan yang berfokus pada kualitas rasa, kehigienisan, dan kemudahan dalam penyajian sehari-hari.
            </p>
            <p class="text-secondary mb-0" style="line-height: 1.8;">
                Mulai dari nugget gurih, kentang renyah, rolade lezat, hingga aneka olahan daging dan ikan, semua produk kami diproses dengan standar keamanan tinggi tanpa bahan pengawet berbahaya.
            </p>
        </div>

        <!-- Kolom Kanan: Foto Pabrik/Dapur Produksi Makanan Higienis -->
        <div class="col-lg-6">
<div class="mb-3 shadow-sm rounded overflow-hidden flex-grow-1">
    <img src="{{ asset('images/pabrik.jpg') }}" alt="Pabrik Freshfood Nusantara" class="img-fluid w-100" style="object-fit: cover; height: 260px;">
</div>
        </div>

    </div>
</div>

<!-- SECTION VISI, MISI & NILAI UTAMA (KOTAK-KOTAK MODULAR) -->
<div class="container py-4 mb-5">
    <div class="row g-4">
        
        <!-- Kotak 1: VISI -->
        <div class="col-md-4">
            <div class="p-4 bg-white rounded shadow-sm border-0 h-100 position-relative overflow-hidden" style="border-top: 5px solid #4A3525 !important;">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle p-3 me-3 text-white d-flex align-items-center justify-content-center" style="background-color: #4A3525; width: 50px; height: 50px;">
                        <i class="bi bi-eye-fill fs-4"></i>
                    </div>
                    <h4 class="fw-bold mb-0" style="color: #4A3525;">Visi</h4>
                </div>
                <p class="text-muted mb-0" style="line-height: 1.7;">
                    Menjadi pilihan utama keluarga Indonesia dalam menyediakan olahan makanan siap saji yang praktis, higienis, dan kaya akan cita rasa.
                </p>
            </div>
        </div>

        <!-- Kotak 2: MISI -->
        <div class="col-md-4">
            <div class="p-4 bg-white rounded shadow-sm border-0 h-100 position-relative overflow-hidden" style="border-top: 5px solid #4A3525 !important;">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle p-3 me-3 text-white d-flex align-items-center justify-content-center" style="background-color: #4A3525; width: 50px; height: 50px;">
                        <i class="bi bi-bullseye fs-4"></i>
                    </div>
                    <h4 class="fw-bold mb-0" style="color: #4A3525;">Misi</h4>
                </div>
                <ul class="text-muted ps-3 mb-0" style="line-height: 1.7;">
                    <li class="mb-2">Menyajikan aneka *frozen food* bermutu tinggi tanpa bahan pengawet.</li>
                    <li class="mb-2">Menggunakan bahan olahan segar terbaik dari mitra lokal pilihan.</li>
                    <li>Menjamin kemudahan transaksi dan pengiriman cepat sampai di tangan konsumen.</li>
                </ul>
            </div>
        </div>

        <!-- Kotak 3: NILAI UTAMA -->
        <div class="col-md-4">
            <div class="p-4 bg-white rounded shadow-sm border-0 h-100 position-relative overflow-hidden" style="border-top: 5px solid #4A3525 !important;">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle p-3 me-3 text-white d-flex align-items-center justify-content-center" style="background-color: #4A3525; width: 50px; height: 50px;">
                        <i class="bi bi-gem fs-4"></i>
                    </div>
                    <h4 class="fw-bold mb-0" style="color: #4A3525;">Nilai Utama</h4>
                </div>
                <ul class="text-muted ps-3 mb-0" style="line-height: 1.7;">
                    <li class="mb-2"><strong>Kehigienisan:</strong> Terjamin bersih dan aman dikonsumsi.</li>
                    <li class="mb-2"><strong>Kepraktisan:</strong> Cepat dan mudah disajikan kapan saja.</li>
                    <li><strong>Kepuasan:</strong> Mengedepankan cita rasa nikmat untuk pelanggan.</li>
                </ul>
            </div>
        </div>

    </div>
</div>

@endsection