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
        Schema::table('settings', function (Blueprint $table) {
            $table->text('nalchik_south_api_url')->nullable();
            $table->text('nalchik_south_api_login')->nullable();
            $table->text('nalchik_south_api_password')->nullable();
            $table->text('krasnodar_api_url')->nullable();
            $table->text('krasnodar_api_login')->nullable();
            $table->text('krasnodar_api_password')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'nalchik_south_api_url',
                'nalchik_south_api_login',
                'nalchik_south_api_password',
                'krasnodar_api_url',
                'krasnodar_api_login',
                'krasnodar_api_password',
            ]);
        });
    }
};
