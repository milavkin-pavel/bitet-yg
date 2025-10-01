# Работа с местами

## Получение информации по участку рейса

Метод GetTripSegment возвращает детальную информацию о рейсе, включая схему мест автобуса.

### Запрос:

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

### Параметры запроса:

- **TripId** - ID рейса
- **Departure** - ID остановки отправления
- **Destination** - ID остановки назначения

### Ответ:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Body>
<m:GetTripSegmentResponse xmlns:m="http://www.unistation.ru/saleport">
<m:return xmlns:xs="http://www.w3.org/2001/XMLSchema"
xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
<Id xmlns="http://www.unistation.ru/xdto">3a7b81ac-b219-11ef-9f09-0a01e80df301</Id>
<RouteId xmlns="http://www.unistation.ru/xdto">359475d5-989a-11ec-b180-18cc18a7f052</RouteId>
<ScheduleTripId xmlns="http://www.unistation.ru/xdto">c4f28387-9945-11ec-b181-18cc18a7f052</ScheduleTripId>
<RouteName xmlns="http://www.unistation.ru/xdto">Омск АВ — Большеречье АВ, Междугородное</RouteName>
<RouteNum xmlns="http://www.unistation.ru/xdto"/>
<Carrier xmlns="http://www.unistation.ru/xdto">Аист ОАО</Carrier>
<Bus xmlns="http://www.unistation.ru/xdto">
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
<SeatsScheme>
<XPos>1</XPos>
<YPos>2</YPos>
<SeatNum>35</SeatNum>
<AvailableFares>Пассажирский;Детский;Стоя;Ручная кладь;Детский без мест;Багажный(руб);Багажный</AvailableFares>
</SeatsScheme>
<!-- ... другие места ... -->
</Bus>
<!-- ... остальная информация о рейсе ... -->
</m:return>
</m:GetTripsResponse>
</soap:Body>
</soap:Envelope>
```

## Схема мест (SeatsScheme)

Каждое место в схеме описывается следующими параметрами:

- **XPos** - позиция по оси X (номер ряда)
- **YPos** - позиция по оси Y (номер места в ряду)
- **SeatNum** - номер места (0 означает проход или служебную зону)
- **AvailableFares** - доступные тарифы для данного места (разделенные точкой с запятой)

### Доступные тарифы:

- **Пассажирский** - обычный пассажирский билет
- **Детский** - детский билет
- **Стоя** - стоячее место
- **Ручная кладь** - билет на ручную кладь
- **Детский без мест** - детский билет без места
- **Багажный(руб)** - багажный билет в рублях
- **Багажный** - багажный билет

## Получение информации по занятым местам

Для получения информации о занятых местах используется метод GetOccupiedSeats.

### Запрос:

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

### Параметры запроса:

- **TripId** - ID рейса
- **Departure** - ID остановки отправления
- **Destination** - ID остановки назначения

### Ответ:

Метод возвращает список занятых мест с информацией о пассажирах и типах билетов.

## Рекомендации по использованию

1. **Получение схемы мест**: Используйте метод GetTripSegment для получения полной схемы мест автобуса
2. **Проверка занятости**: Используйте метод GetOccupiedSeats для проверки занятых мест
3. **Отображение схемы**: Используйте параметры XPos и YPos для правильного отображения мест в интерфейсе
4. **Доступные тарифы**: Проверяйте параметр AvailableFares для каждого места перед предложением тарифов
