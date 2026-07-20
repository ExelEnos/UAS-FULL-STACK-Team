<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Produk;
use App\Models\Penjualan;
use App\Models\BiayaOperasional;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBahan = BahanBaku::count();
        $totalProduk = Produk::count();

        // OMZET = Total pendapatan kotor dari penjualan
        $omzet = Penjualan::sum('total_pendapatan') ?? 0;

        // HPP Terjual = Total modal bahan dari barang yang laku
        $hppTerjual = Penjualan::sum('hpp_saat_itu') ?? 0;

        // LABA KOTOR = Omzet - HPP barang terjual
        $labaKotor = $omzet - $hppTerjual;

        // BIAYA OPERASIONAL = Total pengeluaran operasional
        $totalBiaya = BiayaOperasional::sum('jumlah_biaya') ?? 0;

        // LABA BERSIH = Laba Kotor - Biaya Operasional
        $labaBersih = $labaKotor - $totalBiaya;

        return view('dashboard.index', compact(
            'totalBahan',
            'totalProduk',
            'omzet',
            'hppTerjual',
            'labaKotor',
            'totalBiaya',
            'labaBersih'
        ));
    }
}
