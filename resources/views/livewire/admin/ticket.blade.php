
<style>
    .filament-ticket-container {
        
    }
    
    .filament-ticket-header {
        display: flex;
        flex-wrap: wrap;
        margin-bottom: 25px;
        border-bottom: 1px solid #eaedf3;
        padding-bottom: 20px;
    }
    
    .filament-ticket-column {
        width: 33.3%;
        padding: 0 15px;
    }
    
    .filament-ticket-column:first-child {
        padding-left: 0;
    }
    
    .filament-ticket-column:last-child {
        padding-right: 0;
    }
    
    .filament-ticket-info-row {
        margin-bottom: 10px;
    }
    
    .filament-ticket-label {
        font-weight: 600;
        color: #596780;
        margin-right: 5px;
    }
    
    .filament-ticket-value {
        color: #2d3748;
        font-weight: 500;
    }
    
    .filament-ticket-route-path {
        margin-left: 10px;
        padding-left: 15px;
        border-left: 2px dashed #38b2ac;
        margin-top: 15px;
        margin-bottom: 15px;
    }
    
    .filament-ticket-station {
        position: relative;
        padding: 5px 0;
    }
    
    .filament-ticket-station-dot {
        width: 14px;
        height: 14px;
        background: #fff;
        border-radius: 50%;
        border: 3px solid #38b2ac;
        position: absolute;
        left: -22px;
        top: 10px;
    }
    
    .filament-ticket-station-name {
        font-size: 16px;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 2px;
    }
    
    .filament-ticket-station-address {
        font-size: 13px;
        color: #718096;
    }
    
    .filament-ticket-route-spacer {
        height: 40px;
    }
    
    .filament-ticket-passenger-list {
        margin-top: 20px;
    }
    
    .filament-ticket-passenger-item {
        display: flex;
        flex-wrap: wrap;
        border-top: 1px solid #eaedf3;
        padding: 20px 0;
        position: relative;
    }
    
    .filament-ticket-passenger-number {
        display: inline-block;
        text-align: center;
        color: #fff;
        background: #38b2ac;
        width: 30px;
        height: 30px;
        line-height: 30px;
        border-radius: 4px;
        font-weight: 600;
        margin-right: 10px;
    }
    
    .filament-ticket-passenger-name {
        font-size: 16px;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 8px;
    }
    
    .filament-ticket-ticket-number {
        margin-top: 5px;
    }
    
    .filament-ticket-status-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 12px;
        background-color: #e6fffa;
        color: #38b2ac;
        font-size: 12px;
        font-weight: 600;
        margin-top: 5px;
    }
    
    .filament-ticket-price-tag {
        font-weight: 700;
        color: #2d3748;
        font-size: 16px;
    }
    
    .filament-ticket-baggage-item {
        background-color: #f7fafc;
        border-radius: 6px;
        padding: 6px 10px;
        margin-top: 6px;
        display: inline-block;
    }
    
    @media (max-width: 768px) {
        .filament-ticket-column, .filament-ticket-passenger-item > div {
            width: 100%;
            margin-bottom: 15px;
        }
    }
</style>

