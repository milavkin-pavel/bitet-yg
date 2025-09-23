<?php

namespace App\Livewire\Modules;

use App\Services\TicketBooking\TicketBookingAggregator;
use App\Services\TicketBooking\TicketBookingServiceFactory;
use App\Models\UserEvent;
use App\Models\Location;
use App\Models\LocationGroup;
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
        $this->dispatch('done-search-trip');

        Validator::make(
            [
                "fromId" => $fromId,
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

        $aggregator = app(TicketBookingAggregator::class);
        
        $this->trips = $aggregator->searchAllProviders([
            "from" => $fromId,
            "to" => $toId,
            "date" => $tripDate,
        ]);

        // Получаем названия городов
        $fromName = $this->getLocationName($fromId);
        $toName = $this->getLocationName($toId);
        
        // Создаем событие поиска
        UserEvent::createSearchEvent([
            'from' => $fromName,
            'to' => $toName,
            'from_id' => $fromId,
            'to_id' => $toId,
            'date' => $tripDate,
            'results_count' => count($this->trips),
        ], Auth::id());

        if (empty($this->trips)) {
            $this->addError('not-found-trips', 'Билетов не найдено. Попробуйте другую дату');
            return;
        }
    }

    /**
     * Получить название локации по ID
     */
    private function getLocationName(string $locationId): string
    {
        // Проверяем, является ли это группой локаций
        if (str_starts_with($locationId, 'location_group-')) {
            $groupId = (int) str_replace('location_group-', '', $locationId);
            $locationGroup = LocationGroup::find($groupId);
            if ($locationGroup) {
                return $locationGroup->name . ($locationGroup->region ? ', ' . $locationGroup->region : '');
            }
        }
        
        // Проверяем, является ли это отдельной локацией
        if (str_starts_with($locationId, 'location-')) {
            $locationId = (int) str_replace('location-', '', $locationId);
            $location = Location::find($locationId);
            if ($location) {
                return $location->display_name;
            }
        }
        
        // Если не удалось определить тип, возвращаем оригинальный ID
        return $locationId;
    }

}
