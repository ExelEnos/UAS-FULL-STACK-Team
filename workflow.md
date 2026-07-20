# LabaJajan — Alur & Workflow Sistem

**Sistem Informasi Perhitungan HPP dan Laba UMKM Jajanan Berbasis Laravel**

---

## 1. Latar Belakang Singkat

LabaJajan adalah sistem informasi berbasis web untuk membantu UMKM jajanan (kaki lima & rumahan) mengelola bahan baku, produksi, dan penjualan secara terintegrasi — menggantikan pencatatan manual yang rawan salah catat, kehilangan data, dan telat menyajikan informasi.

**Target pengguna:** UMKM jajanan seperti risol & gorengan, bakso bakar & sosis bakar, es teh & minuman kemasan, kue basah & jajanan rumahan — yang biasanya masih mencatat penjualan manual atau hanya mengira-ngira keuntungan.

---

## 2. Alur Sistem (Flow Utama)

Alur berjalan sederhana dari input bahan baku hingga laporan laba, terdiri dari **9 langkah**:

| No | Langkah | Keterangan |
|----|---------|------------|
| 1 | **Login Pemilik** | Pemilik usaha masuk ke sistem. |
| 2 | **Input Bahan Baku** | Mencatat bahan seperti tepung, minyak, telur, gas, kemasan. |
| 3 | **Input Produk Jajanan** | Menambahkan data produk yang akan dijual. |
| 4 | **Catat Produksi** | Mencatat proses produksi: penggunaan bahan baku hingga jumlah produk yang dihasilkan. |
| 5 | **Hitung HPP Otomatis** | Sistem menghitung HPP = total biaya bahan ÷ jumlah produk yang dihasilkan. |
| 6 | **Tentukan Harga Jual** | Harga ditetapkan berdasarkan HPP (modal), bukan sekadar ikut harga pasar. |
| 7 | **Catat Penjualan Harian** | Setiap transaksi penjualan produk dicatat secara sistematis. |
| 8 | **Catat Biaya Operasional** | Biaya seperti gas, minyak, plastik, transportasi dicatat agar tidak "bocor". |
| 9 | **Lihat Laporan Laba** | Sistem menampilkan omzet, HPP, laba kotor, biaya operasional, dan laba bersih. |

> **Pengembangan lanjutan (belum di tahap awal):** akun kasir terpisah — kasir hanya input penjualan, sedangkan pemilik tetap yang mengatur HPP & laporan.

### Diagram Alur (ringkas)

```
Login Pemilik
      ↓
Input Bahan Baku
      ↓
Input Produk Jajanan
      ↓
Catat Produksi (pemakaian bahan → jumlah produk jadi)
      ↓
Hitung HPP Otomatis (total bahan ÷ jumlah produk)
      ↓
Tentukan Harga Jual (berbasis HPP)
      ↓
Catat Penjualan Harian
      ↓
Catat Biaya Operasional
      ↓
Lihat Laporan Laba (Omzet - HPP = Laba Kotor; Laba Kotor - Biaya Ops = Laba Bersih)
```

---

## 3. Struktur Database (Alur Data)

Memenuhi syarat minimal: **2 tabel master + 1 tabel transaksi**

| Jenis | Nama Tabel | Fungsi |
|-------|------------|--------|
| Master | `bahan_baku` | Data bahan seperti tepung, minyak, telur, gas, kemasan |
| Master | `produk` | Data produk jajanan, HPP, harga jual, dan stok |
| Transaksi | `penjualan` | Mencatat setiap transaksi penjualan produk |

**Keterkaitan alur data:**
- `bahan_baku` digunakan saat pencatatan **produksi** (mengurangi/menghitung pemakaian bahan).
- Hasil produksi menentukan **HPP** yang tersimpan/terhubung ke tabel `produk`.
- Tabel `produk` (dengan HPP & harga jual) menjadi acuan saat transaksi dicatat di tabel `penjualan`.
- Data `penjualan` + biaya operasional menjadi dasar perhitungan **laporan laba** di dashboard.

