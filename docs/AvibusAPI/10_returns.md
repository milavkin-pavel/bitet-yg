# Возврат билетов

## Создание заказа на возврат

Для создания заказа на возврат используется метод AddTicketReturn:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Header/>
<soap:Body>
<AddTicketReturn xmlns="http://www.unistation.ru/saleport">
<OrderId>00000000507</OrderId>
<TicketNumbers xmlns="http://www.unistation.ru/xdto">
<Elements>00000000507011</Elements>
</TicketNumbers>
</AddTicketReturn>
</soap:Body>
</soap:Envelope>
```

### Параметры:
- **OrderId** - ID заказа
- **TicketNumbers** - массив номеров билетов для возврата

## Возврат заказа

Метод ReturnPayment выполняет возврат билетов и возвращает деньги пассажиру.

### Запрос:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope"
xmlns:xdto="http://www.unistation.ru/xdto">
<soap:Header/>
<soap:Body>
<ReturnPayment xmlns="http://www.unistation.ru/saleport">
<ReturnOrderId>00000000062</ReturnOrderId>
<TerminalId>0</TerminalId>
<TerminalSessionId>0</TerminalSessionId>
<PaymentItems>
<xdto:Elements>
<xdto:PaymentType>Other</xdto:PaymentType>
<xdto:Amount>95</xdto:Amount>
</xdto:Elements>
</PaymentItems>
<ChequeSettings>
<xdto:ChequeWidth>50</xdto:ChequeWidth>
</ChequeSettings>
</ReturnPayment>
</soap:Body>
</soap:Envelope>
```

### Параметры запроса:

- **ReturnOrderId** - ID заказа на возврат
- **TerminalId** - ID терминала
- **TerminalSessionId** - ID сессии терминала
- **PaymentItems** - массив платежей возврата
  - **Elements** - элемент платежа
    - **PaymentType** - тип платежа (Other, Cash, etc.)
    - **Amount** - сумма возврата
- **ChequeSettings** - настройки чека

### Ответ:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Body>
<m:ReturnPaymentResponse xmlns:m="http://www.unistation.ru/saleport">
<m:return xmlns:xs="http://www.w3.org/2001/XMLSchema"
xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
<Number xmlns="http://www.unistation.ru/xdto">00000000062</Number>
<Date xmlns="http://www.unistation.ru/xdto">2024-12-04T15:33:09</Date>
<TicketReturns xmlns="http://www.unistation.ru/xdto">
<Number>0000000006201</Number>
<Ticket>
<Number>00000000508018</Number>
<Date>2024-12-04T15:32:29</Date>
<TripId>3a7b81ac-b219-11ef-9f09-0a01e80df301</TripId>
<Carrier>Аист ОАО</Carrier>
<ParentTicketSeatNum>0</ParentTicketSeatNum>
<SeatType>Passenger</SeatType>
<SeatNum>23</SeatNum>
<FareName>Пассажирский</FareName>
<PrivilageName/>
<Calculation>
<FareDiscount>0</FareDiscount>
<FareAmount>100</FareAmount>
<Fees>
<Name>Сбор для онлайн продаж</Name>
<Discount>0</Discount>
<Amount>6</Amount>
<CarriersFee>false</CarriersFee>
</Fees>
<TotalDiscount>0</TotalDiscount>
<TotalAmount>106</TotalAmount>
</Calculation>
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
<DepartureTime>2024-12-06T12:30:00</DepartureTime>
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
<ArrivalTime>2024-12-06T16:00:00</ArrivalTime>
<Distance>203</Distance>
<PassengerName>Имя Имя Имя</PassengerName>
<PassengerDoc>Паспорт гражданина РФ №89 89 898989</PassengerDoc>
<PersonalData>
<!-- ... персональные данные ... -->
</PersonalData>
<ReturnKindDescription>Удержание 5% Устав автотранспорта. Статья 23 п.2</ReturnKindDescription>
<SumToReturn>95</SumToReturn>
<Status>Refunded</Status>
<StatusPrint>Возвращен</StatusPrint>
<StatusReason/>
</Ticket>
</TicketReturns>
<Amount xmlns="http://www.unistation.ru/xdto">95</Amount>
<Currency xmlns="http://www.unistation.ru/xdto">RUB</Currency>
</m:return>
</m:ReturnPaymentResponse>
</soap:Body>
</soap:Envelope>
```

## Основные параметры ответа:

### Информация о возврате:
- **Number** - номер заказа на возврат
- **Date** - дата возврата
- **Amount** - общая сумма возврата
- **Currency** - валюта

### Информация о возвращенных билетах:
- **TicketReturns** - массив возвращенных билетов
  - **Number** - номер возврата
  - **Ticket** - информация о билете
    - **Number** - номер билета
    - **PassengerName** - имя пассажира
    - **PassengerDoc** - документ пассажира
    - **ReturnKindDescription** - описание вида возврата
    - **SumToReturn** - сумма к возврату
    - **Status** - статус билета (Refunded)
    - **StatusPrint** - текстовое описание статуса

## Удаление билета из заказа на возврат

Для удаления билета из заказа на возврат используется метод DelTicketReturn:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Header/>
<soap:Body>
<DelTicketReturn xmlns="http://www.unistation.ru/saleport">
<ReturnOrderId>00000000062</ReturnOrderId>
<TicketNumbers xmlns="http://www.unistation.ru/xdto">
<Elements>00000000507011</Elements>
</TicketNumbers>
</DelTicketReturn>
</soap:Body>
</soap:Envelope>
```

## Отмена возврата заказа

Для отмены возврата в случае технических проблем используется метод CancelReturnPayment:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Header/>
<soap:Body>
<CancelReturnPayment xmlns="http://www.unistation.ru/saleport">
<ReturnOrderId>00000000062</ReturnOrderId>
</CancelReturnPayment>
</soap:Body>
</soap:Envelope>
```

## Виды возврата и удержания:

1. **Без удержаний** - возврат 100% стоимости (отмена рейса, задержка более 1 часа)
2. **Удержание 5%** - возврат за 2+ часов до отправления
3. **Удержание 15%** - возврат в течение 2 часов до отправления
4. **Удержание 25%** - возврат в течение 3 часов после отправления

## Рекомендации:

1. **Проверка суммы**: Проверяйте сумму возврата по заказу в параметре ReturnOrder.Amount
2. **Вид возврата**: Каждый билет может иметь свой вид возврата
3. **Отмена возврата**: Отмена возврата возможна только в случае технических проблем
4. **Билеты из разных заказов**: Нельзя добавить билеты из другого заказа в заказ на возврат
