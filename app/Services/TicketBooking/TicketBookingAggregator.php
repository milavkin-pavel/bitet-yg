<?php

namespace App\Services\TicketBooking;

use Illuminate\Support\Facades\Cache;

class TicketBookingAggregator
{
    protected TicketBookingServiceFactory $factory;
    protected array $enabledProviders;
    
    public function __construct(TicketBookingServiceFactory $factory)
    {
        $this->factory = $factory;
        $this->enabledProviders = config('app.enabled_providers', []);
    }

    public function from(): array
    {
        return Cache::flexible('providers_results', [3600, 86400], function () {
            $results = [];
            
            foreach ($this->enabledProviders as $provider) {
                $service = $this->factory->create($provider);
                $result = $service->from();
                if (!empty($result) && is_array($result)) {
                    $results = array_merge($results, $result);
                }
            }
            
            return $results;
        });
    }

    public function to(): array
    {
        $results = [];
        
        foreach ($this->enabledProviders as $provider){
            $service = $this->factory->create($provider);
            $result = $service->to();
            if(!empty($result) && is_array($result)){
                $results = array_merge($results, $result);
            }
        }
        
        return $results;
    }
    
    public function searchAllProviders(array $criteria): array
    {
        $results = collect();
        $promises = [];
        
        foreach ($this->enabledProviders as $provider) {
            $service = $this->factory->create($provider);
            
            // Асинхронный поиск через promises/concurrent requests
            $promises[] = async(function () use ($service, $criteria) {
                try {
                    return $service->searchTickets($criteria);
                } catch (\Exception $e) {
                    return [];
                }
            });
        }
        
        // Ожидание всех результатов и их объединение
        foreach ($promises as $promise) {
            $results = $results->merge(await($promise));
        }
        
        return $results->sortBy('price');
    }
    
    // public function bookWithProvider(string $provider, array $bookingData): BookingResult
    // {
    //     $service = $this->factory->create($provider);
    //     return $service->bookTicket($bookingData);
    // }
}
