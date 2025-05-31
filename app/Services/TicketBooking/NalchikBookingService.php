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

    public function searchTickets(array $criteria): array
    {
        $transformedCriteria = $this->transformSearchCriteria($criteria);
        $response = $this->makeRequest('GET', '/flights/search', $transformedCriteria);
        return $this->transformSearchResponse($response);
    }
    
    public function bookTicket(array $bookingData): array
    {
        $transformedData = $this->transformBookingData($bookingData);
        $response = $this->makeRequest('POST', '/flights/book', $transformedData);
        return $this->transformBookingResponse($response);
    }
    
    protected function transformSearchCriteria(array $criteria): array
    {
        return [
            'from' => $criteria['departure_city'],
            'to' => $criteria['arrival_city'],
            'date' => $criteria['departure_date'],
            'passengers' => $criteria['passenger_count']
        ];
    }
    
    protected function transformSearchResponse(array $response): array
    {
        return [];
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

    
    

}