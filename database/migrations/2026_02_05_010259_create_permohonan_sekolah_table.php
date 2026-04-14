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

           Schema::create('permohonan_sekolah', function (Blueprint $table) {
            $table->id();

            // kode & tanggal (dibuat sistem)
            $table->string('kode_permohonan', 50)->unique();
            $table->date('tanggal_permohonan');

            // data sekolah
            $table->string('nama_sekolah', 150);
            $table->string('jenjang_sekolah', 10)->default('SMP');

            // INDOREGION (KONSISTEN)
            $table->unsignedInteger('provinsiID');
            $table->unsignedInteger('kabupatenID');
            $table->unsignedInteger('kecamatanID')->nullable();
            $table->string('desaID', 20)->nullable();

            // kontak (HARUS UNIK)
            $table->string('email_kontak')->unique();
            $table->string('no_kontak', 20)->unique();

            // status permohonan
            $table->enum('status_permohonan', ['pending', 'disetujui', 'ditolak'])
                  ->default('pending');

            $table->text('catatan_admin')->nullable();

            // audit
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();

            // =========================
            // UNIQUE RULE
            // nama sekolah tidak boleh sama
            // DALAM PROVINSI YANG SAMA
            // =========================
            $table->unique(
                ['nama_sekolah', 'provinsiID'],
                'unique_permohonan_nama_sekolah_provinsi'
            );

            // =========================
            // FOREIGN KEY
            // =========================
            $table->foreign('provinsiID')
                  ->references('provinsiID')
                  ->on('provinsi')
                  ->cascadeOnDelete();

            $table->foreign('kabupatenID')
                  ->references('kabupatenID')
                  ->on('kabupaten')
                  ->cascadeOnDelete();

            $table->foreign('kecamatanID')
                  ->references('kecamatanID')
                  ->on('kecamatan')
                  ->nullOnDelete();

            $table->foreign('desaID')
                  ->references('desaID')
                  ->on('desa')
                  ->nullOnDelete();

            $table->foreign('created_by')
                  ->references('id_pengguna')
                  ->on('pengguna')
                  ->nullOnDelete();

            $table->foreign('updated_by')
                  ->references('id_pengguna')
                  ->on('pengguna')
                  ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permohonan_sekolah');
    }
};
