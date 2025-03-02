<?php

namespace Database\Factories;

use App\Models\Location;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PopularBusRoute>
 */
class PopularBusRouteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $exampleImagePath = resource_path('img/placeholder-img.png');
        $filename = uniqid() . '.placeholder-img.png';
        Storage::disk('public')->put($filename, file_get_contents($exampleImagePath));
        $images = [$filename];

        return [
            'images' => $images,
            'from_location_id' => Location::all()->random()->id,
            'to_location_id' => Location::all()->random()->id,
            'price' => fake()->numberBetween(500, 10000),
            'order_column' => 0,
        ];
    }
}
