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
        Schema::table('locations', function (Blueprint $table) {
            // Индекс для быстрого поиска по location_group_id
            $table->index('location_group_id', 'idx_locations_group_id');
            
            // Индекс для поиска по title (для LIKE запросов)
            $table->index('title', 'idx_locations_title');
            
            // Индекс для поиска по title_custom (для LIKE запросов)
            $table->index('title_custom', 'idx_locations_title_custom');
            
            // Составной индекс для оптимизации запросов группировки
            $table->index(['location_group_id', 'title'], 'idx_locations_group_title');
            
            // Индекс для provider_id (используется в фильтрах)
            $table->index('provider_id', 'idx_locations_provider');
            
            // Составной индекс для поиска схожих локаций
            $table->index(['location_group_id', 'provider_id', 'title'], 'idx_locations_group_provider_title');
        });
        
        Schema::table('location_groups', function (Blueprint $table) {
            // Индекс для поиска по region
            $table->index('region', 'idx_location_groups_region');
            
            // Индекс для поиска по country
            $table->index('country', 'idx_location_groups_country');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            $table->dropIndex('idx_locations_group_id');
            $table->dropIndex('idx_locations_title');
            $table->dropIndex('idx_locations_title_custom');
            $table->dropIndex('idx_locations_group_title');
            $table->dropIndex('idx_locations_provider');
            $table->dropIndex('idx_locations_group_provider_title');
        });
        
        Schema::table('location_groups', function (Blueprint $table) {
            $table->dropIndex('idx_location_groups_region');
            $table->dropIndex('idx_location_groups_country');
        });
    }
};