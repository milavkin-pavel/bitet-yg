@section('title', 'Покупка билета')
@section('seo_title', 'Покупка билета')
@section('seo_description', 'Покупка билета')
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

</main>