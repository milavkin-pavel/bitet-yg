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
    
    /**
     * Получить селектор первого location group для передачи в search-trip
     */
    public function getFirstLocationGroupSelector(): ?string
    {
        if ($this->locationGroups->isNotEmpty()) {
            $firstLocationGroup = $this->locationGroups->first();
            return "location_group-{$firstLocationGroup->id}";
        }
        
        return null;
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
            ->get()
            ->filter(function ($locationGroup) {
                // Фильтруем группы с недостаточными данными
                // Группа считается заполненной, если есть хотя бы 2 из основных полей
                $filledFields = 0;
                
                if (!empty($locationGroup->address)) $filledFields++;
                if (!empty($locationGroup->phone)) $filledFields++;
                if (!empty($locationGroup->working_hours)) $filledFields++;
                if (!empty($locationGroup->how_to_get)) $filledFields++;
                if (!empty($locationGroup->description)) $filledFields++;
                
                // Показываем группу только если заполнено минимум 2 поля
                return $filledFields >= 2;
            });
    }
}
