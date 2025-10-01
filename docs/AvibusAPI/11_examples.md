# Примеры использования API

## Полный цикл продажи билета

### 1. Получение списка остановок

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Header/>
<soap:Body>
<GetBusStops xmlns="http://www.unistation.ru/saleport">
</GetBusStops>
</soap:Body>
</soap:Envelope>
```

### 2. Получение пунктов назначения

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Header/>
<soap:Body>
<GetDestinations xmlns="http://www.unistation.ru/saleport">
<Substring></Substring>
<Departure>359475d1-989a-11ec-b180-18cc18a7f052</Departure>
</GetDestinations>
</soap:Body>
</soap:Envelope>
```

### 3. Поиск рейсов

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

### 4. Создание заказа

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Header/>
<soap:Body>
<StartSaleSession xmlns="http://www.unistation.ru/saleport">
<TripId>3a7b81ac-b219-11ef-9f09-0a01e80df301</TripId>
<Departure>359475d1-989a-11ec-b180-18cc18a7f052</Departure>
<Destination>359475d2-989a-11ec-b180-18cc18a7f052</Destination>
<OrderId></OrderId>
</StartSaleSession>
</soap:Body>
</soap:Envelope>
```

### 5. Добавление билета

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

### 6. Заполнение персональных данных

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Header/>
<soap:Body>
<SetTicketData xmlns="http://www.unistation.ru/saleport">
<OrderId>00000000507</OrderId>
<TicketData xmlns="http://www.unistation.ru/xdto">
<Elements>
<TicketNumber>00000000507011</TicketNumber>
<PersonalData>
<Elements>
<Name>ФИО</Name>
<Value>Иванов Иван Иванович</Value>
</Elements>
<Elements>
<Name>Удостоверение</Name>
<Value>Паспорт гражданина РФ №1234 567890</Value>
</Elements>
</PersonalData>
</Elements>
</TicketData>
</SetTicketData>
</soap:Body>
</soap:Envelope>
```

### 7. Бронирование заказа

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

### 8. Оплата заказа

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
<xdto:Amount>106</xdto:Amount>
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

## Полный цикл возврата билета

### 1. Создание заказа на возврат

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

### 2. Возврат билета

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

## Работа с местами

### Получение схемы мест

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Header/>
<soap:Body>
<GetTripSegment xmlns="http://www.unistation.ru/saleport">
<TripId>3a7b81ac-b219-11ef-9f09-0a01e80df301</TripId>
<Departure>359475d1-989a-11ec-b180-18cc18a7f052</Departure>
<Destination>359475d2-989a-11ec-b180-18cc18a7f052</Destination>
</GetTripSegment>
</soap:Body>
</soap:Envelope>
```

### Получение занятых мест

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Header/>
<soap:Body>
<GetOccupiedSeats xmlns="http://www.unistation.ru/saleport">
<TripId>3a7b81ac-b219-11ef-9f09-0a01e80df301</TripId>
<Departure>359475d1-989a-11ec-b180-18cc18a7f052</Departure>
<Destination>359475d2-989a-11ec-b180-18cc18a7f052</Destination>
</GetOccupiedSeats>
</soap:Body>
</soap:Envelope>
```

## Смена места

### Добавление нового места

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
<SeatNum>25</SeatNum>
</Elements>
</TicketSeats>
</AddTickets>
</soap:Body>
</soap:Envelope>
```

### Удаление старого места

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

## Продление блокировки мест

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

## Получение статуса билета

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Header/>
<soap:Body>
<GetTicketStatus xmlns="http://www.unistation.ru/saleport">
<TicketNumber>00000000507011</TicketNumber>
<VendorId></VendorId>
</GetTicketStatus>
</soap:Body>
</soap:Envelope>
```

## Рекомендации по использованию:

1. **Последовательность вызовов**: Соблюдайте правильную последовательность вызовов методов
2. **Обработка ошибок**: Всегда проверяйте ответы на наличие ошибок
3. **Блокировка мест**: Следите за временем блокировки мест и продлевайте при необходимости
4. **Валидация данных**: Проверяйте корректность передаваемых данных
5. **Логирование**: Ведите логи всех операций для отладки
