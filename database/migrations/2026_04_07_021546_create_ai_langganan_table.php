<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_langganan', function (Blueprint $table) {
            $table->id('id_ai_langganan');

            // Relasi ke tabel sekolah (bukan sekolah_luars)
            $table->unsignedBigInteger('id_sekolah');
            $table->foreign('id_sekolah')
                  ->references('id_sekolah')
                  ->on('sekolah')
                  ->onDelete('cascade');

            // Relasi ke tabel pengguna
            $table->unsignedBigInteger('id_pengguna');
            $table->foreign('id_pengguna')
                  ->references('id_pengguna')
                  ->on('pengguna')
                  ->onDelete('cascade');

            // Paket
            $table->enum('paket', ['trial', 'bulanan', 'tiga_bulan', 'tahunan'])
                  ->default('trial');

            // Status
            $table->enum('status', ['trial', 'aktif', 'pending', 'expired', 'ditolak'])
                  ->default('trial');

            // Bukti transfer
            $table->string('bukti_transfer')->nullable();

            // Catatan superadmin (saat reject)
            $table->text('catatan_superadmin')->nullable();

            // Periode aktif
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_expired')->nullable();

            // Siapa superadmin yang verifikasi
            $table->unsignedBigInteger('diverifikasi_oleh')->nullable();
            $table->foreign('diverifikasi_oleh')
                  ->references('id_pengguna')
                  ->on('pengguna')
                  ->onDelete('set null');

            $table->timestamp('diverifikasi_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_langganan');
    }
};