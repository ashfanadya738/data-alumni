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
        Schema::table('sekolah', function (Blueprint $table) {
            // Tambah 3 kolom sekaligus di sini
            $table->string('kepala_sekolah', 255)->nullable()->after('telepon_sekolah');
            $table->string('akreditasi', 10)->nullable()->after('kepala_sekolah');
            $table->year('tahun_berdiri')->nullable()->after('akreditasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sekolah', function (Blueprint $table) {
            // Kalau rollback, hapus 3 kolom ini
            $table->dropColumn(['kepala_sekolah', 'akreditasi', 'tahun_berdiri']);
        });
    }
};