<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menambahkan kolom peran pada tabel pengguna (RBAC CRUD ARAHIN §3). */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('peran')->default('editor');
            $table->boolean('aktif')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['peran', 'aktif']);
        });
    }
};
