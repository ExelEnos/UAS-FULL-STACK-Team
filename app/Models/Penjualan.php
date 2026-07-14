<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    // Memaksa Laravel menggunakan nama tabel non-plural
    protected $table = 'penjualan';

    protected $fillable = [
        'produk_id',
        'jumlah',
        'harga_jual_saat_itu',
        'hpp_saat_itu',
        'total_harga',
        'tanggal_penjualan'
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}