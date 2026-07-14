<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - LabaJajan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background-color: #212529; color: white; padding-top: 20px; }
        .sidebar a { color: #adb5bd; text-decoration: none; display: block; padding: 10px 20px; }
        .sidebar a:hover { background-color: #343a40; color: white; }
        .card-custom { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Menu -->
            <div class="col-md-2 sidebar">
                <h4 class="text-center text-white mb-4 fw-bold">LabaJajan</h4>
                <hr>
                <a href="/" class="bg-primary text-white rounded mx-2 mb-2">📊 Dashboard</a>
                <a href="/bahan-baku" class="mx-2 mb-2">📦 Bahan Baku</a>
                <a href="/produk" class="mx-2 mb-2">🍕 Produk</a>
                <a href="/produksi" class="mx-2 mb-2">🛠️ Produksi HPP</a>
                <a href="/penjualan" class="mx-2 mb-2">💰 Catat Penjualan</a>
            </div>

            <!-- Konten Utama -->
            <div class="col-md-10 p-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Ringkasan Bisnis LabaJajan</h2>
                    <span class="badge bg-secondary p-2">Status Server: Aktif</span>
                </div>
                
                <!-- Baris Kartu Informasi -->
                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="card card-custom bg-white p-4">
                            <h6 class="text-muted">Total Varian Bahan</h6>
                            <h3>{{ $totalBahan }} Jenis</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-custom bg-white p-4">
                            <h6 class="text-muted">Total Varian Produk</h6>
                            <h3>{{ $totalProduk }} Menu</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-custom bg-success text-white p-4">
                            <h6>Total Omzet (Penjualan)</h6>
                            <h3>Rp {{ number_format($omzet, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-custom bg-primary text-white p-4">
                            <h6>Estimasi Laba Kotor</h6>
                            <h3>Rp {{ number_format($labaKotor, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                </div>

                <!-- Petunjuk Langkah Proyek -->
                <div class="card card-custom p-4">
                    <h5>Selamat Datang di Proyek Pertama Kamu! 🚀</h5>
                    <p class="text-muted">Struktur aplikasi LabaJajan berhasil terhubung ke MariaDB. Sekarang kamu bisa menavigasi menu menggunakan sidebar di sebelah kiri.</p>
                    <div class="alert alert-info">
                        <strong>Langkah Uji Coba:</strong> Masuk ke menu <strong>Bahan Baku</strong> di sebelah kiri untuk mulai memasukkan stok bahan makanan kamu!
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>