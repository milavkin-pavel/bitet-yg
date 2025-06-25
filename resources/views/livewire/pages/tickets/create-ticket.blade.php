@section('title', 'Покупка билета')
@section('seo_title', 'Покупка билета')
@section('seo_description', 'Покупка билета')
@php
    $routeNameArr = explode("-", $trip['nameRoute'], 2);
@endphp

<main class="page">
    <div class="page__container">
        <div class="breadcrumbs">
            <ul>
                <li>
                    <a href="{{route('home')}}">Главная</a>
                </li>
                <li>
                    Купить билет
                </li>
            </ul>
        </div>
        <section class="buy-ticket">
            <h1>Покупка билета</h1>
            <div class="buy-ticket__main">
                <div class="buy-ticket__top">
                    <p class="buy-ticket__header-title">Информация о рейсе</p>
                    <div class="buy-ticket__info-main">
                        <div class="buy-ticket__cities">
                            <p>{{ $from['_name'] ?? '-' }}</p>
                            <i class="icon-arrow"></i>
                            <p>{{ $to['_name'] ?? '-' }}</p>
                        </div>
                        <div class="buy-ticket__date">
                            <div class="buy-ticket__date-block">
                                <img src="{{Vite::image('icons/calendar.svg')}}" alt="calendar">
                                <p>{{ date('d.m.Y', strtotime($trip['departDate'])) }}</p>
                            </div>
                            <div class="buy-ticket__date-block">
                                <img src="{{Vite::image('icons/clock.svg')}}" alt="clock">
                                <p>{{$trip['departTime']}}</p>
                            </div>
                        </div>
                        <div class="buy-ticket__destination">
                            <img src="{{Vite::image('icons/bus.svg')}}" alt="bus">
                            <p>
                                Рейс: {{$trip['nameRoute']}}
                            </p>
                        </div>
                        <div class="buy-ticket__warning">
                            <p>ВНИМАНИЕ</p>
                            <p>Посадка в автобус осуществляется по документу, удостоверяющему личность.</p>
                        </div>
                    </div>
                </div>

                @foreach($passengers as $k => $passenger)
                <div class="buy-ticket__tickets">
                    <div class="buy-ticket__form">
                        <p class="buy-ticket__header-title"><span>{{$k + 1}}</span> Проездной документ</p>
                        <div class="buy-ticket__form-main">
                            <div class="buy-ticket__form-left">
                                <div class="buy-ticket__form-line">
                                    <div class="buy-ticket__form-line-block">
                                        <label class="buy-ticket__form-label">
                                            <p><span>*</span>Фамилия</p>
                                            <input wire:model="passengers.{{$k}}.family" type="text" placeholder="Введите Фамилию" 
                                            @class(['buy-ticket__from-input', '_form-error' => $errors->has("passengers.{$k}.family")])
                                            >
                                        </label>
                                    </div>
                                    <div class="buy-ticket__form-line-block">
                                        <label class="buy-ticket__form-label">
                                            <p><span>*</span>Имя</p>
                                            <input wire:model="passengers.{{$k}}.name" type="text" placeholder="Введите Имя" 
                                            @class(['buy-ticket__from-input', '_form-error' => $errors->has("passengers.{$k}.name")])
                                            >
                                        </label>
                                    </div>
                                    <div class="buy-ticket__form-line-block">
                                        <label class="buy-ticket__form-label">
                                            <p><span>*</span>Отчество</p>
                                            <input wire:model="passengers.{{$k}}.otchestvo" type="text" placeholder="Введите Отчество" 
                                            @class(['buy-ticket__from-input', '_form-error' => $errors->has("passengers.{$k}.otchestvo")])
                                            >
                                        </label>
                                    </div>
                                </div>
                                <div class="buy-ticket__form-line">
                                    <div class="buy-ticket__form-line-block buy-ticket__form-line-block--double">
                                        <label class="buy-ticket__form-label">
                                            <p><span>*</span>Категория</p>
                                            <select wire:model.live="passengers.{{$k}}.type" data-no-js class="buy-ticket__select">
                                                @foreach( config('app.ticket_types') as $tt_key => $tt_name )
                                                    <option value="{{$tt_key}}">{{$tt_name}}</option>
                                                @endforeach
                                            </select>
                                        </label>
                                        <label class="buy-ticket__form-label">
                                            <p><span>*</span>Пол</p>
                                            <select wire:model="passengers.{{$k}}.gender" data-no-js class="buy-ticket__select">
                                                @foreach( config('app.genders') as $tt_key => $tt_name )
                                                    <option value="{{$tt_key}}">{{$tt_name}}</option>
                                                @endforeach
                                            </select>
                                        </label>
                                    </div>
                                    <div class="buy-ticket__form-line-block buy-ticket__form-line-block--double">
                                        <label class="buy-ticket__form-label">
                                            <p><span>*</span>Дата рождения</p>
                                            <input 
                                                wire:model="passengers.{{$k}}.birthday" 
                                                x-mask="9999-99-99" 
                                                type="text" 
                                                @class(['buy-ticket__from-input', '_form-error' => $errors->has("passengers.{$k}.birthday")])
                                                placeholder="1997-01-31"
                                            >
                                        </label>
                                        <label class="buy-ticket__form-label">
                                            <p><span>*</span>Гражданство</p>
                                            <select wire:model="passengers.{{$k}}.idCitizen" data-no-js class="buy-ticket__select">
                                                @foreach( config('app.сitizens') as $tt_key => $tt_name )
                                                    <option value="{{$tt_key}}">{{$tt_name}}</option>
                                                @endforeach
                                            </select>
                                        </label>
                                    </div>
                                    <div class="buy-ticket__form-line-block buy-ticket__form-line-block--document">
                                        <label class="buy-ticket__form-label">
                                            <p><span>*</span>Документ</p>
                                            <select wire:model.live="passengers.{{$k}}.typeDocument" data-no-js class="buy-ticket__select">
                                                @foreach( config('app.types_of_document') as $tt_key => $tt_name )
                                                    <option value="{{$tt_key}}">{{$tt_name}}</option>
                                                @endforeach
                                            </select>
                                        </label>
                                    </div>
                                </div>
                                <div class="buy-ticket__form-line">
                                    <div class="buy-ticket__form-line-block buy-ticket__form-line-block--double">
                                        <label class="buy-ticket__form-label">
                                            
                                            @switch($passengers[$k]['typeDocument'])
                                                @case('1') {{-- Паспорт РФ --}}
                                                    <p><span>*</span>Серия Номер</p>
                                                    <input wire:model="passengers.{{$k}}.numberDocument"
                                                        type="text"
                                                        placeholder="1234 567890"
                                                        x-mask="9999 999999"
                                                        @class(['buy-ticket__from-input', '_form-error' => $errors->has("passengers.{$k}.numberDocument")])
                                                    >
                                                    @break

                                                @case('2') {{-- Загранпаспорт --}}
                                                    <p><span>*</span>Номер загранпаспорта</p>
                                                    <input wire:model="passengers.{{$k}}.numberDocument"
                                                        type="text"
                                                        placeholder="45 1234567"
                                                        x-mask="99 9999999"
                                                        @class(['buy-ticket__from-input', '_form-error' => $errors->has("passengers.{$k}.numberDocument")])
                                                    >
                                                    @break

                                                @case('5') {{-- Свидетельство о рождении --}}
                                                    <p><span>*</span>Серия Номер свидетельства</p>
                                                    <input wire:model="passengers.{{$k}}.numberDocument"
                                                        type="text"
                                                        placeholder="АА-БВ 123456"
                                                        x-mask="aa-aa 999999"
                                                        @class(['buy-ticket__from-input', '_form-error' => $errors->has("passengers.{$k}.numberDocument")])
                                                    >
                                                    @break

                                                @case('9') {{-- Военный билет --}}
                                                    <p><span>*</span>Серия Номер военного билета</p>
                                                    <input wire:model="passengers.{{$k}}.numberDocument"
                                                        type="text"
                                                        placeholder="АА 1234567"
                                                        x-mask="aa 9999999"
                                                        @class(['buy-ticket__from-input', '_form-error' => $errors->has("passengers.{$k}.numberDocument")])
                                                    >
                                                    @break

                                                @default
                                                    <p><span>*</span>Номер документа</p>
                                                    <input wire:model="passengers.{{$k}}.numberDocument"
                                                        type="text"
                                                        placeholder="Введите номер документа"
                                                        @class(['buy-ticket__from-input', '_form-error' => $errors->has("passengers.{$k}.numberDocument")])
                                                    >
                                            @endswitch
                                        
                                        </label>
                                        <label class="buy-ticket__form-label"
                                        @style([
                                                'display: none' => !empty($trip['transit'])
                                            ])
                                        >
                                            <p><span>*</span>Место</p>
                                            <select wire:model="passengers.{{$k}}.numberSeat" data-no-js class="buy-ticket__select">
                                                @foreach( $trip['mapSeats'] as $seat )
                                                    <option value="{{$seat['numberSeat']}}">{{$seat['numberSeat']}}</option>
                                                @endforeach
                                            </select>
                                        </label>
                                        
                                    </div>
                                    <div class="buy-ticket__form-line-block buy-ticket__form-line-block--two-cols">
                                        <p class="buy-ticket__form-warning">№ места может быть изменен перевозчиком при
                                            посадке</p>
                                    </div>
                                </div>

                                <div class="buy-ticket__form-line pb-2">
                                    <div class="buy-ticket__form-line-block buy-ticket__form-line-block--double">
                                        <label class="buy-ticket__form-label">
                                            <p><span>*</span>Кол-во багажа</p>
                                            <select wire:model.live="passengers.{{$k}}.numberBaggage" data-no-js class="buy-ticket__select">
                                                <option value="0">Без багажа</option>
                                                <option value="1">1 багаж</option>
                                                <option value="2">2 багажа</option>
                                            </select>
                                        </label>
                                    </div>
                                </div>

                            </div>
                            <div class="buy-ticket__form-right">
                                <div class="buy-ticket__price-block">
                                    <span>Стоимость билета</span>
                                    <p class="buy-ticket__price">
                                        <span>@money($passenger['price'])</span> руб.
                                    </p>
                                </div>
                                <div class="buy-ticket__price-block">
                                    <span>Сервисный сбор</span>
                                    <p class="buy-ticket__price">
                                        <span>@money( ($passenger['priceServiceCharge'] * $extra_charge_multofactor) + ($passenger['price'] *  ( $extra_charge_multofactor - 1 )) + ($passenger['numberBaggage'] * $passenger['priceBaggage'] * ( $extra_charge_multofactor - 1 )) )</span> руб.
                                    </p>
                                </div>
                                <div class="buy-ticket__price-block">
                                    <span>Багаж</span>
                                    <p class="buy-ticket__price">
                                        <span>@money($passenger['numberBaggage'] * $passenger['priceBaggage'])</span> руб.
                                    </p>
                                </div>
                                <div class="buy-ticket__full-price">
                                    <span>ИТОГО</span>
                                    <p class="buy-ticket__price">
                                        <span>@money( ($passenger['price'] + $passenger['priceServiceCharge'] + ($passenger['numberBaggage'] * $passenger['priceBaggage']) ) * $extra_charge_multofactor )</span> руб.
                                    </p>
                                </div>
                                {{-- <div class="buy-ticket__form-line-block buy-ticket__form-line-block--two-cols">
                                    <p class="buy-ticket__form-warning">
                                        Провоз багажа оплачивается на автовокзале
                                    </p>
                                </div> --}}
                            </div>
                        </div>
                        
                    </div>
                </div>
                @endforeach

                <div class="buy-ticket__form-bottom mt-2">
                    <p>
                        Каждый пассажир застрахован на сумму более 2 млн руб.
                    </p>
                </div>

                <div class="buy-ticket__buttons"
                    @style([
                        'display: none' => $providerId == 'krasnodar'
                    ])
                >
                    <button wire:click="removePassenger" 
                    @class([
                        'buy-ticket__btn buy-ticket__delete-btn',
                        '_disabled' => count($passengers) <= 1
                    ])
                    >Удалить пассажира</button>
                    <button 
                        wire:click="addPassenger"
                        @class([
                            'buy-ticket__btn buy-ticket__add-btn',
                            '_disabled' => count($passengers) >= 3
                        ])

                    >Добавить пассажира</button>
                </div>

                <div class="buy-ticket__authentication">


                    <div class="buy-ticket__form-line">

                        @guest
                        <div class="buy-ticket__form-line-block">
                            <label class="buy-ticket__form-label">
                                <p><span>*</span>Email(логин)(Билет будет выслан на этот адреc)</p>
                                <input 
                                    wire:model="email" 
                                    type="email" 
                                    @class(['buy-ticket__from-input', '_form-error' => $errors->has("email")])
                                >
                            </label>
                        </div>
                        <div class="buy-ticket__form-line-block">
                            <label class="buy-ticket__form-label">
                                <p><span>*</span>Пароль для входа в личный кабинет</p>
                                <input 
                                    wire:model="password" 
                                    type="password"
                                    @class(['buy-ticket__from-input', '_form-error' => $errors->has("password")])
                                >
                            </label>
                        </div>
                        @endguest

                        <div class="buy-ticket__form-line-block">
                            <label class="buy-ticket__form-label">
                                <p><span>*</span>Введите свой номер телефона</p>
                                <input 
                                    type="text" 
                                    wire:model="phone" 
                                    x-mask="+7 (999) 999-99-99"
                                    @class(['buy-ticket__from-input', '_form-error' => $errors->has("phone")])
                                >
                            </label>
                        </div>
                    </div>
                    
                </div>

                <div class="buy-ticket__final-price-block">
                    <div class="buy-ticket__final-price">
                        ВСЕГО К ОПЛАТЕ: <p><span>@money($totalTicketPrice * $extra_charge_multofactor)</span> руб.</p>
                    </div>
                    <p class="buy-ticket__form-warning">
                        Нажимая на кнопку «ПЕРЕЙТИ К ОПЛАТЕ» Вы подтверждаете согласие с условиями <a href="{{route('page', ['slug' => 'public-offer'])}}">Публичной
                            оферты</a> и
                        обработки персональных
                        данных.
                    </p>

                    <a href="#" 
                       wire:click.prevent="pay" 
                       class="buy-ticket__buy-btn"
                       wire:loading.class="loading"
                       wire:loading.attr="disabled"
                       wire:target="pay">
                        <span wire:loading.remove wire:target="pay">Перейти к оплате</span>
                        <span wire:loading wire:target="pay">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Обработка...
                        </span>
                    </a>
                    
                </div>

                <div class="pt-2">
                    <x-error-div />
                </div>

            </div>
        </section>
    </div>
</main>