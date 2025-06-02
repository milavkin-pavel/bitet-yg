<?php

namespace App\Contracts;

interface TicketBookingServiceInterface
{
    public function searchTickets(array $criteria): array;
    public function bookTicket(array $bookingData): array;
    public function payTicket(array $bookingData): array;
    public function cancelBooking(string $bookingId): bool;
    public function getBookingDetails(string $bookingId): ?array;
}