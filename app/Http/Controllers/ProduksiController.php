<?php

namespace App\Http\Controllers;

use App\Models\Produksi;
use App\Models\Produk;
use App\Models\BahanBaku;
use App\Models\ProduksiBahan;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProduksiController extends Controller
{
    public function index()
    {
        $produksi = Produksi::with('produk')->get();

        // Total produksi & penjualan per produk (untuk summary card)
        $produksiPerProduk = Produksi::selectRaw('produk_id, SUM(jumlah_diproduksi) as total_produksi')
            ->groupBy('produk_id')
            ->pluck('total_produksi', 'produk_id');

        $penjualanPerProduk = Penjualan::selectRaw('produk_id, SUM(jumlah_terjual) as total_terjual')
            ->groupBy('produk_id')
            ->pluck('total_terjual', 'produk_id');

        // Gabung data produk dengan total produksi & penjualan
        $ringkasanProduk = Produk::all()->map(function ($p) use ($produksiPerProduk, $penjualanPerProduk) {
            return (object) [
                'nama' => $p->nama_produk,
                'total_produksi' => $produksiPerProduk->get($p->id, 0),
                'total_terjual' => $penjualanPerProduk->get($p->id, 0),
                'stok' => $p->stok,
            ];
        })->filter(fn($r) => $r->total_produksi > 0);

        return view('produksi.index', compact('produksi', 'ringkasanProduk'));
    }

    public function create()
    {
        $produk = Produk::all();
        $bahanBaku = BahanBaku::all();

        // Ambil riwayat penjualan 30 hari terakhir sebagai acuan produksi
        $penjualan30Hari = Penjualan::where('tanggal_transaksi', '>=', Carbon::now()->subDays(30))
            ->selectRaw('produk_id, SUM(jumlah_terjual) as total_terjual, COUNT(*) as kali_transaksi')
            ->groupBy('produk_id')
            ->get()
            ->keyBy('produk_id');

        return view('produksi.create', compact('produk', 'bahanBaku', 'penjualan30Hari'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required',
            'tanggal' => 'required|date',
            'jumlah_diproduksi' => 'required|numeric|min:1',
            'bahan_baku_id' => 'required|array',
            'jumlah_digunakan' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            // 1. Buat data produksi utama terlebih dahulu
            $produksi = Produksi::create([
                'produk_id' => $request->produk_id,
                'tanggal' => $request->tanggal,
                'jumlah_diproduksi' => $request->jumlah_diproduksi,
                'total_modal_bahan' => 0,
                'hpp_per_unit' => 0,
            ]);

            $totalModalBahan = 0;

            // 2. Validasi stok & Loop bahan baku yang dicentang oleh user
            $errors = [];
            foreach ($request->bahan_baku_id as $index => $bahanId) {
                $jumlahDigunakan = $request->jumlah_digunakan[$index] ?? 0;

                if ($jumlahDigunakan > 0) {
                    $bahan = BahanBaku::findOrFail($bahanId);

                    // A. Cek stok cukup sebelum dipakai
                    if ($bahan->stok < $jumlahDigunakan) {
                        $errors[] = "Stok {$bahan->nama_bahan} tidak cukup! Sisa: {$bahan->stok} {$bahan->satuan}, dibutuhkan: {$jumlahDigunakan} {$bahan->satuan}.";
                        continue;
                    }

                    // B. Kurangi stok bahan baku otomatis di database
                    $bahan->stok -= $jumlahDigunakan;
                    $bahan->save();

                    // B. Hitung total harga bahan yang terpakai
                    $totalHargaBahan = $jumlahDigunakan * $bahan->harga_beli;
                    $totalModalBahan += $totalHargaBahan;

                    // C. Simpan ke tabel detail relasi produksi_bahans
                    ProduksiBahan::create([
                        'produksi_id' => $produksi->id,
                        'bahan_baku_id' => $bahanId,
                        'jumlah_digunakan' => $jumlahDigunakan,
                        'total_harga_bahan' => $totalHargaBahan,
                    ]);
                }
            }

            // 2b. Jika ada error stok, batalkan semua & kembalikan
            if (!empty($errors)) {
                DB::rollback();
                return redirect()->back()->with('error', implode(' ', $errors))->withInput();
            }

            // 3. RUMUS: Hitung HPP per unit (Total Modal Bahan : Jumlah Unit yang Dihasilkan)
            $hppPerUnit = $totalModalBahan / $request->jumlah_diproduksi;

            // 4. Update data Total Modal Bahan dan HPP di tabel produksis
            $produksi->update([
                'total_modal_bahan' => $totalModalBahan,
                'hpp_per_unit' => $hppPerUnit,
            ]);

            // 5. Update STOK & HPP di tabel produks secara otomatis
            $produk = Produk::findOrFail($request->produk_id);
            $produk->stok += $request->jumlah_diproduksi;
            $produk->hpp = $hppPerUnit; // Simpan HPP terbaru untuk acuan penjualan
            $produk->save();

            DB::commit();
            return redirect()->route('produksi.index')->with('success', 'Produksi berhasil dicatat, HPP dihitung, & stok produk bertambah!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            // 1. Cari data produksi beserta detail bahan bakunya
            $produksi = Produksi::with('produk')->findOrFail($id);
            $detailBahan = ProduksiBahan::where('produksi_id', $id)->get();

            // 2. Kembalikan stok bahan baku yang pernah dipakai
            foreach ($detailBahan as $detail) {
                $bahan = BahanBaku::find($detail->bahan_baku_id);
                if ($bahan) {
                    $bahan->stok += $detail->jumlah_digunakan;
                    $bahan->save();
                }
            }

            // 3. Kurangi kembali stok produk jajanan yang sempat bertambah
            $produk = Produk::find($produksi->produk_id);
            if ($produk) {
                $produk->stok -= $produksi->jumlah_diproduksi;
                if ($produk->stok < 0) {
                    $produk->stok = 0;
                }
                $produk->save();
            }

            // 4. Hapus data detail di produksi_bahans terlebih dahulu (karena foreign key)
            ProduksiBahan::where('produksi_id', $id)->delete();

            // 5. Hapus data utama di tabel produksis
            $produksi->delete();

            DB::commit();
            return redirect()->route('produksi.index')->with('success', 'Data produksi berhasil dihapus, stok bahan baku dikembalikan, dan stok produk dikurangi.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('produksi.index')->with('error', 'Gagal menghapus data produksi: ' . $e->getMessage());
        }
    }
}
