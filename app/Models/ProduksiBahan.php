<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProduksiBahan extends Model
{
    use HasFactory;

    protected $table = 'produksi_bahan';

    protected $fillable = [
        'produksi_id', 
        'bahan_baku_id', 
        'jumlah_pakai', 
        'subtotal'
    ];

    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class, 'bahan_baku_id');
    }
}