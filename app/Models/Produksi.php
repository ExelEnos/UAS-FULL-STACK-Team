<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produksi extends Model
{
    use HasFactory;

    protected $table = 'produksis';

    protected $fillable = [
        'produk_id',
        'tanggal',
        'jumlah_diproduksi',
        'total_modal_bahan',
        'hpp_per_unit'
    ];

    protected $casts = [
        'total_modal_bahan' => 'decimal:2',
        'hpp_per_unit' => 'decimal:2',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function produksiBahans()
    {
        return $this->hasMany(ProduksiBahan::class, 'produksi_id');
    }
}
