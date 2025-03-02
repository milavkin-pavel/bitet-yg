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

    public function mount($id)
    {
        $this->partnerBusStation = PartnerBusStation::query()->findOrFail($id);
    }

}
