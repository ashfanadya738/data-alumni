<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom id_alumni
        Schema::table('pengguna', function (Blueprint $table) {
            $table->unsignedBigInteger('id_alumni')->nullable()->after('id_sekolah');
        });

        // 2. Tambah value 'alumni' ke enum jenis_pengguna
        DB::statement("
            ALTER TABLE pengguna
            MODIFY COLUMN jenis_pengguna
            ENUM('superadmin','admin_smp','guru_smp','admin_sekolah_luar','alumni')
            NOT NULL
        ");
    }

    public function down(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->dropColumn('id_alumni');
        });

        DB::statement("
            ALTER TABLE pengguna
            MODIFY COLUMN jenis_pengguna
            ENUM('superadmin','admin_smp','guru_smp','admin_sekolah_luar')
            NOT NULL
        ");
    }
};