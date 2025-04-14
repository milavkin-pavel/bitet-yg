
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
            display: flex;
            align-items: center;
        }
        
        .filament-ticket-label {
            font-weight: 600;
            color: #596780;
            margin-right: 5px;
            display: flex;
            align-items: center;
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
            display: flex;
            align-items: center;
        }
        
        .filament-ticket-station-address {
            font-size: 13px;
            color: #718096;
            display: flex;
            align-items: center;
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
            display: flex;
            margin-bottom: 8px;
        }
        
        .filament-ticket-ticket-number {
            margin-top: 5px;
            display: flex;
            align-items: center;
        }
        
        .filament-ticket-status-badge {
            display: inline-flex;
            padding: 4px 10px;
            border-radius: 12px;
            background-color: #e6fffa;
            color: #38b2ac;
            font-size: 12px;
            font-weight: 600;
            margin-top: 5px;
            align-items: center;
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
            display: inline-flex;
            align-items: center;
        }
        
        .filament-ticket-icon {
            width: 18px;
            height: 18px;
            margin-right: 6px;
            fill: #38b2ac;
            flex-shrink: 0;
        }
        
        .filament-ticket-icon-sm {
            width: 14px;
            height: 14px;
        }
        
        .filament-ticket-icon-route {
            width: 22px;
            height: 22px;
            margin-right: 8px;
        }
        
        .filament-ticket-icon-receipt {
            fill: #4a5568;
        }
        
        .filament-ticket-header-icon {
            margin-bottom: 15px;
            text-align: center;
        }
        
        .filament-ticket-header-icon svg {
            width: 40px;
            height: 40px;
            fill: #38b2ac;
        }
        
        @media (max-width: 768px) {
            .filament-ticket-column, .filament-ticket-passenger-item > div {
                width: 100%;
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="filament-ticket-container">
        <div class="filament-ticket-header-icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M22 10V6c0-1.1-.9-2-2-2H4c-1.1 0-1.99.9-1.99 2v4c1.1 0 1.99.9 1.99 2s-.89 2-2 2v4c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2v-4c-1.1 0-2-.9-2-2s.9-2 2-2zm-9 7.5h-2v-2h2v2zm0-4.5h-2v-2h2v2zm0-4.5h-2v-2h2v2z"/>
            </svg>
        </div>
        
        <div class="filament-ticket-header">
            <div class="filament-ticket-column">
                <div class="filament-ticket-info-row">
                    <span class="filament-ticket-label">
                        <svg class="filament-ticket-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm0 18c-4.4 0-8-3.6-8-8s3.6-8 8-8 8 3.6 8 8-3.6 8-8 8zm.5-13H11v6l5.2 3.2.8-1.3-4.5-2.7V7z"/>
                        </svg>
                        Отправление:
                    </span>
                    <span class="filament-ticket-value">{{$record->departDate}}, {{$record->departTime}}</span>
                </div>
                
                <div class="filament-ticket-route-path">
                    <div class="filament-ticket-station">
                        <div class="filament-ticket-station-dot"></div>
                        <div class="filament-ticket-station-name">
                            <svg class="filament-ticket-icon filament-ticket-icon-route" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M12 2C8.1 2 5 5.1 5 9c0 5.3 7 13 7 13s7-7.8 7-13c0-3.9-3.1-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/>
                            </svg>
                            {{$record->departName}}
                        </div>
                        <div class="filament-ticket-station-address">
                            <svg class="filament-ticket-icon filament-ticket-icon-sm" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                            </svg>
                            {{$record->departAddress}}
                        </div>
                    </div>
                    <div class="filament-ticket-route-spacer"></div>
                    <div class="filament-ticket-station">
                        <div class="filament-ticket-station-dot"></div>
                        <div class="filament-ticket-station-name">
                            <svg class="filament-ticket-icon filament-ticket-icon-route" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M12 2C8.1 2 5 5.1 5 9c0 5.3 7 13 7 13s7-7.8 7-13c0-3.9-3.1-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/>
                            </svg>
                            {{$record->arrivalName}}
                        </div>
                        <div class="filament-ticket-station-address">
                            <svg class="filament-ticket-icon filament-ticket-icon-sm" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                            </svg>
                            {{$record->arrivalAddress}}
                        </div>
                    </div>
                </div>
                
                <div class="filament-ticket-info-row">
                    <span class="filament-ticket-label">
                        <svg class="filament-ticket-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M16 1a7 7 0 00-6.3 3.9H6v2h2.3a6.8 6.8 0 000 2H6v2h3.7a7 7 0 0012.6-4 7 7 0 00-6.3-5.9zm0 12a5 5 0 110-10 5 5 0 010 10zM2 21v-6h4v6H2zm5 0v-6h4v6H7zm5 0v-6h4v6h-4zm5 0v-6h4v6h-4z"/>
                        </svg>
                        Рейс:
                    </span>
                    <span class="filament-ticket-value">({{$record->idRoute}}) {{$record->nameRoute}}</span>
                </div>
            </div>
            
            <div class="filament-ticket-column">
                <div class="filament-ticket-info-row">
                    <span class="filament-ticket-label">
                        <svg class="filament-ticket-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                        </svg>
                        Заказ:
                    </span>
                    <span class="filament-ticket-value">{{$record->uidVedomost}}</span>
                </div>
                
                <div class="filament-ticket-info-row">
                    <span class="filament-ticket-label">
                        <svg class="filament-ticket-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7v-5z"/>
                        </svg>
                        Дата заказа:
                    </span>
                    <span class="filament-ticket-value">{{$record->created_at}}</span>
                </div>
            </div>
            
            <div class="filament-ticket-column">
                <div class="filament-ticket-info-row">
                    <span class="filament-ticket-label">
                        <svg class="filament-ticket-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm-1.4 14.5l-4-4 1.4-1.4 2.6 2.6 6.6-6.6 1.4 1.4-8 8z"/>
                        </svg>
                        Статус:
                    </span>
                    <span class="filament-ticket-value">{{$record->status}}</span>
                </div>
                
                @if(!empty($record->totalReturn))
                <div class="filament-ticket-info-row">
                    <span class="filament-ticket-label">
                        <svg class="filament-ticket-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M12.5 8c-2.7 0-5.8 1.3-6 2.5V11h12v-.5c-.2-1.2-3.3-2.5-6-2.5zM12 1C7.6 1 4 4.6 4 9c0 3.8 2.7 7 6.3 7.8L8 23h8l-2.3-6.2c3.6-.8 6.3-4 6.3-7.8 0-4.4-3.6-8-8-8zm0 14c-2.8 0-5-2.2-5-5s2.2-5 5-5 5 2.2 5 5-2.2 5-5 5z"/>
                        </svg>
                        К возврату:
                    </span>
                    <span class="filament-ticket-value">@money($record->totalReturn) руб.</span>
                </div>
                @endif
                
                <div class="filament-ticket-info-row">
                    <span class="filament-ticket-label">
                        <svg class="filament-ticket-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M12 2a10 10 0 100 20 10 10 0 000-20zm0 18a8 8 0 110-16 8 8 0 010 16zm1-11h-2v6h2v-6zm0 8h-2v2h2v-2z"/>
                        </svg>
                        Оплачено:
                    </span>
                    <span class="filament-ticket-value">@money($record->price * $record->getExtraChargeMultiFactor()) руб.</span>
                </div>
                
                <div class="filament-ticket-info-row">
                    <span class="filament-ticket-label">
                        <svg class="filament-ticket-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M12.7 1.9l8.4 4.2c.5.3.9.8.9 1.4v9c0 .6-.4 1.1-.9 1.4l-8.4 4.2c-.5.2-1 .2-1.4 0L3 13.9c-.5-.3-.9-.8-.9-1.4v-9c0-.6.4-1.1.9-1.4l8.4-4.2c.4-.2.9-.2 1.3 0zM12 21.9V12L3 6v9l9 6.9z"/>
                        </svg>
                        Наценка:
                    </span>
                    <span class="filament-ticket-value">@money(($record->price * $record->getExtraChargeMultiFactor()) - $record->price) руб [{{$record->extra_charge_ticket}}%]</span>
                </div>
                
                @if(!empty($record->yoo_payment_id))
                <div class="filament-ticket-info-row">
                    <span class="filament-ticket-label">
                        <svg class="filament-ticket-icon filament-ticket-icon-receipt" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M18 17H6v-2h12v2zm0-4H6v-2h12v2zm0-4H6V7h12v2zM3 22l1.5-1.5L6 22l1.5-1.5L9 22l1.5-1.5L12 22l1.5-1.5L15 22l1.5-1.5L18 22l1.5-1.5L21 22V2l-1.5 1.5L18 2l-1.5 1.5L15 2l-1.5 1.5L12 2l-1.5 1.5L9 2 7.5 3.5 6 2 4.5 3.5 3 2v20z"/>
                        </svg>
                        YooKassa ID:
                    </span>
                    <span class="filament-ticket-value">{{$record->yoo_payment_id}}</span>
                </div>
                @endif
            </div>
        </div>
        
        <div class="filament-ticket-passenger-list">
            @foreach($record->passengers as $passengerIndex => $passenger)
            <div class="filament-ticket-passenger-item">
                <div class="filament-ticket-column">
                    <div style="display: flex;">
                        <span class="filament-ticket-passenger-number">{{$passengerIndex + 1}}</span>
                        <span class="filament-ticket-passenger-name">
                            
                            {{$passenger->family}} {{$passenger->name}} {{$passenger->otchestvo}}
                        </span>
                    </div>
                    
                    <div class="filament-ticket-ticket-number">
                        <svg class="filament-ticket-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M22 10V6c0-1.1-.9-2-2-2H4c-1.1 0-1.99.9-1.99 2v4c1.1 0 1.99.9 1.99 2s-.89 2-2 2v4c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2v-4c-1.1 0-2-.9-2-2s.9-2 2-2zm-9 7.5h-2v-2h2v2zm0-4.5h-2v-2h2v2zm0-4.5h-2v-2h2v2z"/>
                        </svg>
                        <span class="filament-ticket-label">Билет №</span>
                        <span class="filament-ticket-value">{{$passenger->numberTicket}}</span>
                    </div>
                </div>
                
                <div class="filament-ticket-column">
                    <div class="filament-ticket-info-row">
                        <span class="filament-ticket-label">
                            <svg class="filament-ticket-icon filament-ticket-icon-sm" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm5 11h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/>
                            </svg>
                            Тип:
                        </span>
                        <span class="filament-ticket-value">{{$passenger->type}}</span>
                    </div>
                    
                    <div class="filament-ticket-info-row">
                        <span class="filament-ticket-label">
                            <svg class="filament-ticket-icon filament-ticket-icon-sm" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M4 18v3h3v-3h10v3h3v-6H4zm15-8h3v3h-3zM2 10h3v3H2zm15 3H7V5c0-1.1.9-2 2-2h6c1.1 0 2 .9 2 2v8z"/>
                            </svg>
                            Место:
                        </span>
                        <span class="filament-ticket-value">{{$passenger->numberSeat}}</span>
                    </div>
                    
                    <div class="filament-ticket-info-row">
                        <span class="filament-ticket-label">
                            <svg class="filament-ticket-icon filament-ticket-icon-sm" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm-1.4 14.5l-4-4 1.4-1.4 2.6 2.6 6.6-6.6 1.4 1.4-8 8z"/>
                            </svg>
                            Статус:
                        </span>
                        <span class="filament-ticket-status-badge">
                            {{$passenger->status}}
                        </span>
                    </div>
                    
                    @if(!empty($passenger->listBaggage))
                    <div class="filament-ticket-info-row">
                        <span class="filament-ticket-label">
                            <svg class="filament-ticket-icon filament-ticket-icon-sm" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M17 6h-2V3c0-.6-.4-1-1-1h-4c-.6 0-1 .4-1 1v3H7c-1.1 0-2 .9-2 2v11c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zM9.5 3.5h5V6h-5V3.5z"/>
                            </svg>
                            Кол-во багажа:
                        </span>
                        <span class="filament-ticket-value">{{$passenger->numberBaggage}}</span>
                    </div>
                    
                    @foreach($passenger->listBaggage as $baggageIndex => $baggage)
                    <div class="filament-ticket-baggage-item">
                        <svg class="filament-ticket-icon filament-ticket-icon-sm" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M9.5 18V9l7 4.5L9.5 18z"/>
                        </svg>
                        <span class="filament-ticket-label">Багаж {{$baggageIndex + 1}}:</span>
                        <span class="filament-ticket-value">{{$baggage['numberBaggageTicket']}}</span>
                    </div>
                    @endforeach
                    @endif
                </div>
                
                <div class="filament-ticket-column">
                    <div class="filament-ticket-info-row">
                        <span class="filament-ticket-label">
                            <svg class="filament-ticket-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M11.8 10.9c-2.3-.8-3-.8-3-1.3 0-.5.5-.8 1.3-.8.9 0 1.3.3 1.4 1h1.5c-.1-1-.7-1.8-1.7-2.1V6.5h-1.6v1.1c-.9.2-1.7.9-1.7 1.9 0 1.3 1 1.9 2.5 2.4 1.4.5 1.7.9 1.7 1.5 0 .4-.3.9-1.3.9-1 0-1.4-.5-1.5-1h-1.5c.1 1.1.9 1.9 2 2.2v1.1H12v-1.1c.9-.2 1.7-.8 1.7-1.9 0-1.5-1.2-2-1.9-2.3zM12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm0 18c-4.4 0-8-3.6-8-8s3.6-8 8-8 8 3.6 8 8-3.6 8-8 8z"/>
                            </svg>
                            Стоимость:
                        </span>
                        <span class="filament-ticket-price-tag">@money(($passenger->price + ($passenger->numberBaggage * $passenger->priceBaggage)) * $record->getExtraChargeMultiFactor() ) руб.</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
