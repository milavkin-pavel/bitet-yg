<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\City>
 */
class CityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $cities = [
            ['name' => 'Москва', 'region' => 'Московская область', 'latitude' => 55.7558, 'longitude' => 37.6176],
            ['name' => 'Санкт-Петербург', 'region' => 'Ленинградская область', 'latitude' => 59.9311, 'longitude' => 30.3609],
            ['name' => 'Новосибирск', 'region' => 'Новосибирская область', 'latitude' => 55.0084, 'longitude' => 82.9357],
            ['name' => 'Екатеринбург', 'region' => 'Свердловская область', 'latitude' => 56.8431, 'longitude' => 60.6454],
            ['name' => 'Казань', 'region' => 'Республика Татарстан', 'latitude' => 55.8304, 'longitude' => 49.0661],
            ['name' => 'Нижний Новгород', 'region' => 'Нижегородская область', 'latitude' => 56.2965, 'longitude' => 43.9361],
            ['name' => 'Челябинск', 'region' => 'Челябинская область', 'latitude' => 55.1644, 'longitude' => 61.4368],
            ['name' => 'Самара', 'region' => 'Самарская область', 'latitude' => 53.2001, 'longitude' => 50.1500],
            ['name' => 'Омск', 'region' => 'Омская область', 'latitude' => 54.9885, 'longitude' => 73.3242],
            ['name' => 'Ростов-на-Дону', 'region' => 'Ростовская область', 'latitude' => 47.2357, 'longitude' => 39.7015],
        ];

        $city = fake()->randomElement($cities);

        return [
            'name' => $city['name'],
            'region' => $city['region'],
            'country' => 'Россия',
            'timezone' => 'Europe/Moscow',
            'latitude' => $city['latitude'],
            'longitude' => $city['longitude'],
            'is_active' => fake()->boolean(90), // 90% вероятность быть активным
        ];
    }

    /**
     * Создать неактивный город
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Создать город с конкретным регионом
     */
    public function region(string $region): static
    {
        return $this->state(fn (array $attributes) => [
            'region' => $region,
        ]);
    }
}
