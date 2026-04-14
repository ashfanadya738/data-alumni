<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lisensi_request', function (Blueprint $table) {
            $table->id('id_request');
            $table->unsignedBigInteger('id_lisensi');
            $table->unsignedBigInteger('id_pengguna');
            $table->enum('tipe_request', ['tahunan', '2tahun']);
            $table->string('no_hp_pemohon', 20);
            $table->text('catatan_pemohon')->nullable();

            // Status alur
            $table->enum('status_request', [
                'pending',              // baru masuk
                'disetujui',            // superadmin setujui, kasih info transfer
                'ditolak',              // superadmin tolak
                'menunggu_pembayaran',  // info transfer sudah dikirim
                'bukti_dikirim',        // admin sekolah upload bukti
                'bukti_ditolak',        // superadmin tolak bukti
                'lunas',                // superadmin konfirmasi lunas → lisensi aktif
            ])->default('pending');

            // Superadmin isi saat setujui
            $table->string('nominal_transfer', 50)->nullable();
            $table->string('nama_bank', 50)->nullable();
            $table->string('no_rekening', 50)->nullable();
            $table->string('atas_nama', 100)->nullable();
            $table->date('batas_transfer')->nullable();
            $table->text('catatan_superadmin')->nullable();

            // Bukti transfer dari admin sekolah
            $table->string('bukti_transfer', 255)->nullable();
            $table->timestamp('bukti_dikirim_at')->nullable();

            // Konfirmasi superadmin
            $table->text('catatan_tolak_bukti')->nullable();
            $table->unsignedBigInteger('dikonfirmasi_oleh')->nullable();
            $table->timestamp('dikonfirmasi_at')->nullable();

            $table->foreign('id_lisensi')->references('id_lisensi')->on('lisensi_sekolah')->cascadeOnDelete();
            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->cascadeOnDelete();
            $table->foreign('dikonfirmasi_oleh')->references('id_pengguna')->on('pengguna')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lisensi_request');
    }
};