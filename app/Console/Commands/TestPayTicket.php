<?php

namespace App\Console\Commands;

use App\Models\Ticket;
use App\Models\TicketPassenger;
use App\Services\SettingsService;
use App\Services\TicketBooking\TicketBookingServiceFactory;
use Illuminate\Console\Command;

class TestPayTicket extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-pay-ticket {id : ID тикета для обработки}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Обрабатывает тикет по указанному ID';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $ticketId = $this->argument('id');
        
        // Валидация ID
        if (!is_numeric($ticketId)) {
            $this->error('ID тикета должен быть числом');
            return Command::FAILURE;
        }

        $ticket = Ticket::query()->findOrFail($ticketId);

        $settingsService = app(SettingsService::class);
        $enabled_providers = $settingsService->getEnabledProviders();
        $bookingFactory = app(TicketBookingServiceFactory::class);
        $provider = $enabled_providers[$ticket->bus_station_id];
        $bookingService = $bookingFactory->create($provider);

        $listPassengers = [];
        $listPassengersIds = [];
        foreach ($ticket->passengers as $passenger) {
            $listPassengersIds[] = $passenger->id;
            $listPassengers[] = [
                "family" => $passenger->family,
                "name" => $passenger->name,
                "otchestvo" => $passenger->otchestvo,
                "gender" => $passenger->gender,
                "type" => $passenger->type,
                "birthday" => $passenger->birthday,
                "idCitizen" => $passenger->idCitizen,
                "numberBaggage" => $passenger->numberBaggage,
                "typeDocument" => $passenger->typeDocument,
                "numberDocument" => $passenger->numberDocument,
                "numberSeat" => $passenger->numberSeat,
                "price" => $passenger->price,
                "priceBaggage" => $passenger->priceBaggage,
                "priceServiceCharge" => $passenger->priceServiceCharge,
                "telefon" => $passenger->telefon,
            ];
        }

        $apiResponse = $bookingService->payTicket([
            "uidReservation" => $ticket->uidReservation,
            "method" => "ukassa",
            "passengers" => $listPassengers,
            "ticket" => $ticket,
        ]);

        $this->info('Ответ от payTicket:');
        $this->line(print_r($apiResponse, true));

        foreach ($apiResponse as $key => $apiResponseItem) {
            $passengerId = $listPassengersIds[$key];

            $ticketPassenger = TicketPassenger::query()->findOrFail($passengerId);

            $ticketPassenger->numberTicket = $apiResponseItem['numberTicket'];
            $ticketPassenger->uidTicket = $apiResponseItem['uidTicket'];

            if(!empty($apiResponseItem['listBaggage'])){
                $ticketPassenger->listBaggage = $apiResponseItem['listBaggage'];
            }

            $ticketPassenger->status = 'Оплачен';
            $ticketPassenger->save();
        }

        $ticket->status = 'Оплачен';
        $ticket->yoo_payment_id = 'app_test_yoo_payment_id';
        $ticket->save();

    }
}
