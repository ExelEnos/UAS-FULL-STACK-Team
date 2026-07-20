<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produksi_bahans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('produksi_id');
            $table->unsignedBigInteger('bahan_baku_id');
            $table->decimal('jumlah_digunakan', 10, 2);
            $table->decimal('total_harga_bahan', 15, 2);
            $table->timestamps();

            $table->foreign('produksi_id')->references('id')->on('produksis')->onDelete('cascade');
            $table->foreign('bahan_baku_id')->references('id')->on('bahan_bakus')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produksi_bahans');
    }
};
