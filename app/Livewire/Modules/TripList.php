<?php

namespace App\Livewire\Modules;

use Livewire\Attributes\On;
use Livewire\Component;

class TripList extends Component
{
    public function render()
    {
        return view('livewire.modules.trip-list');
    }

    #[On(event: 'show-trip-list')]
    public function showTripList($fromId, $toId, $tripDate)
    {
        
    }

}
