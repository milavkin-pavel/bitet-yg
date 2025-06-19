<?php

namespace App\Livewire\Modules;

use App\Services\TicketBooking\TicketBookingAggregator;
use App\Services\TicketBooking\TicketBookingServiceFactory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class TripList extends Component
{
    #[Locked]
    public $trips;

    public function render(): View
    {
        return view('livewire.modules.trip-list');
    }

    private function parseSelection($selection): array
    {
        $parts = explode("-", $selection, 2);
        
        if (count($parts) !== 2) {
            return ['', ''];
        }
        
        return [$parts[0], $parts[1]];
    }

    #[On(event: 'show-trip-list')]
    public function showTripList($fromId, $toId, $tripDate, TicketBookingServiceFactory $bookingFactory): void
    {
        [$providerId, $fromEntityId] = $this->parseSelection($fromId);

        $this->dispatch('done-search-trip');

        Validator::make(
            [
                "fromId" => $fromEntityId,
                "toId" => $toId,
                "tripDate" => $tripDate,
            ],
            [
                "fromId" => "required|string",
                "toId" => "required|string",
                "tripDate" => "required",
            ],
            [
                "fromId" => "Выберите пункт отправления",
                "toId" => "Выберите пункт назначения",
                "tripDate" => "Выберите дату отправления",
            ]

        )->validate();

        if (Auth::check() && Auth::user()->canBuyTickets == 'Нет') {
            $this->addError('canBuyTickets', 'Вы не можете покупать билеты');
            return;
        }

        $tripDateSecondFormat = date('Y-m-d', strtotime($tripDate));

        // $bookingService = $bookingFactory->create($providerId);
        
        // $this->trips = $bookingService->searchTickets([
        //     "fromId" => $fromEntityId,
        //     "toId" => $toId,
        //     "date" => $tripDateSecondFormat,
        // ]);

        $aggregator = app(TicketBookingAggregator::class);
        
        $this->trips = $aggregator->searchAllProviders([
            "from" => $fromId,
            "to" => $toId,
            "date" => $tripDate,
        ]);

        if (empty($this->trips)) {
            $this->addError('not-found-trips', 'Билетов не найдено. Попробуйте другую дату');
            return;
        }

        session()->put('idDepartPlace', $fromEntityId);
        session()->put('idArrivePlace', $toId);
        session()->put('booking-service-provider-id', $providerId);
    }

}