---

## 4. Alur Tampilan / Halaman (UI Flow)

| Halaman | Fungsi dalam Alur |
|---------|--------------------|
| **Dashboard** | Menampilkan ringkasan kondisi usaha: total varian bahan, total varian produk, total penjualan, total laba kotor. |
| **Halaman Produksi** | Mencatat proses produksi — dari penggunaan bahan baku sampai jumlah produk yang dihasilkan. |
| **Halaman Penjualan** | Mencatat setiap transaksi penjualan produk; data tersimpan sistematis untuk keperluan laporan. |
| **Form Tambah Data** | Form input umum untuk memasukkan data baru (bahan baku/produk/dll) sebelum disimpan ke database. |

---

## 5. Cakupan Fitur — Batasan Pengembangan (MVP)

### Dibuat di Tahap Awal
- Login pemilik
- CRUD bahan baku
- CRUD produk
- Input produksi
- Hitung HPP otomatis
- Input penjualan
- Input biaya operasional
- Dashboard laporan laba
- Laporan harian/bulanan

### Belum Diperlukan Dulu (Pengembangan Lanjutan)
- Cetak struk
- Payment gateway
- Aplikasi Android native
- Scan barcode
- Integrasi marketplace
- Multi cabang
- Akuntansi lengkap
- Akun kasir terpisah

---

## 6. Logika Perhitungan dalam Alur

1. **HPP (Harga Pokok Produksi)**
   `HPP = Total Biaya Bahan Baku yang Dipakai ÷ Jumlah Produk yang Dihasilkan`

2. **Harga Jual**
   Ditentukan berdasarkan HPP (modal asli), bukan sekadar mengikuti harga pasar.

3. **Laba Kotor**
   `Laba Kotor = Omzet (Total Penjualan) − HPP`

4. **Laba Bersih**
   `Laba Bersih = Laba Kotor − Biaya Operasional`

5. **Contoh nilai ekonomi dari sistem:**
   Selisih Rp500/produk × 100 produk/hari × 30 hari = **Rp1.500.000/bulan** potensi kerugian tersembunyi yang bisa dicegah dengan sistem ini.

---

## 7. Manfaat Alur Ini bagi Pemilik UMKM

- Mengetahui modal asli tiap produk (risol, gorengan, bakso bakar, minuman, dll).
- Mengetahui HPP per produk secara otomatis.
- Menentukan harga jual berbasis data, bukan tebakan.
- Mengetahui laba kotor & laba bersih, bukan hanya omzet.
- Mengetahui produk paling untung (belum tentu produk paling laris).
- Membantu pengambilan keputusan: menaikkan harga, mengganti bahan, atau menghentikan produk tertentu.

---

## 8. Kontribusi Project

| Aspek | Penjelasan |
|-------|------------|
| Kontribusi Ekonomi | Membantu UMKM menghitung laba dan menghindari kerugian yang tidak disadari setiap hari. |
| Digitalisasi UMKM | Membantu usaha kecil berpindah dari pencatatan manual ke sistem digital yang mudah digunakan. |
| Pengambilan Keputusan Berbasis Data | Pemilik usaha mengambil keputusan harga jual dan produk berdasarkan data nyata. |
| Edukasi Keuangan Usaha | Pemilik UMKM belajar membedakan omzet, HPP, laba kotor, biaya operasional, dan laba bersih. |

---

## 9. Kesimpulan

LabaJajan layak diajukan karena:
- Sederhana, realistis, dan mudah diimplementasikan menggunakan Laravel.
- Memenuhi syarat minimal struktur tabel (2 master + 1 transaksi).
- Memberi manfaat langsung bagi UMKM jajanan kecil.
- Menyelesaikan masalah nyata: **laba semu vs laba sebenarnya**.
- Berpeluang dikembangkan lebih lanjut untuk membantu UMKM menghindari kerugian tersembunyi.

> *"Membantu pemilik UMKM tahu untung sebenarnya — bukan sekadar ramai pembeli."*
