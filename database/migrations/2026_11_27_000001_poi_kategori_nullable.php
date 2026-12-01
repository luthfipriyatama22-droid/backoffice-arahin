<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Membuat poi.kategori_id boleh NULL.
 * Tujuannya: kategori boleh dihapus walau masih dipakai POI;
 * POI yang memakainya dipindah menjadi "Tanpa Kategori", bukan ikut terhapus.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('poi', function (Blueprint $table) {
            $table->foreignId('kategori_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('poi', function (Blueprint $table) {
            $table->foreignId('kategori_id')->nullable(false)->change();
        });
    }
};