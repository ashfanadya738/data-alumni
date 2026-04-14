<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_langganan', function (Blueprint $table) {
            $table->string('order_id')->nullable()->unique()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('ai_langganan', function (Blueprint $table) {
            $table->dropColumn('order_id');
        });
    }
};