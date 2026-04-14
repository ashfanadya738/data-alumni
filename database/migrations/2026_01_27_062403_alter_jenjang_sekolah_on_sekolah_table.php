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
            Schema::table('sekolah', function (Blueprint $table) {
            // Ubah enum menjadi string default SMP
            $table->string('jenjang_sekolah', 10)
                ->default('SMP')
                ->change();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
          Schema::table('sekolah', function (Blueprint $table) {
        // Balikin lagi ke enum kalau rollback
        $table->enum('jenjang_sekolah', ['SMP'])
              ->default('SMP')
              ->change();
    });
    }
};
