<?php

namespace App\Services\TicketBooking;

use App\Contracts\TicketBookingServiceInterface;
use App\Services\BiletAPI\BiletAPIException;
use Illuminate\Support\Facades\Http;

abstract class AbstractTicketBookingService implements TicketBookingServiceInterface
{
    protected Http $httpClient;
    protected array $config;
    
    public function __construct(Http $httpClient, array $config)
    {
        $this->httpClient = $httpClient;
        $this->config = $config;
    }
    
    abstract public function from(): array;
    abstract protected function transformFromResponse(array $data): array;
    abstract public function to($idDepartPlace = null): array;
    abstract protected function transformToResponse(array $data): array;
    abstract protected function transformSearchCriteria(array $criteria): array;
    abstract protected function transformSearchResponse(array $response): array;
    abstract protected function transformBookingData(array $data): array;
    abstract protected function transformBookingResponse(array $response): array;
    
    protected function makeRequest(string $method, string $endpoint, array $data = []): array
    {
        $mergeData = array_merge([ "login" => $this->config['login'], "password" => $this->config['password'] ],$data);
            
        $response = Http::withoutVerifying()
            ->withBody(json_encode($mergeData))
            ->get($this->config['url'] . "/" . $endpoint)
            ->json();

        if(!isset($response['status']) || $response['status'] != 'success'){

            if (!empty($response['errorText']) && is_string($response['errorText']) ) {
                throw new BiletAPIException($response['errorText'], 1);
            }else{
                throw new BiletAPIException("Другая ошибка", 1);
            }
            
        }
        
        if (isset($response['body'])) {
            return $response['body'];
        }

        return [];
    }
    
    abstract protected function getHeaders(): array;
}
