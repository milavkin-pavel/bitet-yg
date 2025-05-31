<?php

namespace App\Services\TicketBooking;

class NalchikSouthBookingService extends AbstractTicketBookingService
{

    public function from()
    {
        return $this->makeRequest('GET', 'from');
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