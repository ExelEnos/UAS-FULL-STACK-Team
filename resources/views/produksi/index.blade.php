<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produksi - LabaJajan</title>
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
            <div class="col-md-2 sidebar">
                <h4 class="text-center text-white mb-4 fw-bold">LabaJajan</h4>
                <hr>
                <a href="/" class="mx-2 mb-2">📊 Dashboard</a>
                <a href="/bahan-baku" class="mx-2 mb-2">📦 Bahan Baku</a>
                <a href="/produk" class="mx-2 mb-2">🍕 Produk</a>
                <a href="/produksi" class="bg-primary text-white rounded mx-2 mb-2">🛠️ Produksi HPP</a>
                <a href="/penjualan" class="mx-2 mb-2">💰 Catat Penjualan</a>
                <a href="/biaya-operasional" class="mx-2 mb-2">💸 Biaya Operasional</a>
            </div>

            <div class="col-md-10 p-5">
                <div class="card card-custom p-4 bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold m-0">Riwayat Catatan Produksi</h5>
                        <a href="{{ route('produksi.create') }}" class="btn btn-primary">+ Catat Produksi Baru</a>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <!-- Ringkasan PER PRODUK (bukan global) -->
                    @forelse($ringkasanProduk as $r)
                    <div class="border rounded p-3 mb-3 bg-light">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <strong class="fs-6">{{ $r->nama }}</strong>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted">Diproduksi</small>
                                <span class="d-block fw-bold">{{ $r->total_produksi }} pcs</span>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted">Terjual</small>
                                <span class="d-block fw-bold">{{ $r->total_terjual }} pcs</span>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted">Stok Saat Ini</small>
                                <span class="d-block fw-bold @if($r->stok > 0) text-success @else text-secondary @endif">
                                    {{ $r->stok }} pcs
                                </span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="alert alert-info">Belum ada data produksi.</div>
                    @endforelse

                    <table class="table table-striped table-bordered align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Tanggal</th>
                                <th>Jajanan</th>
                                <th>Jumlah Diproduksi</th>
                                <th>Total Modal Bahan</th>
                                <th>HPP per Unit</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($produksi as $item)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                                <td class="fw-semibold">{{ $item->produk->nama_produk ?? 'Produk Dihapus' }}</td>
                                <td>{{ $item->jumlah_diproduksi }} Pcs</td>
                                <td>Rp {{ number_format($item->total_modal_bahan, 0, ',', '.') }}</td>
                                <td class="text-primary fw-bold">Rp {{ number_format($item->hpp_per_unit, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <form action="{{ route('produksi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan produksi ini? Stok bahan baku akan dikembalikan dan stok produk akan dikurangi.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">Belum ada riwayat produksi harian.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>