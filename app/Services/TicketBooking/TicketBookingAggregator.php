<?php

namespace App\Services\TicketBooking;

use App\Models\City;
use App\Models\Location;
use App\Models\LocationGroup;
use App\Services\SettingsService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;
use Barryvdh\Debugbar\Facades\Debugbar;

class TicketBookingAggregator
{
    public TicketBookingServiceFactory $factory;
    protected array $enabledProviders;
    protected array $providerIdToNameMapping;

    // Константы для кеширования
    private const CACHE_TTL_SHORT = 3600; // 1 час
    private const CACHE_TTL_LONG = 86400; // 24 часа
    
    // Константы для селекторов
    private const SELECTOR_LOCATION = 'location';
    private const SELECTOR_LOCATION_GROUP = 'location_group';
    private const SELECTOR_CITY = 'city';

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
            if (!isset($station['code'])) {
                Log::warning("Missing 'code' field for bus station ID: {$id}");
                continue;
            }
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

    /**
     * Получить ID локаций из селектора (location или location_group)
     */
    private function getLocationIdsFromSelector(string $selector): array
    {
        if (empty($selector)) {
            return [];
        }

        $parts = explode('-', $selector, 2);
        if (count($parts) !== 2) {
            Log::warning("Invalid selector format: {$selector}");
            return [];
        }

        [$type, $id] = $parts;

        if (!is_numeric($id)) {
            Log::warning("Invalid ID in selector: {$selector}");
            return [];
        }

        $id = (int) $id;

        switch ($type) {
            case self::SELECTOR_LOCATION:
                return [$id];

            case self::SELECTOR_LOCATION_GROUP:
                return $this->getLocationIdsFromGroup($id);

            case self::SELECTOR_CITY:
                return $this->getLocationIdsFromCity($id);

            default:
                Log::warning("Unknown selector type: {$type}");
                return [];
        }
    }

    /**
     * Получить ID локаций из группы локаций
     */
    private function getLocationIdsFromGroup(int $groupId): array
    {
        $locationGroup = LocationGroup::query()->find($groupId, ['id']);
        
        if (!$locationGroup) {
            Log::warning("Location group not found: {$groupId}");
            return [];
        }

        return $locationGroup->locations->pluck('id')->toArray();
    }

    /**
     * Получить ID локаций из города
     */
    private function getLocationIdsFromCity(int $cityId): array
    {
        $city = City::query()->find($cityId, ['id', 'name']);

        if (!$city) {
            Log::warning("City not found: {$cityId}");
            return [];
        }

        $locationGroupIds = $city->locationGroups()->pluck('location_groups.id');

        if ($locationGroupIds->isNotEmpty()) {
            $locations = Location::query()->whereIn('location_group_id', $locationGroupIds)->get();
            return $locations->pluck('id')->toArray();
        }

        return [];
    }

    /**
     * Получить локации с фильтрацией по активным провайдерам
     */
    private function getFilteredLocations(array $locationIds): Collection
    {
        return Location::query()
            ->whereIn('id', $locationIds)
            ->get()
            ->filter(function (Location $location) {
                return $this->isProviderEnabledById($location->provider_id);
            });
    }

    /**
     * Создать результат для локации
     */
    private function createLocationResult(Location $location): array
    {
        return [
            '_selector' => self::SELECTOR_LOCATION . "-{$location->id}",
            '_name' => $location->display_name,
        ];
    }

    /**
     * Создать результат для группы локаций
     */
    private function createLocationGroupResult(LocationGroup $locationGroup): array
    {
        $result = [
            '_selector' => self::SELECTOR_LOCATION_GROUP . "-{$locationGroup->id}",
            '_name' => $locationGroup->name,
        ];

        if (!empty($locationGroup->region)) {
            $result['_region'] = $locationGroup->region . 
                ($locationGroup->country ? ', ' . $locationGroup->country : '');
        }

        return $result;
    }

    /**
     * Создать результат для города
     */
    private function createCityResult(City $city): array
    {
        $result = [
            '_selector' => self::SELECTOR_CITY . "-{$city->id}",
            '_name' => $city->name,
        ];

        if (!empty($city->region)) {
            $result['_region'] = $city->region . 
                ($city->country ? ', ' . $city->country : '');
        }

        return $result;
    }

