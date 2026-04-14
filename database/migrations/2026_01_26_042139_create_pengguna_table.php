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
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id('id_pengguna');
            $table->string('nama_pengguna')->unique();
            $table->string('email')->unique();
            $table->string('kata_sandi');
            $table->enum('jenis_pengguna', [
                'superadmin',
                'admin_smp',
                'guru_smp',
                'admin_sekolah_luar'
            ]);

            // Kolom tetap ada, tapi FK ditunda untuk menghindari circular
            $table->unsignedBigInteger('id_sekolah')->nullable();

            // audit waktu
            $table->timestamps(); // gunakan timestamps saja

            // audit siapa yang buat & edit
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            // ❌ Hapus FK sementara supaya migrasi tidak gagal
            // FK id_sekolah akan ditambahkan di migration terpisah setelah sekolah dibuat
            // FK created_by / updated_by ke pengguna juga akan ditambahkan nanti
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
