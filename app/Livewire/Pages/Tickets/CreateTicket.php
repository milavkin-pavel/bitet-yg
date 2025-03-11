<?php

namespace App\Livewire\Pages\Tickets;

use App\Models\Ticket;
use App\Services\BiletAPI\BiletAPIFacade;
use BiletAPIException;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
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
        // dd($this->trip);

        $idDepartPlace = session('idDepartPlace');
        $listSeats = [];
        foreach ($this->passengers as $passenger) {
            $listSeats[] = ['numberSeat' => $passenger['numberSeat']];
        }

        try {

            $bookingResponse = BiletAPIFacade::bookingtickets(
                $this->trip['uidVedomost'], 
                $idDepartPlace, 
                $this->trip['idArrivePlace'], 
                $listSeats
            );
            
        } catch (\App\Services\BiletAPI\BiletAPIException $e) {
            $this->addError('err', $e->getMessage());
            return;
        }

        $bookingResponse = current($bookingResponse);

        $ticket = Ticket::query()->create([
            "user_id" => Auth::user()->id,
            "idVedomost" => $this->trip['idVedomost'],
            "uidVedomost" => $this->trip['uidVedomost'],
            "idArrivePlace" => $this->trip['idArrivePlace'],
            "idDepartPlace" => $idDepartPlace,
            "listSeats" => json_encode($listSeats),
            "idReservation" => $bookingResponse['idReservation'],
            "uidReservation" => $bookingResponse['uidReservation'],
            "status" => "Создан",
            "departDate" => $this->trip['departDate'],
            "departTime" => $this->trip['departTime'],
            "arriveDate" => $this->trip['arriveDate'],
            "arriveTime" => $this->trip['arriveTime'],
            "nameRoute" => $this->trip['nameRoute'],
            "markaBus" => $this->trip['markaBus'],
            "price" => $this->totalTicketPrice,
            "travelTime" => $this->trip['travelTime'],
            "idRoute" => $this->trip['idRoute'],
            "departName" => "",
            "departAddress" => "",
            "arrivalName" => "",
            "arrivalAddress" => "",
        ]);

        $this->redirectRoute('pay-ticket', ['id' => $ticket->id]);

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
