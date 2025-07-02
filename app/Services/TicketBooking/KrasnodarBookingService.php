<?php

namespace App\Services\TicketBooking;

use App\Services\BiletAPI\BiletAPIException;
use Barryvdh\Debugbar\Facades\Debugbar;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KrasnodarBookingService extends AbstractTicketBookingService
{

    private function xmlToArray($xmlObject) {
        $array = array();
        
        // Получаем атрибуты
        foreach ($xmlObject->attributes() as $key => $value) {
            $array['@attributes'][$key] = (string) $value;
        }
        
        // Получаем дочерние элементы
        $children = $xmlObject->children();
        
        if (count($children) == 0) {
            // Если нет дочерних элементов, возвращаем текстовое содержимое
            $content = (string) $xmlObject;
            if (!empty($content)) {
                $array['@content'] = $content;
            }
        } else {
            // Обрабатываем дочерние элементы
            foreach ($children as $child) {
                $name = $child->getName();
                
                if (isset($array[$name])) {
                    // Если элемент уже существует, делаем массив
                    if (!is_array($array[$name]) || !isset($array[$name][0])) {
                        $array[$name] = array($array[$name]);
                    }
                    $array[$name][] = $this->xmlToArray($child);
                } else {
                    $array[$name] = $this->xmlToArray($child);
                }
            }
        }
        
        return $array;
    }

    /**
     * Валидация HTTP ответа перед парсингом
     */
    private function validateResponse(string $response): void
    {
        // Проверяем, что ответ не пустой
        if (empty(trim($response))) {
            throw new \Exception('Empty response from API');
        }
        
        // Проверяем размер ответа
        if (strlen($response) > 10 * 1024 * 1024) { // 10MB limit
            throw new \Exception('Response too large: ' . strlen($response) . ' bytes');
        }
        
        // Проверяем на наличие HTML ошибок
        if (stripos($response, '<html') !== false && stripos($response, 'error') !== false) {
            Log::warning("KrasnodarBookingService: Received HTML error page", [
                'response_preview' => substr($response, 0, 500)
            ]);
            throw new \Exception('Received HTML error page instead of XML');
        }
    }

    /**
     * Очистка XML строки от проблемных символов
     */
    private function cleanXmlString(string $xmlString): string
    {
        // Удаляем BOM если есть
        $xmlString = str_replace(["\xEF\xBB\xBF", "\xFF\xFE", "\xFE\xFF"], '', $xmlString);
        
        // Удаляем управляющие символы (кроме табуляции, переноса строки и возврата каретки)
        $xmlString = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $xmlString);
        
        // Проверяем, что строка начинается с XML тега
        $trimmed = trim($xmlString);
        if (!preg_match('/^<\?xml|^<[a-zA-Z]/', $trimmed)) {
            // Если не XML, логируем и выбрасываем ошибку
            Log::error("KrasnodarBookingService: Response is not XML", [
                'content_preview' => substr($trimmed, 0, 200),
                'starts_with' => substr($trimmed, 0, 10)
            ]);
            
            throw new \Exception('Response is not valid XML format');
        }
        
        return $xmlString;
    }

    /**
     * Безопасный парсинг XML с обработкой ошибок
     */
    private function parseXMLSafely(string $xmlString): \SimpleXMLElement
    {
        // Включаем внутренние ошибки libxml
        libxml_use_internal_errors(true);
        libxml_clear_errors();
        
        // Очищаем строку от возможных проблемных символов
        $cleanedXml = $this->cleanXmlString($xmlString);
        
        // Пытаемся парсить XML
        $xml = @simplexml_load_string($cleanedXml, 'SimpleXMLElement');
        
        if ($xml === false) {
            $errors = libxml_get_errors();
            $errorMessages = [];
            
            foreach ($errors as $error) {
                $errorMessages[] = [
                    'message' => trim($error->message),
                    'line' => $error->line,
                    'column' => $error->column,
                    'level' => $error->level,
                    'code' => $error->code
                ];
            }
            
            libxml_clear_errors();
            
            // Формируем детальное сообщение об ошибке
            $errorMsg = 'XML parsing failed';
            if (!empty($errorMessages)) {
                $firstError = $errorMessages[0];
                $errorMsg .= ": {$firstError['message']} на строке {$firstError['line']}";
            }
            
            throw new \Exception($errorMsg . '. Errors: ' . json_encode($errorMessages, JSON_UNESCAPED_UNICODE));
        }
        
        return $xml;
    }

    protected function makeRequest(string $method, string $endpoint, array $data = []): array
    {
        $original_url = $this->config['url'] . $endpoint;
        $parsed_url = parse_url($original_url);
        parse_str($parsed_url['query'] ?? '', $query_params);

        // Добавляем новые параметры
        $query_params['login'] = $this->config['login'];
        $query_params['passw'] = $this->config['password'];
        $query_params = array_merge($query_params, $data);

        // Кодируем параметры в KOI8-R перед добавлением в URL
        $encoded_params = [];
        foreach ($query_params as $key => $value) {
            if (is_string($value)) {
                $encoded_params[$key] = iconv('UTF-8', 'KOI8-R//IGNORE', $value);
            } else {
                $encoded_params[$key] = $value;
            }
        }

        // Собираем ссылку обратно с учетом порта
        $new_url = $parsed_url['scheme'] . '://' . $parsed_url['host'];
        
        // Добавляем порт, если он есть
        if (isset($parsed_url['port'])) {
            $new_url .= ':' . $parsed_url['port'];
        }
        
        $new_url .= $parsed_url['path'] . '?' . http_build_query($encoded_params);

        if (app()->isLocal()) {
            Log::info("KrasnodarBookingService Request", [
                "new_url" => $new_url
            ]);
        }

        $response = Http::withoutVerifying()
            ->withHeaders([
                'Content-Type' => 'text/html; charset=KOI8-R',
                'Accept-Charset' => 'KOI8-R'
            ])
            ->get($new_url)
            ->body();

        // Логируем сырой ответ для отладки
        if (app()->isLocal()) {
            Log::info("KrasnodarBookingService Raw Response", [
                "response_length" => strlen($response),
                "response_preview" => substr($response, 0, 500)
            ]);
        }

        // Конвертируем полученный ответ из KOI8-R в UTF-8
        $response_utf8 = $response;
        
        // Обработка XML с ловлей ошибок
        try {
            $this->validateResponse($response_utf8);
            $xmlResponse = $this->parseXMLSafely($response_utf8);
            $array = $this->xmlToArray($xmlResponse);
        } catch (\Exception $e) {
            // Логируем ошибку парсинга XML
            Log::error("KrasnodarBookingService XML Parse Error", [
                'error_message' => $e->getMessage(),
                'url' => $new_url,
                'response_raw' => $response,
                'response_utf8' => $response_utf8,
                'response_length' => strlen($response_utf8)
            ]);
            
            throw new BiletAPIException('Ошибка парсинга ответа от API: ' . $e->getMessage(), 1);
        }

        if (!empty($array['error'])) {
            throw new BiletAPIException($array['error']['@attributes']['code'] ?? 'Неизвестная ошибка АПИ', 1);
        }

        return $array;
    }


    protected function transformFromResponse(array $data): array
    {
        return array_map(
            static fn(array $item): array => [
                ...$item,
                '_uid' => 'krasnodar-' . ($item['id'] ?? ''),
                '_provider' => 2,
            ],
            $data
        );
    }

    public function from(): array
    {
        $stations = [
            '5|Абинский автовокзал',
            '17|Анапский автовокзал',
            '19|Анастасиевская автокасса',
            '23|Апшеронский автовокзал',
            '24|Армавирский автовокзал',
            '26|Архипо-Осиповская автокасса',
            '32|Ахтырская автокасса',
            '43|Бело-Глинская автокасса',
            '15|Белореченская автокасса',
            '49|Белореченский автовокзал',
            '36|Брюховецкая автостанция',
            '68|Варениковская автокасса',
            '1106|Выселковская автостанция',
            '104|Геленджикский автовокзал',
            '1010|Горячий Ключ автокасса',
            '118|Горячий Ключ автостанция',
            '127|Гулькевичская автокасса',
            '135|Джубгская автостанция',
            '148|Ейский автовокзал',
            '174|Ильская автокасса',
            '192|Кабардинская автокасса',
            '202|Каневская автостанция',
            '978|Кореновская автостанция',
            '243|Краснодарская автостанция - 1',
            '244|Краснодарская автостанция - 2',
            '241|Краснодарский автовокзал',
            '251|Кропоткинская автокасса',
            '250|Кропоткинский автовокзал',
            '253|Крыловская(Кущевская) автокасса',
            '491|Крыловская(Ленингр.) автокасса',
            '189|Крымская автостанция',
            '266|Курганинская автостанция',
            '675|Кущевская автостанция',
            '273|Лабинский автовокзал',
            '282|Ленинградская автостанция',
            '349|Новоминская автокасса',
            '10363|Новопокровская автокасса',
            '334|Новороссийский автовокзал',
            '2027|Ольгинская автокасса',
            '387|Отрадненская автостанция',
            '394|Павловская автокасса',
            '750|Павловская автостанция',
            '1084|Полтавская автокасса',
            '2024|Приазовская автокасса',
            '416|Приморско-Ахтарская автостанция',
            '420|Псебайская автокасса',
            '425|Пшадская автокасса',
            '474|Северская автостанция',
            '484|Славянский автовокзал',
            '512|Староминская автостанция',
            '9909|Старонижестеблиевская автокасса',
            '634|Старотиторовская автокасса',
            '621|Старощербиновская автокасса',
            '527|Тамань автокасса',
            '529|Тбилисская автостанция',
            '536|Темиргоевская автокасса',
            '537|Темрюкская автостанция',
            '544|Тимашевский автовокзал',
            '613|Тихорецкая автокасса',
            '546|Тихорецкий автовокзал',
            '564|Усть-Лабинский автовокзал',
            '572|Хадыженская автокасса',
            '574|Холмская автокасса',
            '584|Челбасская автокасса',
        ];

        $items = array_map(fn($station) => [
            'id' => explode('|', $station)[0],
            'name' => explode('|', $station)[1],
            'okato' => '',
            'regionName' => '',
            'address' => '',
        ], $stations);

        return $this->transformFromResponse($items);
    }


    protected function transformToResponse(array $data): array
    {
        if (empty($data['destination']) || !is_array($data['destination'])) {
            return [];
        }

        $results = [];
        foreach($data['destination'] as $destination){
            $results[] = [
               "name" => trim($destination['@content']) ?? '',
               "nameFull" => trim($destination['@content']) ?? '',
               "searchFullName" => 1,
               "id" => $destination['@attributes']['id'] ?? 0,
               "okato" => "-",
               "regionName" => '',
               "address" => '',

            ];
        }
        return $results;
    }

    public function to($idDepartPlace = null): array
    {
        return $this->transformToResponse($this->makeRequest('GET', '/cgi-bin/sale.cgi?act=dest&kodp=' . $idDepartPlace));
    }

    protected function transformSearchCriteria(array $criteria): array
    {
        $formatedDate = date("d.m.y", strtotime($criteria['date']));

        return [
            'kodp' => $criteria['fromId'],
            'kpp' => $criteria['toId'],
            'date' => $formatedDate,
        ];
    }

    public function searchTickets(array $criteria): array
    {
        $transformedCriteria = $this->transformSearchCriteria($criteria);
        $response = $this->makeRequest('GET', '/cgi-bin/sale.cgi?act=reis', $transformedCriteria);
        return $this->transformSearchResponse($response);
    }

    protected function transformSearchResponse(array $response): array
    {
        if (empty($response['passage']) || !is_array($response['passage'])) {
            return [];
        }

        $results = [];

        foreach ($response['passage'] as $passage) {

            if (empty($passage['departure']['@content'])
                || empty($passage['freeseats']['@content'])
            ) {
                continue;
            }
            
            // Извлекаем дату и время отправления
            $departureFull = trim($passage['departure']['@content']);
            $departureDateTime = \DateTime::createFromFormat('d.m.y H:i', $departureFull);
            $departDate = $departureDateTime->format('Y-m-d');
            $departTime = $departureDateTime->format('H:i');
            
            // Извлекаем дату и время прибытия
            $arrivalFull = trim($passage['arrival']['@content']);
            $arrivalDateTime = \DateTime::createFromFormat('d.m.y H:i', $arrivalFull);
            $arriveDate = $arrivalDateTime->format('Y-m-d');
            $arriveTime = $arrivalDateTime->format('H:i');
            
            // Вычисляем время в пути
            $interval = $departureDateTime->diff($arrivalDateTime);
            $travelTime = $interval->format('%H:%I');
            
            // Обрабатываем название маршрута (убираем лишние пробелы)
            $routeName = trim($passage['name']['@content']);
            
            // Создаем стандартную схему автобуса (можно адаптировать под ваши нужды)
            $totalSeats = (int)$passage['totalseats']['@content'];
            $mapBus = [];
            $mapSeats = [];

            $saleseatlist = array_column($passage['saleseatlist']['seat'] ?? [], '@content');
            
            for ($i = 1; $i <= $totalSeats; $i++) {
                // Простая схема размещения: 2 места слева, проход, 2 места справа
                $row = ceil($i / 4);
                $column = (($i - 1) % 4) + 1;
                if ($column > 2) $column++; // Пропускаем проход
                
                $mapBus[] = [
                    "numberSeat" => (string)$i,
                    "column" => (string)$column,
                    "row" => (string)$row
                ];
                
                // Для примера, добавляем все места как доступные
                if (!in_array($i, $saleseatlist)) {
                    $mapSeats[] = [
                        "numberSeat" => sprintf("%02d", $i)
                    ];
                }
            }

            $transit = 0;
            if (!empty($passage['tranzit']['@content'])) {
                $transit = 1;
            }
            
            // Формируем результирующий массив
            $results[] = [
                "departDate" => $departDate,
                "departTime" => $departTime,
                "idArrivePlace" => "0", // Нет в исходных данных
                "arriveDate" => $arriveDate,
                "arriveTime" => $arriveTime,
                "idRoute" => $passage['@attributes']['id'],
                "nameRoute" => $routeName,
                "availableSeats" => $passage['freeseats']['@content'],
                "price" => $passage['tariff']['@content'],
                "priceChild" => $passage['preftariff']['@content'],
                "priceBaggage" => $passage['bagtariff']['@content'],
                "priceServiceCharge" => "0.00", // Нет в исходных данных
                "travelTime" => $travelTime,
                "mapSeats" => $mapSeats,
                "mapBus" => $mapBus,
                "idVedomost" => trim($passage['statement']['@content']),
                "uidVedomost" => trim($passage['statement']['@content']), // Нет в исходных данных
                "kmvavto" => 1,
                "flagProgramm" => 1,
                "atpName" => trim($passage['atp']['@content']),
                "atpINN" => "", // Нет в исходных данных
                "atpPhone" => "", // Нет в исходных данных
                "atpAddress" => "", // Нет в исходных данных
                "atpOgrn" => "", // Нет в исходных данных
                "markaBus" => trim($passage['busmark']['@content']),
                "flagAirConditioner" => 0, // Нет в исходных данных
                "flagTV" => 0, // Нет в исходных данных
                "flagSeatsShiftedSide" => 0,
                "flagSteward" => 0,
                "flagWC" => 0,
                "atpTrastName" => "",
                "atpTrastAddress" => "",
                "atpTrastTelefon" => "",
                "bonuses" => "0", // Нет в исходных данных
                "stoppingPoints" => [], // Нет в исходных данных, можно добавить при необходимости
                "transit" => $transit,
            ];

        }

        return $results;
    }

    protected function transformBookingData(array $data): array
    {
        // nved        # номер ведомости
        // mesto       # место
        // tbilet      # время продажи билета
        // kodp        # код пункта отправления ( из справочника автовокзалов )
        // kpp     # код пункта прибытия
        // tarif       # тариф
        // tipb        # тип билета ( п — полный, д — тетский )
        // ustarif     # тариф брони услуги интернет (комиссия)
        // tip     # вид документа (из справочника документов)
        // ser     # серия
        // nom     # номер
        // fam     # фамилия
        // im      # имя
        // otch        # отчество
        // d_birth     # дата рождения
        // pol     # пол
        // grajd       # гражданство (из справочника гражданств)
        // tel     # телефон пассажира

          //   "family" => "Иванько"
          // "name" => "иванов"
          // "otchestvo" => "ваньк"
          // "gender" => "М"
          // "type" => "ПОЛНЫЙ"
          // "birthday" => "1991-11-11"
          // "idCitizen" => "РОССИЯ"
          // "numberBaggage" => "0"
          // "typeDocument" => "1"
          // "numberDocument" => "1111 111111"
          // "numberSeat" => 5
          // "price" => 687.0
          // "priceBaggage" => "69.00"
          // "priceServiceCharge" => 0.0
          // "telefon" => ""

        $mesto = 0;
        foreach($data['seats'] as $seat){
            $mesto = $seat['numberSeat'];
            break;
        }

        if (is_numeric($mesto)) {
            $mesto = (int) $mesto;
        }

        $passenger = current($data['passengers']);

        $tipb = 'п';
        if ($passenger['type'] == 'ДЕТСКИЙ') {
            $tipb = 'д';
        }

        $ustarif = 0;

        $parts = explode(" ", $passenger['numberDocument']);
        if (count($parts) >= 2) {
            [$ser, $nom] = $parts;
        } else {
            // Обработка случая, когда недостаточно частей
            $ser = $parts[0] ?? '';
            $nom = '';
        }

        $birthdayDateTime = new \DateTime($passenger['birthday']);

        return [
            "nved" => $data['uidVedomost'],
            "mesto" => $mesto,
            "tbilet" => $data['created_at']->format("Y-m-d H:i"),
            "kodp" => $data['fromId'],
            "kpp" => $data['toId'],
            "tarif" => $data['total_price'],
            "tipb" => $tipb,
            "ustarif" => $ustarif,
            "tip" => $this->mapDocumentType($passenger['typeDocument']),
            "ser" => $ser,
            "nom" => $nom,
            "fam" => $passenger['family'],
            "im" => $passenger['name'],
            "otch" => $passenger['otchestvo'],
            "d_birth" => $birthdayDateTime->format('d.m.y'),
            "pol" => strtolower($passenger['gender']),
            "grajd" => $this->mapCitizenship($passenger['idCitizen']),
            "tel" => $data['phone'],
        ];
    }
    
    public function bookTicket(array $bookingData): array
    {
        $transformedData = $this->transformBookingData($bookingData);
        $response = $this->makeRequest('GET', '/cgi-bin/sale.cgi?act=sell', $transformedData);
        Log::info(var_export($transformedData, true));
        return $this->transformBookingResponse($response);
    }

    protected function transformBookingResponse(array $response): array
    {
        return [
            [
                "idReservation" => trim($response['ticket']['statement']['@content']),
                "uidReservation" => trim($response['ticket']['statement']['@content']),
            ]
        ];
    }

    public function cancelBooking(array $data): array
    {
        if (!empty($data['try']) && $data['try'] == 1) {
            return [
                [
                    'totalReturn' => 1,
                ]
            ];
        }

        $totalReturn = 0;

        // Возврат багажного билета
        if (!empty($data['passenger']->listBaggage) && is_array($data['passenger']->listBaggage)) {
            
            foreach ($data['passenger']->listBaggage as $baggageKey => $baggage) {

                $transformedData = [
                    "kodp" => $data['ticket']->idDepartPlace,
                    "nved" => $data['ticket']->uidVedomost,
                    "vbilet" => 1,
                    "nbilet" => $baggage['numberBaggageTicket'],
                    "mesto" => $data['passenger']->numberSeat,
                    "tbilet" => $data['ticket']->created_at->format("Y-m-d H:i"),
                ];

                $response = $this->makeRequest('GET', '/cgi-bin/sale.cgi?act=refu', $transformedData);

                // if (!empty($response['ticket']['reftariff']['@content'])) {
                //     $totalReturn += (float) $response['ticket']['reftariff']['@content'];
                // }
                
            }

        }

        // Возврат пассажирского билета
        $transformedData = [
            "kodp" => $data['ticket']->idDepartPlace,
            "nved" => $data['ticket']->uidVedomost,
            "vbilet" => 0,
            "nbilet" => $data['ticket']->id,
            "mesto" => $data['passenger']->numberSeat,
            "tbilet" => $data['ticket']->created_at->format("Y-m-d H:i"),
        ];

        $response = $this->makeRequest('GET', '/cgi-bin/sale.cgi?act=refu', $transformedData);

        if (!empty($response['ticket']['reftariff']['@content'])) {
            $totalReturn += (float) $response['ticket']['reftariff']['@content'];
        }

        return [
            [
                'totalReturn' => $totalReturn,
            ]
        ];
    }

    public function getBookingDetails(string $bookingId): ?array
    {
    }

    public function payTicket(array $bookingData): array
    {
        $ticket = $bookingData['ticket'];
        $passenger = $ticket->passengers->first();

        $tipb = 'п';
        if ($passenger->type == 'ДЕТСКИЙ') {
            $tipb = 'д';
        }

        $ustarif = 0;
        $parts = explode(" ", $passenger->numberDocument);
        if (count($parts) >= 2) {
            [$ser, $nom] = $parts;
        } else {
            // Обработка случая, когда недостаточно частей
            $ser = $parts[0] ?? '';
            $nom = '';
        }

        $birthdayDateTime = new \DateTime($passenger->birthday);

        $transformedData = [
            // nved        # номер ведомости
            // mesto       # место
            // nbilet      # номер билета ( целое число, до 9 знаков ), 
            // tbilet      # время продажи билета
            // kodp        # код пункта отправления ( из справочника автовокзалов )
            // kpp     # код пункта прибытия
            // tarif       # тариф
            // tipb        # тип билета ( п — полный, д — тетский )
            // ustarif     # тариф брони услуги интернет (комиссия)
            // tip     # вид документа (из справочника документов)
            // ser     # серия
            // nom     # номер
            // fam     # фамилия
            // im      # имя
            // otch        # отчество
            // d_birth     # дата рождения
            // pol     # пол
            // grajd       # гражданство (из справочника гражданств)
            // tel     # телефон пассажира
            // nbiletg1    # номер багажного билета 1
            // tarifg      # тариф багажа
            // nbiletg2    # номер багажного билета 2

            "nved" => $ticket->idReservation,
            "mesto" => (int) $passenger->numberSeat,
            "nbilet" => $ticket->id,
            "tbilet" => $ticket->created_at->format("Y-m-d H:i"),
            "kodp" => $ticket->idDepartPlace,
            "kpp" => $ticket->idArrivePlace,
            "tarif" => $ticket->price,
            "tipb" => $tipb,
            "ustarif" => $ustarif,
            "tip" => $this->mapDocumentType($passenger->typeDocument),
            "ser" => $ser,
            "nom" => $nom,
            "fam" => $passenger->family,
            "im" => $passenger->name,
            "otch" => $passenger->otchestvo,
            "d_birth" => $birthdayDateTime->format('d.m.y'),
            "pol" => strtolower($passenger->gender),
            "grajd" => $this->mapCitizenship($passenger->idCitizen),
            "tel" => $passenger->telefon,

        ];

        $listBaggage = [];

        if($passenger->numberBaggage > 0){
            $transformedData['tarifg'] = $passenger->priceBaggage;
        }

        $bagajeTime = time();

        for ($bagaje = 0; $bagaje < $passenger->numberBaggage; $bagaje++) {
            $uidBaggageTicket = md5(uniqid("B", true));
            $numberBaggageTicket = $bagajeTime + $bagaje;

            $bagaje_key = "nbiletg" . ($bagaje + 1);
            $transformedData[$bagaje_key] = $numberBaggageTicket;

            $listBaggage[] = [
                "uidBaggageTicket" => $uidBaggageTicket,
                "numberBaggageTicket" => $numberBaggageTicket,
            ];

        }

        $response = $this->makeRequest('GET', '/cgi-bin/sale.cgi?act=sale', $transformedData);

        if (!empty($response['ticket']['statement']['@content'])) {
            return [
                [
                    "numberTicket" => $response['ticket']['statement']['@content'],
                    "uidTicket" => $response['ticket']['statement']['@content'],
                    "listBaggage" => $listBaggage,
                ]
            ];
        }

        return [];
    }

    /**
     * Сопоставляет тип документа из конфига приложения с типами документов API Краснодара
     * 
     * @param int $appDocumentType - тип документа из конфига приложения
     * @return int - ID типа документа для API Краснодара
     * @throws \InvalidArgumentException если тип документа не найден
     */
    private function mapDocumentType(int $appDocumentType): int
    {
        // Получаем типы документов из конфига приложения
        $appDocumentTypes = config('app.types_of_document', []);
        
        // Проверяем, что переданный тип существует в конфиге
        if (!isset($appDocumentTypes[$appDocumentType])) {
            throw new \InvalidArgumentException("Неизвестный тип документа: {$appDocumentType}");
        }
        
        // Маппинг типов документов из конфига приложения на типы API Краснодара
        $documentTypeMapping = [
            1 => 1,  // "Паспорт гражданина Российской Федерации" -> "Паспорт гражданина РФ"
            2 => 3,  // "Загранпаспорт гражданина Российской Федерации" -> "Общег.загр.пасп.гр.РФ"
            4 => 4,  // "Паспорт иностранного гражданина" -> "Паспорт иностр.гражд."
            5 => 5,  // "Свидетельство о рождении" -> "Свидет-во о рождении"
            9 => 9,  // "Военный билет военнослужащего срочной службы" -> "Военный билет срочн.с"
        ];
        
        // Проверяем, есть ли маппинг для данного типа документа
        if (!isset($documentTypeMapping[$appDocumentType])) {
            throw new \InvalidArgumentException(
                "Тип документа '{$appDocumentTypes[$appDocumentType]}' не поддерживается API Краснодара"
            );
        }
        
        return $documentTypeMapping[$appDocumentType];
    }

    /**
     * Сопоставляет гражданство из конфига приложения с гражданствами API Краснодара
     * 
     * @param string $appCitizen - гражданство из конфига приложения
     * @return int - ID гражданства для API Краснодара
     * @throws \InvalidArgumentException если гражданство не найдено
     */
    private function mapCitizenship(string $appCitizen): int
    {
        // Получаем гражданства из конфига приложения
        $appCitizens = config('app.сitizens', []);
        
        // Проверяем, что переданное гражданство существует в конфиге
        if (!in_array($appCitizen, array_keys($appCitizens))) {
            throw new \InvalidArgumentException("Неизвестное гражданство: {$appCitizen}");
        }
        
        // Маппинг гражданств из конфига приложения на ID API Краснодара
        $citizenshipMapping = [
            'РОССИЯ' => 185,
            'БЕЛАРУСЬ' => 34,
            'КАЗАХСТАН' => 113,
            'АРМЕНИЯ' => 16,
            'КИРГИЗИЯ' => 119,
            'ТАДЖИКИСТАН' => 218,
            'УЗБЕКИСТАН' => 243,
            'АЗЕРБАЙДЖАН' => 9,
            'МОЛДОВА, РЕСПУБЛИКА' => 142,
            'ТУРКМЕНИЯ' => 227,
            'УКРАИНА' => 231,
        ];
        
        // Проверяем, есть ли маппинг для данного гражданства
        if (!isset($citizenshipMapping[$appCitizen])) {
            throw new \InvalidArgumentException(
                "Гражданство '{$appCitizen}' не поддерживается API Краснодара"
            );
        }
        
        return $citizenshipMapping[$appCitizen];
    }

    protected function getHeaders(): array
    {
    }

}