    /**
     * Получить все группы локаций из списка локаций
     */
    private function getLocationGroupIdsFromLocations(Collection $locations): array
    {
        return $locations
            ->pluck('location_group_id')
            ->filter(fn($groupId) => $groupId > 0)
            ->unique()
            ->values()
            ->toArray();
    }

    /**
     * Получить группы локаций по ID
     */
    private function getLocationGroups(array $groupIds): Collection
    {
        if (empty($groupIds)) {
            return collect();
        }

        return LocationGroup::query()
            ->whereIn('id', $groupIds)
            ->get();
    }

    /**
     * Получить города из групп локаций
     */
    private function getCitiesFromLocationGroups(Collection $locationGroups): Collection
    {
        $cityIds = collect();
        
        foreach ($locationGroups as $locationGroup) {
            $cityIds = $cityIds->merge($locationGroup->cities->pluck('id'));
        }
        
        if ($cityIds->isEmpty()) {
            return collect();
        }

        return City::query()
            ->whereIn('id', $cityIds->unique()->values())
            ->get();
    }

    /**
     * Получить города, у которых есть группы локаций с активными провайдерами
     */
    private function getCitiesWithActiveLocationGroups(): Collection
    {
        return City::query()
            ->whereHas('locationGroups.locations', function ($query) {
                $query->where('is_from', true)
                      ->whereIn('provider_id', $this->getActiveProviderIds());
            })
            ->get();
    }

    /**
     * Получить группы локаций, у которых есть локации с активными провайдерами
     */
    private function getLocationGroupsWithActiveLocations(): Collection
    {
        return LocationGroup::query()
            ->whereHas('locations', function ($query) {
                $query->where('is_from', true)
                      ->whereIn('provider_id', $this->getActiveProviderIds());
            })
            ->whereDoesntHave('cities') // Исключаем группы, связанные с городами
            ->get();
    }

    /**
     * Получить отдельные локации без связанных городов и групп
     */
    private function getStandaloneLocations(): Collection
    {
        return Location::query()
            ->where('is_from', true)
            ->whereNull('location_group_id')
            ->whereIn('provider_id', $this->getActiveProviderIds())
            ->get();
    }

    /**
     * Получить ID активных провайдеров
     */
    private function getActiveProviderIds(): array
    {
        $activeProviderIds = [];
        
        foreach ($this->providerIdToNameMapping as $providerId => $providerName) {
            if (in_array($providerName, $this->enabledProviders, true)) {
                $activeProviderIds[] = $providerId;
            }
        }
        
        return $activeProviderIds;
    }

    /**
     * Получить города назначения, у которых есть группы локаций с активными провайдерами
     */
    private function getCitiesWithActiveLocationGroupsForProviders(array $providerIds): Collection
    {
        return City::query()
            ->whereHas('locationGroups.locations', function ($query) use ($providerIds) {
                $query->where('is_from', false)
                      ->whereIn('provider_id', $providerIds);
            })
            ->get();
    }

    /**
     * Получить группы локаций назначения, у которых есть локации с активными провайдерами
     */
    private function getLocationGroupsWithActiveLocationsForProviders(array $providerIds): Collection
    {
        return LocationGroup::query()
            ->whereHas('locations', function ($query) use ($providerIds) {
                $query->where('is_from', false)
                      ->whereIn('provider_id', $providerIds);
            })
            ->whereDoesntHave('cities') // Исключаем группы, связанные с городами
            ->get();
    }

    /**
     * Получить отдельные локации назначения без связанных городов и групп
     */
    private function getStandaloneLocationsForProviders(array $providerIds): Collection
    {
        return Location::query()
            ->where('is_from', false)
            ->whereNull('location_group_id')
            ->whereIn('provider_id', $providerIds)
            ->get();
    }

