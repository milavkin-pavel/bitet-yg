# Получение пунктов назначения

## Получение пунктов назначения для выбранной остановки

Получение пунктов прибытия для выбранной остановки отправления возможно только для автоматизированных остановок (Automated=True). Метод возвращает список остановок прибытия доступных при отправлении от указанной остановки, при этом результат можно отфильтровать при помощи параметра substring, если указать этот параметр пустым, то вернется список всех доступных остановок прибытия.

### Запрос:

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

### Параметры запроса:

- **Substring** - фильтр по названию остановки (необязательный)
- **Departure** - ID остановки отправления

### Ответ:

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Body>
<m:GetDestinationsResponse xmlns:m="http://www.unistation.ru/saleport">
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
<!-- ... другие остановки ... -->
</m:return>
</m:GetDestinationsResponse>
</soap:Body>
</soap:Envelope>
```

### Пример с фильтрацией:

Запрос с фильтром по названию (например, ищем остановки содержащие "па"):

```xml
<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope">
<soap:Header/>
<soap:Body>
<GetDestinations xmlns="http://www.unistation.ru/saleport">
<Substring>па</Substring>
<Departure>359475d1-989a-11ec-b180-18cc18a7f052</Departure>
</GetDestinations>
</soap:Body>
</soap:Envelope>
```

В этом случае в ответе будут только остановки, название которых содержит подстроку "па" (например, "Астана АВ Сапаржай" и "Петропавловск АВ").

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
