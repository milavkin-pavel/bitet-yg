<?php

namespace App\Livewire\Modules;

use App\Services\BiletAPI\BiletAPIFacade;
use App\Services\TicketBooking\TicketBookingAggregator;
use App\Services\TicketBooking\TicketBookingServiceFactory;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\On;
use Livewire\Component;

class SearchTrip extends Component
{

    public $from;
    public $to = [];

    public $fromSelected;
    public $toSelected;
    public $tripDateSelected;

    public $inSearchState = false;

    public function render()
    {
        return view('livewire.modules.search-trip');
    }

    public function mount(TicketBookingAggregator $aggregator)
    {

        // $this->from = Cache::flexible("search_from_locations", [5, 600], function(){
        //     return BiletAPIFacade::from();
        // });

        $this->from = $aggregator->from();

    }

    public function rendered()
    {
        $this->dispatch('search-trip-updated-from');
    }

    public function updatedFromSelected($fromSelected, TicketBookingServiceFactory $bookingFactory){
        $provider_and_id = explode("-", $fromSelected, 2);
        $bookingService = $bookingFactory->create($provider_and_id[0]);
        $this->to = $bookingService->to();
    }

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
        $fromSelected = $this->fromSelected;
        $toSelected = $this->toSelected;

        $fromSelectedItem = Arr::first($this->from, function($value) use($fromSelected){
            return $value['id'] == $fromSelected;
        });
        session()->put('trip-from-selected', $fromSelectedItem);

        $toSelectedItem = Arr::first($this->to, function($value) use($toSelected){
            return $value['id'] == $toSelected;
        });
        session()->put('trip-to-selected', $toSelectedItem);

        $this->dispatch('show-trip-list', $this->fromSelected, $this->toSelected, $this->tripDateSelected);
    }

}
