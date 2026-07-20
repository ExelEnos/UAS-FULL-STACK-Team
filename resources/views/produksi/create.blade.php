<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Produksi - LabaJajan</title>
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
                <div class="card card-custom p-4 bg-white" style="max-width: 900px;">
                    <h5 class="fw-bold mb-4 text-primary">Form Catat Produksi Baru</h5>

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <!-- Ringkasan Penjualan sebagai Acuan Produksi -->
                    <div class="alert alert-info border-start border-4 border-info d-flex align-items-center gap-3 mb-4 py-3">
                        <div class="fs-1">📊</div>
                        <div>
                            <strong class="d-block mb-1">Acuan Produksi — 30 Hari Terakhir</strong>
                            <div class="row g-2 small">
                                @php
                                    $produkPertama = $produk->first();
                                @endphp
                                @foreach($produk as $p)
                                    @php
                                        $data = $penjualan30Hari->get($p->id);
                                        $terjual = $data ? $data->total_terjual : 0;
                                        $transaksi = $data ? $data->kali_transaksi : 0;
                                        $ratarata = $transaksi > 0 ? round($terjual / $transaksi) : 0;
                                    @endphp
                                    <div class="col-sm-4 mb-1">
                                        <span class="fw-semibold">{{ $p->nama_produk }}</span><br>
                                        Terjual: <strong>{{ $terjual }} pcs</strong> ({{ $transaksi }}x transaksi)
                                        @if($transaksi > 0)
                                            <br><span class="text-muted">~{{ $ratarata }} pcs/transaksi</span>
                                        @endif
                                        <br>Stok saat ini: <span class="badge bg-{{ $p->stok > 0 ? 'success' : 'secondary' }}">{{ $p->stok }} pcs</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('produksi.store') }}" method="POST">
                        @csrf
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Jajanan yang Diproduksi</label>
                                <select name="produk_id" class="form-select" required>
                                    <option value="">-- Pilih Produk Jajanan --</option>
                                    @foreach($produk as $item)
                                        <option value="{{ $item->id }}">{{ $item->nama_produk }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Hasil Produksi (Pcs)</label>
                                <input type="number" name="jumlah_diproduksi" class="form-control" placeholder="Misal: 50" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Tanggal</label>
                                <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>

                        <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Pilih Bahan Baku yang Digunakan</h6>
                        <div class="alert alert-warning py-2 small">
                            Centang kotak "Gunakan" dan masukkan jumlah bahan yang kamu habiskan untuk memproduksi produk tersebut.
                        </div>

                        <div class="table-responsive mb-4">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th width="80px" class="text-center">Gunakan</th>
                                        <th>Nama Bahan</th>
                                        <th>Stok Saat Ini</th>
                                        <th width="220px">Jumlah Dipakai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bahanBaku as $index => $bahan)
                                    <tr>
                                        <td class="text-center">
                                            <!-- Hidden input untuk memastikan data terkirim seimbang ke backend -->
                                            <input type="hidden" name="bahan_baku_id[{{ $index }}]" value="{{ $bahan->id }}">
                                            <input class="form-check-input" type="checkbox" id="check-{{ $bahan->id }}">
                                        </td>
                                        <td>
                                            <label for="check-{{ $bahan->id }}" class="form-check-label fw-semibold">
                                                {{ $bahan->nama_bahan }}
                                            </label>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $bahan->stok }} {{ $bahan->satuan }}</span> 
                                            <span class="text-muted small">(@ Rp {{ number_format($bahan->harga_beli, 0, ',', '.') }} / {{ $bahan->satuan }})</span>
                                        </td>
                                        <td>
                                            <div class="input-group input-group-sm">
                                                <input type="number" name="jumlah_digunakan[{{ $index }}]" class="form-control" placeholder="0" min="0" value="0">
                                                <span class="input-group-text">{{ $bahan->satuan }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Belum ada data bahan baku. Silakan daftarkan bahan baku kamu terlebih dahulu.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">Simpan & Hitung HPP Otomatis</button>
                            <a href="/produksi" class="btn btn-secondary px-4">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>