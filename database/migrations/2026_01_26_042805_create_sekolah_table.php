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
        Schema::create('sekolah', function (Blueprint $table) {
    $table->id('id_sekolah');

    $table->string('npsn_sekolah', 20)->unique();
    $table->string('nama_sekolah', 150)->unique();
    $table->enum('jenjang_sekolah', ['SMP'])->default('SMP');

    // Relasi ke IndoRegion
    $table->unsignedInteger('provinsiID')->nullable();
    $table->unsignedInteger('kabupatenID')->nullable();
    $table->unsignedInteger('kecamatanID')->nullable();
    $table->string('desaID', 20)->nullable(); // ✅ Sesuai dengan tabel desa

    // Alamat dan status
    $table->string('alamat_sekolah', 255)->nullable();
    $table->enum('status_sekolah', ['NEGERI', 'SWASTA']);
    $table->string('telepon_sekolah', 20)->nullable();
    $table->string('logo_sekolah', 255)->nullable()->unique();

    // Audit
    $table->unsignedBigInteger('created_by')->nullable();
    $table->unsignedBigInteger('updated_by')->nullable();

    // Timestamps
    $table->timestamps();

    // Foreign key
    $table->foreign('provinsiID')->references('provinsiID')->on('provinsi')->nullOnDelete();
    $table->foreign('kabupatenID')->references('kabupatenID')->on('kabupaten')->nullOnDelete();
    $table->foreign('kecamatanID')->references('kecamatanID')->on('kecamatan')->nullOnDelete();
    $table->foreign('desaID')->references('desaID')->on('desa')->nullOnDelete();

    $table->foreign('created_by')->references('id_pengguna')->on('pengguna')->nullOnDelete();
    $table->foreign('updated_by')->references('id_pengguna')->on('pengguna')->nullOnDelete();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('pengguna', function (Blueprint $table) {
            $table->dropForeign(['id_sekolah']);
        });

        Schema::table('sekolah', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);
        });
    }
};