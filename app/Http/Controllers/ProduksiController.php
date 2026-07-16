<?php

namespace App\Http\Controllers;

use App\Models\Produksi;
use App\Models\Produk;
use App\Models\BahanBaku;
use App\Models\ProduksiBahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProduksiController extends Controller
{
    public function index()
    {
        $produksi = Produksi::with('produk')->get();
        return view('produksi.index', compact('produksi'));
    }

    public function create()
    {
        $produk = Produk::all();
        $bahanBaku = BahanBaku::all();
        return view('produksi.create', compact('produk', 'bahanBaku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required',
            'tanggal_produksi' => 'required|date',
            'jumlah_produksi' => 'required|numeric|min:1',
            'bahan_baku_id' => 'required|array',
            'jumlah_pakai' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            // 1. Buat data produksi utama terlebih dahulu
            $produksi = Produksi::create([
                'produk_id' => $request->produk_id,
                'tanggal_produksi' => $request->tanggal_produksi,
                'jumlah_produksi' => $request->jumlah_produksi,
                'modal_total' => 0,
                'hpp_per_unit' => 0,
            ]);

            $modalTotal = 0;

            // 2. Loop bahan baku yang dicentang oleh user
            foreach ($request->bahan_baku_id as $index => $bahanId) {
                // Ambil jumlah pakai yang sejajar dengan bahan_baku_id
                $jumlahPakai = $request->jumlah_pakai[$index] ?? 0;

                if ($jumlahPakai > 0) {
                    $bahan = BahanBaku::findOrFail($bahanId);

                    // A. Kurangi stok bahan baku otomatis di database
                    $bahan->stok -= $jumlahPakai;
                    $bahan->save();

                    // B. Hitung subtotal harga bahan yang terpakai
                    $subtotal = $jumlahPakai * $bahan->harga_beli;
                    $modalTotal += $subtotal;

                    // C. Simpan ke tabel detail relasi produksi_bahan
                    ProduksiBahan::create([
                        'produksi_id' => $produksi->id,
                        'bahan_baku_id' => $bahanId,
                        'jumlah_pakai' => $jumlahPakai,
                        'subtotal' => $subtotal,
                    ]);
                }
            }

            // 3. RUMUS: Hitung HPP per unit (Total Modal Bahan : Jumlah Unit yang Dihasilkan)
            $hppPerUnit = $modalTotal / $request->jumlah_produksi;

            // 4. Update data Modal Total dan HPP di tabel produksi
            $produksi->update([
                'modal_total' => $modalTotal,
                'hpp_per_unit' => $hppPerUnit,
            ]);

            // 5. Update STOK dan HPP di tabel produk jajanan secara otomatis
            $produk = Produk::findOrFail($request->produk_id);
            $produk->stok += $request->jumlah_produksi;
            $produk->hpp = $hppPerUnit;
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
                    $bahan->stok += $detail->jumlah_pakai;
                    $bahan->save();
                }
            }

            // 3. Kurangi kembali stok produk jajanan yang sempat bertambah
            $produk = Produk::find($produksi->produk_id);
            if ($produk) {
                $produk->stok -= $produksi->jumlah_produksi;
                // Opsional: Jika stok menjadi kurang dari 0 akibat penghapusan ini, Anda bisa batasi di angka 0
                if ($produk->stok < 0) {
                    $produk->stok = 0;
                }
                $produk->save();
            }

            // 4. Hapus data detail di produksi_bahan terlebih dahulu (karena foreign key)
            ProduksiBahan::where('produksi_id', $id)->delete();

            // 5. Hapus data utama di tabel produksi
            $produksi->delete();

            DB::commit();
            return redirect()->route('produksi.index')->with('success', 'Data produksi berhasil dihapus, stok bahan baku dikembalikan, dan stok produk dikurangi.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('produksi.index')->with('error', 'Gagal menghapus data produksi: ' . $e->getMessage());
        }
    }
}