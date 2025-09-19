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
            $table->string('seo_title')->nullable()->after('name');
            $table->text('seo_description')->nullable()->after('seo_title');
            $table->string('address')->nullable()->after('seo_description');
            $table->string('phone')->nullable()->after('address');
            $table->text('working_hours')->nullable()->after('phone');
            $table->text('how_to_get')->nullable()->after('working_hours');
            $table->longText('description')->nullable()->after('how_to_get');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('location_groups', function (Blueprint $table) {
            $table->dropColumn([
                'seo_title',
                'seo_description', 
                'address',
                'phone',
                'working_hours',
                'how_to_get',
                'description'
            ]);
        });
    }
};
