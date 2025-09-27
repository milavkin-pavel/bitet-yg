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
        Schema::table('location_groups', function (Blueprint $table) {
            $table->longText('yandex_map_script')->nullable()->comment('Скрипт для вставки Яндекс.Карты');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('location_groups', function (Blueprint $table) {
            $table->dropColumn('yandex_map_script');
        });
    }
};
