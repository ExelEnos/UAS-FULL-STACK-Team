<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penjualan - LabaJajan</title>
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
                <a href="/" class="mx-2 mb-2">📊 Dashboard</a>
                <a href="/bahan-baku" class="mx-2 mb-2">📦 Bahan Baku</a>
                <a href="/produk" class="mx-2 mb-2">🍕 Produk</a>
                <a href="/produksi" class="mx-2 mb-2">🛠️ Produksi HPP</a>
                <a href="/penjualan" class="bg-primary text-white rounded mx-2 mb-2">💰 Catat Penjualan</a>
                <a href="/biaya-operasional" class="mx-2 mb-2">💸 Biaya Operasional</a>
            </div>

            <!-- Konten Utama -->
            <div class="col-md-10 p-5">
                <div class="row">
                    <!-- Form Input Penjualan -->
                    <div class="col-md-4 mb-4">
                        <div class="card card-custom p-4 bg-white">
                            <h5 class="fw-bold mb-3 text-success">Catat Transaksi Baru</h5>
                            
                            @if(session('error'))
                                <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
                            @endif

                            <form action="{{ route('penjualan.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Pilih Jajanan</label>
                                    <select name="produk_id" class="form-select" required>
                                        <option value="">-- Pilih Menu Ready --</option>
                                        @foreach($produk as $item)
                                            <option value="{{ $item->id }}">{{ $item->nama_produk }} (Stok: {{ $item->stok }} pcs)</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Jumlah Terjual (Pcs)</label>
                                    <input type="number" name="jumlah_terjual" class="form-control" placeholder="Contoh: 5" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Tanggal Transaksi</label>
                                    <input type="date" name="tanggal_transaksi" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <button type="submit" class="btn btn-success w-100">Catat Penjualan</button>
                            </form>
                        </div>
                    </div>

                    <!-- Tabel Riwayat Penjualan -->
                    <div class="col-md-8">
                        <div class="card card-custom p-4 bg-white">
                            <h5 class="fw-bold mb-3">Laporan Riwayat Penjualan</h5>
                            
                            @if(session('success'))
                                <div class="alert alert-success py-2 small">{{ session('success') }}</div>
                            @endif

                            <table class="table table-striped table-bordered align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Nama Jajanan</th>
                                        <th>Jumlah</th>
                                        <th>Harga Satuan</th>
                                        <th>Total Pendapatan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($penjualan as $transaksi)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d M Y') }}</td>
                                        <td class="fw-semibold">{{ $transaksi->produk->nama_produk ?? 'Produk Dihapus' }}</td>
                                        <td>{{ $transaksi->jumlah_terjual }} Pcs</td>
                                        <td>Rp {{ number_format($transaksi->harga_satuan, 0, ',', '.') }}</td>
                                        <td class="text-success fw-bold">Rp {{ number_format($transaksi->total_pendapatan, 0, ',', '.') }}</td>
                                        <td>
                                            <form action="{{ route('penjualan.destroy', $transaksi->id) }}" method="POST" onsubmit="return confirm('Batalkan transaksi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">Batal</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-3">Belum ada transaksi penjualan dicatat hari ini.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>