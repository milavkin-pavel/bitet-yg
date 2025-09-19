<?php

namespace App\Services;

use App\Models\Location;
use App\Models\LocationGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Bus;

class LocationGroupingService
{
    /**
     * Получить локации с похожими названиями (оптимизированная версия)
     */
    public function getLocationsWithSimilar(array $filters = []): Builder
    {
        $cacheKey = 'locations_with_similar_' . md5(serialize($filters));
        
        $locationIds = $this->cacheWithTags($cacheKey, 300, function () use ($filters) { // Кеш на 5 минут
            // Получаем все негруппированные локации одним запросом
            $query = Location::select('id', 'title', 'title_custom', 'provider_id')
                ->whereNull('location_group_id')
                ->where(function ($q) {
                    // Фильтруем только локации с однословными названиями (без пробелов и "/")
                    $q->whereRaw('LENGTH(title) - LENGTH(REPLACE(title, " ", "")) = 0 AND LENGTH(title) - LENGTH(REPLACE(title, "/", "")) = 0') // title содержит только одно слово
                      ->orWhereRaw('LENGTH(title_custom) - LENGTH(REPLACE(title_custom, " ", "")) = 0 AND LENGTH(title_custom) - LENGTH(REPLACE(title_custom, "/", "")) = 0'); // title_custom содержит только одно слово
                });
            
            // Применяем фильтры
            if (isset($filters['provider_id'])) {
                $query->where('provider_id', $filters['provider_id']);
            }
            
            $ungroupedLocations = $query->get();
            
            $locationsWithSimilar = collect();
            
            // Группируем локации по ключевым словам для более эффективного поиска
            $keywordMap = $this->buildKeywordMap($ungroupedLocations);
            
            foreach ($ungroupedLocations as $location) {
                if ($this->hasSimilarLocationsOptimized($location, $keywordMap)) {
                    $locationsWithSimilar->push($location->id);
                }
            }
            
            return $locationsWithSimilar->toArray();
        });
        
        return Location::query()->whereIn('id', $locationIds);
    }

    /**
     * Получить схожие локации для конкретной локации
     */
    public function getSimilarLocations(Location $location): Collection
    {
        $cacheKey = 'similar_locations_' . $location->id;
        
        return $this->cacheWithTags($cacheKey, 600, function () use ($location) { // Кеш на 10 минут
            $keywords = $location->getAllKeywords();
            
            if (empty($keywords)) {
                return collect();
            }
            
            // Используем более эффективный запрос с использованием индексов
            return Location::query()
                ->select('id', 'title', 'title_custom', 'region_title', 'provider_id')
                ->where('id', '!=', $location->id)
                ->whereNull('location_group_id')
                ->where(function ($query) use ($keywords) {
                    foreach ($keywords as $keyword) {
                        if (strlen($keyword) >= 5) {
                            $query->orWhere('title', 'LIKE', '%' . $keyword . '%')
                                  ->orWhere('title_custom', 'LIKE', '%' . $keyword . '%');
                        }
                    }
                })
                ->limit(10)
                ->get();
        });
    }

    /**
     * Проверить, есть ли у локации схожие локации
     */
    public function hasSimilarLocations(Location $location): bool
    {
        $keywords = $location->getAllKeywords();
        
        if (empty($keywords)) {
            return false;
        }
        
        return Location::query()
            ->where('id', '!=', $location->id)
            ->whereNull('location_group_id')
            ->where(function ($query) use ($keywords) {
                foreach ($keywords as $keyword) {
                    if (strlen($keyword) >= 5) {
                        $query->orWhere('title', 'LIKE', '%' . $keyword . '%')
                              ->orWhere('title_custom', 'LIKE', '%' . $keyword . '%');
                    }
                }
            })
            ->exists();
    }

    /**
     * Создать группу локаций
     */
    public function createLocationGroup(array $data, Location $record): LocationGroup
    {
        return DB::transaction(function () use ($data, $record) {
            $group = LocationGroup::create([
                'name' => $data['group_name'],
                'region' => $record->region_title,
            ]);
            
            // Включаем текущую локацию в список для обновления
            $locationIds = array_merge($data['selected_locations'], [$record->id]);
            
            // Привязываем выбранные локации к группе одним запросом
            Location::whereIn('id', $locationIds)
                ->update(['location_group_id' => $group->id]);
            
            // Очищаем кеш после создания группы
            $this->clearGroupingCache();
            
            // Предварительно кешируем данные для улучшения производительности (асинхронно)
            dispatch(function () {
                $this->warmUpCache();
            })->afterResponse();
            
            return $group;
        });
    }

