<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - Freshfood Nusantara</title>
    <!-- Link Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #FDFBF7;">

    <!-- Navbar Navigation Header -->
    <nav class="navbar navbar-expand-lg sticky-top shadow-sm" style="background-color: #4A3525;">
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

    <!-- Konten Detail & Form Pemesanan -->
    <div class="container my-5">
        <div class="mb-4">
            <a href="/produk" class="btn btn-secondary btn-sm" style="background-color: #4A3525; border: none;">&larr; Kembali ke Produk</a>
        </div>

        <div class="card shadow-sm p-4 border-0" style="background-color: #FFFFFF; border-radius: 12px;">
            <div class="row align-items-center">
                
                <!-- Kolom Kiri: Gambar Asli & Info Produk -->
                <div class="col-md-5 text-center mb-4 mb-md-0">
                    <div class="p-3 border rounded shadow-sm" style="background-color: #F8F4EF; border-color: #D2B48C !important;">
                        <!-- GAMBAR PRODUK DIAMBIL LANGSUNG DARI DATABASE -->
                        <img src="{{ asset($produk->gambar) }}" alt="{{ $produk->nama }}" class="img-fluid rounded shadow-sm mb-3" style="height: 220px; object-fit: cover; width: 100%;">
                        
                        <h3 class="fw-bold mb-2" style="color: #4A3525;">{{ $produk->nama }}</h3>
                        <p class="text-muted small mb-2">{{ $produk->deskripsi }}</p>
                        <h4 class="fw-bold" style="color: #4A3525;">Rp {{ number_format($produk->harga, 0, ',', '.') }}</h4>
                    </div>
                </div>

                <!-- Kolom Kanan: Form Pemesanan -->
                <div class="col-md-7">
                    <h4 class="fw-bold mb-3" style="color: #4A3525;">Formulir Pemesanan</h4>
                    
                    <form onsubmit="tampilkanNotifikasi(event)">
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="color: #4A3525;">Nama Pemesan</label>
                            <input type="text" class="form-control" id="namaPemesan" placeholder="Masukkan nama Anda" required style="border-color: #D2B48C;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="color: #4A3525;">Jumlah Pembelian (Pack)</label>
                            <input type="number" class="form-control" id="jumlahPesan" value="1" min="1" required style="border-color: #D2B48C;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="color: #4A3525;">Metode Pembayaran</label>
                            <select class="form-select" id="metodeBayar" style="border-color: #D2B48C;">
                                <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                                <option value="E-Wallet (QRIS / Mandiri)">E-Wallet (QRIS / Mandiri)</option>
                                <option value="COD (Bayar di Tempat)">COD (Bayar di Tempat)</option>
                            </select>
                        </div>

                        <button type="submit" class="btn text-white w-100 fw-bold py-2 mt-2" style="background-color: #4A3525;">
                            Konfirmasi & Bayar Sekarang
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- Script JavaScript Notifikasi Pop-up Sukses -->
    <script>
        function tampilkanNotifikasi(event) {
            event.preventDefault();

            let nama = document.getElementById('namaPemesan').value;
            let jumlah = document.getElementById('jumlahPesan').value;
            let metode = document.getElementById('metodeBayar').value;

            alert("Terima kasih, " + nama + "! Pesanan " + "{{ $produk->nama }}" + " sebanyak " + jumlah + " pack berhasil dibuat.\nMetode Pembayaran: " + metode + ".\nSilakan selesaikan pembayaran Anda.");

            window.location.href = "/produk";
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>