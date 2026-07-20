<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiayaOperasional extends Model
{
    protected $table = 'biaya_operasionals';

    protected $fillable = [
        'nama_biaya',
        'tanggal',
        'jumlah_biaya',
        'keterangan'
    ];

    protected $casts = [
        'jumlah_biaya' => 'decimal:2',
    ];
}
