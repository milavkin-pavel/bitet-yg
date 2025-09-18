<?php

namespace App\Livewire\Pages;

use App\Models\LocationGroup;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class Cities extends Component
{
    public Collection $locationGroups;
    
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
        // Кешируем группы локаций на 1 час
        $this->locationGroups = Cache::remember('location_groups', 60*60, function () {
            return LocationGroup::query()
                ->withCount('locations')
                ->orderBy('name')
                ->get();
        });
    }
}
