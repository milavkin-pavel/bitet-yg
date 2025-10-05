<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\News;
use App\Models\Page;
use App\Models\City;
use App\Models\LocationGroup;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GenerateSitemapCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Генерирует sitemap.xml файл для поисковых систем';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Начинаем генерацию sitemap.xml...');

        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // Статические страницы
        $staticPages = [
            ['url' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['url' => route('cities'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['url' => route('news'), 'priority' => '0.8', 'changefreq' => 'daily'],
            ['url' => route('articles'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['url' => route('buy-ticket'), 'priority' => '0.7', 'changefreq' => 'monthly'],
        ];

        foreach ($staticPages as $page) {
            $sitemap .= $this->generateUrlEntry($page['url'], $page['priority'], $page['changefreq']);
        }

        // Страницы городов
        $cities = City::active()->get();
        $this->info("Добавляем {$cities->count()} городов...");
        foreach ($cities as $city) {
            $url = route('city.detail', ['id' => $city->id, 'slug' => Str::slug(Str::transliterate($city->name))]);
            $sitemap .= $this->generateUrlEntry($url, '0.8', 'weekly', $city->updated_at);
        }

        // Группы локаций
        $locationGroups = LocationGroup::all();
        $this->info("Добавляем {$locationGroups->count()} групп локаций...");
        foreach ($locationGroups as $locationGroup) {
            $sitemap .= $this->generateUrlEntry($locationGroup->url, '0.7', 'weekly', $locationGroup->updated_at);
        }

        // Страницы (статические страницы)
        $pages = Page::all();
        $this->info("Добавляем {$pages->count()} страниц...");
        foreach ($pages as $page) {
            $url = route('page', ['slug' => $page->slug]);
            $sitemap .= $this->generateUrlEntry($url, '0.6', 'monthly', $page->updated_at);
        }

        // Новости
        $news = News::all();
        $this->info("Добавляем {$news->count()} новостей...");
        foreach ($news as $newsItem) {
            $sitemap .= $this->generateUrlEntry($newsItem->url, '0.7', 'weekly', $newsItem->updated_at);
        }

        // Статьи
        $articles = Article::all();
        $this->info("Добавляем {$articles->count()} статей...");
        foreach ($articles as $article) {
            $sitemap .= $this->generateUrlEntry($article->url, '0.7', 'weekly', $article->updated_at);
        }

        $sitemap .= '</urlset>';

        // Сохраняем файл в public директорию
        $filePath = public_path('sitemap.xml');
        file_put_contents($filePath, $sitemap);

        $this->info("Sitemap.xml успешно сгенерирован и сохранен в: {$filePath}");
        
        return Command::SUCCESS;
    }

    /**
     * Генерирует отдельную запись URL для sitemap
     */
    private function generateUrlEntry(string $url, string $priority, string $changefreq, $lastmod = null): string
    {
        $entry = '  <url>' . "\n";
        $entry .= '    <loc>' . htmlspecialchars($url) . '</loc>' . "\n";
        
        if ($lastmod) {
            $entry .= '    <lastmod>' . $lastmod->format('Y-m-d') . '</lastmod>' . "\n";
        }
        
        $entry .= '    <changefreq>' . $changefreq . '</changefreq>' . "\n";
        $entry .= '    <priority>' . $priority . '</priority>' . "\n";
        $entry .= '  </url>' . "\n";

        return $entry;
    }
}
