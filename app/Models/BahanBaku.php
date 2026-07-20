<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    use HasFactory;

    protected $table = 'bahan_bakus';
    protected $fillable = ['nama_bahan', 'stok', 'satuan', 'harga_beli'];

    protected $casts = [
        'stok' => 'decimal:2',
        'harga_beli' => 'decimal:2',
    ];

    public function produksiBahans()
    {
        return $this->hasMany(ProduksiBahan::class, 'bahan_baku_id');
    }
}
