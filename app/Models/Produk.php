<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produks';

    protected $fillable = [
        'nama_produk',
        'harga_jual',
        'hpp',
        'stok'
    ];

    protected $casts = [
        'harga_jual' => 'decimal:2',
        'hpp' => 'decimal:2',
    ];

    public function produksis()
    {
        return $this->hasMany(Produksi::class, 'produk_id');
    }

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'produk_id');
    }
}
