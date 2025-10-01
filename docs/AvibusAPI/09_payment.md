# Оплата заказов

## Оплата заказа

Метод Payment выполняет оплату заказа и завершает процесс продажи билетов.

### Запрос:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope"
xmlns:xdto="http://www.unistation.ru/xdto">
<soap:Body>
<Payment xmlns="http://www.unistation.ru/saleport">
<OrderId>00000000507</OrderId>
<TerminalId></TerminalId>
<TerminalSessionId></TerminalSessionId>
<PaymentItems>
<xdto:Elements>
<xdto:PaymentType>PaymentCard</xdto:PaymentType>
<xdto:Amount>190.8</xdto:Amount>
<xdto:TerminalNum></xdto:TerminalNum>
<xdto:TerminalChequeNum></xdto:TerminalChequeNum>
<xdto:PaymentSystemOrderNum></xdto:PaymentSystemOrderNum>
<xdto:PaymentCardKind></xdto:PaymentCardKind>
<xdto:PaymentCardNum></xdto:PaymentCardNum>
</xdto:Elements>
</PaymentItems>
<ChequeSettings>
<xdto:ChequeWidth>50</xdto:ChequeWidth>
</ChequeSettings>
</Payment>
</soap:Body>
</soap:Envelope>
```

### Параметры запроса:

- **OrderId** - ID заказа
- **TerminalId** - ID терминала (необязательный)
- **TerminalSessionId** - ID сессии терминала (необязательный)
- **PaymentItems** - массив платежей
  - **Elements** - элемент платежа
    - **PaymentType** - тип платежа (PaymentCard, Cash, etc.)
    - **Amount** - сумма платежа
    - **TerminalNum** - номер терминала
    - **TerminalChequeNum** - номер чека терминала
    - **PaymentSystemOrderNum** - номер заказа в платежной системе
    - **PaymentCardKind** - тип карты
    - **PaymentCardNum** - номер карты
- **ChequeSettings** - настройки чека
  - **ChequeWidth** - ширина чека

### Ответ:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Body>
<m:PaymentResponse xmlns:m="http://www.unistation.ru/saleport">
<m:return xmlns:xs="http://www.w3.org/2001/XMLSchema"
xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
<Number xmlns="http://www.unistation.ru/xdto">00000000507</Number>
<Trip xmlns="http://www.unistation.ru/xdto">
<!-- ... информация о рейсе ... -->
</Trip>
<Tickets xmlns="http://www.unistation.ru/xdto">
<Number>00000000507011</Number>
<Date>2024-12-04T14:54:38</Date>
<TripId>3a7b81ac-b219-11ef-9f09-0a01e80df301</TripId>
<Carrier>Аист ОАО</Carrier>
<ParentTicketSeatNum>0</ParentTicketSeatNum>
<SeatType>Passenger</SeatType>
<SeatNum>35</SeatNum>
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
<Barcode>003994040014</Barcode>
<QRCode>00000000507011</QRCode>
<Status>Paid</Status>
<StatusPrint>Оплачен</StatusPrint>
<StatusReason/>
<PersonalData>
<!-- ... персональные данные ... -->
</PersonalData>
</Tickets>
<Amount xmlns="http://www.unistation.ru/xdto">106</Amount>
<Currency xmlns="http://www.unistation.ru/xdto">RUB</Currency>
<PaymentDate xmlns="http://www.unistation.ru/xdto">2024-12-04T14:54:38</PaymentDate>
</m:return>
</m:PaymentResponse>
</soap:Body>
</soap:Envelope>
```

## Основные параметры ответа:

### Информация о заказе:
- **Number** - номер заказа
- **Amount** - общая сумма заказа
- **Currency** - валюта
- **PaymentDate** - дата оплаты

### Информация о билетах:
- **Tickets** - массив билетов в заказе
  - **Number** - номер билета
  - **Date** - дата создания билета
  - **Status** - статус билета (Paid)
  - **StatusPrint** - текстовое описание статуса
  - **Barcode** - штрих-код билета (12 символов)
  - **QRCode** - QR-код билета

### Расчет стоимости (Calculation):
- **FareDiscount** - скидка на тариф
- **FareAmount** - сумма тарифа
- **Fees** - сборы
  - **Name** - название сбора
  - **Amount** - сумма сбора
  - **CarriersFee** - является ли сбором перевозчика
- **TotalDiscount** - общая скидка
- **TotalAmount** - общая сумма

## Бронирование заказа для оплаты

Перед оплатой необходимо забронировать заказ методом ReserveOrder:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Header/>
<soap:Body>
<ReserveOrder xmlns="http://www.unistation.ru/saleport">
<OrderId>00000000507</OrderId>
<ReserveKind></ReserveKind>
</ReserveOrder>
</soap:Body>
</soap:Envelope>
```

### Параметры:
- **OrderId** - ID заказа
- **ReserveKind** - вид бронирования (необязательный, используется по умолчанию)

## Отмена оплаты заказа

Для отмены оплаты в случае технических проблем используется метод CancelPayment:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Header/>
<soap:Body>
<CancelPayment xmlns="http://www.unistation.ru/saleport">
<OrderId>00000000507</OrderId>
</CancelPayment>
</soap:Body>
</soap:Envelope>
```

**Важно:** Этот метод можно вызвать только в течение 10 минут после вызова метода Payment.

## Рекомендации:

1. **Печать билетов**: Используйте данные из Order, полученного после вызова метода Payment
2. **Штрих-коды**: Добавляйте контрольную 13 цифру к Barcode для корректного сканирования
3. **QR-коды**: Используйте QRCode для генерации QR-кода на билете
4. **Время отмены**: Отмена оплаты возможна только в течение 10 минут
