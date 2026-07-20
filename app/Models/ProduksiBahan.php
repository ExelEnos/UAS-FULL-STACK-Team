<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProduksiBahan extends Model
{
    use HasFactory;

    protected $table = 'produksi_bahans';

    protected $fillable = [
        'produksi_id',
        'bahan_baku_id',
        'jumlah_digunakan',
        'total_harga_bahan'
    ];

    protected $casts = [
        'jumlah_digunakan' => 'decimal:2',
        'total_harga_bahan' => 'decimal:2',
    ];

    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class, 'bahan_baku_id');
    }

    public function produksi()
    {
        return $this->belongsTo(Produksi::class, 'produksi_id');
    }
}
