<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kategoris', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('deskripsi'); 
            // 'after' opsional, supaya kolom 'foto' muncul setelah 'deskripsi'
            // nullable supaya kolom ini tidak wajib diisi
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kategoris', function (Blueprint $table) {
            $table->dropColumn('foto'); 
            // Menghapus kolom foto saat rollback
        });
    }
};