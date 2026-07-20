<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk - LabaJajan</title>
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
                <a href="/produk" class="bg-primary text-white rounded mx-2 mb-2">🍕 Produk</a>
                <a href="/produksi" class="mx-2 mb-2">🛠️ Produksi HPP</a>
                <a href="/penjualan" class="mx-2 mb-2">💰 Catat Penjualan</a>
                <a href="/biaya-operasional" class="mx-2 mb-2">💸 Biaya Operasional</a>
            </div>

            <!-- Konten Utama -->
            <div class="col-md-10 p-5">
                <div class="row">
                    <!-- Form Tambah Produk -->
                    <div class="col-md-4 mb-4">
                        <div class="card card-custom p-4 bg-white">
                            <h5 class="fw-bold mb-3 text-primary">Tambah Jajanan Baru</h5>
                            <form action="{{ route('produk.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Nama Jajanan</label>
                                    <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Risol Mayo" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Harga Jual per Pcs (Rp)</label>
                                    <input type="number" name="harga_jual" class="form-control" placeholder="Contoh: 3000" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Simpan Jajanan</button>
                            </form>
                        </div>
                    </div>

                    <!-- Tabel Daftar Produk -->
                    <div class="col-md-8">
                        <div class="card card-custom p-4 bg-white">
                            <h5 class="fw-bold mb-3">Daftar Menu Jajanan</h5>
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            <table class="table table-striped table-bordered align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Nama Jajanan</th>
                                        <th>Harga Jual</th>
                                        <th>HPP/Unit</th>
                                        <th>Sisa Stok</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($produk as $item)
                                    <tr>
                                        <td class="fw-semibold">{{ $item->nama_produk }}</td>
                                        <td>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                                        <td class="text-danger fw-semibold">Rp {{ number_format($item->hpp, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge {{ $item->stok > 0 ? 'bg-success' : 'bg-warning text-dark' }}">
                                                {{ $item->stok }} Pcs
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editProduk{{ $item->id }}">Edit</button>
                                                <form action="{{ route('produk.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit Produk -->
                                    <div class="modal fade" id="editProduk{{ $item->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('produk.update', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Produk</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Nama Jajanan</label>
                                                            <input type="text" name="nama_produk" class="form-control" value="{{ $item->nama_produk }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Harga Jual per Pcs (Rp)</label>
                                                            <input type="number" name="harga_jual" class="form-control" value="{{ $item->harga_jual }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-3">Belum ada varian jajanan. Yuk daftarkan produk pertamamu!</td>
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

    @foreach($produk as $item)
    <!-- Modal Edit Produk -->
    <div class="modal fade" id="editProduk{{ $item->id }}" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('produk.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Produk</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Jajanan</label>
                            <input type="text" name="nama_produk" class="form-control" value="{{ $item->nama_produk }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga Jual per Pcs (Rp)</label>
                            <input type="number" name="harga_jual" class="form-control" value="{{ $item->harga_jual }}" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endforeach

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>