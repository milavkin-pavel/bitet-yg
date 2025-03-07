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
        Schema::table('tickets', function (Blueprint $table) {
            $table->integer("idRoute");
            $table->string("departName");
            $table->string("departAddress");
            $table->string("arrivalName");
            $table->string("arrivalAddress");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['idRoute', 'departName', 'departAddress', 'arrivalName', 'arrivalAddress']);
        });
    }
};
