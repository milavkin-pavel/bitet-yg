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

    // public function updatedFromSelected($value){
    //     $this->to = BiletAPIFacade::to($value);
    // }

    public function search()
    {
        // dd([
        //     $this->fromSelected,
        //     $this->toSelected,
        //     $this->tripDateSelected
        // ]);

        $this->dispatch('show-trip-list', $this->fromSelected, $this->toSelected, $this->tripDateSelected);
    }

}
