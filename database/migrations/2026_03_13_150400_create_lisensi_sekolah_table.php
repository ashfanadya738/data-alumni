<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lisensi_sekolah', function (Blueprint $table) {
            $table->id('id_lisensi');

            // Relasi ke pengguna (admin_sekolah_luar)
            $table->unsignedBigInteger('id_pengguna');
            $table->foreign('id_pengguna')
                  ->references('id_pengguna')
                  ->on('pengguna')
                  ->cascadeOnDelete();

            // Kode lisensi unik, contoh: LIS-2024-00001
            $table->string('kode_lisensi', 30)->unique();

            // Tipe lisensi
            $table->enum('tipe_lisensi', ['trial', 'berbayar'])->default('trial');

            // Masa berlaku
            $table->date('tanggal_mulai');
            $table->date('tanggal_expired');

            // Status lisensi
            $table->enum('status_lisensi', ['aktif', 'expired', 'suspended'])->default('aktif');

            // Sudah diaktivasi oleh admin sekolah?
            $table->boolean('sudah_diaktivasi')->default(false);
            $table->timestamp('aktivasi_at')->nullable();

            // Audit
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id_pengguna')->on('pengguna')->nullOnDelete();
            $table->foreign('updated_by')->references('id_pengguna')->on('pengguna')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lisensi_sekolah');
    }
};