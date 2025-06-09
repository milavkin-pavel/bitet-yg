<?php

namespace App\Livewire\Pages;

use App\Models\Page;
use App\Models\PartnerBusStation;
use App\Models\PopularBusRoute;
use App\Models\Reference;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class Home extends Component
{
    public Collection $references;
    public Collection $popularBusRoutes;
    public Collection $partnerBusStations;
    public ?Page $aboutCompany = null;
    public ?Page $homeArticle = null;
    public array $providersList;
    
    // Использование метода render для подгрузки данных
    public function render()
    {
        $this->loadCachedData();
        return view('livewire.pages.home');
    }
    
    // Переносим загрузку данных в отдельный метод
    private function loadCachedData(): void
    {
        // Кешируем ссылки на 60 минут
        $this->references = Cache::remember('home_references', 60*60, function () {
            return Reference::query()
                ->where('show_at_home_page', true)
                ->orderBy('order_column')
                ->get();
        });
        
        // Кешируем популярные маршруты на 30 минут
        $this->popularBusRoutes = Cache::remember('popular_bus_routes', 60*30, function () {
            return PopularBusRoute::query()
                ->orderBy('order_column')
                ->take(10) // Ограничиваем количество
                ->get();
        });
        
        // Кешируем партнерские автостанции на 1 час
        $this->partnerBusStations = Cache::remember('partner_bus_stations', 60*60, function () {
            return PartnerBusStation::query()
                ->orderByDesc('id')
                ->take(20) // Ограничиваем количество
                ->get();
        });
        
        // Кешируем страницы на длительное время (они редко меняются)
        $this->aboutCompany = Cache::remember('about_company_page', 60*60*24, function () {
            return Page::query()
                ->where("slug", "=", "about-the-company")
                ->first();
        });
        
        $this->homeArticle = Cache::remember('home_article_page', 60*60*24, function () {
            return Page::query()
                ->where("slug", "=", "home-article")
                ->first();
        });
    }
    
    // Метод mount оставлен пустым, данные загружаются в render
    public function mount()
    {
        $this->providersList = config('app.enabled_providers', []);
    }
}