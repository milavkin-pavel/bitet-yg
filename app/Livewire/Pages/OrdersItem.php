<?php

namespace App\Livewire\Pages;

use App\Mail\TicketReturn;
use App\Models\Settings;
use App\Models\Ticket;
use App\Services\BiletAPI\BiletAPIFacade;
use App\Services\TicketBooking\TicketBookingServiceFactory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class OrdersItem extends Component
{
    #[Locked]
    public Ticket $ticket;

    #[Locked]
    public bool $canReturnTicket;

    public function render(): View
    {
        return view('livewire.pages.orders-item');
    }
    /**
     * @param mixed $ticket
     */
    public function mount($ticket): void
    {
        $this->ticket = $ticket;
        $this->defineCanReturnTicket();
    }

    private function defineCanReturnTicket(): void
    {
        if($this->ticket->status == 'Оплачен' 
            && $this->ticket->getDepartCarbon()->addMinutes(120)->gt(Carbon::now()) 
        ){
            $this->canReturnTicket = true;
        }else{
            $this->canReturnTicket = false;
        }

        if (app()->isLocal()) {
            $this->canReturnTicket = true;
        }

    }

    /**
     * @param int $try
     */
    private function returnTicketAPIRequst(int $try): bool|array
    {
        $enabled_providers = config('app.enabled_providers');
        $bookingFactory = app(TicketBookingServiceFactory::class);
        $provider = $enabled_providers[$this->ticket->bus_station_id];
        $bookingService = $bookingFactory->create($provider);

        $totalReturn = [];
        foreach ($this->ticket->passengers as $passenger) {

            try {
                $apiResponse = $bookingService->cancelBooking([
                    "ticket" => $this->ticket,
                    "passenger" => $passenger,
                    "uidTicket" => $passenger->uidTicket,
                    "try" => $try,
                ]);
                $apiResponse = current($apiResponse);

                if (empty($apiResponse['totalReturn'])) {
                    $this->addError('api_err', "Нет суммы для возврата");
                    return false;
                }

                $totalReturn[] = $apiResponse['totalReturn'];

            } catch (\App\Services\BiletAPI\BiletAPIException $e) {
                $this->addError('api_err', $e->getMessage());
                return false;
            }
            
        }

        return $totalReturn;
    }

    public function returnTicket(): void
    {
        // Проверка авторизации пользователя
        if (!Auth::check()) {
            $this->addError('err', 'Пользователь не авторизован');
            return;
        }

        // Try return
        if($this->returnTicketAPIRequst(1) === false){
            return;
        }

        // Real return
        $totalReturnArr = $this->returnTicketAPIRequst(0);
        if($totalReturnArr !== false && is_array($totalReturnArr)){

            $this->ticket->status = 'Возвращен';
            $this->ticket->totalReturn = array_sum($totalReturnArr);
            $this->ticket->save();
            foreach ($this->ticket->passengers as $passengerIndex => $passenger) {
                $passenger->status = 'Отменен';
                $passenger->totalReturn = $totalReturnArr[$passengerIndex];
                $passenger->save();
            }

            $this->defineCanReturnTicket();

            // YooKassa return ticket
            $settings = Settings::query()->first();
            $client = new \YooKassa\Client();
            $client->setAuth($settings->yk_shop_id, $settings->yk_secret_key);

            // Используем сумму возврата, рассчитанную из API
            $yooKassaReturnAmount = $this->ticket->totalReturn;

            try{
                $response = $client->createRefund(
                    array(
                        'payment_id' => $this->ticket->yoo_payment_id,
                        'amount' => array(
                            'value' => $yooKassaReturnAmount,
                            'currency' => \YooKassa\Model\CurrencyCode::RUB,
                        ),
                        'receipt' => array(
                            'customer' => array(
                                'full_name' => Auth::user()->name,
                                'email' => Auth::user()->email,
                            ),
                            'items' => array(
                                array(
                                    'description' => 'Билет на автобус №' . $this->ticket->id,
                                    'quantity' => '1.00',
                                    'amount' => array(
                                        'value' => $yooKassaReturnAmount,
                                        'currency' => 'RUB'
                                    ),
                                    'vat_code' => '2',
                                    'payment_mode' => 'full_payment',
                                    'payment_subject' => 'commodity',
                                ),
                            )
                        )
                    ),
                    uniqid('', true)
                );
                
                
            } catch (\YooKassa\Common\Exceptions\ApiException $e) {
                $this->addError('err', 'Ошибка кассы');
                Log::error('YooKassa API Error: ' . $e->getMessage());
                return;
            } catch (\Exception $e) {
                $this->addError('err', 'Невозможно вернуть билет. Ошибка кассы');
                Log::error('YooKassa General Error: ' . $e->getMessage());
                return;
            }

        }else{
            $this->addError('err', 'Невозможно вернуть билет.');
            return;
        }

        Mail::to($this->ticket->user->email)
            ->send(new TicketReturn($this->ticket));

    }

}
