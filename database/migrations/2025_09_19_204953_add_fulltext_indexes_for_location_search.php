<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Добавляем полнотекстовые индексы для MySQL
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE locations ADD FULLTEXT(title, title_custom)');
            DB::statement('ALTER TABLE location_groups ADD FULLTEXT(name, region, country)');
        }
        
        // Для PostgreSQL добавляем GIN индексы
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE INDEX idx_locations_title_gin ON locations USING gin(to_tsvector(\'russian\', title))');
            DB::statement('CREATE INDEX idx_locations_title_custom_gin ON locations USING gin(to_tsvector(\'russian\', title_custom))');
            DB::statement('CREATE INDEX idx_location_groups_name_gin ON location_groups USING gin(to_tsvector(\'russian\', name))');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE locations DROP INDEX title');
            DB::statement('ALTER TABLE location_groups DROP INDEX name');
        }
        
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS idx_locations_title_gin');
            DB::statement('DROP INDEX IF EXISTS idx_locations_title_custom_gin');
            DB::statement('DROP INDEX IF EXISTS idx_location_groups_name_gin');
        }
    }
};