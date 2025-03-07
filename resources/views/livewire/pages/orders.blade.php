@section('title', 'Мои билеты')
<main class="page">
    <div class="page__container">
        <div class="breadcrumbs">
            <ul>
                <li>
                    <a href="{{route('home')}}">Главная</a>
                </li>
                <li>
                    Мои билеты
                </li>
            </ul>
        </div>
        <section class="user-tickets">
            <h1>Ваши билеты</h1>
            <div class="user-tickets__slider swiper swiper-initialized swiper-horizontal swiper-pointer-events swiper-autoheight swiper-backface-hidden">
                <div class="user-tickets__nav-btns">
                    <div class="user-tickets__prev-btn icon-arrow swiper-button-disabled"></div>
                    <div class="user-tickets__next-btn icon-arrow"></div>
                </div>
                <div class="user-tickets__swiper swiper-wrapper" >
                    
                    @foreach($tickets as $ticket)

                    @php
                        $passengers = $ticket->passengers;
                    @endphp
                    <div class="user-tickets__slide ticket swiper-slide swiper-slide-active">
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
                                        Билетов: <span>1</span>
                                    </p>
                                    <p>
                                        Багажа: <span>1</span>
                                    </p>
                                </div>
                            </div>
                            <div class="ticket__block">
                                <p>
                                    Статус заказа: <span class="ticket__green">{{$ticket->status}}</span>
                                </p>
                                <p>
                                    Оплачено: <span class="ticket__red">@money($ticket->price) &nbsp;Р</span>
                                </p>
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
                                    Стоимость: <span class="ticket__red">@money($passenger->price)&nbsp;Р</span>
                                </p>
                                {{-- <p class="ticket__bold">
                                    К возврату: <span class="ticket__red">91.00&nbsp;Р</span>
                                </p> --}}
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach

                </div>
                <div class="user-tickets__pagination swiper-pagination-clickable swiper-pagination-bullets swiper-pagination-horizontal"><span class="swiper-pagination-bullet swiper-pagination-bullet-active"></span><span class="swiper-pagination-bullet"></span></div>
            </div>
        </section>
    </div>
</main>