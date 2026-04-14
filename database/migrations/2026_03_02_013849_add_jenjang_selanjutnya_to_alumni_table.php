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
    Schema::table('alumni', function (Blueprint $table) {
        $table->string('jenjang_selanjutnya')->nullable()->after('tahun_lulus');
        $table->string('nama_sekolah_lanjut')->nullable()->after('jenjang_selanjutnya');
        $table->string('nama_universitas')->nullable()->after('nama_sekolah_lanjut');
        $table->string('jurusan')->nullable()->after('nama_universitas');
        $table->string('nama_perusahaan')->nullable()->after('jurusan');
        $table->string('posisi_kerja')->nullable()->after('nama_perusahaan');
        $table->string('jenis_usaha')->nullable()->after('posisi_kerja');
    });
}

public function down(): void
{
    Schema::table('alumni', function (Blueprint $table) {
        $table->dropColumn([
            'jenjang_selanjutnya',
            'nama_sekolah_lanjut',
            'nama_universitas',
            'jurusan',
            'nama_perusahaan',
            'posisi_kerja',
            'jenis_usaha',
        ]);
    });
}
};
