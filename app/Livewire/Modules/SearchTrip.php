<?php

namespace App\Livewire\Modules;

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
        $this->from = $aggregator->from();
    }

    public function rendered()
    {
        $this->dispatch('search-trip-updated-from');
    }

    private function parseSelection(string $selection): array
    {
        $parts = explode("-", $selection, 2);
        
        if (count($parts) !== 2) {
            throw new \Exception("Selection must contain provider and ID: {$selection}");
        }
        
        return [$parts[0], $parts[1]];
    }

    public function updatedFromSelected($fromSelected){
        $this->updateToList($fromSelected);
    }

    private function updateToList($fromSelected)
    {
        $aggregator = app(TicketBookingAggregator::class);
        // [$providerId, $entityId] = $this->parseSelection($fromSelected);
        // $bookingService = $bookingFactory->create($providerId);
        // $this->toSelected = null;
        $this->to = $aggregator->to($fromSelected);
    }

    #[On('start-search-trip')]
    public function searchByParams($fromId, $toId, $tripDate)
    {
        $this->updateToList($fromId);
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
            return $value['_uid'] == $fromSelected;
        });
        session()->put('trip-from-selected', $fromSelectedItem);

        $toSelectedItem = Arr::first($this->to, function($value) use($toSelected){
            return $value['id'] == $toSelected;
        });
        session()->put('trip-to-selected', $toSelectedItem);

        $this->dispatch('show-trip-list', $this->fromSelected, $this->toSelected, $this->tripDateSelected);
    }

}
