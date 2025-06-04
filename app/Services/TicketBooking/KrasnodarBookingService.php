<?php

namespace App\Services\TicketBooking;
use App\Services\BiletAPI\BiletAPIException;
use Illuminate\Support\Facades\Http;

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

    protected function makeRequest(string $method, string $endpoint, array $data = []): array
    {
        $original_url = $this->config['url'] . $endpoint;
        $parsed_url = parse_url($original_url);
        parse_str($parsed_url['query'], $query_params);

        // Добавляем новые параметры
        $query_params['login'] = $this->config['login'];
        $query_params['passw'] = $this->config['password'];
        $query_params = array_merge($query_params, $data);

        // Собираем ссылку обратно
        $new_url = $parsed_url['scheme'] . '://' . $parsed_url['host'] . $parsed_url['path'] . '?' . http_build_query($query_params);

        $response = Http::withoutVerifying()
            ->get($new_url)
            ->body();

        $response = simplexml_load_string($response, 'SimpleXMLElement');
        $array = $this->xmlToArray($response);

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
                '_uid' => 'krasnodar-' . ($item['id'] ?? '')
            ],
            $data
        );
    }

    public function from(): array
    {
        $items = [
            [
                "name" => "Краснодарский автовокзал",
                "id" => "241",
                "okato" => "",
                "regionName" => "Краснодарский автовокзал",
                "address" => "Краснодарский автовокзал",
            ]
        ];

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
               "regionName" => trim($destination['@content']) ?? '',
               "address" => trim($destination['@content']) ?? '',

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
                "stoppingPoints" => [] // Нет в исходных данных, можно добавить при необходимости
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
            $mesto = (int) $seat['numberSeat'];
            break;
        }

        $passenger = current($data['passengers']);

        $tipb = 'п';
        if ($passenger['type'] == 'ДЕТСКИЙ') {
            $tipb = 'д';
        }

        $ustarif = 0;

        [$ser, $nom] = explode(" ", $passenger['numberDocument']);

        $birthdayDateTime = new \DateTime($passenger['birthday']);

        return [
            "nved" => $data['uidVedomost'],
            "mesto" => $mesto,
            "tbilet" => date("Y-m-d H:i"),
            "kodp" => $data['fromId'],
            "kpp" => $data['toId'],
            "tarif" => $data['total_price'],
            "tipb" => $tipb,
            "ustarif" => $ustarif,
            "tip" => 1,
            "ser" => $ser,
            "nom" => $nom,
            "fam" => $passenger['family'],
            "im" => $passenger['name'],
            "otch" => $passenger['otchestvo'],
            "d_birth" => $birthdayDateTime->format('d.m.y'),
            "pol" => strtolower($passenger['gender']),
            "grajd" => 185,
            "tel" => $data['phone'],
        ];
    }
    
    public function bookTicket(array $bookingData): array
    {
        $transformedData = $this->transformBookingData($bookingData);
        $response = $this->makeRequest('GET', '/cgi-bin/sale.cgi?act=sell', $transformedData);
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
        return $this->makeRequest('GET', '/returntickets', [
            "uidTicket" => $data['uidTicket'],
            "try" => $data['try'] ?? 0,
        ]);
    }

    public function getBookingDetails(string $bookingId): ?array
    {
    }

    public function payTicket(array $bookingData): array
    {
        return $this->makeRequest('GET', '/payment', [
            "uidReservation" => $bookingData['uidReservation'],
            "paySystem" => $bookingData['method'],
            "listPassengers" => $bookingData['passengers'],
            "try" => $bookingData['try'] ?? 0,
        ]);
    }

    protected function getHeaders(): array
    {
    }

}