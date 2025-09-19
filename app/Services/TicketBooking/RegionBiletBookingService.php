<?php

namespace App\Services\TicketBooking;

use App\Services\BiletAPI\BiletAPIException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RegionBiletBookingService extends AbstractTicketBookingService
{
    /**
     * Собирает и выполняет GET запрос к API RegionBilet
     */
    protected function makeRequest(string $method, string $endpoint, array $data = []): array
    {
        $baseUrl = rtrim($this->config['url'] ?? '', '/');

        // В конфиге могут использоваться и логин/пароль, и user/skey — поддержим оба варианта
        $user = $this->config['user'] ?? $this->config['login'] ?? '';
        $skey = $this->config['skey'] ?? $this->config['password'] ?? '';

        $query = array_merge([
            'user' => $user,
            'skey' => $skey,
            'command' => $endpoint,
        ], $data);

        $url = $baseUrl . '?' . http_build_query($query);

        if (app()->environment('local')) {
            Log::info('RegionBiletBookingService Request', ['url' => $url]);
        }

        $response = Http::withoutVerifying()
            ->get($url)
            ->json();

        if (!is_array($response)) {
            throw new BiletAPIException('Пустой или некорректный ответ RegionBilet', 1);
        }

        // В RegionBilet ошибки сигнализируются полями error/error_description
        if (!empty($response['error'])) {
            $message = $response['error_description'] ?? 'Ошибка RegionBilet';
            throw new BiletAPIException($message, 1);
        }

        if (isset($response['result'])) {
            return $response['result'];
        }

        return [];
    }

    protected function transformFromResponse(array $data): array
    {
        return array_map(
            static fn(array $item): array => [
                'name' => $item['name'] ?? '',
                'id' => $item['id_from'] ?? $item['id'] ?? 0,
                'okato' => $item['okato'] ?? '-',
                'regionName' => $item['regionName'] ?? '',
                'address' => $item['address'] ?? '',
                '_uid' => 'regionbilet-' . ($item['id_from'] ?? $item['id'] ?? ''),
                '_provider' => 3,
            ],
            $data
        );
    }

    public function from(): array
    {
        return $this->transformFromResponse($this->makeRequest('GET', 'from'));
    }

    protected function transformToResponse(array $data): array
    {
        return array_map(
            static fn(array $item): array => [
                'name' => $item['name'] ?? '',
                'nameFull' => $item['name'] ?? '',
                'searchFullName' => 1,
                'id' => $item['id_to'] ?? $item['id'] ?? 0,
                'okato' => '-',
                'regionName' => '',
                'address' => $item['address'] ?? '',
            ],
            $data
        );
    }

    public function to($idDepartPlace = null): array
    {
        $params = [];
        if (!empty($idDepartPlace)) {
            // По документации to возвращает направления относительно пункта отправления
            $params['id_from'] = $idDepartPlace;
        }
        return $this->transformToResponse($this->makeRequest('GET', 'to', $params));
    }

    protected function transformSearchCriteria(array $criteria): array
    {
        $date = $criteria['date'] ?? date('Y-m-d');
        $formatted = date('d.m.Y', strtotime($date));
        return [
            'id_from' => $criteria['fromId'],
            'id_to' => $criteria['toId'],
            'date_trip' => $formatted,
        ];
    }

    public function searchTickets(array $criteria): array
    {
        $transformedCriteria = $this->transformSearchCriteria($criteria);
        $response = $this->makeRequest('GET', 'trip', $transformedCriteria);
        return $this->transformSearchResponse($response);
    }

    protected function transformSearchResponse(array $response): array
    {
        if (empty($response) || !is_array($response)) {
            return [];
        }
        
        $results = [];
        foreach ($response as $trip) {
            // даты/время
            $departDate = $trip['date_trip'] ?? '';
            $departTime = $trip['time_trip'] ?? '';
            $arriveDate = $trip['date_arrival_trip'] ?? '';
            $arriveTime = $trip['time_arrival_trip'] ?? '';

            // Получаем реальные свободные места через API
            $mapSeats = $this->getFreeSeats(
                (string)($trip['id_trip'] ?? ''),
                (string)($trip['id_from_point'] ?? ''),
                (string)($trip['id_to_point'] ?? ''),
                $departDate,
                $departTime
            );
            
            // Если не удалось получить реальные места, используем fallback
            if (empty($mapSeats)) {
                $countSeats = (int)($trip['count_available_seats_trip'] ?? 0);
                for ($i = 1; $i <= $countSeats; $i++) {
                    $mapSeats[] = [
                        'numberSeat' => sprintf("%02d", $i)
                    ];
                }
            }
            $mapBus = [];

            $results[] = [
                'idTrip' => (string)($trip['id_trip'] ?? ''),
                'id_from_point' => (string)($trip['id_from_point'] ?? ''),
                'id_to_point' => (string)($trip['id_to_point'] ?? ''),
                'departDate' => $this->formatDateYmd($departDate),
                'departTime' => $departTime,
                'idArrivePlace' => (string)($trip['id_to_point'] ?? '0'),
                'arriveDate' => $this->formatDateYmd($arriveDate),
                'arriveTime' => $arriveTime,
                'idRoute' => (string)($trip['id_trip'] ?? ''),
                'nameRoute' => $trip['name_trip'] ?? '',
                'availableSeats' => (string)($trip['count_available_seats_trip'] ?? ''),
                'price' => (string)($trip['full_ticket_price'] ?? ''),
                'priceChild' => (string)($trip['child_ticket_price'] ?? ''),
                'priceBaggage' => '0.00',
                'priceServiceCharge' => (string)($trip['markup_ticket_price'] ?? '0.00'),
                'travelTime' => isset($trip['time_duration_trip']) ? $this->convertDurationToTime($trip['time_duration_trip']) : '',
                'mapSeats' => $mapSeats,
                'mapBus' => $mapBus,
                'idVedomost' => (string)($trip['id_trip'] ?? ''),
                'uidVedomost' => (string)($trip['id_trip'] ?? ''),
                'kmvavto' => 1,
                'flagProgramm' => 1,
                'atpName' => $trip['kontr']['name'] ?? ($trip['name_ats'] ?? ''),
                'atpINN' => $trip['kontr']['inn'] ?? '',
                'atpPhone' => $trip['kontr']['phone'] ?? '',
                'atpAddress' => $trip['kontr']['address'] ?? '',
                'markaBus' => $trip['name_ats'] ?? '',
                'stoppingPoints' => $trip['stop_points'] ?? [],
                'transit' => 0,
            ];
        }

        return $results;
    }

    /**
     * Преобразует строку вида "8 ч. 5 м." в формат H:i (например, "08:05").
     */
    private function convertDurationToTime(string $duration): string
    {
        // Ищем часы и минуты с помощью регулярного выражения
        $hours = 0;
        $minutes = 0;

        if (preg_match('/(\d+)\s*ч/', $duration, $matches)) {
            $hours = (int)$matches[1];
        }
        if (preg_match('/(\d+)\s*м/', $duration, $matches)) {
            $minutes = (int)$matches[1];
        }

        // Форматируем в H:i
        return sprintf('%02d:%02d', $hours, $minutes);
    }

    private function formatDateYmd(?string $dmy): string
    {
        if (empty($dmy)) return '';
        $ts = \DateTime::createFromFormat('d.m.Y', $dmy) ?: \DateTime::createFromFormat('d.m.y', $dmy);
        return $ts ? $ts->format('Y-m-d') : '';
    }

    /**
     * Маппинг названий национальностей на ID из справочника RegionBilet
     */
    private function getNationalityId(string $nationalityName): string
    {
        $nationalityMap = [
            'РОССИЯ' => '643',
            'АБХАЗИЯ' => '895',
            'АВСТРАЛИЯ' => '36',
            'АВСТРИЯ' => '40',
            'АЗЕРБАЙДЖАН' => '31',
            'АЛБАНИЯ' => '8',
            'АЛЖИР' => '12',
            'АМЕРИКАНСКОЕ САМОА' => '16',
            'АНГИЛЬЯ' => '660',
            'АНГОЛА' => '24',
            'АНДОРРА' => '20',
            'АНТАРКТИДА' => '10',
            'АНТИГУА И БАРБУДА' => '28',
            'АРГЕНТИНА' => '32',
            'АРМЕНИЯ' => '51',
            'АРУБА' => '533',
            'АФГАНИСТАН' => '4',
            'БАГАМЫ' => '44',
            'БАНГЛАДЕШ' => '50',
            'БАРБАДОС' => '52',
            'БАХРЕЙН' => '48',
            'БЕЛАРУСЬ' => '112',
            'БЕЛИЗ' => '84',
            'БЕЛЬГИЯ' => '56',
            'БЕНИН' => '204',
            'БЕРМУДЫ' => '60',
            'БОЛГАРИЯ' => '100',
            'БОЛИВИЯ' => '68',
            'БОНЭЙР,СИНТ-ЭСТАТИУС И САБА' => '535',
            'БОСНИЯ И ГЕРЦЕГОВИНА' => '70',
            'БОТСВАНА' => '72',
            'БРАЗИЛИЯ' => '76',
            'БРИТАНСКАЯ ТЕРРИТОРИЯ В ИНДИЙСКОМ ОКЕАНЕ' => '86',
            'БРУНЕЙ-ДАРУССАЛАМ' => '96',
            'БУРКИНА-ФАСО' => '854',
            'БУРУНДИ' => '108',
            'БУТАН' => '64',
            'ВАНУАТУ' => '548',
            'ВЕНГРИЯ' => '348',
            'ВЕНЕСУЭЛА' => '862',
            'ВИРГИНСКИЕ ОСТРОВА(БРИТАНСКИЕ)' => '92',
            'ВИРГИНСКИЕ ОСТРОВА (США)' => '850',
            'ВЬЕТНАМ' => '704',
            'ГАБОН' => '266',
            'ГАИТИ' => '332',
            'ГАЙАНА' => '328',
            'ГАМБИЯ' => '270',
            'ГАНА' => '288',
            'ГВАДЕЛУПА' => '312',
            'ГВАТЕМАЛА' => '320',
            'ГВИНЕЯ' => '324',
            'ГВИНЕЯ-БИСАУ' => '624',
            'ГЕРМАНИЯ' => '276',
            'ГЕРНСИ' => '831',
            'ГИБРАЛТАР' => '292',
            'ГОНДУРАС' => '340',
            'ГОНКОНГ' => '344',
            'ГРЕНАДА' => '308',
            'ГРЕНЛАНДИЯ' => '304',
            'ГРЕЦИЯ' => '300',
            'ГРУЗИЯ' => '268',
            'ГУАМ' => '316',
            'ДАНИЯ' => '208',
            'ДЖЕРСИ' => '832',
            'ДЖИБУТИ' => '262',
            'ДОМИНИКА' => '212',
            'ДОМИНИКАНСКАЯ РЕСПУБЛИКА' => '214',
            'ЕГИПЕТ' => '818',
            'ЗАМБИЯ' => '894',
            'ЗАПАДНАЯ САХАРА' => '732',
            'ЗИМБАБВЕ' => '716',
            'ИЗРАИЛЬ' => '376',
            'ИНДИЯ' => '356',
            'ИНДОНЕЗИЯ' => '360',
            'ИОРДАНИЯ' => '400',
            'ИРАК' => '368',
            'ИРАН' => '364',
            'ИРЛАНДИЯ' => '372',
            'ИСЛАНДИЯ' => '352',
            'ИСПАНИЯ' => '724',
            'ИТАЛИЯ' => '380',
            'ЙЕМЕН' => '887',
            'КАБО-ВЕРДЕ' => '132',
            'КАЗАХСТАН' => '398',
            'КАМБОДЖА' => '116',
            'КАМЕРУН' => '120',
            'КАНАДА' => '124',
            'КАТАР' => '634',
            'КЕНИЯ' => '404',
            'КИПР' => '196',
            'КИРГИЗИЯ' => '417',
            'КИРИБАТИ' => '296',
            'КИТАЙ' => '156',
            'КОКОСОВЫЕ (КИЛИНГ) ОСТРОВА' => '166',
            'КОЛУМБИЯ' => '170',
            'КОМОРЫ' => '174',
            'КОНГО' => '178',
            'КОНГО' => '180',
            'КОРЕЯ,НАРОДНО-ДЕМОКРАТИЧЕСКАЯ РЕСПУБЛИКА' => '408',
            'КОРЕЯ,РЕСПУБЛИКА' => '410',
            'КОСТА-РИКА' => '188',
            'КОТ ДИВУАР' => '384',
            'КУБА' => '192',
            'КУВЕЙТ' => '414',
            'КЮРАСАО' => '531',
            'ЛАОССКАЯ НАРОДНО-ДЕМОКРАТИЧЕСКАЯ РЕСПУБЛИКА' => '418',
            'ЛАТВИЯ' => '428',
            'ЛЕСОТО' => '426',
            'ЛИБЕРИЯ' => '430',
            'ЛИВАН' => '422',
            'ЛИВИЯ' => '434',
            'ЛИТВА' => '440',
            'ЛИХТЕНШТЕЙН' => '438',
            'ЛЮКСЕМБУРГ' => '442',
            'МАВРИКИЙ' => '480',
            'МАВРИТАНИЯ' => '478',
            'МАДАГАСКАР' => '450',
            'МАЙОТТА' => '175',
            'МАКАО' => '446',
            'МАКЕДОНИЯ' => '807',
            'МАЛАВИ' => '454',
            'МАЛАЙЗИЯ' => '458',
            'МАЛИ' => '466',
            'МАЛЫЕ ТИХООКЕАНСКИЕ ОТДАЛЕННЫЕ ОСТРОВА СОЕДИНЕННЫХ ШТАТОВ' => '581',
            'МАЛЬДИВЫ' => '462',
            'МАЛЬТА' => '470',
            'МАРОККО' => '504',
            'МАРТИНИКА' => '474',
            'МАРШАЛЛОВЫ ОСТРОВА' => '584',
            'МЕКСИКА' => '484',
            'МИКРОНЕЗИЯ,ФЕДЕРАТИВНЫЕ ШТАТЫ' => '583',
            'МОЗАМБИК' => '508',
            'МОЛДОВА' => '498',
            'МОНАКО' => '492',
            'МОНГОЛИЯ' => '496',
            'МОНТСЕРРАТ' => '500',
            'МЬЯНМА' => '104',
            'НАМИБИЯ' => '516',
            'НАУРУ' => '520',
            'НЕПАЛ' => '524',
            'НИГЕР' => '562',
            'НИГЕРИЯ' => '566',
            'НИДЕРЛАНДЫ' => '528',
            'НИКАРАГУА' => '558',
            'НИУЭ' => '570',
            'НОВАЯ ЗЕЛАНДИЯ' => '554',
            'НОВАЯ КАЛЕДОНИЯ' => '540',
            'НОРВЕГИЯ' => '578',
            'ОБЪЕДИНЕННЫЕ АРАБСКИЕ ЭМИРАТЫ' => '784',
            'ОМАН' => '512',
            'ОСТРОВА КАЙМАН' => '136',
            'ОСТРОВА КУКА' => '184',
            'ОСТРОВА ТЕРКС И КАЙКОС' => '796',
            'ОСТРОВ БУВЕ' => '74',
            'ОСТРОВ МЭН' => '833',
            'ОСТРОВ НОРФОЛК' => '574',
            'ОСТРОВ РОЖДЕСТВА' => '162',
            'ОСТРОВ ХЕРД И ОСТРОВА МАКДОНАЛЬД' => '334',
            'ПАКИСТАН' => '586',
            'ПАЛАУ' => '585',
            'ПАЛЕСТИНА,ГОСУДАРСТВО' => '275',
            'ПАНАМА' => '591',
            'ПАПСКИЙ ПРЕСТОЛ(ГОСУДАРСТВО-ГОРОД ВАТИКАН)' => '336',
            'ПАПУА НОВАЯ ГВИНЕЯ' => '598',
            'ПАРАГВАЙ' => '600',
            'ПЕРУ' => '604',
            'ПИТКЕРН' => '612',
            'ПОЛЬША' => '616',
            'ПОРТУГАЛИЯ' => '620',
            'ПУЭРТО-РИКО' => '630',
            'РЕЮНЬОН' => '638',
            'РУАНДА' => '646',
            'РУМЫНИЯ' => '642',
            'САМОА' => '882',
            'САН-МАРИНО' => '674',
            'САН-ТОМЕ И ПРИНСИПИ' => '678',
            'САУДОВСКАЯ АРАВИЯ' => '682',
            'СВАЗИЛЕНД' => '748',
            'СВЯТАЯ ЕЛЕНА,ОСТРОВ ВОЗНЕСЕНИЯ,ТРИСТАН-ДА-КУНЬЯ' => '654',
            'СЕВЕРНЫЕ МАРИАНСКИЕ ОСТРОВА' => '580',
            'СЕЙШЕЛЫ' => '690',
            'СЕН-БАРТЕЛЕМИ' => '652',
            'СЕНЕГАЛ' => '686',
            'СЕН-МАРТЕН(нидерландская часть)' => '534',
            'СЕН-МАРТЕН (ФРАНЦУЗСКАЯ ЧАСТЬ)' => '663',
            'СЕНТ-ВИНСЕНТ И ГРЕНАДИНЫ' => '670',
            'СЕНТ-КИТС И НЕВИС' => '659',
            'СЕНТ-ЛЮСИЯ' => '662',
            'СЕНТ-ПЬЕР И МИКЕЛОН' => '666',
            'СЕРБИЯ' => '688',
            'СИНГАПУР' => '702',
            'СИРИЙСКАЯ АРАБСКАЯ РЕСПУБЛИКА' => '760',
            'СЛОВАКИЯ' => '703',
            'СЛОВЕНИЯ' => '705',
            'СОЕДИНЕННОЕ КОРОЛЕВСТВО Великобритании' => '826',
            'СОЕДИНЕННЫЕ ШТАТЫ АМЕРИКИ (США)' => '840',
            'СОЛОМОНОВЫ ОСТРОВА' => '90',
            'СОМАЛИ' => '706',
            'СУДАН' => '729',
            'СУРИНАМ' => '740',
            'СЬЕРРА-ЛЕОНЕ' => '694',
            'ТАДЖИКИСТАН' => '762',
            'ТАИЛАНД' => '764',
            'ТАЙВАНЬ(КИТАЙ)' => '158',
            'ТАНЗАНИЯ' => '834',
            'ТИМОР-ЛЕСТЕ' => '626',
            'ТОГО' => '768',
            'ТОКЕЛАУ' => '772',
            'ТОНГА' => '776',
            'ТРИНИДАД И ТОБАГО' => '780',
            'ТУВАЛУ' => '798',
            'ТУНИС' => '788',
            'ТУРКМЕНИСТАН' => '795',
            'ТУРЦИЯ' => '792',
            'УГАНДА' => '800',
            'УЗБЕКИСТАН' => '860',
            'УКРАИНА' => '804',
            'УОЛЛИС И ФУТУНА' => '876',
            'УРУГВАЙ' => '858',
            'ФАРЕРСКИЕ ОСТРОВА' => '234',
            'ФИДЖИ' => '242',
            'ФИЛИППИНЫ' => '608',
            'ФИНЛЯНДИЯ' => '246',
            'ФОЛКЛЕНДСКИЕ ОСТРОВА (МАЛЬВИНСКИЕ)' => '238',
            'ФРАНЦИЯ' => '250',
            'ФРАНЦУЗСКАЯ ГВИАНА' => '254',
            'ФРАНЦУЗСКАЯ ПОЛИНЕЗИЯ' => '258',
            'ФРАНЦУЗСКИЕ ЮЖНЫЕ ТЕРРИТОРИИ' => '260',
            'ХОРВАТИЯ' => '191',
            'ЦЕНТРАЛЬНО-АФРИКАНСКАЯ РЕСПУБЛИКА' => '140',
            'ЧАД' => '148',
            'ЧЕРНОГОРИЯ' => '499',
            'ЧЕХИЯ' => '203',
            'ЧИЛИ' => '152',
            'ШВЕЙЦАРИЯ' => '756',
            'ШВЕЦИЯ' => '752',
            'ШПИЦБЕРГЕН И ЯН МАЙЕН' => '744',
            'ШРИ-ЛАНКА' => '144',
            'ЭКВАДОР' => '218',
            'ЭКВАТОРИАЛЬНАЯ ГВИНЕЯ' => '226',
            'ЭЛАНДСКИЕ ОСТРОВА' => '248',
            'ЭЛЬ-САЛЬВАДОР' => '222',
            'ЭРИТРЕЯ' => '232',
            'ЭСТОНИЯ' => '233',
            'ЭФИОПИЯ' => '231',
            'ЮЖНАЯ АФРИКА' => '710',
            'ЮЖНАЯ ДЖОРДЖИЯ И ЮЖНЫЕ САНДВИЧЕВЫ ОСТРОВА' => '239',
            'ЮЖНАЯ ОСЕТИЯ' => '896',
            'ЮЖНЫЙ СУДАН' => '728',
            'ЯМАЙКА' => '388',
            'ЯПОНИЯ' => '392',
        ];

        return $nationalityMap[$nationalityName] ?? '643'; // По умолчанию Россия
    }

    protected function transformBookingData(array $data): array
    {
        // Ожидаем, что внешний код передает подготовленные значения, здесь только минимальная сборка
        $firstPassenger = current($data['passengers'] ?? []);

        $dateFormatted = date('d.m.Y', strtotime($data['date'] ?? date('Y-m-d')));

        $payload = [
            'date_trip' => $dateFormatted,
            'id_trip' => $data['idTrip'] ?? $data['id_trip'] ?? '',
            'id_from_point' => $data['id_from_point' ] ?? '',
            'id_to_point' =>$data['id_to_point'] ?? '',
            'time_trip' => $data['departTime'] ?? '',
        ];

        if ($firstPassenger) {
            $payload += [
                'surname1' => $firstPassenger['family'] ?? '',
                'first_name1' => $firstPassenger['name'] ?? '',
                'middle_name1' => $firstPassenger['otchestvo'] ?? '',
                'sex1' => ($firstPassenger['gender'] ?? 'М') === 'М' ? 1 : 2,
                'category1' => ($firstPassenger['type'] ?? 'ПОЛНЫЙ') === 'ДЕТСКИЙ' ? 2 : 1,
                'dob1' => !empty($firstPassenger['birthday']) ? date('d.m.Y', strtotime($firstPassenger['birthday'])) : '',
                'nationality1' => $this->getNationalityId($firstPassenger['idCitizen'] ?? 'РОССИЯ'),
                'type_doc1' => $firstPassenger['typeDocument'] ?? '',
                'value_doc1' => $firstPassenger['numberDocument'] ?? '',
                'seat1' => $firstPassenger['numberSeat'] ?? '',
                'total_ticket_price1' => $data['total_price'] ?? $firstPassenger['price'] ?? '',
            ];
        }

        if (!empty($data['phone'])) {
            $payload['user_phone'] = $data['phone'];
        }

        return $payload;
    }

    public function bookTicket(array $bookingData): array
    {
        $transformed = $this->transformBookingData($bookingData);
        $response = $this->makeRequest('GET', 'booking', $transformed);
        return $this->transformBookingResponse($response);
    }

    protected function transformBookingResponse(array $response): array
    {
        if (!empty($response['id_booking'])) {
            return [[
                'idReservation' => (string)$response['id_booking'],
                'uidReservation' => (string)$response['id_booking'],
            ]];
        } 

        if (isset($response[0]['id_booking'])) {
            return [[
                'idReservation' => (string)$response[0]['id_booking'],
                'uidReservation' => (string)$response[0]['id_booking'],
            ]];
        }

        return [];
    }

    public function cancelBooking(array $data): array
    {
        if($data['try'] == 1){
            return [['totalReturn' => $data['ticket']->price ]];
        }

        $id = $data['ticket']->idReservation ?? null;
        
        if (!$id) {
            throw new BiletAPIException('Не передан id_booking для отмены', 1);
        }
        
        $response = $this->makeRequest('GET', 'refund', ['id_booking' => $id, 'number_ticket' => $data['uidTicket'] ]);

        if (isset($response['error']) && $response['error']) {
            throw new BiletAPIException('Ошибка отмены: ' . $response['error'], 1);
        }

        // Ожидаем, что $response — массив с элементами, где sum_refund_ticket — сумма возврата
        $totalReturn = 0;
        if (isset($response[0]['sum_refund_ticket'])) {
            $totalReturn = (float) $response[0]['sum_refund_ticket'];
        } elseif (isset($response['sum_refund_ticket'])) {
            $totalReturn = (float) $response['sum_refund_ticket'];
        } else {
            // fallback на цену билета, если нет суммы возврата
            $totalReturn = $data['ticket']->price;
        }

        return [['totalReturn' => $totalReturn ]];
    }

    public function getBookingDetails(string $bookingId): ?array
    {
        $resp = $this->makeRequest('GET', 'status_ticket', ['id_booking' => $bookingId]);
        return $resp ?: null;
    }

    public function payTicket(array $bookingData): array
    {
        $id = $bookingData['id_booking'] ?? $bookingData['uidReservation'] ?? $bookingData['idReservation'] ?? null;
        if (!$id) {
            throw new BiletAPIException('Не передан id_booking для оплаты', 1);
        }

        $resp = $this->makeRequest('GET', 'pay', ['id_booking' => $id]);

        // В ответе массив билетов: seat/number_ticket
        $result = [];
        $items = is_array($resp) && isset($resp[0]) ? $resp : [$resp];
        foreach ($items as $item) {
            if (!is_array($item)) continue;
            $result[] = [
                'numberTicket' => $item['number_ticket'] ?? '',
                'uidTicket' => $item['number_ticket'] ?? '',
            ];
        }

        return $result;
    }

    /**
     * Получает свободные места для конкретного рейса
     */
    protected function getFreeSeats(string $idTrip, string $idFromPoint, string $idToPoint, string $dateTrip, string $timeTrip): array
    {
        $params = [
            'id_trip' => $idTrip,
            'id_from_point' => $idFromPoint,
            'id_to_point' => $idToPoint,
            'date_trip' => $dateTrip,
            'time_trip' => $timeTrip,
        ];

        try {
            $response = $this->makeRequest('GET', 'trip_free_seats', $params);
            
            // Парсим строку seats_trip вида "1^19^20^"
            $seatsString = $response['seats_trip'] ?? '';
            if (empty($seatsString)) {
                return [];
            }

            // Разбиваем по символу ^ и убираем пустые элементы
            $seats = array_filter(explode('^', $seatsString));
            
            // Преобразуем в нужный формат
            $mapSeats = [];
            foreach ($seats as $seat) {
                if (!empty(trim($seat))) {
                    $mapSeats[] = [
                        'numberSeat' => sprintf("%02d", (int)$seat)
                    ];
                }
            }

            return $mapSeats;
        } catch (BiletAPIException $e) {
            // Логируем ошибку, но не прерываем выполнение
            Log::warning('Ошибка получения свободных мест', [
                'trip_id' => $idTrip,
                'error' => $e->getMessage()
            ]);
            return [];
        }
    }

    protected function getHeaders(): array
    {
        return [];
    }
}


