<?php

namespace App\Contracts;

interface TicketBookingServiceInterface
{
    public function from(): array;
    public function to($idDepartPlace = null): array;
    public function searchTickets(array $criteria): array;
    public function bookTicket(array $bookingData): array;
    public function payTicket(array $bookingData): array;
    public function cancelBooking(array $data): array;
    public function getBookingDetails(string $bookingId): ?array;
}