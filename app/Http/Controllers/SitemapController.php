<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\News;
use App\Models\Page;
use App\Models\City;
use App\Models\LocationGroup;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class SitemapController extends Controller
{
    /**
     * Генерирует sitemap.xml для поисковых систем
     */
    public function index(): Response
    {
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
        foreach ($cities as $city) {
            $url = route('city.detail', ['id' => $city->id, 'slug' => Str::slug(Str::transliterate($city->name))]);
            $sitemap .= $this->generateUrlEntry($url, '0.8', 'weekly', $city->updated_at);
        }

        // Группы локаций
        $locationGroups = LocationGroup::all();
        foreach ($locationGroups as $locationGroup) {
            $sitemap .= $this->generateUrlEntry($locationGroup->url, '0.7', 'weekly', $locationGroup->updated_at);
        }

        // Страницы (статические страницы)
        $pages = Page::all();
        foreach ($pages as $page) {
            $url = route('page', ['slug' => $page->slug]);
            $sitemap .= $this->generateUrlEntry($url, '0.6', 'monthly', $page->updated_at);
        }

        // Новости
        $news = News::all();
        foreach ($news as $newsItem) {
            $sitemap .= $this->generateUrlEntry($newsItem->url, '0.7', 'weekly', $newsItem->updated_at);
        }

        // Статьи
        $articles = Article::all();
        foreach ($articles as $article) {
            $sitemap .= $this->generateUrlEntry($article->url, '0.7', 'weekly', $article->updated_at);
        }

        $sitemap .= '</urlset>';

        return response($sitemap, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }

    /**
     * Генерирует robots.txt файл на основе существующего файла
     */
    public function robots(): Response
    {
        // Если файла нет, используем ваш контент по умолчанию
        $robots = "User-agent: *\n";
        $robots .= "Disallow: /admin/\n";
        $robots .= "Disallow: /dashboard/\n";
        $robots .= "Disallow: /api/\n";
        $robots .= "Disallow: /storage/\n";
        $robots .= "Disallow: /vendor/\n";
        $robots .= "Disallow: /.env\n";
        $robots .= "Disallow: /config/\n";
        $robots .= "Disallow: /database/\n";
        $robots .= "Disallow: /resources/\n";
        $robots .= "Disallow: /routes/\n";
        $robots .= "Disallow: /tests/\n";
        $robots .= "Disallow: /bootstrap/cache/\n";
        $robots .= "Disallow: /public/hot\n";
        $robots .= "Disallow: /public/storage/private/\n\n";
        $robots .= "# Разрешаем доступ к основным страницам\n";
        $robots .= "Allow: /\n\n";
        $robots .= "# Sitemap\n";
        $robots .= "Sitemap: " . route('sitemap') . "\n";

        return response($robots, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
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
