@extends('layouts.app')

@section('content')

<!-- BANNER HEADER HERO KONTAK KAMI -->
<div class="mb-5" style="position: relative; overflow: hidden; height: 260px; width: 100%;">
    <!-- Overlay Transparan Cokelat Kayu -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, rgba(74, 53, 37, 0.8), rgba(74, 53, 37, 0.9)); z-index: 2; pointer-events: none;"></div>

    <!-- Gambar Background Banner -->
    <img src="https://images.unsplash.com/photo-1534536281715-e28d76689b4d?q=80&w=1400&auto=format&fit=crop" alt="Kontak Freshfood Nusantara" class="w-100 d-block" style="height: 100%; object-fit: cover; object-position: center; position: relative; z-index: 1;">

    <!-- Teks Judul Banner -->
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 3; width: 100%; text-align: center; padding: 0 20px;">
        <h1 class="fw-bold text-white mb-2" style="font-size: clamp(1.8rem, 3.2vw, 2.8rem); text-shadow: 0 2px 5px rgba(0,0,0,0.6);">
            Kontak Kami
        </h1>
        <p class="text-light fw-normal mb-0" style="font-size: clamp(0.95rem, 1.4vw, 1.15rem); opacity: 0.95;">
            Kami siap melayani pertanyaan, pemesanan, dan kerja sama Anda
        </p>
    </div>
</div>

<!-- CONTAINER UTAMA -->
<div class="container py-2 mb-5">

    <!-- 1. BAGIAN ATAS: FORMULIR DI KIRI & FOTO + JAM OPERASIONAL DI KANAN -->
    <div class="row g-4 align-items-stretch mb-5">
        
        <!-- KOLOM KIRI: FORMULIR KIRIM PESAN -->
        <div class="col-lg-6">
            <div class="p-4 p-md-5 bg-white rounded shadow-sm border-0 h-100">
                <h4 class="fw-bold mb-4" style="color: #4A3525;">Kirim Pesan</h4>
                
                <form action="#" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Nama</label>
                        <input type="text" class="form-control py-2" placeholder="Nama Lengkap" required style="border-color: #D2B48C;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Email</label>
                        <input type="email" class="form-control py-2" placeholder="alamat@email.com" required style="border-color: #D2B48C;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small">Pesan</label>
                        <textarea class="form-control" rows="4" placeholder="Tuliskan pertanyaan atau kendala Anda..." required style="border-color: #D2B48C;"></textarea>
                    </div>
                    <button type="submit" class="btn fw-bold py-3 text-white w-100 rounded shadow-sm mt-2" style="background-color: #4A3525; border-color: #4A3525;">
                        <i class="bi bi-send-fill me-2"></i> Kirim Sekarang
                    </button>
                </form>
            </div>
        </div>

        <!-- KOLOM KANAN: FOTO PABRIK & KOTAK JAM OPERASIONAL -->
        <div class="col-lg-6 d-flex flex-column justify-content-between">
            <!-- Foto Pabrik / Perusahaan -->
           <!-- Foto Pabrik / Perusahaan -->
<div class="mb-3 shadow-sm rounded overflow-hidden flex-grow-1">
    <img src="{{ asset('images/pabrikFN.jpg') }}" alt="Pabrik Freshfood Nusantara" class="img-fluid w-100" style="object-fit: cover; height: 260px;">
</div>
            <!-- Kotak Jam Operasional di Bawah Foto -->
            <div class="p-4 bg-white rounded shadow-sm border-0">
                <h5 class="fw-bold mb-2" style="color: #4A3525;">Jam Operasional:</h5>
                <p class="text-secondary small mb-1">Senin - Jumat: 08:00 - 17:00 WIB</p>
                <p class="text-secondary small mb-0">Sabtu - Minggu: Tutup (Layanan Digital 24 Jam)</p>
            </div>
        </div>

    </div>

    <!-- 2. BAGIAN BAWAH: TIGA KOTAK INFORMASI KONTAK -->
    <div class="row g-4">
        
        <!-- Kotak 1: Alamat -->
        <div class="col-md-4">
            <div class="p-4 bg-white rounded shadow-sm border-0 h-100 text-center">
                <div class="rounded-circle mx-auto p-3 mb-3 text-white d-flex align-items-center justify-content-center" style="background-color: #4A3525; width: 55px; height: 55px;">
                    <i class="bi bi-geo-alt-fill fs-4"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color: #4A3525;">Alamat Kantor</h5>
                <p class="text-muted small mb-0" style="line-height: 1.6;">
                    Jl. Nusantara Kuliner No. 88, Jakarta Selatan, DKI Jakarta 12340
                </p>
            </div>
        </div>

        <!-- Kotak 2: Email Support -->
        <div class="col-md-4">
            <div class="p-4 bg-white rounded shadow-sm border-0 h-100 text-center">
                <div class="rounded-circle mx-auto p-3 mb-3 text-white d-flex align-items-center justify-content-center" style="background-color: #4A3525; width: 55px; height: 55px;">
                    <i class="bi bi-envelope-fill fs-4"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color: #4A3525;">Email Support</h5>
                <p class="text-muted small mb-0" style="line-height: 1.6;">
                    info@freshfoodnusantara.com<br>support@freshfoodnusantara.com
                </p>
            </div>
        </div>

        <!-- Kotak 3: WhatsApp / Telepon -->
        <div class="col-md-4">
            <div class="p-4 bg-white rounded shadow-sm border-0 h-100 text-center">
                <div class="rounded-circle mx-auto p-3 mb-3 text-white d-flex align-items-center justify-content-center" style="background-color: #4A3525; width: 55px; height: 55px;">
                    <i class="bi bi-whatsapp fs-4"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color: #4A3525;">WhatsApp / Telepon</h5>
                <p class="text-muted small mb-0" style="line-height: 1.6;">
                    +62 812-3456-7890<br>(021) 555-8899
                </p>
            </div>
        </div>

    </div>

</div>

@endsection