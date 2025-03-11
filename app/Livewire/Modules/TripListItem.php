<?php

namespace App\Livewire\Modules;

use Livewire\Component;

class TripListItem extends Component
{
    public $trip;

    public function render()
    {
        return view('livewire.modules.trip-list-item');
    }

    public function buyTicket(){
        
        session()->put('new-trip', $this->trip);
        $this->redirectRoute('buy-ticket');

    }

}
