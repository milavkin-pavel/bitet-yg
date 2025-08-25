<?php

namespace App\Livewire\Pages\PartnerBusStations;

use App\Models\PartnerBusStation;
use Livewire\Component;

class PartnerBusStationsItem extends Component
{
    public PartnerBusStation $partnerBusStation;

    public function render()
    {
        return view('livewire.pages.partner-bus-stations.partner-bus-stations-item');
    }

    public function mount(int $id, ?string $slug = null)
    {
        $this->partnerBusStation = PartnerBusStation::findOrFail($id);
        
        // Редирект на правильный URL, если slug не совпадает или отсутствует
        if ($slug !== $this->partnerBusStation->slug) {
            return redirect()->to($this->partnerBusStation->url);
        }
    }
}
