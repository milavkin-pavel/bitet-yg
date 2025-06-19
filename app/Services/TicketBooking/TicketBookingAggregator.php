<?php

namespace App\Services\TicketBooking;

use App\Models\Location;
use App\Models\LocationGroup;
use Illuminate\Support\Facades\Cache;

class TicketBookingAggregator
{
    public TicketBookingServiceFactory $factory;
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

                try {
                    $result = $service->from();
                    if (!empty($result) && is_array($result)) {
                        $results = array_merge($results, $result);
                    }
                } catch (\Exception $e) {
                    
                }

            }

            $location_group_ids = [];

            foreach ($results as $key => $result) {
                $provider_id = $result['_provider'];

                $location = Location::query()
                    ->where('provider_id', $provider_id)
                    ->where('api_location_id', $result['id'])
                    ->where('is_from', true)
                    ->first();

                if ($location->location_group_id > 0) {
                    $location_group_ids[] = $location->location_group_id;
                }

                if (empty($location) || $location->location_group_id) {
                    unset($results[$key]);
                    continue;
                }

                $results[$key]['_selector'] = "location-{$location->id}";
                $results[$key]['_name'] = $location->display_name;
            }

            $location_group_ids = array_unique($location_group_ids);

            $locationGroups = LocationGroup::query()
                ->whereIn('id', $location_group_ids)
                ->get();

            foreach ($locationGroups as $locationGroup) {
                $results[] = [
                    "_selector" => "location_group-{$locationGroup->id}",
                    "_name" => $locationGroup->name,
                ];
            }
            
            return $results;
        });
    }

    public function to($from): array
    {
        $response = [];
        
        $parts = explode("-", $from, 2);

        $locationIds = [];

        if ($parts[0] == 'location') {
            $locationIds[] = $parts[1];
        }

        if ($parts[0] == 'location_group') {
            $locationGroup = LocationGroup::query()->find($parts[1], ['id']);
            foreach($locationGroup->locations as $location){
                $locationIds[] = $location->id;
            }
        }

        $locations = Location::query()
            ->whereIn('id', $locationIds)
            ->get();

        $enabled_providers = config('app.enabled_providers');

        $location_group_ids = [];

        foreach ($locations as $location) {
            $provider_id = $location['provider_id'];
            $provider = $enabled_providers[$provider_id];
            $service = $this->factory->create($provider);
            $results = $service->to($location->api_location_id);

            foreach($results as $key => $result){

                $location = Location::query()
                    ->where('provider_id', $provider_id)
                    ->where('api_location_id', $result['id'])
                    ->where('is_from', false)
                    ->first();

                if (!empty($location->location_group_id)) {
                    $location_group_ids[] = $location->location_group_id;
                }

                if (empty($location) || $location->location_group_id) {
                    continue;
                }

                $response[] = [
                    "_selector" => "location-{$location->id}",
                    "_name" => $location->display_name,
                ];

            }

        }

        $location_group_ids = array_unique($location_group_ids);

        $locationGroups = LocationGroup::query()
            ->whereIn('id', $location_group_ids)
            ->get();

        foreach ($locationGroups as $locationGroup) {
            $response[] = [
                "_selector" => "location_group-{$locationGroup->id}",
                "_name" => $locationGroup->name,
            ];
        }
        
        return $response;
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
