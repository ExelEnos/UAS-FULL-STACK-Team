<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biaya Operasional - LabaJajan</title>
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
                <a href="/produksi" class="mx-2 mb-2">🛠️ Produksi HPP</a>
                <a href="/penjualan" class="mx-2 mb-2">💰 Catat Penjualan</a>
                <a href="/biaya-operasional" class="bg-primary text-white rounded mx-2 mb-2">💸 Biaya Operasional</a>
            </div>

            <div class="col-md-10 p-5">
                <div class="row">
                    <!-- Form Tambah Biaya -->
                    <div class="col-md-4 mb-4">
                        <div class="card card-custom p-4 bg-white">
                            <h5 class="fw-bold mb-3 text-danger">Catat Biaya Baru</h5>
                            <form action="{{ route('biaya-operasional.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nama Biaya</label>
                                    <input type="text" name="nama_biaya" class="form-control" placeholder="Contoh: Gas" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Jumlah Biaya (Rp)</label>
                                    <input type="number" name="jumlah_biaya" class="form-control" placeholder="Contoh: 50000" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Tanggal</label>
                                    <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Keterangan (Opsional)</label>
                                    <textarea name="keterangan" class="form-control" rows="2" placeholder="Misal: Biaya gas untuk produksi hari ini"></textarea>
                                </div>
                                <button type="submit" class="btn btn-danger w-100">Simpan Biaya</button>
                            </form>
                        </div>
                    </div>

                    <!-- Tabel Riwayat Biaya -->
                    <div class="col-md-8">
                        <div class="card card-custom p-4 bg-white">
                            <h5 class="fw-bold mb-3">Riwayat Biaya Operasional</h5>
                            @if(session('success'))
                                <div class="alert alert-success py-2 small">{{ session('success') }}</div>
                            @endif
                            <table class="table table-striped table-bordered align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Nama Biaya</th>
                                        <th>Jumlah Biaya</th>
                                        <th>Keterangan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($biayaOperasional as $biaya)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($biaya->tanggal)->format('d M Y') }}</td>
                                        <td class="fw-semibold">{{ $biaya->nama_biaya }}</td>
                                        <td class="text-danger fw-bold">Rp {{ number_format($biaya->jumlah_biaya, 0, ',', '.') }}</td>
                                        <td>{{ $biaya->keterangan ?? '-' }}</td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editBiaya{{ $biaya->id }}">Edit</button>
                                                <form action="{{ route('biaya-operasional.destroy', $biaya->id) }}" method="POST" onsubmit="return confirm('Hapus biaya ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit Biaya Operasional -->
                                    <div class="modal fade" id="editBiaya{{ $biaya->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('biaya-operasional.update', $biaya->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Biaya Operasional</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Nama Biaya</label>
                                                            <input type="text" name="nama_biaya" class="form-control" value="{{ $biaya->nama_biaya }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Jumlah Biaya (Rp)</label>
                                                            <input type="number" name="jumlah_biaya" class="form-control" value="{{ $biaya->jumlah_biaya }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Tanggal</label>
                                                            <input type="date" name="tanggal" class="form-control" value="{{ $biaya->tanggal }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Keterangan</label>
                                                            <textarea name="keterangan" class="form-control" rows="2">{{ $biaya->keterangan }}</textarea>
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
                                        <td colspan="5" class="text-center text-muted py-3">Belum ada biaya operasional dicatat.</td>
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

    @foreach($biayaOperasional as $biaya)
    <!-- Modal Edit Biaya Operasional -->
    <div class="modal fade" id="editBiaya{{ $biaya->id }}" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('biaya-operasional.update', $biaya->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Biaya Operasional</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Biaya</label>
                            <input type="text" name="nama_biaya" class="form-control" value="{{ $biaya->nama_biaya }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah Biaya (Rp)</label>
                            <input type="number" name="jumlah_biaya" class="form-control" value="{{ $biaya->jumlah_biaya }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ $biaya->tanggal }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="2">{{ $biaya->keterangan }}</textarea>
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
</body>
</html>
