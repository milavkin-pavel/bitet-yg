<div class="search-trip__trip">
    <div class="search-trip__top">
        <div class="search-trip__top-half">
            <div class="search-trip__top-half-left">
                <div class="search-trip__date-block">
                    <p class="search-trip__time">{{$trip['departTime']}}</p>
                    <p class="search-trip__date">@day_and_month_rus(strtotime($trip['departDate']))</p>
                </div>
                <div class="search-trip__city-name">
                    <p>{{$trip['_from_location_name']}}</p>
                    {{-- <span>{{ trim("{$from['regionName']}, {$from['address']}", ",") }}</span> --}}
                </div>
            </div>
            <div class="search-trip__top-half-right">
                <div class="search-trip__info-block-pc">
                    <div class="search-trip__info-pc">
                        {{$travelTimeStr}} в пути
                    </div>
                    <div class="search-trip__info-pc search-trip__info-pc--bold">
                        {{$trip['availableSeats']}} свободно
                    </div>
                </div>
            </div>
        </div>
        <div class="search-trip__top-half">
            <div class="search-trip__top-half-left">
                <div class="search-trip__date-block">
                    <p class="search-trip__time">{{$trip['arriveTime']}}</p>
                    <p class="search-trip__date">@day_and_month_rus(strtotime($trip['arriveDate']))</p>
                </div>
                <div class="search-trip__city-name">
                    <p>{{$trip['_to_location_name']}}</p>
                    {{-- <span>{{ trim("{$to['regionName']}, {$to['address']}", ",") }}</span> --}}
                </div>
            </div>
            <div class="search-trip__top-half-right">
                <div class="search-trip__price-block-pc">
                    <p class="search-trip__price">
                        <span>@money($trip['price'] + $trip_extra_charge_rub)</span> руб.
                    </p>
                    
                    <a href="#" 
                       wire:click.prevent="buyTicket" 
                       wire:loading.class="loading-btn"
                       wire:loading.attr="disabled"
                       wire:target="buyTicket"
                       class="search-trip__price-btn">
                        <span wire:loading.remove wire:target="buyTicket">Купить</span>
                        <span wire:loading.flex wire:target="buyTicket" class="btn-loader">
                            <svg class="spinner" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"></circle>
                            </svg>
                            Обработка...
                        </span>
                    </a>

                </div>
            </div>
        </div>
    </div>
    
    <div class="search-trip__info-block-mobile">
        <p class="search-trip__info"><span>{{$trip['availableSeats']}}</span> свободно <span>{{$travelTimeStr}}</span> в пути</p>
        <a href="#" 
           wire:click.prevent="buyTicket" 
           wire:loading.class="loading-btn"
           wire:loading.attr="disabled"
           wire:target="buyTicket"
           class="search-trip__price-btn">
            <span wire:loading.remove wire:target="buyTicket">Купить за @money($trip['price'] + $trip_extra_charge_rub) руб.</span>
            <span wire:loading.flex wire:target="buyTicket" class="btn-loader">
                <svg class="spinner" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"></circle>
                </svg>
                Обработка...
            </span>
        </a>
    </div>

    <div class="search-trip__bottom">
        <div data-showmore="" class="search-trip__showmore">
            <div data-showmore-content="0" class="search-trip__showmore-content" style="height: 0px; overflow: hidden;">
                <div class="search-trip__showmore-top">
                    <p class="search-trip__line">
                        <span>Рейс:</span> {{$trip['nameRoute']}}
                    </p>
                    {{-- <p class="search-trip__line">
                        <span>Информация о рейсе предоставлена:</span> {{$trip['atpName']}}, ИНН {{$trip['atpINN']}}
                    </p> --}}
                    <p class="search-trip__line">
                        <span>Перевозчик:</span> {{$trip['atpName']}} ИНН: {{$trip['atpINN']}}
                    </p>
                    <p class="search-trip__line">
                        <span>Автобус:</span> {{$trip['markaBus']}}
                    </p>
                </div>
                <div class="search-trip__showmore-bottom">
                    <div class="search-trip__showmore-destination-block">
                        <div class="search-trip__showmore-destination-block-half">
                            <p>
                                <span>Отправление</span>
                                {{$trip['departTime']}} ({{ $trip['departDate'] }})
                            </p>
                            <p>{{$trip['_from_location_name']}}</p>
                            {{-- <p>{{$from['regionName']}}, {{$from['address']}}</p> --}}
                        </div>
                        <div class="search-trip__showmore-destination-block-half">
                            <p>
                                <span>Прибытие</span>
                                {{$trip['arriveTime']}} ({{ $trip['arriveDate'] }})
                            </p>
                            <p>{{$trip['_to_location_name']}}
                            </p>
                            {{-- <p>{{$to['regionName']}}, {{$to['address']}}</p> --}}
                        </div>
                    </div>
                    <ul class="search-trip__stops">
                        @foreach($trip['stoppingPoints'] as $sp)
                        <li>
                            <p>
                                {{-- <span>15:50</span> --}}
                                {{$sp['nameStop']}}
                            </p>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button data-showmore-button="" type="button" class="search-trip__showmore-btn">
                <span class="icon-arrow">Подробнее</span>
                <span class="icon-arrow">Скрыть</span>
            </button>
        </div>
    </div>
</div>