<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $exampleImagePath = resource_path('img/mainBg.png');
        $filename = uniqid() . '.mainBg.png';
        Storage::disk('public')->put($filename, file_get_contents($exampleImagePath));
        $images = [$filename];

        return [
            "title" => fake()->text(rand(24, 99)),
            "images" => $images,
            "content" => implode("<br>", fake()->paragraphs(rand(1, 5))),
            "seo_title" => fake()->text(rand(24, 99)),
            "seo_description" => fake()->text(rand(24, 99)),
        ];
    }
}
