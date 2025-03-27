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
</div>