@php
    $passengers = $ticket->passengers;
@endphp
<div wire:ignore.self class="user-tickets__slide ticket swiper-slide swiper-slide-active">
    <div class="ticket__top">
        <div class="ticket__block">
            <p>
                Отправление: <span>{{$ticket->departDate}}, {{$ticket->departTime}}</span>
            </p>
        </div>
        <div class="ticket__block">
            <p>
                Заказ: <span>{{$ticket->uidReservation}}</span>
            </p>
            <p>
                Дата заказа: <span>{{$ticket->created_at}}</span>
            </p>
            <p>
                Автобус: <span>{{$ticket->markaBus}}</span>
            </p>
            <div class="ticket__double-block">
                <p>
                    Билетов: <span>{{count($passengers)}}</span>
                </p>
            </div>
        </div>
        <div class="ticket__block">
            <p>
                Статус заказа: <span @class([
                    'ticket__green',
                    'ticket__red' => in_array($ticket->status, ['Отменен', 'Возвращен'])
                ])
                >{{$ticket->status}}</span>
            </p>
            @if($ticket->status == 'Оплачен')
            <p>
                Оплачено: <span class="ticket__red">@money($ticket->price * $ticket->getExtraChargeMultiFactor()) &nbsp;Р</span>
            </p>
            @endif

            @if($canReturnTicket)
                <button wire:click="returnTicket" style="background: red; color: #fff; font-weight: bold;padding: 5px 10px;border-radius: 4px;">Вернуть билет</button>
            @endif

            @if(!empty($ticket->totalReturn))
                <p>
                    Возвращено: <span class="ticket__red">@money($ticket->totalReturn) &nbsp;Р</span>
                </p>
            @endif

            @if ($errors->any())
                <div style="color: red; font-weight: bold;text-align: center;padding: 10px 5px;border: 1px solid red;">
                @foreach ($errors->all() as $error)
                     <div>{{$error}}</div>
                     @break
                @endforeach
                </div>
            @endif

        </div>
    </div>
    <div class="ticket__middle">
        <div class="ticket__middle-left">
            <p class="icon-pin">{{$ticket->departName}}</p>
            <span>
                {{$ticket->departAddress}}
            </span>
        </div>
        <div class="ticket__middle-middle">
            <div class="ticket__line"></div>
            <p>Рейс: <span>({{$ticket->idRoute}}) {{$ticket->nameRoute}}</span></p>
        </div>
        <div class="ticket__middle-right">
            <p class="icon-pin">{{$ticket->arrivalName}}</p>
            <span>
                {{$ticket->arrivalAddress}}
            </span>
        </div>
    </div>
    <div class="ticket__bottom">
        @foreach($passengers as $passengerIndex => $passenger)
        <div class="ticket__block">
            <div class="ticket__name">
                <p>{{$passengerIndex + 1}}</p>
                <p>{{$passenger->family}} {{$passenger->name}} {{$passenger->otchestvo}}</p>
            </div>
            <p class="ticket__bold">
                Билет №: <span class="ticket__green">{{$passenger->numberTicket}}</span>
            </p>
        </div>
        <div class="ticket__block">
            <div class="ticket__double-block">
                <p class="ticket__bold">
                    Место: <span class="ticket__green">{{$passenger->numberSeat}}</span>
                </p>
                @if(!empty($passenger->listBaggage))
                    <p class="ticket__bold">
                        Кол-во багажа: <span class="ticket__green">{{$passenger->numberBaggage}}</span>
                    </p>

                    <p class="ticket__bold">
                        Место багажа: <span class="ticket__green">
                            @foreach($passenger->listBaggage as $baggage)
                                {{$baggage['numberBaggageTicket']}}
                            @endforeach
                        </span>
                    </p>
                @endif
            </div>
            {{-- <p class="ticket__bold">
                Статус: <span class="ticket__green">Возвращен, 11.11.2024, 13:34</span>
            </p> --}}
        </div>
        <div class="ticket__block">
            <p class="ticket__bold">
                Стоимость: <span class="ticket__red">@money( ($passenger->price + ($passenger->numberBaggage * $passenger->priceBaggage) ) * $ticket->getExtraChargeMultiFactor() )&nbsp;Р</span>
            </p>

            {{-- <p class="ticket__bold">
                К возврату: <span class="ticket__red">91.00&nbsp;Р</span>
            </p> --}}
        </div>
        @endforeach
    </div>

    @if($ticket->status == 'Возвращен')
        <div class="w-full">
            <div class="bg-orange-50 rounded-md shadow-sm p-4 flex items-start">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-orange-400 mr-3 mt-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                <line x1="12" y1="9" x2="12" y2="13"></line>
                <line x1="12" y1="17" x2="12.01" y2="17"></line>
              </svg>
              <div>
                <p class="text-orange-800 font-medium mb-1">Важное уведомление</p>
                <p class="text-orange-700">

                  Если в течение пяти рабочих дней денежные средства не были возвращены, 
                  заполните 
                  
                  <a class="inline-flex items-center text-orange-700 font-medium bg-orange-100 px-2 py-0.5 rounded-md !underline !decoration-dotted !decoration-orange-400 hover:bg-orange-200 transition-colors" href="{{route('page', ['slug' => 'refund-request'])}}">

                        заявление о возврате

                        <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                  </a>

                </p>
              </div>
            </div>
          </div>
    @endif

</div>