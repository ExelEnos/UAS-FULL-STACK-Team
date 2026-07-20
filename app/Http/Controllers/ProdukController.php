<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Produksi;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::withCount(['produksis', 'penjualans'])->get();
        return view('produk.index', compact('produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga_jual' => 'required|numeric',
        ]);

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'harga_jual' => $request->harga_jual,
            'stok' => 0,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk baru berhasil didaftarkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga_jual' => 'required|numeric',
        ]);

        $produk = Produk::findOrFail($id);
        $produk->update($request->only(['nama_produk', 'harga_jual']));
        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $produk = Produk::withCount(['produksis', 'penjualans'])->findOrFail($id);

        if ($produk->produksis_count > 0 || $produk->penjualans_count > 0) {
            return redirect()->route('produk.index')
                ->with('error', "Tidak bisa menghapus \"{$produk->nama_produk}\" karena sudah memiliki {$produk->produksis_count} data produksi dan {$produk->penjualans_count} data penjualan. Hapus data terkait terlebih dahulu.");
        }

        $produk->delete();
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