<div class="filament-ticket-container">
    <div class="filament-ticket-header">
        <div class="filament-ticket-column">
            <div class="filament-ticket-info-row">
                <span class="filament-ticket-label">Отправление:</span>
                <span class="filament-ticket-value">{{$record->departDate}}, {{$record->departTime}}</span>
            </div>
            
            <div class="filament-ticket-route-path">
                <div class="filament-ticket-station">
                    <div class="filament-ticket-station-dot"></div>
                    <div class="filament-ticket-station-name">{{$record->departName}}</div>
                    <div class="filament-ticket-station-address">{{$record->departAddress}}</div>
                </div>
                <div class="filament-ticket-route-spacer"></div>
                <div class="filament-ticket-station">
                    <div class="filament-ticket-station-dot"></div>
                    <div class="filament-ticket-station-name">{{$record->arrivalName}}</div>
                    <div class="filament-ticket-station-address">{{$record->arrivalAddress}}</div>
                </div>
            </div>
            
            <div class="filament-ticket-info-row">
                <span class="filament-ticket-label">Рейс:</span>
                <span class="filament-ticket-value">({{$record->idRoute}}) {{$record->nameRoute}}</span>
            </div>
        </div>
        
        <div class="filament-ticket-column">
            <div class="filament-ticket-info-row">
                <span class="filament-ticket-label">Заказ:</span>
                <span class="filament-ticket-value">{{$record->uidVedomost}}</span>
            </div>
            
            <div class="filament-ticket-info-row">
                <span class="filament-ticket-label">Дата заказа:</span>
                <span class="filament-ticket-value">{{$record->created_at}}</span>
            </div>
        </div>
        
        <div class="filament-ticket-column">
            <div class="filament-ticket-info-row">
                <span class="filament-ticket-label">Статус:</span>
                <span class="filament-ticket-value">{{$record->status}}</span>
            </div>
            
            @if(!empty($record->totalReturn))
            <div class="filament-ticket-info-row">
                <span class="filament-ticket-label">К возврату:</span>
                <span class="filament-ticket-value">@money($record->totalReturn) руб.</span>
            </div>
            @endif
            
            <div class="filament-ticket-info-row">
                <span class="filament-ticket-label">Оплачено:</span>
                <span class="filament-ticket-value">@money($record->price * $record->getExtraChargeMultiFactor()) руб.</span>
            </div>
            
            <div class="filament-ticket-info-row">
                <span class="filament-ticket-label">Наценка:</span>
                <span class="filament-ticket-value">@money(($record->price * $record->getExtraChargeMultiFactor()) - $record->price) руб [{{$record->extra_charge_ticket}}%]</span>
            </div>
            
            @if(!empty($record->yoo_payment_id))
            <div class="filament-ticket-info-row">
                <span class="filament-ticket-label">YooKassa ID:</span>
                <span class="filament-ticket-value">{{$record->yoo_payment_id}}</span>
            </div>
            @endif
        </div>
    </div>
    
    <div class="filament-ticket-passenger-list">
        @foreach($record->passengers as $passengerIndex => $passenger)
        <div class="filament-ticket-passenger-item">
            <div class="filament-ticket-column">
                <div>
                    <span class="filament-ticket-passenger-number">{{$passengerIndex + 1}}</span>
                    <span class="filament-ticket-passenger-name">{{$passenger->family}} {{$passenger->name}} {{$passenger->otchestvo}}</span>
                </div>
                
                <div class="filament-ticket-ticket-number">
                    <span class="filament-ticket-label">Билет №</span>
                    <span class="filament-ticket-value">{{$passenger->numberTicket}}</span>
                </div>
            </div>
            
            <div class="filament-ticket-column">
                <div class="filament-ticket-info-row">
                    <span class="filament-ticket-label">Тип:</span>
                    <span class="filament-ticket-value">{{$passenger->type}}</span>
                </div>
                
                <div class="filament-ticket-info-row">
                    <span class="filament-ticket-label">Место:</span>
                    <span class="filament-ticket-value">{{$passenger->numberSeat}}</span>
                </div>
                
                <div class="filament-ticket-info-row">
                    <span class="filament-ticket-label">Статус:</span>
                    <span class="filament-ticket-status-badge">{{$passenger->status}}</span>
                </div>
                
                @if(!empty($passenger->listBaggage))
                <div class="filament-ticket-info-row">
                    <span class="filament-ticket-label">Кол-во багажа:</span>
                    <span class="filament-ticket-value">{{$passenger->numberBaggage}}</span>
                </div>
                
                @foreach($passenger->listBaggage as $baggageIndex => $baggage)
                <div class="filament-ticket-baggage-item">
                    <span class="filament-ticket-label">Багаж {{$baggageIndex + 1}}:</span>
                    <span class="filament-ticket-value">{{$baggage['numberBaggageTicket']}}</span>
                </div>
                @endforeach
                @endif
            </div>
            
            <div class="filament-ticket-column">
                <div class="filament-ticket-info-row">
                    <span class="filament-ticket-label">Стоимость:</span>
                    <span class="filament-ticket-price-tag">@money(($passenger->price + ($passenger->numberBaggage * $passenger->priceBaggage)) * $record->getExtraChargeMultiFactor() ) руб.</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>