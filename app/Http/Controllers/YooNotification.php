<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use YooKassa\Model\Notification\NotificationEventType;

class YooNotification extends Controller
{
    
    public function __invoke()
    {
        Log::debug( var_export(request()->post(), true) );

        try {
            $source = file_get_contents('php://input');
            $data = json_decode($source, true);

            $factory = new \YooKassa\Model\Notification\NotificationFactory();
            $notificationObject = $factory->factory($data);
            $responseObject = $notificationObject->getObject();
            
            $client = new \YooKassa\Client();

            if (!$client->isNotificationIPTrusted($_SERVER['REMOTE_ADDR'])) {
                abort(400);
            }

            Log::debug( '!!!!!!!!!! isNotificationIPTrusted !!!!!!!!!!!!!!!' );

            if ($notificationObject->getEvent() === NotificationEventType::PAYMENT_SUCCEEDED) {
                $someData = array(
                    'paymentId' => $responseObject->getId(),
                    'paymentStatus' => $responseObject->getStatus(),
                );
                
                Log::debug( '!!!!!!!!!! PAYMENT_SUCCEEDED !!!!!!!!!!!!!!!' );
                
            } elseif ($notificationObject->getEvent() === NotificationEventType::PAYMENT_WAITING_FOR_CAPTURE) {
                $someData = array(
                    'paymentId' => $responseObject->getId(),
                    'paymentStatus' => $responseObject->getStatus(),
                );
                // Специфичная логика
                // ...
            } elseif ($notificationObject->getEvent() === NotificationEventType::PAYMENT_CANCELED) {
                $someData = array(
                    'paymentId' => $responseObject->getId(),
                    'paymentStatus' => $responseObject->getStatus(),
                );
                // Специфичная логика
                // ...
            } elseif ($notificationObject->getEvent() === NotificationEventType::REFUND_SUCCEEDED) {
                $someData = array(
                    'refundId' => $responseObject->getId(),
                    'refundStatus' => $responseObject->getStatus(),
                    'paymentId' => $responseObject->getPaymentId(),
                );
                // ...
                // Специфичная логика
            } else {
                abort(400);
            }

            // Специфичная логика
            // ...

            $client->setAuth(config('app.yookassa.shopId'), config('app.yookassa.secretKey'));

            Log::debug( '!!!!!!!!!! getting paymentInfo !!!!!!!!!!!!!!!' );

            // Получим актуальную информацию о платеже
            if ($paymentInfo = $client->getPaymentInfo($someData['paymentId'])) {

                Log::debug( var_export($paymentInfo->getMetadata()->orderNumber, true) );

                $paymentStatus = $paymentInfo->getStatus();
                
                // Специфичная логика
                // ...
            } else {
                abort(400);
            }

        } catch (\Exception $e) {
            abort(400);
        }

        Log::debug( '!!!!!!!!!! ENDDDDDDDDDDDD YOO !!!!!!!!!!!!!!!' );

        return response()->json(["status" => "ok"]);
    }

}