    /**
     * Создать группу локаций для множественного выбора
     */
    public function createBulkLocationGroup(array $data, Collection $records): LocationGroup
    {
        return DB::transaction(function () use ($data, $records) {
            $group = LocationGroup::create([
                'name' => $data['group_name'],
            ]);
            
            // Привязываем все выбранные локации к группе одним запросом
            $locationIds = $records->pluck('id')->toArray();
            Location::whereIn('id', $locationIds)
                ->update(['location_group_id' => $group->id]);
            
            // Очищаем кеш после создания группы
            $this->clearGroupingCache();
            
            // Предварительно кешируем данные для улучшения производительности (асинхронно)
            dispatch(function () {
                $this->warmUpCache();
            })->afterResponse();
            
            return $group;
        });
    }

    /**
     * Строит карту ключевых слов для оптимизированного поиска
     */
    protected function buildKeywordMap(Collection $locations): array
    {
        $keywordMap = [];
        
        foreach ($locations as $location) {
            $keywords = $location->getAllKeywords();
            
            foreach ($keywords as $keyword) {
                if (strlen($keyword) >= 5) {
                    if (!isset($keywordMap[$keyword])) {
                        $keywordMap[$keyword] = [];
                    }
                    $keywordMap[$keyword][] = $location->id;
                }
            }
        }
        
        return $keywordMap;
    }

    /**
     * Оптимизированная проверка наличия схожих локаций
     */
    protected function hasSimilarLocationsOptimized(Location $location, array $keywordMap): bool
    {
        $keywords = $location->getAllKeywords();
        
        if (empty($keywords)) {
            return false;
        }
        
        // Проверяем пересечения в карте ключевых слов
        foreach ($keywords as $keyword) {
            if (strlen($keyword) >= 5 && isset($keywordMap[$keyword])) {
                $similarIds = $keywordMap[$keyword];
                // Исключаем текущую локацию
                $similarIds = array_filter($similarIds, fn($id) => $id !== $location->id);
                if (!empty($similarIds)) {
                    return true;
                }
            }
        }
        
        return false;
    }

    /**
     * Очищает кеш группировки локаций
     */
    public function clearGroupingCache(): void
    {
        // Используем теги кеша для эффективной очистки (если поддерживается)
        if (Cache::getStore() instanceof \Illuminate\Cache\TaggableStore) {
            Cache::tags(['location_grouping'])->flush();
        } else {
            // Fallback для драйверов, которые не поддерживают теги
            $this->clearKnownCacheKeys();
        }

        // Также очищаем связанные кеши, которые могут быть затронуты группировкой
        $this->clearRelatedCaches();
    }

    /**
     * Очищает связанные кеши после группировки локаций
     */
    protected function clearRelatedCaches(): void
    {
        // Очищаем кеш TicketBookingAggregator, так как группировка локаций влияет на списки from/to
        if (config('cache.default') === 'redis') {
            $redis = Cache::getRedis();
            
            // Паттерны ключей TicketBookingAggregator
            $ticketBookingPatterns = [
                'providers_results*',
                'providers_to_results_*'
            ];

            foreach ($ticketBookingPatterns as $pattern) {
                $keys = $redis->keys($pattern);
                if (!empty($keys)) {
                    $redis->del($keys);
                }
            }
        } else {
            // Для других драйверов кеша очищаем известные ключи TicketBookingAggregator
            $ticketBookingKeys = [
                'providers_results',
                // providers_to_results_* ключи динамические, их сложно очистить без Redis
                // В этом случае они будут обновлены при следующем обращении
            ];

            foreach ($ticketBookingKeys as $key) {
                Cache::forget($key);
            }
        }
    }

    /**
     * Очищает кеш по паттерну
     */
    protected function clearCacheByPattern(string $pattern): void
    {
        // Для Redis можно использовать SCAN, для других драйверов - перебор
        if (config('cache.default') === 'redis') {
            $redis = Cache::getRedis();
            $keys = $redis->keys($pattern);
            if (!empty($keys)) {
                $redis->del($keys);
            }
        } else {
            // Для других драйверов кеша очищаем только известные ключи
            // Используем более селективную очистку вместо полной очистки кеша
            $this->clearKnownCacheKeys();
        }
    }

