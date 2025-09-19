<?php

namespace App\Livewire\Pages;

use App\Models\City;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class CityDetail extends Component
{
    public City $city;
    public Collection $locationGroups;
    public int $cityId;
    public string $slug;
    
    public function mount(int $id, string $slug)
    {
        $this->cityId = $id;
        $this->slug = $slug;
        $this->loadData();
    }
    
    public function render()
    {
        return view('livewire.pages.city-detail');
    }
    
    private function loadData(): void
    {
        // Загружаем город с его группами локаций
        $this->city = Cache::remember("city_{$this->cityId}", 60*60, function () {
            return City::query()
                ->active()
                ->with(['locationGroups.locations'])
                ->findOrFail($this->cityId);
        });
        
        // Получаем группы локаций для этого города с новыми полями
        $this->locationGroups = $this->city->locationGroups()
            ->withCount('locations')
            ->orderBy('name')
            ->get();
    }
}
