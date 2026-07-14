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
        // Mengambil riwayat penjualan beserta data produknya
        $penjualan = Penjualan::with('produk')->orderBy('tanggal_penjualan', 'desc')->get();
        $produk = Produk::where('stok', '>', 0)->get(); // Hanya produk yang punya stok yang bisa dijual
        
        return view('penjualan.index', compact('penjualan', 'produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required',
            'jumlah' => 'required|numeric|min:1',
            'tanggal_penjualan' => 'required|date',
        ]);

        DB::beginTransaction();
        try {
            $produk = Produk::findOrFail($request->produk_id);

            // 1. Validasi: Pastikan stok jajanan cukup untuk dijual
            if ($produk->stok < $request->jumlah) {
                return redirect()->back()->with('error', "Stok tidak cukup! Sisa stok {$produk->nama_produk} hanya {$produk->stok} Pcs.");
            }

            // 2. Hitung total harga transaksi
            $totalHarga = $request->jumlah * $produk->harga_jual;

            // 3. Catat transaksi penjualan dengan mengunci HPP & harga jual saat ini
            Penjualan::create([
                'produk_id' => $request->produk_id,
                'jumlah' => $request->jumlah,
                'harga_jual_saat_itu' => $produk->harga_jual,
                'hpp_saat_itu' => $produk->hpp * $request->jumlah, // Total modal bahan yang terjual
                'total_harga' => $totalHarga,
                'tanggal_penjualan' => $request->tanggal_penjualan,
            ]);

            // 4. Potong stok produk jajanan secara otomatis
            $produk->stok -= $request->jumlah;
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
            $produk->stok += $penjualan->jumlah;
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