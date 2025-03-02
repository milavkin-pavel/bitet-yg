<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $pages = [
            [
                "title" => "Пассажирам",
                "slug" => "for-passengers",
            ],
            [
                "title" => "Справочная",
                "slug" => "reference",
            ],
            [
                "title" => "Сотрудничество",
                "slug" => "cooperation",
            ],
            [
                "title" => "Публичная оферта",
                "slug" => "public-offer",
            ],
            [
                "title" => "Заявление о возврате",
                "slug" => "refund-request",
            ],
            [
                "title" => "Аренда автобуса",
                "slug" => "bus-rental",
            ],
            [
                "title" => "О компании",
                "slug" => "about-the-company",
            ],
            [
                "title" => "Политика конфиденциальности",
                "slug" => "privacy-policy",
            ],
            [
                "title" => "Статья на главной странице",
                "slug" => "home-article",
            ],
            [
                "title" => "Контакты",
                "slug" => "contacts",
            ],
        ];

        foreach ($pages as $page) {
            
            $exampleImagePath = resource_path('img/mainBg.png');
            $filename = uniqid() . '.placeholder-img.png';
            Storage::disk('public')->put($filename, file_get_contents($exampleImagePath));
            $images = [$filename];

            Page::create([
                "slug" => $page['slug'],
                "title" => $page['title'],
                "seo_title" => $page['title'],
                "seo_description" => $page['title'],
                "images" => $images,
                "content" => fake()->paragraphs(rand(5, 15), true),
            ]);

        }

    }
}
