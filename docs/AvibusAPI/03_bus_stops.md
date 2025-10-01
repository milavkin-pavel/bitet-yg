# Работа с остановками

## Получение списка остановок

Для получения максимально полной информации об остановках рекомендуется использовать веб-сервис SchedulePort.

В ответе вернется список остановок, для остановок с Automated=True можно запросить список назначений с помощью метода GetDestinations.

### Запрос:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Header/>
<soap:Body>
<GetBusStops xmlns="http://www.unistation.ru/saleport">
</GetBusStops>
</soap:Body>
</soap:Envelope>
```

### Ответ:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Body>
<m:GetBusStopsResponse xmlns:m="http://www.unistation.ru/saleport">
<m:return xmlns:xs="http://www.w3.org/2001/XMLSchema"
xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
<Elements xmlns="http://www.unistation.ru/xdto">
<Name>Астана АВ Сапаржай</Name>
<Code>00-000003</Code>
<Id>359475d3-989a-11ec-b180-18cc18a7f052</Id>
<Country>КАЗАХСТАН</Country>
<Region/>
<District/>
<Automated>true</Automated>
<HasDestinations>true</HasDestinations>
<UTC>6</UTC>
<GPSCoordinates>51.19419600,71.41071300</GPSCoordinates>
<LocationType>В населенном пункте</LocationType>
<Address>Казахстан, Астана, ул Гёте</Address>
</Elements>
<Elements xmlns="http://www.unistation.ru/xdto">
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
</Elements>
<!-- ... другие остановки ... -->
</m:return>
</m:GetBusStopsResponse>
</soap:Body>
</soap:Envelope>
```

### Параметры ответа:

- **Name** - название остановки
- **Code** - код остановки
- **Id** - уникальный идентификатор остановки
- **Country** - страна
- **Region** - регион/область
- **District** - район
- **Automated** - автоматизированная остановка (true/false)
- **HasDestinations** - есть ли назначения для остановки
- **UTC** - часовой пояс
- **GPSCoordinates** - GPS координаты (широта, долгота)
- **LocationType** - тип местоположения
- **Address** - адрес остановки
