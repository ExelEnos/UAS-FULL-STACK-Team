<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualans';

    protected $fillable = [
        'produk_id',
        'tanggal_transaksi',
        'jumlah_terjual',
        'harga_satuan',
        'hpp_saat_itu',
        'total_pendapatan'
    ];

    protected $casts = [
        'harga_satuan' => 'decimal:2',
        'hpp_saat_itu' => 'decimal:2',
        'total_pendapatan' => 'decimal:2',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}
