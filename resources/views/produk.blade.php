<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk - Freshfood Nusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* 1. Definisi Keyframe Animasi Fade Down (Dari Atas ke Bawah) */
        @keyframes fadeDown {
            0% {
                opacity: 0;
                transform: translateY(-40px); /* Posisi awal sedikit di atas */
            }
            100% {
                opacity: 1;
                transform: translateY(0);    /* Posisi akhir normal */
            }
        }

        /* 2. Class Animasi Utama */
        .animate-fade-down {
            animation: fadeDown 0.8s ease-out forwards;
        }

        /* 3. Efek Hover Halus pada Card Produk */
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(74, 53, 37, 0.15) !important;
        }
    </style>
</head>
<body style="background-color: #FDFBF7;">

    <!-- Navbar dengan Animasi Slide Down -->
    <nav class="navbar navbar-expand-lg sticky-top shadow-sm animate-fade-down" style="background-color: #4A3525;">
        <div class="container">
            <a class="navbar-brand text-white fw-bold" href="/">Freshfood Nusantara</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white" href="/">Home</a>
                <a class="nav-link text-white" href="/tentang-kami">Tentang Kami</a>
                <a class="nav-link text-white active fw-bold" href="/produk">Produk Kami</a>
                <a class="nav-link text-white" href="/kontak">Kontak</a>
            </div>
        </div>
    </nav>

    <!-- Konten Daftar Produk -->
    <div class="container my-5">
        <!-- Header dengan Animasi Slide Down (Delayed) -->
        <div class="text-center mb-5 animate-fade-down" style="animation-delay: 0.2s;">
            <h2 style="color: #4A3525; font-weight: bold;">Daftar Produk Unggulan Freshfood Nusantara</h2>
            <p class="text-muted">Pilihan produk makanan beku dan siap saji berkualitas tinggi untuk keluarga.</p>
        </div>

        <div class="row">
            @foreach($produks as $index => $produk)
            <div class="col-md-4 mb-4">
                <!-- Card Produk dengan Animasi Slide Down & Delay Berurutan berdasarkan Loop Index -->
                <div class="card h-100 shadow-sm card-hover animate-fade-down" 
                     style="background-color: #FFFFFF; border-color: #D2B48C; animation-delay: {{ 0.3 + ($loop->index * 0.1) }}s;">
                    
                    <img src="{{ asset($produk->gambar) }}" class="card-img-top" alt="{{ $produk->nama }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold" style="color: #4A3525;">{{ $produk->nama }}</h5>
                        <p class="card-text text-muted" style="font-size: 14px;">{{ $produk->deskripsi }}</p>
                        <div class="mt-auto">
                            <p class="card-text fw-bold fs-5 mb-2" style="color: #4A3525;">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                            <span class="badge mb-3" style="background-color: #D2B48C; color: #4A3525;">Stok: {{ $produk->stok }}</span>
                            <a href="{{ url('/produk/' . urlencode($produk->nama)) }}" class="btn w-100 text-white fw-bold" style="background-color: #4A3525;">Beli Sekarang</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>