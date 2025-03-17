@section('title', 'Покупка билета')
@section('seo_title', 'Покупка билета')
@section('seo_description', 'Покупка билета')
@php
    $routeNameArr = explode("-", $trip['nameRoute'], 2);
@endphp

{{-- 
<main class="page">
    <div class="page__container">
        
        <h1>{{$trip['nameRoute']}}</h1>
        <h3>
            {{$trip['departTime']}} {{ date('j M', strtotime($trip['departDate'])) }} - {{$trip['arriveTime']}} {{ date('j M', strtotime($trip['arriveDate'])) }}
        </h3>

        @foreach($passengers as $k => $passenger)
            <div style="padding: 20px 10px; padding-top: 0; border: 2px solid green;margin: 20px 0;">
                <div style="width: 100%; background: green; color: #fff; font-weight: bold;padding: 5px;">
                    {{$k + 1}} Проездной документ
                </div>

                <div style="display: flex;">

                    <div style="width: 25%;padding: 0 10px;">
                        
                        <input wire:model="passengers.{{$k}}.family" class="tmpin" type="text">

                        <select wire:model.live="passengers.{{$k}}.type" data-no-js class="tmpin">
                            @foreach( config('app.ticket_types') as $tt_key => $tt_name )
                                <option value="{{$tt_key}}">{{$tt_name}}</option>
                            @endforeach
                        </select>

                        <select wire:model="passengers.{{$k}}.gender" data-no-js class="tmpin">
                            @foreach( config('app.genders') as $tt_key => $tt_name )
                                <option value="{{$tt_key}}">{{$tt_name}}</option>
                            @endforeach
                        </select>

                        <input wire:model="passengers.{{$k}}.numberDocument" class="tmpin" type="text">

                        <select wire:model="passengers.{{$k}}.numberSeat" data-no-js class="tmpin">
                            @foreach( $trip['mapSeats'] as $seat )
                                <option value="{{$seat['numberSeat']}}">{{$seat['numberSeat']}}</option>
                            @endforeach
                        </select>

                    </div>
                    <div style="width: 25%;padding: 0 10px;">
                        <input wire:model="passengers.{{$k}}.name" class="tmpin" type="text">

                        <input wire:model="passengers.{{$k}}.birthday" class="tmpin" type="text">

                        <select wire:model="passengers.{{$k}}.idCitizen" data-no-js class="tmpin">
                            @foreach( config('app.сitizens') as $tt_key => $tt_name )
                                <option value="{{$tt_key}}">{{$tt_name}}</option>
                            @endforeach
                        </select>

                        <div style="padding: 20px 0;">
                            <label>{{$trip['priceBaggage']}} руб. за багаж</label>
                            <input wire:model.live="passengers.{{$k}}.numberBaggage" class="tmpin" type="text">

                        </div>

                    </div>
                    <div style="width: 25%">
                        <input wire:model="passengers.{{$k}}.otchestvo" class="tmpin" type="text">

                        <select wire:model="passengers.{{$k}}.typeDocument" data-no-js class="tmpin">
                            @foreach( config('app.types_of_document') as $tt_key => $tt_name )
                                <option value="{{$tt_key}}">{{$tt_name}}</option>
                            @endforeach
                        </select>

                    </div>
                    <div style="width: 25%; text-align: right; font-size: 22px;padding-top: 20px;">
                        
                        <div>Цена: @money($passenger['price']) руб.</div>
                        <div>Сервисный сбор: @money($passenger['priceServiceCharge']) руб.</div>

                    </div>
                    
                </div>

            </div>
        @endforeach

        <div>

            @if(count($this->passengers) > 1)
            <button wire:click="removePassenger" style="padding: 10px 15px; border: 1px solid black;">Удалить поссажира</button>
            @endif

            <button wire:click="addPassenger"  style="padding: 10px 15px; border: 1px solid black;">Добавить поссажира</button>
        </div>

        <div style="margin: 20px 0;display: flex;">

            @guest
                <input wire:model="email" class="tmpin" type="text" placeholder="email">
                <input wire:model="password" class="tmpin" type="password" placeholder="password">
            @endguest

            <input wire:model="phone" x-mask="+7 (999) 999-99-99" class="tmpin" type="text" placeholder="phone">

        </div>

        <div style="padding: 20px 0;margin-top: 20px;text-align: center; text-transform: uppercase;font-size: 32px;">
            Всего к оплате: @money($totalTicketPrice) рублей
        </div>

        <div style="text-align: center;">
            <button wire:click="pay" style="background: red; color: #fff; padding: 15px 35px;font-weight: bold;text-transform: uppercase;">Оплатить</button>
        </div>

        @if ($errors->any())
            <div style="color: red; font-weight: bold;text-align: center;padding: 10px 5px;border: 1px solid red;">
            @foreach ($errors->all() as $error)
                 <div>{{$error}}</div>
                 @break
            @endforeach
            </div>
        @endif

    </div>

    <style type="text/css">
        .tmpin{
            display: block;
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ccc;
            margin-top: 10px;
        }
    </style>

</main> --}}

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
                            <p>{{$routeNameArr[0]}}</p>
                            <i class="icon-arrow"></i>
                            <p>{{$routeNameArr[1]}}</p>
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
                                            <select wire:model="passengers.{{$k}}.typeDocument" data-no-js class="buy-ticket__select">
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
                                            <p><span>*</span>Серия Номер</p>
                                            <input wire:model="passengers.{{$k}}.numberDocument" 
                                                type="text" 
                                                placeholder="1234 567890" 
                                                @class(['buy-ticket__from-input', '_form-error' => $errors->has("passengers.{$k}.numberDocument")])
                                            >
                                        </label>
                                        <label class="buy-ticket__form-label">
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
                                        <span>@money($passenger['priceServiceCharge'])</span> руб.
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
                                        <span>@money($passenger['price'] + $passenger['priceServiceCharge'] + ($passenger['numberBaggage'] * $passenger['priceBaggage']))</span> руб.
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

                <div class="buy-ticket__buttons">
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
                        ВСЕГО К ОПЛАТЕ: <p><span>@money($totalTicketPrice)</span> руб.</p>
                    </div>
                    <p class="buy-ticket__form-warning">
                        Нажимая на кнопку «ПЕРЕЙТИ К ОПЛАТЕ» Вы подтверждаете согласие с условиями <a href="{{route('page', ['slug' => 'public-offer'])}}">Публичной
                            оферты</a> и
                        обработки персональных
                        данных.
                    </p>
                    <a href="#" wire:click.prevent="pay" class="buy-ticket__buy-btn">Перейти к оплате</a>
                </div>

                <div class="pt-2">
                    <x-error-div />
                </div>

            </div>
        </section>
    </div>
</main>