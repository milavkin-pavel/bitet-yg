<?php

namespace App\Livewire\Pages;

use App\Models\PartnerBusStation;
use App\Models\PopularBusRoute;
use App\Models\Reference;
use Livewire\Component;

class Home extends Component
{
    public $references;
    public $popularBusRoutes;
    public $partnerBusStations;

    public function render()
    {
        return view('livewire.pages.home');
    }

    public function mount()
    {
        $this->references = Reference::query()->orderBy('order_column')->get(['title', 'content']);
        $this->popularBusRoutes = PopularBusRoute::query()->orderBy('order_column')->get();
        $this->partnerBusStations = PartnerBusStation::query()->orderByDesc('id')->get();
    }

}
