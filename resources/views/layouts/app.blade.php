<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freshfood Nusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
   <style>
        /* TEMA COKLAT KAYU TOTAL */
        :root {
            --wood-dark: #4A3525;      /* Coklat Tua Kayu */
            --wood-medium: #6B4E3D;    /* Coklat Kayu Sedang */
            --wood-light: #FDFBF7;     /* Krem Kayu / Background Utama */
            --wood-card: #F4EBE1;      /* Krem Kayu Sedang untuk Card/Kartu */
            --wood-border: #D7C4B7;    /* Garis Pinggir Coklat Lembut */
        }

        /* Latar belakang seluruh halaman */
        html, body {
            background-color: var(--wood-light) !important;
            color: #2C221E !important;
        }

        /* Navbar Coklat Tua Kayu */
        .navbar-custom {
            background: linear-gradient(135deg, #4A3525, #2E2016) !important;
            border-bottom: 2px solid #6B4E3D;
        }

        .brand-logo-fn {
            width: 38px;
            height: 38px;
            background: #FDFBF7;
            color: #4A3525;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 1.1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        /* Ubah SEMUA background putih/light bawaan Bootstrap jadi Krem Kayu */
        .bg-white, .bg-light, .card {
            background-color: var(--wood-card) !important;
            border-color: var(--wood-border) !important;
        }

        /* Ubah warna tombol & teks hijau lama ke Coklat Kayu */
        .btn-success, .btn-primary {
            background-color: #6B4E3D !important;
            border-color: #4A3525 !important;
            color: #ffffff !important;
        }
        .btn-success:hover, .btn-primary:hover {
            background-color: #5C4033 !important;
            border-color: #3D291D !important;
        }

        .text-success {
            color: #6B4E3D !important;
        }

        /* Footer Coklat Tua */
        footer {
            background-color: #2E2016 !important;
            color: #E6DFD5 !important;
        }

        /* ANIMASI TURUN DARI ATAS KE BAWAH */
        main {
            animation: slideDownFade 0.5s ease-out forwards;
        }

        @keyframes slideDownFade {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

   <!-- NAVBAR HEADER COKLAT KAYU -->
    <nav class="navbar navbar-expand-lg sticky-top shadow-sm" style="background-color: #4A3525;">
        <div class="container">
            <a class="navbar-brand text-white fw-bold d-flex align-items-center" href="{{ url('/') }}">
                <span class="badge bg-light text-dark me-2 px-2 py-1" style="font-size: 12px; border-radius: 4px;">FN</span> 
                Freshfood Nusantara
            </a>
            
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white fw-bold" href="{{ url('/') }}">Home</a>
                <a class="nav-link text-white" href="{{ url('/tentang-kami') }}">Tentang Kami</a>
                <a class="nav-link text-white" href="{{ url('/produk') }}">Produk Kami</a>
                <a class="nav-link text-white" href="{{ url('/kontak') }}">Kontak</a>
            </div>
        </div>
    </nav>

    <!-- CONTENT UTAMA -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="py-4 text-center mt-auto">
        <div class="container">
            <p class="mb-0">&copy; 2026 Freshfood Nusantara. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>