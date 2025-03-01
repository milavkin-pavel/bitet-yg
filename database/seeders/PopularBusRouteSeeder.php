<?php

namespace Database\Seeders;

use App\Models\PopularBusRoute;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PopularBusRouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PopularBusRoute::factory(5)->create();
    }
}
