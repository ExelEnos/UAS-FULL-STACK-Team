<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Produk;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil ringkasan data untuk ditampilkan di dashboard
        $totalBahan = BahanBaku::count();
        $totalProduk = Produk::count();
        
        // Asumsi nilai default jika data transaksi penjualan belum diisi
        $omzet = Penjualan::sum('total_harga') ?? 0;
        $totalHpp = Penjualan::sum('hpp_saat_itu') ?? 0;
        $labaKotor = $omzet - $totalHpp;
        
        return view('dashboard.index', compact('totalBahan', 'totalProduk', 'omzet', 'labaKotor'));
    }
}