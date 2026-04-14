<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
        // Ubah ENUM
    DB::statement("ALTER TABLE permohonan_sekolah MODIFY COLUMN status_permohonan ENUM('menunggu', 'berhasil') NOT NULL DEFAULT 'menunggu'");
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
