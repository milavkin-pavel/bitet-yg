<?php

namespace App\Services\TicketBooking;

class NalchikBookingService extends AbstractTicketBookingService
{

    protected function transformFromResponse(array $data): array
    {
        return array_map(
            static fn(array $item): array => [
                ...$item,
                '_uid' => 'nalchik-' . ($item['id'] ?? '')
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
    
    public function bookTicket(array $bookingData): array
    {
        $transformedData = $this->transformBookingData($bookingData);
        $response = $this->makeRequest('POST', '/flights/book', $transformedData);
        return $this->transformBookingResponse($response);
    }

    public function cancelBooking(string $bookingId): bool
    {
    }

    public function getBookingDetails(string $bookingId): ?array
    {
    }

    protected function transformBookingData(array $data): array
    {
    }

    protected function transformBookingResponse(array $response): array
    {
    }

    protected function getHeaders(): array
    {
    }

    public function payTicket(array $bookingData): array
    {
    }

}