    /**
     * Обработать и отсортировать результаты
     */
    private function processResults(array $results): array
    {
        // Фильтрация пустых элементов
        $results = array_filter($results, function ($item) {
            return !empty($item) && 
                   is_array($item) && 
                   isset($item['_selector']) && 
                   isset($item['_name']);
        });

        // Удаление дубликатов по _selector
        $results = array_values(
            array_reduce($results, function ($carry, $item) {
                static $selectors = [];
                if (!in_array($item['_selector'], $selectors)) {
                    $selectors[] = $item['_selector'];
                    $carry[] = $item;
                }
                return $carry;
            }, [])
        );

        // Сортировка по _name
        usort($results, fn($a, $b) => strcmp($a['_name'], $b['_name']));

        return $results;
    }

    /**
     * Получить список локаций отправления
     */
    public function from(): array
    {
        return Cache::flexible(
            'providers_results', 
            [self::CACHE_TTL_SHORT, self::CACHE_TTL_LONG], 
            function () {
                $results = [];

                // 1. Получаем города, у которых есть группы локаций с активными провайдерами
                $cities = $this->getCitiesWithActiveLocationGroups();
                foreach ($cities as $city) {
                    $results[] = $this->createCityResult($city);
                }

                // 2. Получаем группы локаций, у которых есть локации с активными провайдерами
                $locationGroups = $this->getLocationGroupsWithActiveLocations();
                foreach ($locationGroups as $locationGroup) {
                    $results[] = $this->createLocationGroupResult($locationGroup);
                }

                // 3. Получаем отдельные локации без связанных городов и групп
                $standaloneLocations = $this->getStandaloneLocations();
                foreach ($standaloneLocations as $location) {
                    $results[] = $this->createLocationResult($location);
                }

                return $this->processResults($results);
            }
        );
    }

    /**
     * Получить список локаций назначения для заданной локации отправления
     */
    public function to(string $from): array
    {
        // Валидация входных данных
        if (empty($from)) {
            return [];
        }

        return Cache::flexible(
            'providers_to_results_' . $from, 
            [self::CACHE_TTL_SHORT, self::CACHE_TTL_LONG], 
            function () use ($from) {
                $results = [];

                // Получаем ID локаций отправления из селектора
                $fromLocationIds = $this->getLocationIdsFromSelector($from);
                if (empty($fromLocationIds)) {
                    return [];
                }

                // Получаем локации отправления с фильтрацией по активным провайдерам
                $fromLocations = $this->getFilteredLocations($fromLocationIds);

                // Получаем все уникальные провайдеры из локаций отправления
                $providerIds = $fromLocations->pluck('provider_id')->unique()->toArray();

                // 1. Получаем города назначения, у которых есть группы локаций с активными провайдерами
                $cities = $this->getCitiesWithActiveLocationGroupsForProviders($providerIds);
                foreach ($cities as $city) {
                    $results[] = $this->createCityResult($city);
                }

                // 2. Получаем группы локаций назначения, у которых есть локации с активными провайдерами
                $locationGroups = $this->getLocationGroupsWithActiveLocationsForProviders($providerIds);
                foreach ($locationGroups as $locationGroup) {
                    $results[] = $this->createLocationGroupResult($locationGroup);
                }

                // 3. Получаем отдельные локации назначения без связанных городов и групп
                $standaloneLocations = $this->getStandaloneLocationsForProviders($providerIds);
                foreach ($standaloneLocations as $location) {
                    $results[] = $this->createLocationResult($location);
                }

                return $this->processResults($results);
            },
            $from
        );
    }

