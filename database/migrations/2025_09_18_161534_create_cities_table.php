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
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Название города');
            $table->string('region')->nullable()->comment('Регион/область');
            $table->string('country')->default('Россия')->comment('Страна');
            $table->string('timezone')->default('Europe/Moscow')->comment('Часовой пояс');
            $table->decimal('latitude', 10, 8)->nullable()->comment('Широта');
            $table->decimal('longitude', 11, 8)->nullable()->comment('Долгота');
            $table->boolean('is_active')->default(true)->comment('Активен ли город');
            $table->timestamps();
            
            $table->index(['name', 'region']);
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};
