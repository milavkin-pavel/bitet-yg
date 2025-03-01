<?php

use App\Models\Location;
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
        Schema::create('popular_bus_routes', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->text('images');
            $table->foreignIdFor(Location::class, 'from_location_id');
            $table->foreignIdFor(Location::class, 'to_location_id');
            $table->float('price');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('popular_bus_routes');
    }
};
