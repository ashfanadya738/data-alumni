<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('permohonan_sekolah', function (Blueprint $table) {
        $table->string('midtrans_order_id')->nullable()->after('status_permohonan');
        $table->string('tipe_daftar')->nullable()->after('midtrans_order_id');
        $table->string('paket_langganan')->nullable()->after('tipe_daftar');
        $table->integer('durasi_hari')->nullable()->after('paket_langganan');
        $table->bigInteger('harga_langganan')->nullable()->after('durasi_hari');
    });
}

public function down(): void
{
    Schema::table('permohonan_sekolah', function (Blueprint $table) {
        $table->dropColumn([
            'midtrans_order_id',
            'tipe_daftar',
            'paket_langganan',
            'durasi_hari',
            'harga_langganan',
        ]);
    });
}
};
