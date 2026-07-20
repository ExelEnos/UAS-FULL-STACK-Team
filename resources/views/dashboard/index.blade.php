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
                <a href="/biaya-operasional" class="mx-2 mb-2">💸 Biaya Operasional</a>
            </div>
            <!-- Konten Utama -->
            <div class="col-md-10 p-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Ringkasan Bisnis LabaJajan</h2>
                    <span class="badge bg-secondary p-2">Status Server: Aktif</span>
                </div>
                
                <!-- Baris Kartu Informasi -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="card card-custom bg-white p-4">
                            <h6 class="text-muted">Total Varian Bahan</h6>
                            <h3>{{ $totalBahan }} Jenis</h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card card-custom bg-white p-4">
                            <h6 class="text-muted">Total Varian Produk</h6>
                            <h3>{{ $totalProduk }} Menu</h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card card-custom bg-success text-white p-4">
                            <h6>Omzet (Penjualan)</h6>
                            <h3>Rp {{ number_format($omzet, 0, ',', '.') }}</h3>
                            <small class="text-white-50">HPP Terjual: Rp {{ number_format($hppTerjual, 0, ',', '.') }}</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card card-custom bg-warning text-dark p-4">
                            <h6>Laba Kotor</h6>
                            <h3>Rp {{ number_format($labaKotor, 0, ',', '.') }}</h3>
                            <small>Omzet - HPP</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card card-custom bg-danger text-white p-4">
                            <h6>Biaya Operasional</h6>
                            <h3>Rp {{ number_format($totalBiaya, 0, ',', '.') }}</h3>
                            <small class="text-white-50">Pengeluaran bulan ini</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card card-custom bg-primary text-white p-4">
                            <h6>Laba Bersih</h6>
                            <h3>Rp {{ number_format($labaBersih, 0, ',', '.') }}</h3>
                            <small class="text-white-50">Laba Kotor - Biaya</small>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>