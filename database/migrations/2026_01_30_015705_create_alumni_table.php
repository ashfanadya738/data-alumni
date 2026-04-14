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
        Schema::create('alumni', function (Blueprint $table) {
            $table->id('id_alumni');

            $table->string('nisn')->unique();
            $table->string('nama_lengkap');

            $table->enum('jenis_kelamin', [
                'Laki-laki',
                'Perempuan'
            ]);

            $table->string('agama');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');

            $table->text('alamat_domisili');

            $table->string('no_telp')->unique();
            $table->string('email')->unique();

            $table->string('angkatan');
            $table->year('tahun_lulus');

            $table->string('foto')->unique();

            // relasi orang tua
            $table->unsignedBigInteger('id_orangtua');

            // audit
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by');

            $table->timestamps();

            // foreign key
            $table->foreign('id_orangtua')
                ->references('id_orangtua')
                ->on('orang_tua')
                ->cascadeOnDelete();

            $table->foreign('created_by')
                ->references('id_pengguna')
                ->on('pengguna');

            $table->foreign('updated_by')
                ->references('id_pengguna')
                ->on('pengguna');
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumni');
    }
};
