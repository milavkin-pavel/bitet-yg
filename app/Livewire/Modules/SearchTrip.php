<?php

namespace App\Livewire\Modules;

use App\Services\BiletAPI\BiletAPIFacade;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\On;
use Livewire\Component;

class SearchTrip extends Component
{

    public $from;
    public $to;

    public $fromSelected;
    public $toSelected;
    public $tripDateSelected;

    public $inSearchState = false;

    public function render()
    {
        return view('livewire.modules.search-trip');
    }

    public function mount()
    {

        $this->from = Cache::flexible("search_from_locations", [5, 600], function(){
            return BiletAPIFacade::from();
        });

        $this->to = Cache::flexible("search_to_locations", [5, 600], function(){
            return BiletAPIFacade::to();
        });

    }

    // public function updatedFromSelected($value){
    //     $this->to = BiletAPIFacade::to($value);
    // }

    #[On('start-search-trip')]
    public function searchByParams($fromId, $toId, $tripDate)
    {
        $this->fromSelected = $fromId;
        $this->toSelected = $toId;
        $this->tripDateSelected = $tripDate;
        $this->search();
    }

    #[On('done-search-trip')]
    public function doneSearchTrips()
    {
        $this->inSearchState = false;
    }

    public function search()
    {
        $this->inSearchState = true;
        $this->dispatch('show-trip-list', $this->fromSelected, $this->toSelected, $this->tripDateSelected);
    }

}
