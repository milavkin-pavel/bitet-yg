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
            $table->string('region')->nullable()->after('name');
            $table->string('country')->nullable()->after('region');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('location_groups', function (Blueprint $table) {
            $table->dropColumn(['region', 'country']);
        });
    }
};