    /**
     * Очищает только известные ключи кеша LocationGroupingService
     */
    protected function clearKnownCacheKeys(): void
    {
        // Список известных ключей кеша, которые нужно очистить
        $knownKeys = [
            'grouping_stats',
            'all_locations_for_grouping',
            'location_groups_regions',
            'location_groups_countries',
        ];

        // Очищаем известные ключи
        foreach ($knownKeys as $key) {
            Cache::forget($key);
        }

        // Для ключей с динамическими частями используем более умную очистку
        // Очищаем кеш поиска локаций (может содержать различные запросы)
        $this->clearDynamicCacheKeys();
    }

    /**
     * Очищает динамические ключи кеша
     */
    protected function clearDynamicCacheKeys(): void
    {
        // Получаем все ключи кеша и фильтруем только те, что относятся к LocationGroupingService
        if (config('cache.default') === 'redis') {
            $redis = Cache::getRedis();
            
            // Паттерны ключей LocationGroupingService
            $patterns = [
                'locations_with_similar_*',
                'similar_locations_*',
                'location_keywords_*',
                'location_all_keywords_*',
                'location_search_*',
                'grouping_recommendations_*'
            ];

            foreach ($patterns as $pattern) {
                $keys = $redis->keys($pattern);
                if (!empty($keys)) {
                    $redis->del($keys);
                }
            }
        }
        // Для других драйверов кеша оставляем как есть - они не поддерживают поиск по паттерну
        // В этом случае очистка будет менее эффективной, но не будет затрагивать весь кеш
    }

    /**
     * Получить статистику группировки
     */
    public function getGroupingStats(): array
    {
        $cacheKey = 'grouping_stats';
        
        return $this->cacheWithTags($cacheKey, 1800, function () { // Кеш на 30 минут
            $totalLocations = Location::count();
            $groupedLocations = Location::whereNotNull('location_group_id')->count();
            $ungroupedLocations = $totalLocations - $groupedLocations;
            $totalGroups = LocationGroup::count();
            
            $locationsWithSimilar = Location::whereNull('location_group_id')
                ->where(function ($q) {
                    // Фильтруем только локации с однословными названиями (без пробелов и "/")
                    $q->whereRaw('LENGTH(title) - LENGTH(REPLACE(title, " ", "")) = 0 AND LENGTH(title) - LENGTH(REPLACE(title, "/", "")) = 0') // title содержит только одно слово
                      ->orWhereRaw('LENGTH(title_custom) - LENGTH(REPLACE(title_custom, " ", "")) = 0 AND LENGTH(title_custom) - LENGTH(REPLACE(title_custom, "/", "")) = 0'); // title_custom содержит только одно слово
                })
                ->get()
                ->filter(fn($location) => $this->hasSimilarLocations($location))
                ->count();
            
            return [
                'total_locations' => $totalLocations,
                'grouped_locations' => $groupedLocations,
                'ungrouped_locations' => $ungroupedLocations,
                'total_groups' => $totalGroups,
                'locations_with_similar' => $locationsWithSimilar,
                'grouping_percentage' => $totalLocations > 0 ? round(($groupedLocations / $totalLocations) * 100, 2) : 0,
            ];
        });
    }

