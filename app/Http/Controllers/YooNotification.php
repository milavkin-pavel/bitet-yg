<?php

namespace App\Http\Controllers;

use App\Models\Settings;
use App\Models\Ticket;
use App\Models\TicketPassenger;
use App\Services\TicketBooking\TicketBookingServiceFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use YooKassa\Model\Notification\NotificationEventType;
use Illuminate\Support\Facades\Mail;
use App\Mail\TicketCreated;

class YooNotification extends Controller
{
    
    public function __invoke()
    {

        $source = file_get_contents('php://input');
        $data = json_decode($source, true);

        $factory = new \YooKassa\Model\Notification\NotificationFactory();
        $notificationObject = $factory->factory($data);
        $responseObject = $notificationObject->getObject();
        
        $client = new \YooKassa\Client();

        if (!$client->isNotificationIPTrusted($_SERVER['REMOTE_ADDR'])) {
            abort(400);
        }

        if ($notificationObject->getEvent() === NotificationEventType::PAYMENT_SUCCEEDED) {
            $someData = array(
                'paymentId' => $responseObject->getId(),
                'paymentStatus' => $responseObject->getStatus(),
            );
            
        } elseif ($notificationObject->getEvent() === NotificationEventType::PAYMENT_WAITING_FOR_CAPTURE) {
            $someData = array(
                'paymentId' => $responseObject->getId(),
                'paymentStatus' => $responseObject->getStatus(),
            );
            
        } elseif ($notificationObject->getEvent() === NotificationEventType::PAYMENT_CANCELED) {
            $someData = array(
                'paymentId' => $responseObject->getId(),
                'paymentStatus' => $responseObject->getStatus(),
            );
            
        } elseif ($notificationObject->getEvent() === NotificationEventType::REFUND_SUCCEEDED) {
            $someData = array(
                'refundId' => $responseObject->getId(),
                'refundStatus' => $responseObject->getStatus(),
                'paymentId' => $responseObject->getPaymentId(),
            );
            
        } else {
            abort(400);
        }

        $settings = Settings::query()->first();
        $client->setAuth($settings->yk_shop_id, $settings->yk_secret_key);
        
        // Получим актуальную информацию о платеже
        if ($paymentInfo = $client->getPaymentInfo($someData['paymentId'])) {

            $paymentStatus = $paymentInfo->getStatus();
            $ticketId = $paymentInfo->getMetadata()->orderNumber;

            if($paymentStatus == 'succeeded'){

                $ticket = Ticket::query()->findOrFail($ticketId);

                $enabled_providers = config('app.enabled_providers');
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
                $ticket->yoo_payment_id = $someData['paymentId'];
                $ticket->save();

                Mail::to($ticket->user->email)
                    ->send(new TicketCreated($ticket));

            }
            
        } else {
            abort(400);
        }

        return response()->json(["status" => "ok"]);
    }

}
