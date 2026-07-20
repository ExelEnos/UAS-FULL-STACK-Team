<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\ProduksiBahan;
use Illuminate\Http\Request;

class BahanBakuController extends Controller
{
    public function index()
    {
        $bahanBaku = BahanBaku::withCount('produksiBahans')->get();
        return view('bahan_baku.index', compact('bahanBaku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bahan' => 'required',
            'stok' => 'required|numeric',
            'satuan' => 'required',
            'harga_beli' => 'required|numeric',
        ]);

        BahanBaku::create($request->all());
        return redirect()->route('bahan-baku.index')->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_bahan' => 'required',
            'stok' => 'required|numeric',
            'satuan' => 'required',
            'harga_beli' => 'required|numeric',
        ]);

        $bahan = BahanBaku::findOrFail($id);
        $bahan->update($request->all());
        return redirect()->route('bahan-baku.index')->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $bahan = BahanBaku::withCount('produksiBahans')->findOrFail($id);

        if ($bahan->produksi_bahans_count > 0) {
            return redirect()->route('bahan-baku.index')
                ->with('error', "Tidak bisa menghapus \"{$bahan->nama_bahan}\" karena sudah digunakan di {$bahan->produksi_bahans_count} produksi. Hapus data produksi terkait terlebih dahulu.");
        }

        $bahan->delete();
        return redirect()->route('bahan-baku.index')->with('success', 'Bahan baku berhasil dihapus.');
    }
}
