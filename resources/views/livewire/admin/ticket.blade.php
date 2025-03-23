<div style="background: #fff;box-sizing: border-box;padding: 20px;">

    <div class="flex w-full">
        <div class="w-1/3" style="width: 33.3%;">

            <div>
                <strong>Отправление:</strong> {{$record->departDate}}, {{$record->departTime}}
            </div>

            <div style="margin-left: 5px;padding-left: 10px;border-left: 1px dashed green;">
                <div style="position: relative;">
                    <div style="width: 10px; height: 10px; background: #fff; border-radius: 100%;border: 2px solid green;position: absolute;left: -15px;top: 8px;"></div>
                    <div class="text-lg">{{$record->departName}}</div>
                    <div class="text-sm">{{$record->departAddress}}</div>
                </div>
                <div style="height: 30px;"></div>
                <div style="position: relative;">
                    <div style="width: 10px; height: 10px; background: #fff; border-radius: 100%;border: 2px solid green;position: absolute;left: -15px;top: 8px;"></div>
                    <div class="text-lg">{{$record->arrivalName}}</div>
                    <div class="text-sm">{{$record->arrivalAddress}}</div>
                </div>
            </div>

            <div>
                <strong>Рейс:</strong> ({{$record->idRoute}}) {{$record->nameRoute}}
            </div>

        </div>
        <div class="w-1/3" style="width: 33.3%;">
            
            <div>
                <strong>Заказ:</strong> {{$record->uidVedomost}}
            </div>

            <div>
                <strong>Дата заказа:</strong> {{$record->created_at}}
            </div>

        </div>
        <div class="w-1/3" style="width: 33.3%;">
            <div>
                <strong>Статус:</strong> {{$record->status}}
            </div>

            @if(!empty($record->totalReturn))
                <div>
                    <strong>К возврату:</strong> @money($record->totalReturn) руб.
                </div>
            @endif

            <div>
                <strong>Оплачено:</strong> @money($record->price * $record->getExtraChargeMultiFactor()) руб.
            </div>

            <div>
                <strong>Наценка:</strong> @money(($record->price * $record->getExtraChargeMultiFactor()) - $record->price) руб [{{$record->extra_charge_ticket}}%]
            </div>

            @if(!empty($record->yoo_payment_id))
                <div>
                    <strong>YooKassa ID:</strong> {{$record->yoo_payment_id}}
                </div>
            @endif

        </div>
    </div>
    
    @foreach($record->passengers as $passengerIndex => $passenger)
        <div style="display: flex; position: relative; border-top: 1px solid #eee; margin-top: 15px;padding-top: 10px;">

            <div style="width: 33.3%;">
                
                <div style="display: flex;">
                    <div style="text-align: center;color: #fff; background: green;width: 30px;border-radius: 2px;">{{$passengerIndex + 1}}</div>
                    <div style="padding-left: 10px">{{$passenger->family}} {{$passenger->name}} {{$passenger->otchestvo}}</div>
                </div>

                <div> <strong>Билет №</strong> <span>{{$passenger->numberTicket}}</span> </div>


            </div>

            <div style="width: 33.3%">

                <div> <strong>Тип</strong> <span>{{$passenger->type}}</span> </div>
                <div> <strong>Место</strong> <span>{{$passenger->numberSeat}}</span> </div>
                <div> <strong>Статус</strong> <span>{{$passenger->status}}</span> </div>

                @if(!empty($passenger->listBaggage))
                    <div> <strong>Кол-во багажа:</strong> <span>{{$passenger->numberBaggage}}</span> </div>
                    @foreach($passenger->listBaggage as $baggageIndex => $baggage)
                        <div> <strong>{{$baggageIndex + 1}}:</strong> <span>{{$baggage['numberBaggageTicket']}}</span> </div>
                    @endforeach
                @endif
                
            </div>

            <div style="width: 33.3%">

                <div> <strong>Стоимость</strong> <span>@money(($passenger->price + ($passenger->numberBaggage * $passenger->priceBaggage)) * $record->getExtraChargeMultiFactor() ) руб.</span> </div>
                
            </div>
                
        </div>
    @endforeach

</div>
