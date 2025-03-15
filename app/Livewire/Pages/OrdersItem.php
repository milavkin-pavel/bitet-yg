<?php

namespace App\Livewire\Pages;

use App\Models\Ticket;
use App\Services\BiletAPI\BiletAPIFacade;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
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
    }

    /**
     * @param int $try
     */
    private function returnTicketAPIRequst(int $try): bool|int
    {
        $totalReturn = 0;
        foreach ($this->ticket->passengers as $passenger) {

            try {
                $apiResponse = BiletAPIFacade::returntickets($passenger->uidTicket, $try);
                $apiResponse = current($apiResponse);

                if (empty($apiResponse['totalReturn'])) {
                    $this->addError('api_err', "Нет суммы для возврата");
                    return false;
                }

                $totalReturn += $apiResponse['totalReturn'];

            } catch (\App\Services\BiletAPI\BiletAPIException $e) {
                $this->addError('api_err', $e->getMessage());
                return false;
            }
            
        }

        return $totalReturn;
    }

    public function returnTicket(): void
    {
        // Try return
        if($this->returnTicketAPIRequst(1) === false){
            return;
        }

        // Real return
        $totalReturn = $this->returnTicketAPIRequst(0);
        if($totalReturn !== false){

            $this->ticket->status = 'Возвращен';
            $this->ticket->totalReturn = $totalReturn;
            $this->ticket->save();
            foreach ($this->ticket->passengers as $passenger) {
                $passenger->status = 'Отменен';
                $passenger->save();
            }

            $this->defineCanReturnTicket();

            // YooKassa return ticket
            $client = new \YooKassa\Client();
            $client->setAuth(config('app.yookassa.shopId'), config('app.yookassa.secretKey'));

            try{
                $response = $client->createRefund(
                    array(
                        'payment_id' => $this->ticket->yoo_payment_id,
                        'amount' => array(
                            'value' => $totalReturn,
                            'currency' => \YooKassa\Model\CurrencyCode::RUB,
                        ),
                        'sources' => array(
                            array(
                                'account_id' => $this->ticket->user->id,
                                'amount' => array(
                                    'value' => $totalReturn,
                                    'currency' => \YooKassa\Model\CurrencyCode::RUB,
                                )
                            ),
                        ),
                    ),
                    uniqid('', true)
                );
                
                
            } catch (\Exception $e) {
                $this->addError('err', 'Невозможно вернуть билет. Ошибка кассы');
                Log::debug($e->getMessage());
                return;
            }

        }else{
            $this->addError('err', 'Невозможно вернуть билет.');
            return;
        }

    }

}
