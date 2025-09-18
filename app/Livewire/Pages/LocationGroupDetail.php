<?php

namespace App\Livewire\Pages;

use App\Models\LocationGroup;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class LocationGroupDetail extends Component
{
    public LocationGroup $locationGroup;
    public Collection $locations;
    public int $locationGroupId;
    public string $slug;
    
    public function mount(int $id, string $slug)
    {
        $this->locationGroupId = $id;
        $this->slug = $slug;
        $this->loadData();
    }
    
    public function render()
    {
        return view('livewire.pages.location-group-detail');
    }
    
    private function loadData(): void
    {
        // Загружаем группу локаций с её автовокзалами
        $this->locationGroup = Cache::remember("location_group_{$this->locationGroupId}", 60*60, function () {
            return LocationGroup::query()
                ->with(['locations', 'cities'])
                ->findOrFail($this->locationGroupId);
        });
        
        // Получаем все автовокзалы в этой группе
        $this->locations = $this->locationGroup->locations()
            ->orderBy('title')
            ->get();
    }
}