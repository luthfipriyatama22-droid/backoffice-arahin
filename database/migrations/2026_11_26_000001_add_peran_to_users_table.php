<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Menambahkan kolom peran pada tabel admin_user (RBAC CRUD ARAHIN §3). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin_user', function (Blueprint $table) {
            $table->string('peran')->default('editor');
            $table->boolean('aktif')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('admin_user', function (Blueprint $table) {
            $table->dropColumn(['peran', 'aktif']);
        });
    }
};
