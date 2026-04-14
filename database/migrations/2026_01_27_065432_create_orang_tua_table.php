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
        Schema::create('orang_tua', function (Blueprint $table) {
        $table->id('id_orangtua');

        // simpan dulu tanpa FK alumni
        $table->unsignedBigInteger('id_alumni')->nullable();

        $table->string('nama_ayah')->nullable();
        $table->string('pekerjaan_ayah')->nullable();
        $table->string('no_hp_ayah',20)->nullable();

        $table->string('nama_ibu')->nullable();
        $table->string('pekerjaan_ibu')->nullable();
        $table->string('no_hp_ibu',20)->nullable();

        $table->string('nama_wali')->nullable();
        $table->string('hubungan_wali')->nullable();
        $table->string('no_hp_wali',20)->nullable();

        $table->text('alamat')->nullable();

        // audit
        $table->unsignedBigInteger('created_by')->nullable();
        $table->unsignedBigInteger('updated_by')->nullable();

        $table->timestamps();

        // FK user
        $table->foreign('created_by')
            ->references('id_pengguna')->on('pengguna')->nullOnDelete();
        $table->foreign('updated_by')
            ->references('id_pengguna')->on('pengguna')->nullOnDelete();
    });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orang_tua');
    }
};
