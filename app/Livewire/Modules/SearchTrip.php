<?php

namespace App\Livewire\Modules;

use App\Services\TicketBooking\TicketBookingAggregator;
use App\Services\TicketBooking\TicketBookingServiceFactory;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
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
    
    public $title = 'Купить билеты на автобус';

    public function render()
    {
        return view('livewire.modules.search-trip');
    }

    public function mount(TicketBookingAggregator $aggregator, $fromSelected = null)
    {
        $this->from = $aggregator->from();
        // Устанавливаем дату по умолчанию на завтра
        $this->tripDateSelected = now()->addDay()->format('Y-m-d');
        
        // Если передан fromSelected, устанавливаем его и обновляем список to
        if ($fromSelected) {
            $this->fromSelected = $fromSelected;
            $this->updateToList($fromSelected);
        }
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
        // Если $fromSelected является массивом, извлекаем значение
        if (is_array($fromSelected)) {
            $fromSelected = $fromSelected['_selector'] ?? '';
        }
        
        $aggregator = app(TicketBookingAggregator::class);
        $this->to = $aggregator->to($fromSelected);
    }

    // #[On('update-selector-data')]
    // public function updateSelectorData($type, $fromSelected = null)
    // {
    //     if ($type === 'from') {
    //         $this->from = app(TicketBookingAggregator::class)->from();
    //     } elseif ($type === 'to' && $fromSelected) {
    //         // Если $fromSelected является массивом, извлекаем значение
    //         if (is_array($fromSelected)) {
    //             $fromSelected = $fromSelected['_selector'] ?? '';
    //         }
    //         $this->to = app(TicketBookingAggregator::class)->to($fromSelected);
    //     }
    // }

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
            return $value['_selector'] == $fromSelected;
        });
        session()->put('trip-from-selected', $fromSelectedItem);

        $toSelectedItem = Arr::first($this->to, function($value) use($toSelected){
            return $value['_selector'] == $toSelected;
        });
        session()->put('trip-to-selected', $toSelectedItem);

        $this->dispatch('show-trip-list', $this->fromSelected, $this->toSelected, $this->tripDateSelected);
    }

}
