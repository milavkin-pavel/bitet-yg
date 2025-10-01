# Создание заказов

## Старт заказа

Метод StartSaleSession создает новый заказ для продажи билетов на выбранный рейс.

### Запрос:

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

### Параметры запроса:

- **TripId** - ID рейса
- **Departure** - ID остановки отправления
- **Destination** - ID остановки назначения
- **OrderId** - ID заказа (пустой для создания нового)

### Ответ:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Body>
<m:StartSaleSessionResponse xmlns:m="http://www.unistation.ru/saleport">
<m:return xmlns:xs="http://www.w3.org/2001/XMLSchema"
xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
<Number xmlns="http://www.unistation.ru/xdto">00000000507</Number>
<Trip xmlns="http://www.unistation.ru/xdto">
<Id>3a7b81ac-b219-11ef-9f09-0a01e80df301</Id>
<RouteId>359475d5-989a-11ec-b180-18cc18a7f052</RouteId>
<ScheduleTripId>c4f28387-9945-11ec-b181-18cc18a7f052</ScheduleTripId>
<RouteName>Омск АВ — Большеречье АВ, Междугородное</RouteName>
<RouteNum/>
<Carrier>Аист ОАО</Carrier>
<Bus>
<Id>c4f28385-9945-11ec-b181-18cc18a7f052</Id>
<Model>Higer B7H KLQ6770G (43), в255ор55</Model>
<LicencePlate>в255ор55</LicencePlate>
<Name>Higer B7H KLQ6770G (43), в255ор55 (43+65), в255ор55</Name>
<SeatsClass>Стандартный</SeatsClass>
<SeatCapacity>43</SeatCapacity>
<StandCapacity>65</StandCapacity>
<BaggageCapacity>30</BaggageCapacity>
<SeatsScheme>
<XPos>1</XPos>
<YPos>1</YPos>
<SeatNum>39</SeatNum>
<AvailableFares>Пассажирский;Детский;Стоя;Ручная кладь;Детский без мест;Багажный(руб);Багажный</AvailableFares>
</SeatsScheme>
<!-- ... другие места ... -->
</Bus>
<!-- ... остальная информация о рейсе ... -->
</Trip>
<Fares xmlns="http://www.unistation.ru/xdto">
<Elements>
<Id>359475d6-989a-11ec-b180-18cc18a7f052</Id>
<Name>Пассажирский</Name>
<SeatType>Passenger</SeatType>
<Cost>100</Cost>
<Currency>RUB</Currency>
<Description/>
<IsDefault>true</IsDefault>
<IsAvailable>true</IsAvailable>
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
<!-- ... другие атрибуты ... -->
</CostAttributes>
</Elements>
<!-- ... другие тарифы ... -->
</Fares>
<SecondsToUnlockSeats xmlns="http://www.unistation.ru/xdto">600</SecondsToUnlockSeats>
</m:return>
</m:StartSaleSessionResponse>
</soap:Body>
</soap:Envelope>
```

## Основные параметры ответа:

### Информация о заказе:
- **Number** - номер заказа
- **SecondsToUnlockSeats** - время блокировки мест в секундах (обычно 600 секунд = 10 минут)

### Информация о рейсе:
- **Trip** - полная информация о рейсе, включая схему мест
- **Fares** - доступные тарифы для данного рейса

### Доступные тарифы (Fares):
- **Id** - ID тарифа
- **Name** - название тарифа
- **SeatType** - тип места (Passenger, Baggage, etc.)
- **Cost** - стоимость
- **Currency** - валюта
- **IsDefault** - является ли тарифом по умолчанию
- **IsAvailable** - доступен ли тариф
- **CostAttributes** - атрибуты, влияющие на стоимость

### Атрибуты стоимости (CostAttributes):
- **Name** - название атрибута
- **Caption** - отображаемое название
- **Mandatory** - обязательный ли атрибут
- **PersonIdentifier** - является ли идентификатором личности
- **Type** - тип данных (String, Date, Boolean, etc.)
- **InputMask** - маска ввода
- **Value** - значение по умолчанию

## Рекомендации:

1. **Выбор тарифа**: Для пассажирских билетов рекомендуется выбирать первый тариф с типом SeatType = Passenger
2. **Блокировка мест**: Время блокировки мест ограничено, для продления используйте метод AddTickets
3. **Атрибуты стоимости**: Проверяйте атрибуты с признаком CostAttribute, так как их изменение влияет на стоимость билета
