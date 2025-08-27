<?php

namespace App\Services\TicketBooking;

use App\Services\BiletAPI\BiletAPIException;
use Illuminate\Support\Facades\Http;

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

            $mapSeats = [];
            $mapBus = [];

            $results[] = [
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
                'travelTime' => $trip['time_duration_trip'] ?? '',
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
                'transit' => 0,
            ];
        }

        return $results;
    }

    private function formatDateYmd(?string $dmy): string
    {
        if (empty($dmy)) return '';
        $ts = \DateTime::createFromFormat('d.m.Y', $dmy) ?: \DateTime::createFromFormat('d.m.y', $dmy);
        return $ts ? $ts->format('Y-m-d') : '';
    }

    protected function transformBookingData(array $data): array
    {
        // Ожидаем, что внешний код передает подготовленные значения, здесь только минимальная сборка
        $firstPassenger = current($data['passengers'] ?? []);

        $dateFormatted = date('d.m.Y', strtotime($data['date'] ?? date('Y-m-d')));

        $payload = [
            'date' => $dateFormatted,
            'id_trip' => $data['idRoute'] ?? $data['id_trip'] ?? '',
            'id_from_point' => $data['fromId'] ?? $data['id_from_point'] ?? '',
            'id_to_point' => $data['toId'] ?? $data['id_to_point'] ?? '',
            'time_trip' => $data['time'] ?? $data['time_trip'] ?? '',
        ];

        if ($firstPassenger) {
            $payload += [
                'surname1' => $firstPassenger['family'] ?? '',
                'first_name1' => $firstPassenger['name'] ?? '',
                'middle_name1' => $firstPassenger['otchestvo'] ?? '',
                'sex1' => ($firstPassenger['gender'] ?? 'М') === 'М' ? 1 : 2,
                'category1' => ($firstPassenger['type'] ?? 'ПОЛНЫЙ') === 'ДЕТСКИЙ' ? 2 : 1,
                'dob1' => !empty($firstPassenger['birthday']) ? date('d.m.Y', strtotime($firstPassenger['birthday'])) : '',
                'nationality1' => $firstPassenger['idCitizen'] ?? '',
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
        $id = $data['id_booking'] ?? $data['uidReservation'] ?? $data['idReservation'] ?? null;
        if (!$id) {
            throw new BiletAPIException('Не передан id_booking для отмены', 1);
        }
        $this->makeRequest('GET', 'cancel', ['id_booking' => $id]);
        return [['totalReturn' => 1]];
    }

    public function getBookingDetails(string $bookingId): ?array
    {
        $resp = $this->makeRequest('GET', 'status_ticket', ['id_booking' => $bookingId]);
        return $resp ?: null;
    }config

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

    protected function getHeaders(): array
    {
        return [];
    }
}


