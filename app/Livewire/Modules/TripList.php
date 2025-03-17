<?php

namespace App\Livewire\Modules;

use App\Services\BiletAPI\BiletAPIFacade;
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

    #[On(event: 'show-trip-list')]
    public function showTripList($fromId, $toId, $tripDate): void
    {
        $this->dispatch('done-search-trip');

        Validator::make(
            [
                "fromId" => $fromId,
                "toId" => $toId,
                "tripDate" => $tripDate,
            ],
            [
                "fromId" => "required|int",
                "toId" => "required|int",
                "tripDate" => "required",
            ],
            [
                "fromId" => "Выберите пункт отправления",
                "toId" => "Выберите пункт назначения",
                "tripDate" => "Выберите дату отправления",
            ]

        )->validate();

        // if (empty(Auth::user())) {
        //     $this->addError('not-auth', 'Авторизуйтесь для поиска билетов');
        //     return;
        // }

        if (Auth::check() && Auth::user()->canBuyTickets == 'Нет') {
            $this->addError('canBuyTickets', 'Вы не можете покупать билеты');
            return;
        }

        $tripDateSecondFormat = date('Y-m-d', strtotime($tripDate));

        $this->trips = BiletAPIFacade::gettrip($fromId, $toId, $tripDateSecondFormat);

        if (empty($this->trips)) {
            $this->addError('not-found-trips', 'Билетов не найдено. Попробуйте другую дату');
            return;
        }

        session()->put('idDepartPlace', $fromId);

    }

}
