<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::all();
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
            'hpp' => 0, // Default 0, nanti dihitung otomatis saat mencatat Produksi
            'stok' => 0, // Default 0, nanti bertambah otomatis saat mencatat Produksi
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk baru berhasil didaftarkan.');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}