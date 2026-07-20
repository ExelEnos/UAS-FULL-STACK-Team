<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\Produk;
use App\Models\Produksi;
use App\Models\ProduksiBahan;
use App\Models\Penjualan;
use App\Models\BiayaOperasional;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LabaJajanSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();
        try {
            // ==========================================================
            // 1. BAHAN BAKU (Bahan Baku untuk Risol Mayo)
            // ==========================================================
            $bahan1 = BahanBaku::create(['nama_bahan' => 'Kulit Lumpia',  'stok' => 200, 'satuan' => 'pcs',     'harga_beli' => 500]);
            $bahan2 = BahanBaku::create(['nama_bahan' => 'Daging Ayam Fillet', 'stok' => 5,   'satuan' => 'kg',      'harga_beli' => 35000]);
            $bahan3 = BahanBaku::create(['nama_bahan' => 'Mayones',       'stok' => 10,  'satuan' => 'bungkus', 'harga_beli' => 15000]);
            $bahan4 = BahanBaku::create(['nama_bahan' => 'Telur Ayam',    'stok' => 5,   'satuan' => 'kg',      'harga_beli' => 28000]);
            $bahan5 = BahanBaku::create(['nama_bahan' => 'Tepung Terigu', 'stok' => 10,  'satuan' => 'kg',      'harga_beli' => 12000]);
            $bahan6 = BahanBaku::create(['nama_bahan' => 'Minyak Goreng', 'stok' => 5,   'satuan' => 'liter',   'harga_beli' => 18000]);
            $bahan7 = BahanBaku::create(['nama_bahan' => 'Bawang Putih',  'stok' => 2,   'satuan' => 'kg',      'harga_beli' => 30000]);
            $bahan8 = BahanBaku::create(['nama_bahan' => 'Bawang Bombay', 'stok' => 2,   'satuan' => 'kg',      'harga_beli' => 25000]);
            $bahan9 = BahanBaku::create(['nama_bahan' => 'Susu Cair',     'stok' => 5,   'satuan' => 'liter',   'harga_beli' => 20000]);
            $bahan10 = BahanBaku::create(['nama_bahan' => 'Garam',        'stok' => 2,   'satuan' => 'kg',      'harga_beli' => 5000]);
            $bahan11 = BahanBaku::create(['nama_bahan' => 'Merica Bubuk', 'stok' => 10,  'satuan' => 'bungkus', 'harga_beli' => 3000]);
            $bahan12 = BahanBaku::create(['nama_bahan' => 'Tepung Roti',  'stok' => 5,   'satuan' => 'kg',      'harga_beli' => 15000]);
            $bahan13 = BahanBaku::create(['nama_bahan' => 'Gas LPG 3kg',  'stok' => 5,   'satuan' => 'tabung',  'harga_beli' => 27500]);

            // ==========================================================
            // 2. PRODUK (Risol Mayo)
            // ==========================================================
            $produk = Produk::create([
                'nama_produk' => 'Risol Mayo',
                'harga_jual' => 5000,
                'stok' => 0,
            ]);

            // ==========================================================
            // 3. PRODUKSI #1 — 50 pcs pada 1 Juli 2026
            // ==========================================================
            $bahanDiproduksi1 = [
                [$bahan1->id, 50,  50 * 500],      // Kulit Lumpia: 50 pcs
                [$bahan2->id, 0.5, 0.5 * 35000],   // Daging Ayam: 0.5 kg
                [$bahan3->id, 1,   1 * 15000],      // Mayones: 1 bungkus
                [$bahan4->id, 0.3, 0.3 * 28000],    // Telur: 0.3 kg
                [$bahan5->id, 0.5, 0.5 * 12000],    // Tepung Terigu: 0.5 kg
                [$bahan6->id, 1,   1 * 18000],       // Minyak Goreng: 1 liter
                [$bahan7->id, 0.1, 0.1 * 30000],    // Bawang Putih: 0.1 kg
                [$bahan8->id, 0.2, 0.2 * 25000],    // Bawang Bombay: 0.2 kg
                [$bahan9->id, 0.5, 0.5 * 20000],    // Susu Cair: 0.5 liter
                [$bahan10->id, 0.05, 0.05 * 5000],  // Garam: 0.05 kg
                [$bahan11->id, 0.5, 0.5 * 3000],    // Merica Bubuk: 0.5 bungkus
                [$bahan12->id, 0.5, 0.5 * 15000],    // Tepung Roti: 0.5 kg
                [$bahan13->id, 0.3, 0.3 * 27500],   // Gas LPG: 0.3 tabung
            ];

            $totalModal1 = array_sum(array_column($bahanDiproduksi1, 2));
            $hppPerUnit1 = $totalModal1 / 50;

            $produksi1 = Produksi::create([
                'produk_id' => $produk->id,
                'tanggal' => '2026-07-01',
                'jumlah_diproduksi' => 50,
                'total_modal_bahan' => $totalModal1,
                'hpp_per_unit' => $hppPerUnit1,
            ]);

            foreach ($bahanDiproduksi1 as [$bahanId, $jumlah, $totalHarga]) {
                ProduksiBahan::create([
                    'produksi_id' => $produksi1->id,
                    'bahan_baku_id' => $bahanId,
                    'jumlah_digunakan' => $jumlah,
                    'total_harga_bahan' => $totalHarga,
                ]);
                // Kurangi stok bahan baku
                BahanBaku::where('id', $bahanId)->decrement('stok', $jumlah);
            }

            // Tambah stok produk
            // Update HPP produk dengan HPP produksi terbaru
            $produk->hpp = $hppPerUnit1;
            $produk->save();
            $produk->increment('stok', 50);

            // ==========================================================
            // 4. PRODUKSI #2 — 75 pcs pada 5 Juli 2026
            // ==========================================================
            $bahanDiproduksi2 = [
                [$bahan1->id, 75,  75 * 500],
                [$bahan2->id, 0.75, 0.75 * 35000],
                [$bahan3->id, 1.5, 1.5 * 15000],
                [$bahan4->id, 0.45, 0.45 * 28000],
                [$bahan5->id, 0.75, 0.75 * 12000],
                [$bahan6->id, 1.5, 1.5 * 18000],
                [$bahan7->id, 0.15, 0.15 * 30000],
                [$bahan8->id, 0.3, 0.3 * 25000],
                [$bahan9->id, 0.75, 0.75 * 20000],
                [$bahan10->id, 0.075, 0.075 * 5000],
                [$bahan11->id, 0.75, 0.75 * 3000],
                [$bahan12->id, 0.75, 0.75 * 15000],
                [$bahan13->id, 0.45, 0.45 * 27500],   // Gas LPG: 0.45 tabung
            ];

            $totalModal2 = array_sum(array_column($bahanDiproduksi2, 2));
            $hppPerUnit2 = $totalModal2 / 75;

            $produksi2 = Produksi::create([
                'produk_id' => $produk->id,
                'tanggal' => '2026-07-05',
                'jumlah_diproduksi' => 75,
                'total_modal_bahan' => $totalModal2,
                'hpp_per_unit' => $hppPerUnit2,
            ]);

            foreach ($bahanDiproduksi2 as [$bahanId, $jumlah, $totalHarga]) {
                ProduksiBahan::create([
                    'produksi_id' => $produksi2->id,
                    'bahan_baku_id' => $bahanId,
                    'jumlah_digunakan' => $jumlah,
                    'total_harga_bahan' => $totalHarga,
                ]);
                BahanBaku::where('id', $bahanId)->decrement('stok', $jumlah);
            }

            // Update HPP produk dengan HPP produksi terbaru
            $produk->hpp = $hppPerUnit2;
            $produk->save();
            $produk->increment('stok', 75);

            // ==========================================================
            // 5. PRODUKSI #3 — 100 pcs pada 15 Juli 2026
            // ==========================================================
            $bahanDiproduksi3 = [
                [$bahan1->id, 100,   100 * 500],      // Kulit Lumpia: 100 pcs
                [$bahan2->id, 1,     1 * 35000],      // Daging Ayam: 1 kg
                [$bahan3->id, 2,     2 * 15000],      // Mayones: 2 bungkus
                [$bahan4->id, 0.6,   0.6 * 28000],    // Telur: 0.6 kg
                [$bahan5->id, 1,     1 * 12000],      // Tepung Terigu: 1 kg
                [$bahan6->id, 2,     2 * 18000],      // Minyak Goreng: 2 liter
                [$bahan7->id, 0.2,   0.2 * 30000],    // Bawang Putih: 0.2 kg
                [$bahan8->id, 0.4,   0.4 * 25000],    // Bawang Bombay: 0.4 kg
                [$bahan9->id, 1,     1 * 20000],      // Susu Cair: 1 liter
                [$bahan10->id, 0.1,  0.1 * 5000],     // Garam: 0.1 kg
                [$bahan11->id, 1,    1 * 3000],       // Merica Bubuk: 1 bungkus
                [$bahan12->id, 1,    1 * 15000],      // Tepung Roti: 1 kg
                [$bahan13->id, 0.6,  0.6 * 27500],    // Gas LPG: 0.6 tabung
            ];

            $totalModal3 = array_sum(array_column($bahanDiproduksi3, 2));
            $hppPerUnit3 = $totalModal3 / 100;

            $produksi3 = Produksi::create([
                'produk_id' => $produk->id,
                'tanggal' => '2026-07-15',
                'jumlah_diproduksi' => 100,
                'total_modal_bahan' => $totalModal3,
                'hpp_per_unit' => $hppPerUnit3,
            ]);

            foreach ($bahanDiproduksi3 as [$bahanId, $jumlah, $totalHarga]) {
                ProduksiBahan::create([
                    'produksi_id' => $produksi3->id,
                    'bahan_baku_id' => $bahanId,
                    'jumlah_digunakan' => $jumlah,
                    'total_harga_bahan' => $totalHarga,
                ]);
                BahanBaku::where('id', $bahanId)->decrement('stok', $jumlah);
            }

            // Update HPP produk dengan HPP produksi terbaru
            $produk->hpp = $hppPerUnit3;
            $produk->save();
            $produk->increment('stok', 100);

            // ==========================================================
            // 7. PENJUALAN (berurutan)
            // ==========================================================
            $penjualanData = [
                ['tanggal_transaksi' => '2026-07-02', 'jumlah_terjual' => 30],
                ['tanggal_transaksi' => '2026-07-03', 'jumlah_terjual' => 20],
                ['tanggal_transaksi' => '2026-07-06', 'jumlah_terjual' => 40],
                ['tanggal_transaksi' => '2026-07-07', 'jumlah_terjual' => 25],
                ['tanggal_transaksi' => '2026-07-08', 'jumlah_terjual' => 10],
                ['tanggal_transaksi' => '2026-07-16', 'jumlah_terjual' => 40],
                ['tanggal_transaksi' => '2026-07-18', 'jumlah_terjual' => 35],
                ['tanggal_transaksi' => '2026-07-20', 'jumlah_terjual' => 25],
            ];

            foreach ($penjualanData as $data) {
                $totalHppTerjual = $data['jumlah_terjual'] * $produk->hpp;
                Penjualan::create([
                    'produk_id' => $produk->id,
                    'tanggal_transaksi' => $data['tanggal_transaksi'],
                    'jumlah_terjual' => $data['jumlah_terjual'],
                    'harga_satuan' => $produk->harga_jual,
                    'hpp_saat_itu' => $totalHppTerjual,
                    'total_pendapatan' => $data['jumlah_terjual'] * $produk->harga_jual,
                ]);
                $produk->decrement('stok', $data['jumlah_terjual']);
            }

            // ==========================================================
            // 8. BIAYA OPERASIONAL
            // ==========================================================
            $biayaData = [
                [
                    'nama_biaya' => 'Sewa Tempat',
                    'tanggal' => '2026-07-01',
                    'jumlah_biaya' => 150000,
                    'keterangan' => 'Sewa gerobak/lokasi jualan bulan Juli',
                ],
                [
                    'nama_biaya' => 'Kemasan',
                    'tanggal' => '2026-07-07',
                    'jumlah_biaya' => 25000,
                    'keterangan' => 'Plastik kemasan dan paper bag',
                ],
                [
                    'nama_biaya' => 'Transportasi',
                    'tanggal' => '2026-07-05',
                    'jumlah_biaya' => 20000,
                    'keterangan' => 'Transportasi belanja bahan baku',
                ],
            ];

            foreach ($biayaData as $data) {
                BiayaOperasional::create($data);
            }

            $totalBiaya = array_sum(array_column($biayaData, 'jumlah_biaya'));

            DB::commit();

            $totalTerjual = array_sum(array_column($penjualanData, 'jumlah_terjual'));
            $totalOmzet = $totalTerjual * $produk->harga_jual;
            $totalHppSemua = Penjualan::sum('hpp_saat_itu');
            $labaKotor = $totalOmzet - $totalHppSemua;
            $labaBersih = $labaKotor - $totalBiaya;

            $this->command->info('==========================================');
            $this->command->info(' Data dummy LabaJajan (Risol Mayo)');
            $this->command->info('==========================================');
            $this->command->info("Produk       : {$produk->nama_produk}");
            $this->command->info("Harga Jual   : Rp " . number_format($produk->harga_jual, 0, ',', '.') . " /pcs");
            $this->command->info("HPP per Unit : Rp " . number_format($produk->hpp, 0, ',', '.') . " /pcs (termasuk Gas LPG)");
            $this->command->info("Total Produksi : 225 pcs");
            $this->command->info("Total Terjual  : {$totalTerjual} pcs");
            $this->command->info("Sisa Stok    : {$produk->stok} pcs");
            $this->command->info('');
            $this->command->info('--- Produksi ---');
            $this->command->info("Produksi #1: 50 pcs (HPP: Rp " . number_format($hppPerUnit1, 0, ',', '.') . "/pcs)");
            $this->command->info("Produksi #2: 75 pcs (HPP: Rp " . number_format($hppPerUnit2, 0, ',', '.') . "/pcs)");
            $this->command->info("Produksi #3: 100 pcs (HPP: Rp " . number_format($hppPerUnit3, 0, ',', '.') . "/pcs)");
            $this->command->info('');
            $this->command->info('--- Laporan Laba Rugi ---');
            $this->command->info("Omzet       : Rp " . number_format($totalOmzet, 0, ',', '.'));
            $this->command->info("HPP Terjual : Rp " . number_format($totalHppSemua, 0, ',', '.'));
            $this->command->info("Laba Kotor  : Rp " . number_format($labaKotor, 0, ',', '.'));
            $this->command->info("Biaya Op.   : Rp " . number_format($totalBiaya, 0, ',', '.'));
            $this->command->info("Laba Bersih : Rp " . number_format($labaBersih, 0, ',', '.'));
            $this->command->info('');
            $this->command->info('--- Biaya Operasional ---');
            foreach ($biayaData as $b) {
                $this->command->info("  - {$b['nama_biaya']}: Rp " . number_format($b['jumlah_biaya'], 0, ',', '.') . " ({$b['tanggal']})");
            }
        } catch (\Exception $e) {
            DB::rollback();
            $this->command->error('Seeder gagal: ' . $e->getMessage());
        }
    }
}
