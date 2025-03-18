<?php

namespace App\Livewire\Pages;

use App\Models\Page;
use App\Models\PartnerBusStation;
use App\Models\PopularBusRoute;
use App\Models\Reference;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class Home extends Component
{
    public Collection $references;
    public Collection $popularBusRoutes;
    public Collection $partnerBusStations;
    public Page $aboutCompany;
    public Page $homeArticle;

    public function render()
    {
        return view('livewire.pages.home');
    }

    public function mount()
    {
        $this->references = Reference::query()
            ->where('show_at_home_page', true)
            ->orderBy('order_column')
            ->get(['title', 'content']);
        $this->popularBusRoutes = PopularBusRoute::query()->orderBy('order_column')->get();
        $this->partnerBusStations = PartnerBusStation::query()->orderByDesc('id')->get();
        $this->aboutCompany = Page::query()->where("slug", "=", "about-the-company")->first();
        $this->homeArticle = Page::query()->where("slug", "=", "home-article")->first();
    }

}
