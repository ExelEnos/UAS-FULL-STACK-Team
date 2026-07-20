<?php

namespace App\Http\Controllers;

use App\Models\BiayaOperasional;
use Illuminate\Http\Request;

class BiayaOperasionalController extends Controller
{
    public function index()
    {
        $biayaOperasional = BiayaOperasional::orderBy('tanggal', 'desc')->get();
        return view('biaya_operasional.index', compact('biayaOperasional'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_biaya' => 'required',
            'tanggal' => 'required|date',
            'jumlah_biaya' => 'required|numeric',
        ]);

        BiayaOperasional::create($request->all());
        return redirect()->route('biaya-operasional.index')->with('success', 'Biaya operasional berhasil dicatat.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_biaya' => 'required',
            'tanggal' => 'required|date',
            'jumlah_biaya' => 'required|numeric',
        ]);

        $biaya = BiayaOperasional::findOrFail($id);
        $biaya->update($request->all());
        return redirect()->route('biaya-operasional.index')->with('success', 'Biaya operasional berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $biaya = BiayaOperasional::findOrFail($id);
        $biaya->delete();
        return redirect()->route('biaya-operasional.index')->with('success', 'Biaya operasional berhasil dihapus.');
    }
}
