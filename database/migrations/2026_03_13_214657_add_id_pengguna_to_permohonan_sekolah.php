<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permohonan_sekolah', function (Blueprint $table) {
            // Relasi ke akun admin yang dibuat saat permohonan
            $table->unsignedBigInteger('id_pengguna')->nullable()->after('no_kontak');
            $table->foreign('id_pengguna')
                  ->references('id_pengguna')
                  ->on('pengguna')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('permohonan_sekolah', function (Blueprint $table) {
            $table->dropForeign(['id_pengguna']);
            $table->dropColumn('id_pengguna');
        });
    }
};