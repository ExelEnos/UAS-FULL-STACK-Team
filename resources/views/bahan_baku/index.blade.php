<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LabaJajan - Bahan Baku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12 mb-4">
                <a href="/" class="btn btn-secondary">← Kembali ke Dashboard</a>
            </div>
            
            <!-- Form Tambah Bahan -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white"><h5>Tambah Bahan Baku</h5></div>
                    <div class="card-body">
                        <form action="{{ route('bahan-baku.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nama Bahan</label>
                                <input type="text" name="nama_bahan" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Stok Awal</label>
                                <input type="number" name="stok" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Satuan</label>
                                <input type="text" name="satuan" class="form-control" placeholder="misal: gram, pcs" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Harga Beli (Rp)</label>
                                <input type="number" name="harga_beli" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Simpan Bahan</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tabel Data Bahan -->
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white"><h5>Daftar Bahan Baku</h5></div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Nama Bahan</th>
                                    <th>Stok</th>
                                    <th>Satuan</th>
                                    <th>Harga Beli</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bahanBaku as $bahan)
                                <tr>
                                    <td>{{ $bahan->nama_bahan }}</td>
                                    <td>{{ $bahan->stok }}</td>
                                    <td>{{ $bahan->satuan }}</td>
                                    <td>Rp {{ number_format($bahan->harga_beli, 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('bahan-baku.destroy', $bahan->id) }}" method="POST" onsubmit="return confirm('Hapus bahan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>