<?php

namespace App\Livewire\Pages\Tickets;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Livewire\Component;

class CreateTicket extends Component
{
    public $trip;
    public $totalTicketPrice;
    public $passengers = [];

    public function getFreeSeat()
    {
        $mapBus = $this->trip['mapBus'];
        shuffle($mapBus);

        $occupiedSeats = Arr::pluck($this->passengers, 'numberSeat');

        $freeSeat = Arr::first($mapBus, function($seat, $key) use ($occupiedSeats){
            return !in_array($seat['numberSeat'], $occupiedSeats);
        });

        if (empty($freeSeat)) {
            return false;
        }
        
        return (int) $freeSeat['numberSeat'];
    }


    /**
     * @return array<string,string>
     */
    private function getNewPassangerData(): array
    {
        // getting freedom numberSeat

        $numberSeat = $this->getFreeSeat();

        if (empty($numberSeat)) {
            return false;
        }

        return [
            "family" =>"Иванов",
            "name" =>"Игорь",
            "otchestvo" =>"Иванович",
            "gender" =>"М",
            "type" =>"ПОЛНЫЙ",
            "birthday" =>"2000-06-08",
            "idCitizen" =>"РОССИЯ",
            "numberBaggage" =>"0",
            "typeDocument" =>"1",
            "numberDocument" =>"1236-456321",
            "numberSeat" => $numberSeat,
            "price" =>"0",
            "priceBaggage" =>"0",
            "priceServiceCharge" =>"0",
            "telefon" =>"89285555555",
            // "consent" =>1,
        ];
    }

    private function calculateTotalPrice(): void
    {
        $this->totalTicketPrice = 0;
        foreach ($this->passengers as $k => $passenger) {
            $this->totalTicketPrice += $this->getPriceForPassenger($this->passengers[$k]);
        }
    }

    /**
     * @param mixed $passenger
     */
    private function getPriceForPassenger(&$passenger): int
    {
        // price priceChild priceBaggage priceServiceCharge
        // discontstatus
        $totalPrice = 0;

        if ($passenger['type'] == "ДЕТСКИЙ") {
            $passenger['price'] = (float) $this->trip['priceChild'];
        }else{
            $passenger['price'] = (float) $this->trip['price'];
        }

        $totalPrice += $passenger['price'];

        if (is_numeric($this->trip['priceServiceCharge'])) {
            $passenger['priceServiceCharge'] = $this->trip['priceServiceCharge'];
        }else{
            $passenger['priceServiceCharge'] = 0;
        }

        $totalPrice += $passenger['priceServiceCharge'];

        return $totalPrice;
    }

    public function updatedPassengers(): void{
        $this->calculateTotalPrice();
    }

    public function addPassenger(): void
    {
        if (count($this->passengers) >= 3) {
            return;
        }

        $passenger = $this->getNewPassangerData();

        if(!$passenger){
            return;
        }

        $this->passengers[] = $passenger;
        $this->calculateTotalPrice();
    }

    public function removePassenger(): void
    {
        if (count($this->passengers) <= 1) {
            return;
        }

        array_pop($this->passengers);
        $this->calculateTotalPrice();
    }

    public function pay(): void{
        dd($this->passengers);
    }

    public function render(): View
    {
        return view('livewire.pages.tickets.create-ticket');
    }

    public function mount(): void
    {
        $this->trip = session('new-trip');
        $this->passengers[] = $this->getNewPassangerData();
        $this->calculateTotalPrice();

        // dd($this->trip);

    }

    

}
