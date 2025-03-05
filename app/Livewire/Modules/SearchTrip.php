<?php

namespace App\Livewire\Modules;

use App\Services\BiletAPI\BiletAPIFacade;
use Livewire\Component;

class SearchTrip extends Component
{

    public $from;
    public $to;

    public $fromSelected;
    public $toSelected;
    public $tripDateSelected;

    public function render()
    {
        return view('livewire.modules.search-trip');
    }

    public function mount()
    {
        $this->from = BiletAPIFacade::from();
        $this->to = BiletAPIFacade::to();
    }

    public function search()
    {
        dd([
            $this->fromSelected,
            $this->toSelected,
            $this->tripDateSelected
        ]);
    }

}