    /**
     * Поиск билетов по всем провайдерам
     */
    public function searchAllProviders(array $criteria): array
    {
        // Валидация входных данных
        if (!$this->validateSearchCriteria($criteria)) {
            Log::warning('Invalid search criteria provided', ['criteria' => $criteria]);
            return [];
        }

        $results = [];

        // Получаем локации отправления и назначения
        $fromLocationIds = $this->getLocationIdsFromSelector($criteria['from']);
        $toLocationIds = $this->getLocationIdsFromSelector($criteria['to']);

        if (empty($fromLocationIds) || empty($toLocationIds)) {
            return [];
        }

        // Получаем локации с фильтрацией по активным провайдерам
        $fromLocations = $this->getFilteredLocations($fromLocationIds);
        $toLocations = $this->getFilteredLocations($toLocationIds);

        // Форматируем дату
        $tripDate = $this->formatTripDate($criteria['date']);
        if (!$tripDate) {
            Log::warning('Invalid date format provided', ['date' => $criteria['date']]);
            return [];
        }

        // Поиск билетов для каждой пары локаций
        foreach ($fromLocations as $fromLocation) {
            foreach ($toLocations as $toLocation) {
                // Проверяем, что локации принадлежат одному провайдеру
                if ($fromLocation->provider_id !== $toLocation->provider_id) {
                    continue;
                }

                $trips = $this->searchTicketsForLocationPair(
                    $fromLocation, 
                    $toLocation, 
                    $tripDate
                );

                $results = array_merge($results, $trips);
            }
        }

        // Сортировка по времени отправления
        return $this->sortTripsByDepartureTime($results);
    }

    /**
     * Валидация критериев поиска
     */
    private function validateSearchCriteria(array $criteria): bool
    {
        $requiredFields = ['from', 'to', 'date'];
        
        foreach ($requiredFields as $field) {
            if (!isset($criteria[$field]) || empty($criteria[$field])) {
                return false;
            }
        }

        return true;
    }

    /**
     * Форматирование даты поездки
     */
    private function formatTripDate(string $date): ?string
    {
        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return null;
        }

        return date('Y-m-d', $timestamp);
    }

    /**
     * Поиск билетов для пары локаций
     */
    private function searchTicketsForLocationPair(
        Location $fromLocation, 
        Location $toLocation, 
        string $tripDate
    ): array {
        $providerId = $fromLocation->provider_id;
        $providerName = $this->getProviderNameById($providerId);

        if (!$providerName) {
            Log::warning("Provider name not found for ID: {$providerId}");
            return [];
        }

        try {
            $bookingService = $this->factory->create($providerName);
        } catch (\Exception $e) {
            Log::error("Failed to create booking service for provider {$providerName} (ID: {$providerId})", [
                'error' => $e->getMessage(),
                'from_location' => $fromLocation->id,
                'to_location' => $toLocation->id
            ]);
            return [];
        }

        try {
            $trips = $bookingService->searchTickets([
                "fromId" => $fromLocation->api_location_id,
                "toId" => $toLocation->api_location_id,
                "date" => $tripDate,
            ]);

            if (!is_array($trips)) {
                return [];
            }

            return $this->enrichTripsWithLocationData($trips, $fromLocation, $toLocation, $providerName);

        } catch (\App\Services\BiletAPI\BiletAPIException $e) {
            Log::info("No tickets found for route", [
                'provider' => $providerName,
                'from' => $fromLocation->display_name,
                'to' => $toLocation->display_name,
                'date' => $tripDate,
                'api_error' => $e->getMessage()
            ]);
            return [];
        } catch (\Exception $e) {
            Log::error("Error searching tickets", [
                'provider' => $providerName,
                'from_location' => $fromLocation->id,
                'to_location' => $toLocation->id,
                'date' => $tripDate,
                'error' => $e->getMessage()
            ]);
            return [];
        }
    }

    /**
     * Обогащение данных о поездках информацией о локациях
     */
    private function enrichTripsWithLocationData(
        array $trips, 
        Location $fromLocation, 
        Location $toLocation, 
        string $providerName
    ): array {
        foreach ($trips as $key => $trip) {
            $trips[$key]['_from_location_name'] = $fromLocation->display_name;
            $trips[$key]['_from_location_api_id'] = $fromLocation->api_location_id;
            $trips[$key]['_to_location_name'] = $toLocation->display_name;
            $trips[$key]['_to_location_api_id'] = $toLocation->api_location_id;
            $trips[$key]['_provider'] = $providerName;
        }

        return $trips;
    }

    /**
     * Сортировка поездок по времени отправления
     */
    private function sortTripsByDepartureTime(array $trips): array
    {
        usort($trips, function ($a, $b) {
            $timeA = $a['departTime'] ?? '';
            $timeB = $b['departTime'] ?? '';
            return strcmp($timeA, $timeB);
        });

        return $trips;
    }
}
