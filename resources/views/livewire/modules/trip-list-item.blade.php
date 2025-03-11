<div style="display: flex;padding: 20px 0;">

    <div style="width: 40%;">
        <div><span style="font-size: 34px">{{$trip['departTime']}}</span> {{ date('j M', strtotime($trip['departDate'])) }} </div>
        <div><br></div>
        <div>{{$trip['nameRoute']}}</div>
        <div>{{$trip['availableSeats']}} мест свободно</div>
    </div>

    <div style="width: 40%;">

        <div>
            <span style="font-size: 34px">{{$trip['arriveTime']}}</span> {{ date('j M', strtotime($trip['arriveDate'])) }}
        </div>
        
    </div>

    <div style="width: 20%;">
        <div style="padding-bottom: 10px; font-size: 24px; color: red;">
            @money($trip['price']) руб.
        </div>
        <button wire:click="buyTicket" style="color: #fff; background: red; padding: 20px 35px;">Купить</button>
    </div>

</div>
