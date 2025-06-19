<?php

namespace App\Services\TicketBooking;

class NalchikSouthBookingService extends AbstractTicketBookingService
{
    protected function transformFromResponse(array $data): array
    {
        return array_map(
            static fn(array $item): array => [
                ...$item,
                '_uid' => 'nalchik_south-' . ($item['id'] ?? ''),
                '_provider' => 1,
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
        return $data;
    }

    public function to($idDepartPlace = null): array
    {
        $data = [];
        if ($idDepartPlace) {
            $data['idDepartPlace'] = $idDepartPlace;
        }
        return $this->transformToResponse($this->makeRequest('GET', 'to', $data));
    }

    protected function transformSearchCriteria(array $criteria): array
    {
        return [
            'idDepartPlace' => $criteria['fromId'],
            'idArrivePlace' => $criteria['toId'],
            'departDate' => $criteria['date'],
        ];
    }

    public function searchTickets(array $criteria): array
    {
        $transformedCriteria = $this->transformSearchCriteria($criteria);
        $response = $this->makeRequest('GET', '/gettrip', $transformedCriteria);
        return $this->transformSearchResponse($response);
    }

    protected function transformSearchResponse(array $response): array
    {
        return $response;
    }

    protected function transformBookingData(array $data): array
    {
        return [
            "uidVedomost" => $data['uidVedomost'],
            "idDepartPlace" => $data['fromId'],
            "idArrivePlace" => $data['toId'],
            "listSeats" => $data['seats'],
        ];
    }
    
    public function bookTicket(array $bookingData): array
    {
        $transformedData = $this->transformBookingData($bookingData);
        return $this->makeRequest('GET', '/bookingtickets', $transformedData);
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

    protected function transformBookingResponse(array $response): array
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