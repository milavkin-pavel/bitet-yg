# Добавление билетов

## Добавление билета

Метод AddTickets добавляет билеты в существующий заказ.

### Запрос:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Header/>
<soap:Body>
<AddTickets xmlns="http://www.unistation.ru/saleport">
<OrderId>00000000507</OrderId>
<TicketSeats xmlns="http://www.unistation.ru/xdto"
xmlns:xs="http://www.w3.org/2001/XMLSchema"
xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:type="TicketSeats">
<Elements>
<FareName>Пассажирский</FareName>
<SeatNum>35</SeatNum>
</Elements>
</TicketSeats>
</AddTickets>
</soap:Body>
</soap:Envelope>
```

### Параметры запроса:

- **OrderId** - ID заказа
- **TicketSeats** - массив билетов для добавления
  - **Elements** - элемент билета
    - **FareName** - название тарифа
    - **SeatNum** - номер места

### Ответ:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Body>
<m:AddTicketsResponse xmlns:m="http://www.unistation.ru/saleport">
<m:return xmlns:xs="http://www.w3.org/2001/XMLSchema"
xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
<Number xmlns="http://www.unistation.ru/xdto">00000000507</Number>
<Trip xmlns="http://www.unistation.ru/xdto">
<!-- ... информация о рейсе ... -->
</Trip>
<Departure xmlns="http://www.unistation.ru/xdto">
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
<DepartureTime xmlns="http://www.unistation.ru/xdto">2024-12-06T12:30:00</DepartureTime>
<Destination xmlns="http://www.unistation.ru/xdto">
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
<Tickets xmlns="http://www.unistation.ru/xdto">
<Number>00000000507011</Number>
<Date>2024-12-04T13:49:59</Date>
<TripId>3a7b81ac-b219-11ef-9f09-0a01e80df301</TripId>
<Carrier>Аист ОАО</Carrier>
<ParentTicketSeatNum>0</ParentTicketSeatNum>
<SeatType>Passenger</SeatType>
<SeatNum>35</SeatNum>
<FareName>Пассажирский</FareName>
<FareCost>100</FareCost>
<Currency>RUB</Currency>
<Status>Reserved</Status>
<StatusPrint>Забронирован</StatusPrint>
<StatusReason/>
<PersonalData>
<Elements>
<Name>ФИО</Name>
<Caption>ФИО</Caption>
<Mandatory>true</Mandatory>
<PersonIdentifier>false</PersonIdentifier>
<Type>String</Type>
<InputMask/>
<Value/>
<ValueKind/>
<DefaultValueVariant>
<Name/>
<InputMask/>
</DefaultValueVariant>
</Elements>
<!-- ... другие персональные данные ... -->
</PersonalData>
<CostAttributes>
<Elements>
<Name>ФИО</Name>
<Caption>ФИО</Caption>
<Mandatory>true</Mandatory>
<PersonIdentifier>false</PersonIdentifier>
<Type>String</Type>
<InputMask/>
<Value/>
<ValueKind/>
<DefaultValueVariant>
<Name/>
<InputMask/>
</DefaultValueVariant>
</Elements>
<!-- ... другие атрибуты стоимости ... -->
</CostAttributes>
</Tickets>
<Amount xmlns="http://www.unistation.ru/xdto">100</Amount>
<Currency xmlns="http://www.unistation.ru/xdto">RUB</Currency>
<SecondsToUnlockSeats xmlns="http://www.unistation.ru/xdto">600</SecondsToUnlockSeats>
</m:return>
</m:AddTicketsResponse>
</soap:Body>
</soap:Envelope>
```

## Основные параметры ответа:

### Информация о заказе:
- **Number** - номер заказа
- **Amount** - общая сумма заказа
- **Currency** - валюта
- **SecondsToUnlockSeats** - время блокировки мест в секундах

### Информация о билетах:
- **Tickets** - массив билетов в заказе
  - **Number** - номер билета
  - **Date** - дата создания билета
  - **TripId** - ID рейса
  - **Carrier** - перевозчик
  - **SeatType** - тип места (Passenger, Baggage, etc.)
  - **SeatNum** - номер места
  - **FareName** - название тарифа
  - **FareCost** - стоимость билета
  - **Status** - статус билета (Reserved, Paid, etc.)
  - **StatusPrint** - текстовое описание статуса

### Персональные данные:
- **PersonalData** - массив полей для заполнения персональных данных
- **CostAttributes** - атрибуты, влияющие на стоимость

## Добавление багажного билета

Для добавления багажного билета используется тот же метод AddTickets, но с указанием соответствующего тарифа:

```xml
<Elements>
<FareName>Багажный</FareName>
<SeatNum>0</SeatNum>
</Elements>
```

## Удаление билета

Для удаления билета из заказа используется метод DelTickets:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Header/>
<soap:Body>
<DelTickets xmlns="http://www.unistation.ru/saleport">
<OrderId>00000000507</OrderId>
<TicketNumbers xmlns="http://www.unistation.ru/xdto">
<Elements>00000000507011</Elements>
</TicketNumbers>
</DelTickets>
</soap:Body>
</soap:Envelope>
```

## Смена места

Смена места билета происходит при помощи последовательного вызова методов:
1. AddTickets с новым номером места
2. DelTickets со старым номером места

## Продление блокировки мест

Для продления блокировки мест билетов в заказе необходимо вызвать метод AddTickets без указания параметров, кроме OrderId:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Header/>
<soap:Body>
<AddTickets xmlns="http://www.unistation.ru/saleport">
<OrderId>00000000507</OrderId>
</AddTickets>
</soap:Body>
</soap:Envelope>
```
