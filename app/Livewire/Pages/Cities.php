<?php

namespace App\Livewire\Pages;

use App\Models\City;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class Cities extends Component
{
    public Collection $cities;
    
    public function mount()
    {
        $this->loadData();
    }
    
    public function render()
    {
        return view('livewire.pages.cities');
    }
    
    private function loadData(): void
    {
        // Кешируем города на 1 час
        $this->cities = Cache::remember('active_cities', 60*60, function () {
            return City::query()
                ->active()
                ->withCount('locationGroups')
                ->orderBy('name')
                ->get();
        });
    }
}