    /**
     * Оптимизированный поиск локаций с использованием полнотекстового поиска
     */
    public function searchLocations(string $query, int $limit = 10): Collection
    {
        $cacheKey = 'location_search_' . md5($query) . '_' . $limit;
        
        return $this->cacheWithTags($cacheKey, 300, function () use ($query, $limit) { // Кеш на 5 минут
            $searchQuery = Location::query()
                ->select('id', 'title', 'title_custom', 'region_title', 'provider_id')
                ->whereNull('location_group_id')
                ->where(function ($q) {
                    // Фильтруем только локации с однословными названиями (без пробелов и "/")
                    $q->whereRaw('LENGTH(title) - LENGTH(REPLACE(title, " ", "")) = 0 AND LENGTH(title) - LENGTH(REPLACE(title, "/", "")) = 0') // title содержит только одно слово
                      ->orWhereRaw('LENGTH(title_custom) - LENGTH(REPLACE(title_custom, " ", "")) = 0 AND LENGTH(title_custom) - LENGTH(REPLACE(title_custom, "/", "")) = 0'); // title_custom содержит только одно слово
                });
            
            // Используем полнотекстовый поиск если доступен
            if (DB::getDriverName() === 'mysql') {
                $searchQuery->whereRaw('MATCH(title, title_custom) AGAINST(? IN BOOLEAN MODE)', [$query]);
            } elseif (DB::getDriverName() === 'pgsql') {
                $searchQuery->whereRaw('to_tsvector(\'russian\', title) @@ plainto_tsquery(\'russian\', ?)', [$query])
                           ->orWhereRaw('to_tsvector(\'russian\', title_custom) @@ plainto_tsquery(\'russian\', ?)', [$query]);
            } else {
                // Fallback на обычный LIKE поиск
                $searchQuery->where(function ($q) use ($query) {
                    $q->where('title', 'LIKE', '%' . $query . '%')
                      ->orWhere('title_custom', 'LIKE', '%' . $query . '%');
                });
            }
            
            return $searchQuery->limit($limit)->get();
        });
    }

    /**
     * Получить рекомендации по группировке на основе анализа ключевых слов
     */
    public function getGroupingRecommendations(int $limit = 20): Collection
    {
        $cacheKey = 'grouping_recommendations_' . $limit;
        
        return $this->cacheWithTags($cacheKey, 1800, function () use ($limit) { // Кеш на 30 минут
            // Получаем все негруппированные локации с однословными названиями
            $ungroupedLocations = Location::select('id', 'title', 'title_custom', 'region_title', 'provider_id')
                ->whereNull('location_group_id')
                ->where(function ($q) {
                    // Фильтруем только локации с однословными названиями (без пробелов и "/")
                    $q->whereRaw('LENGTH(title) - LENGTH(REPLACE(title, " ", "")) = 0 AND LENGTH(title) - LENGTH(REPLACE(title, "/", "")) = 0') // title содержит только одно слово
                      ->orWhereRaw('LENGTH(title_custom) - LENGTH(REPLACE(title_custom, " ", "")) = 0 AND LENGTH(title_custom) - LENGTH(REPLACE(title_custom, "/", "")) = 0'); // title_custom содержит только одно слово
                })
                ->get();
            
            $recommendations = collect();
            $processed = [];
            
            foreach ($ungroupedLocations as $location) {
                if (in_array($location->id, $processed)) {
                    continue;
                }
                
                $similar = $this->getSimilarLocations($location);
                if ($similar->count() >= 2) { // Минимум 2 локации для группировки
                    $recommendations->push([
                        'main_location' => $location,
                        'similar_locations' => $similar,
                        'total_count' => $similar->count() + 1,
                        'keywords' => $location->getAllKeywords(),
                    ]);
                    
                    // Помечаем все схожие локации как обработанные
                    $processed = array_merge($processed, $similar->pluck('id')->toArray(), [$location->id]);
                }
            }
            
            return $recommendations->sortByDesc('total_count')->take($limit);
        });
    }

    /**
     * Кеширует данные с поддержкой тегов (если доступно)
     */
    protected function cacheWithTags(string $key, int $ttl, callable $callback)
    {
        // Проверяем, поддерживает ли драйвер кеша теги
        if (Cache::getStore() instanceof \Illuminate\Cache\TaggableStore) {
            return Cache::tags(['location_grouping'])->remember($key, $ttl, $callback);
        } else {
            // Fallback для драйверов без поддержки тегов
            return Cache::remember($key, $ttl, $callback);
        }
    }

    /**
     * Предварительно кеширует часто используемые данные после группировки
     */
    public function warmUpCache(): void
    {
        try {
            // Кешируем статистику группировки
            $this->getGroupingStats();
            
            // Кешируем популярные поисковые запросы
            $popularQueries = ['москва', 'санкт-петербург', 'екатеринбург', 'новосибирск', 'казань'];
            foreach ($popularQueries as $query) {
                $this->searchLocations($query, 10);
            }
            
            // Кешируем рекомендации по группировке
            $this->getGroupingRecommendations(20);
            
        } catch (\Exception $e) {
            // Логируем ошибку, но не прерываем выполнение
            Log::warning('Ошибка при предварительном кешировании LocationGroupingService: ' . $e->getMessage());
        }
    }
}
