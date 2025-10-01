# Получение рейсов по направлению

## Запрос:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Header/>
<soap:Body>
<GetTrips xmlns="http://www.unistation.ru/saleport">
<Departure>359475d1-989a-11ec-b180-18cc18a7f052</Departure>
<Destination>359475d2-989a-11ec-b180-18cc18a7f052</Destination>
<TripsDate>2024-12-06</TripsDate>
</GetTrips>
</soap:Body>
</soap:Envelope>
```

### Параметры запроса:

- **Departure** - ID остановки отправления
- **Destination** - ID остановки назначения
- **TripsDate** - дата рейсов в формате YYYY-MM-DD

## Ответ:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Body>
<m:GetTripsResponse xmlns:m="http://www.unistation.ru/saleport">
<m:return xmlns:xs="http://www.w3.org/2001/XMLSchema"
xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
<Elements xmlns="http://www.unistation.ru/xdto">
<Id>353e9b8e-b219-11ef-9f09-0a01e80df301</Id>
<RouteId>359475d5-989a-11ec-b180-18cc18a7f052</RouteId>
<ScheduleTripId>359475dc-989a-11ec-b180-18cc18a7f052</ScheduleTripId>
<RouteName>Омск АВ — Большеречье АВ, Междугородное</RouteName>
<RouteNum/>
<Carrier>Аист ОАО</Carrier>
<Bus>
<Id>359475db-989a-11ec-b180-18cc18a7f052</Id>
<Model>Икарус-250 (43), а874ва55</Model>
<LicencePlate>а874ва55</LicencePlate>
<Name>Икарус-250 (43), а874ва55 (43+90), а874ва55</Name>
<SeatsClass>Стандартный</SeatsClass>
<SeatCapacity>43</SeatCapacity>
<StandCapacity>90</StandCapacity>
<BaggageCapacity>35</BaggageCapacity>
<GarageNum/>
</Bus>
<Driver1/>
<Driver2/>
<Frequency>Ежедневно</Frequency>
<WaybillNum/>
<Status>Waiting</Status>
<StatusPrint>Ожидается в 10:00</StatusPrint>
<StatusReason/>
<Departure>
<Name>Омск АВ</Name>
<Code>00-000001</Code>
<Id>359475d1-989a-11ec-b180-18cc18a7f052</Id>
<Country>РОССИЯ</Country>
<Region>Омская область</Region>
<District/>
<Automated>true</Automated>
<HasDestinations>true</HasDestinations>
<UTC>6</UTC>
<GPSCoordinates>54.99861800,73.28125500</GPSCoordinates>
<LocationType>В населенном пункте</LocationType>
<Address>Россия, Омск, проспект Комарова, 2</Address>
</Departure>
<DepartureTime>2024-12-06T10:00:00</DepartureTime>
<ArrivalToDepartureTime>2024-12-06T10:00:00</ArrivalToDepartureTime>
<Destination>
<Name>Большеречье АВ</Name>
<Code>00-000002</Code>
<Id>359475d2-989a-11ec-b180-18cc18a7f052</Id>
<Country>РОССИЯ</Country>
<Region>Омская область</Region>
<District>Большереченский район</District>
<Automated>true</Automated>
<HasDestinations>true</HasDestinations>
<UTC>6</UTC>
<GPSCoordinates>56.09433100,74.62809700</GPSCoordinates>
<LocationType>В населенном пункте</LocationType>
<Address>Россия, Омская область, Большереченский район, поселок городского типа Большеречье, Красноармейская ул, 27</Address>
</Destination>
<ArrivalTime>2024-12-06T13:30:00</ArrivalTime>
<Distance>203</Distance>
<Duration>210</Duration>
<TransitSeats>false</TransitSeats>
<FreeSeatsAmount>43</FreeSeatsAmount>
<PassengerFareCost>100</PassengerFareCost>
<Platform>0</Platform>
<OnSale>false</OnSale>
<Additional>false</Additional>
<SaleStatus>Suspended</SaleStatus>
<ACBPDP>true</ACBPDP>
<Currency>RUB</Currency>
<CarrierData>
<CarrierName>ОАО "Аист"</CarrierName>
<CarrierTaxId>5500000001</CarrierTaxId>
<CarrierStateRegNum>1116165400616</CarrierStateRegNum>
<CarrierPersonalData>
<Name>ФИО</Name>
<Caption>ФИО</Caption>
<Mandatory>false</Mandatory>
<PersonIdentifier>false</PersonIdentifier>
<Type>String</Type>
<InputMask/>
<Value>Соловьев Иван Артемович</Value>
<ValueKind/>
<DefaultValueVariant>
<Name/>
<InputMask/>
</DefaultValueVariant>
</CarrierPersonalData>
<CarrierWorkingHours>08:00 - 17:00</CarrierWorkingHours>
</CarrierData>
<CheckMan/>
</Elements>
<!-- ... другие рейсы ... -->
</m:return>
</m:GetTripsResponse>
</soap:Body>
</soap:Envelope>
```

## Основные параметры ответа:

### Информация о рейсе:
- **Id** - уникальный идентификатор рейса
- **RouteId** - ID маршрута
- **ScheduleTripId** - ID рейса по расписанию
- **RouteName** - название маршрута
- **RouteNum** - номер маршрута
- **Carrier** - перевозчик
- **Frequency** - частота движения (например, "Ежедневно", "Пн Ср Пт Сб Вс")
- **Status** - статус рейса (Waiting, Departed, etc.)
- **StatusPrint** - текстовое описание статуса
- **StatusReason** - причина статуса

### Информация об автобусе:
- **Bus.Id** - ID автобуса
- **Bus.Model** - модель автобуса
- **Bus.LicencePlate** - номерной знак
- **Bus.Name** - полное название автобуса
- **Bus.SeatsClass** - класс мест
- **Bus.SeatCapacity** - количество сидячих мест
- **Bus.StandCapacity** - количество стоячих мест
- **Bus.BaggageCapacity** - вместимость багажа

### Времена и расстояния:
- **DepartureTime** - время отправления
- **ArrivalTime** - время прибытия
- **Distance** - расстояние в километрах
- **Duration** - продолжительность в минутах

### Информация о продажах:
- **FreeSeatsAmount** - количество свободных мест
- **PassengerFareCost** - стоимость пассажирского билета
- **OnSale** - доступен ли для продажи
- **SaleStatus** - статус продаж (Suspended, Active, etc.)
- **Currency** - валюта
- **ACBPDP** - требуется ли обработка персональных данных

### Информация о перевозчике:
- **CarrierData.CarrierName** - название перевозчика
- **CarrierData.CarrierTaxId** - налоговый номер
- **CarrierData.CarrierStateRegNum** - государственный регистрационный номер
- **CarrierData.CarrierWorkingHours** - рабочие часы
