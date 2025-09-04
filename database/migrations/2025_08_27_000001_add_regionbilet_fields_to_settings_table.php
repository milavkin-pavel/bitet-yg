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
            $table->text('regionbilet_api_url')->nullable();
            $table->text('regionbilet_api_user')->nullable();
            $table->text('regionbilet_api_skey')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'regionbilet_api_url',
                'regionbilet_api_user',
                'regionbilet_api_skey',
            ]);
        });
    }
};


