<?php

namespace App\Livewire\Modules;

use App\Models\Settings;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class TripListItem extends Component
{
    #[Locked]
    public $trip;

    #[Locked]
    public $trip_extra_charge_rub;

    #[Locked]
    public $from;

    #[Locked]
    public $to;

    #[Locked]
    public $travelTimeStr;

    public function render(): View
    {
        return view('livewire.modules.trip-list-item');
    }

    public function buyTicket(): void{
        session()->put('new-trip', $this->trip);
        session()->put('idDepartPlace', $this->trip['_from_location_api_id']);
        session()->put('idArrivePlace', $this->trip['_to_location_api_id']);
        session()->put('booking-service-provider-id', $this->trip['_provider']);
        $this->redirectRoute('buy-ticket');
    }

    public function mount($trip)
    {
        $this->trip = $trip;
        $this->from = session('trip-from-selected');
        $this->to = session('trip-to-selected');
        $this->travelTimeDefineStr();

        $settings = Settings::query()->first();
        $this->trip_extra_charge_rub = $trip['price'] * $settings->getExtraChargeMultiFactor();
    }

    private function travelTimeDefineStr(): void{
        $arr = explode(":", $this->trip['travelTime'], 2);
        $this->travelTimeStr = "{$arr[0]} ч. {$arr[1]} мин.";
    }

}
