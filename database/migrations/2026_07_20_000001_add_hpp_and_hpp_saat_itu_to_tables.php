<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom hpp ke tabel produks
        Schema::table('produks', function (Blueprint $table) {
            $table->decimal('hpp', 15, 2)->default(0)->after('harga_jual');
        });

        // Tambah kolom hpp_saat_itu ke tabel penjualans
        Schema::table('penjualans', function (Blueprint $table) {
            $table->decimal('hpp_saat_itu', 15, 2)->default(0)->after('harga_satuan');
        });
    }

    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn('hpp');
        });

        Schema::table('penjualans', function (Blueprint $table) {
            $table->dropColumn('hpp_saat_itu');
        });
    }
};
