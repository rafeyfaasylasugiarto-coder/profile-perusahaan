<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kedai Frozen Food - Laravel</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body>

    <!-- 1. HEADER & NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="#home">
                <i class="bi bi-shop"></i> Dapur Frozen Food (Laravel)
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#produk">Produk Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="#payment">Pembayaran</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- 2. HOME / HERO SECTION -->
    <section id="home" class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">Olahan Daging & Ikan Lezat & Higienis</h1>
            <p class="lead">Menyediakan Bakso Sapi, Otak-Otak Ikan, dan Rolade Premium Siap Saji!</p>
            <a href="#produk" class="btn btn-warning btn-lg fw-bold mt-3">Lihat Produk & Pesan</a>
        </div>
    </section>

    <!-- 3. PRODUK SECTION -->
    <section id="produk" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-bold mb-4">Produk Unggulan Kami</h2>
            <div class="row g-4">
                
                <!-- Bakso -->
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=500&q=80" class="card-img-top" alt="Bakso Sapi">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">Bakso Sapi Super (500gr)</h5>
                            <p class="card-text text-muted">Daging sapi asli, tekstur kenyal dan gurih alami. Isi 25 pcs per kemasan.</p>
                            <h6 class="text-danger fw-bold fs-5 mt-auto">Rp 45.000</h6>
                            <a href="https://wa.me/6281234567890?text=Halo%20saya%20mau%20pesan%20Bakso%20Sapi%20Super" target="_blank" class="btn btn-success mt-2">
                                <i class="bi bi-whatsapp"></i> Pesan via WA
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Otak-Otak -->
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="https://images.unsplash.com/photo-1534422298391-e4f8c172dddb?w=500&q=80" class="card-img-top" alt="Otak Otak">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">Otak-Otak Ikan Tenggiri</h5>
                            <p class="card-text text-muted">Terbuat dari ikan tenggiri segar dengan bumbu rempah khas pilihan.</p>
                            <h6 class="text-danger fw-bold fs-5 mt-auto">Rp 25.000</h6>
                            <a href="https://wa.me/6281234567890?text=Halo%20saya%20mau%20pesan%20Otak-Otak%20Ikan" target="_blank" class="btn btn-success mt-2">
                                <i class="bi bi-whatsapp"></i> Pesan via WA
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Rolade -->
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="https://images.unsplash.com/photo-1603048588665-791ca8aea617?w=500&q=80" class="card-img-top" alt="Rolade">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">Rolade Sapi / Ayam Spesial</h5>
                            <p class="card-text text-muted">Gulungan daging cincang dengan balutan telur tebal dan lezat.</p>
                            <h6 class="text-danger fw-bold fs-5 mt-auto">Rp 30.000</h6>
                            <a href="https://wa.me/6281234567890?text=Halo%20saya%20mau%20pesan%20Rolade%20Spesial" target="_blank" class="btn btn-success mt-2">
                                <i class="bi bi-whatsapp"></i> Pesan via WA
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 4. PEMBAYARAN -->
    <section id="payment" class="py-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-4">Metode Pembayaran & Pengiriman</h2>
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="p-4 border rounded shadow-sm">
                        <i class="bi bi-bank fs-1 text-primary mb-2"></i>
                        <h5>Transfer Bank</h5>
                        <p class="text-muted mb-1">BCA: 123-456-7890</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 border rounded shadow-sm">
                        <i class="bi bi-qr-code-scan fs-1 text-success mb-2"></i>
                        <h5>E-Wallet / QRIS</h5>
                        <p class="text-muted mb-1">Gopay / OVO / Dana / ShopeePay</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 border rounded shadow-sm">
                        <i class="bi bi-truck fs-1 text-warning mb-2"></i>
                        <h5>Pengiriman</h5>
                        <p class="text-muted mb-1">Gojek / Grab / Instant Courier</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. FOOTER -->
    <footer id="kontak" class="bg-dark text-white py-4 text-center">
        <div class="container">
            <p class="mb-1">&copy; 2026 Dapur Frozen Food. Built with Laravel.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>