<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualan = Penjualan::with('produk')->orderBy('tanggal_transaksi', 'desc')->get();
        $produk = Produk::where('stok', '>', 0)->get();

        return view('penjualan.index', compact('penjualan', 'produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required',
            'jumlah_terjual' => 'required|numeric|min:1',
            'tanggal_transaksi' => 'required|date',
        ]);

        DB::beginTransaction();
        try {
            $produk = Produk::findOrFail($request->produk_id);

            // 1. Validasi: Pastikan stok jajanan cukup untuk dijual
            if ($produk->stok < $request->jumlah_terjual) {
                return redirect()->back()->with('error', "Stok tidak cukup! Sisa stok {$produk->nama_produk} hanya {$produk->stok} Pcs.");
            }

            // 2. Hitung total pendapatan & HPP barang yang terjual
            $totalPendapatan = $request->jumlah_terjual * $produk->harga_jual;
            $totalHppTerjual = $request->jumlah_terjual * $produk->hpp;

            // 3. Catat transaksi penjualan (dengan HPP terkunci)
            Penjualan::create([
                'produk_id' => $request->produk_id,
                'jumlah_terjual' => $request->jumlah_terjual,
                'harga_satuan' => $produk->harga_jual,
                'hpp_saat_itu' => $totalHppTerjual,
                'total_pendapatan' => $totalPendapatan,
                'tanggal_transaksi' => $request->tanggal_transaksi,
            ]);

            // 4. Potong stok produk jajanan secara otomatis
            $produk->stok -= $request->jumlah_terjual;
            $produk->save();

            DB::commit();
            return redirect()->route('penjualan.index')->with('success', 'Transaksi penjualan berhasil dicatat dan stok produk berkurang!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal mencatat transaksi: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $penjualan = Penjualan::findOrFail($id);

            // Kembalikan stok produk jika transaksi dibatalkan/dihapus
            $produk = Produk::findOrFail($penjualan->produk_id);
            $produk->stok += $penjualan->jumlah_terjual;
            $produk->save();

            $penjualan->delete();

            DB::commit();
            return redirect()->route('penjualan.index')->with('success', 'Catatan transaksi dihapus & stok dikembalikan.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal menghapus transaksi.');
        }
    }
}
