<?php

namespace App\Services\TicketBooking;

use App\Models\Location;
use App\Models\LocationGroup;
use App\Services\SettingsService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class TicketBookingAggregator
{
    public TicketBookingServiceFactory $factory;
    protected array $enabledProviders;
    protected array $providerIdToNameMapping;

    public function __construct(TicketBookingServiceFactory $factory, SettingsService $settingsService)
    {
        $this->factory = $factory;
        $this->enabledProviders = $settingsService->getEnabledProviders();
        $this->providerIdToNameMapping = $this->createProviderIdToNameMapping();
    }

    /**
     * Создает маппинг между числовыми ID провайдеров и их строковыми названиями
     */
    private function createProviderIdToNameMapping(): array
    {
        $busStations = config('app.bus_stations', []);
        $mapping = [];

        foreach ($busStations as $id => $station) {
            $mapping[$id] = $station['code'];
        }

        return $mapping;
    }

    /**
     * Получить название провайдера по его ID
     */
    private function getProviderNameById(int $providerId): ?string
    {
        return $this->providerIdToNameMapping[$providerId] ?? null;
    }

    /**
     * Проверить, активен ли провайдер по его ID
     */
    private function isProviderEnabledById(int $providerId): bool
    {
        $providerName = $this->getProviderNameById($providerId);
        return $providerName && in_array($providerName, $this->enabledProviders, true);
    }

    public function from(): array
    {
        return Cache::flexible('providers_results', [3600, 86400], function () {
            $results = [];
            $location_group_ids = [];

            // Получаем все локации отправления напрямую из базы данных
            $locations = Location::query()
                ->where('is_from', true)
                ->get();

            foreach ($locations as $location) {
                $provider_id = $location->provider_id;

                // Проверяем, что провайдер активен
                if (!$this->isProviderEnabledById($provider_id)) {
                    continue;
                }

                // Если у локации есть группа, добавляем ID группы
                if ($location->location_group_id > 0) {
                    $location_group_ids[] = $location->location_group_id;
                }

                // Если у локации есть группа, пропускаем её (группы будут добавлены отдельно)
                if ($location->location_group_id) {
                    continue;
                }

                $results[] = [
                    "_selector" => "location-{$location->id}",
                    "_name" => $location->display_name,
                ];
            }

            $location_group_ids = array_unique($location_group_ids);

            // Добавляем группы локаций
            $locationGroups = LocationGroup::query()
                ->whereIn('id', $location_group_ids)
                ->get();

            foreach ($locationGroups as $locationGroup) {
                $results[] = [
                    "_selector" => "location_group-{$locationGroup->id}",
                    "_name" => $locationGroup->name,
                    "_region" => $locationGroup->region . ($locationGroup->country ? ', ' . $locationGroup->country : ''),
                ];
            }

            // Убираем пустые элементы и переиндексируем массив
            $results = array_values(array_filter($results, function ($item) {
                return !empty($item) && is_array($item) && isset($item['_selector']) && isset($item['_name']);
            }));

            // Сортировка по полю _name
            usort($results, function ($a, $b) {
                return strcmp($a['_name'], $b['_name']);
            });

            return $results;
        });
    }

    public function to($from): array
    {
        return Cache::flexible('providers_to_results_' . $from, [3600, 86400], function () use ($from) {
            $response = [];

            // Проверяем, что $from является строкой
            if (!is_string($from) || empty($from)) {
                return $response;
            }

            $parts = explode("-", $from, 2);

            $locationIds = [];

            if ($parts[0] == 'location') {
                $locationIds[] = $parts[1];
            }

            if ($parts[0] == 'location_group') {
                $locationGroup = LocationGroup::query()->find($parts[1], ['id']);
                foreach ($locationGroup->locations as $location) {
                    $locationIds[] = $location->id;
                }
            }

            $locations = Location::query()
                ->whereIn('id', $locationIds)
                ->get();

            $location_group_ids = [];

            foreach ($locations as $location) {
                $provider_id = $location['provider_id'];

                // Проверяем, что провайдер активен
                if (!$this->isProviderEnabledById($provider_id)) {
                    continue;
                }

                // Получаем все локации назначения для данного провайдера напрямую из базы данных
                $toLocations = Location::query()
                    ->where('provider_id', $provider_id)
                    ->where('is_from', false)
                    ->get();

                foreach ($toLocations as $toLocation) {
                    if (!empty($toLocation->location_group_id)) {
                        $location_group_ids[] = $toLocation->location_group_id;
                    }

                    if ($toLocation->location_group_id) {
                        continue;
                    }

                    $response[] = [
                        "_selector" => "location-{$toLocation->id}",
                        "_name" => $toLocation->display_name,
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
                    "_region" => $locationGroup->region . ($locationGroup->country ? ', ' . $locationGroup->country : ''),
                ];
            }

            // Убираем пустые элементы и переиндексируем массив
            $response = array_values(array_filter($response, function ($item) {
                return !empty($item) && is_array($item) && isset($item['_selector']) && isset($item['_name']);
            }));

            // Сделать $response с уникальными _selector
            $response = array_values(
                array_reduce($response, function ($carry, $item) {
                    static $selectors = [];
                    if (!in_array($item['_selector'], $selectors)) {
                        $selectors[] = $item['_selector'];
                        $carry[] = $item;
                    }
                    return $carry;
                }, [])
            );

            // Сортировка по полю _name
            usort($response, function ($a, $b) {
                return strcmp($a['_name'], $b['_name']);
            });

            return $response;
        }, $from);
    }

    public function searchAllProviders(array $criteria): array
    {
        $results = [];

        $fromParts = explode("-", $criteria['from'], 2);
        $toParts = explode("-", $criteria['to'], 2);
        $tripDateSecondFormat = date('Y-m-d', strtotime($criteria['date']));

        // From
        $fromLocationIds = [];

        if ($fromParts[0] == 'location') {
            $fromLocationIds[] = $fromParts[1];
        }

        if ($fromParts[0] == 'location_group') {
            $locationGroup = LocationGroup::query()->find($fromParts[1], ['id']);
            foreach ($locationGroup->locations as $location) {
                $fromLocationIds[] = $location->id;
            }
        }

        $fromLocations = Location::query()
            ->whereIn('id', $fromLocationIds)
            ->get();

        // To
        $toLocationIds = [];

        if ($toParts[0] == 'location') {
            $toLocationIds[] = $toParts[1];
        }

        if ($toParts[0] == 'location_group') {
            $locationGroup = LocationGroup::query()->find($toParts[1], ['id']);
            foreach ($locationGroup->locations as $location) {
                $toLocationIds[] = $location->id;
            }
        }

        $toLocations = Location::query()
            ->whereIn('id', $toLocationIds)
            ->get();

        // Getting trips
        foreach ($fromLocations as $fromLocation) {
            foreach ($toLocations as $toLocation) {

                if ($fromLocation->provider_id != $toLocation->provider_id) {
                    continue;
                }

                $provider_id = $fromLocation->provider_id;

                // Проверяем, что провайдер включен
                if (!$this->isProviderEnabledById($provider_id)) {
                    continue; // Пропускаем неактивные провайдеры
                }

                $providerName = $this->getProviderNameById($provider_id);

                try {
                    $bookingService = $this->factory->create($providerName);
                } catch (\Exception $e) {
                    // Логируем ошибку и пропускаем провайдера
                    Log::error("Failed to create booking service for provider {$providerName} (ID: {$provider_id}): " . $e->getMessage());
                    continue;
                }

                try {
                    $trips = $bookingService->searchTickets([
                        "fromId" => $fromLocation->api_location_id,
                        "toId" => $toLocation->api_location_id,
                        "date" => $tripDateSecondFormat,
                    ]);
                } catch (\App\Services\BiletAPI\BiletAPIException $e) {
                    $trips = [];
                } catch (\Exception $e) {
                    // Логируем другие исключения и продолжаем
                    Log::error("Error searching tickets for provider {$provider_id}: " . $e->getMessage());
                    $trips = [];
                }

                if (is_array($trips)) {

                    foreach ($trips as $key => $trip) {
                        $trips[$key]['_from_location_name'] = $fromLocation->display_name;
                        $trips[$key]['_from_location_api_id'] = $fromLocation->api_location_id;
                        $trips[$key]['_to_location_name'] = $toLocation->display_name;
                        $trips[$key]['_to_location_api_id'] = $toLocation->api_location_id;
                        $trips[$key]['_provider'] = $providerName;
                    }

                    $results = array_merge($results, $trips);
                }
            }
        }

        // Сортировка по полю departTime
        usort($results, function ($a, $b) {
            return $a['departTime'] <=> $b['departTime'];
        });

        return $results;
    }
}
