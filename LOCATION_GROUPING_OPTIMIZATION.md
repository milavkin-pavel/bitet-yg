# Оптимизация группировки локаций

## Обзор оптимизаций

Были проведены комплексные оптимизации для улучшения производительности функций группировки локаций в системе автовокзалов.

## Основные проблемы, которые были решены

### 1. N+1 проблема
**Проблема**: В оригинальном коде для каждой локации выполнялся отдельный запрос к БД для поиска схожих локаций.

**Решение**: 
- Создан `LocationGroupingService` с оптимизированными методами
- Реализована карта ключевых слов для группового поиска
- Добавлено кеширование результатов

### 2. Отсутствие индексов
**Проблема**: Запросы поиска по `LIKE '%keyword%'` не могли использовать индексы.

**Решение**:
- Добавлены индексы для полей `title`, `title_custom`, `location_group_id`
- Созданы составные индексы для оптимизации сложных запросов
- Добавлены полнотекстовые индексы для MySQL и PostgreSQL

### 3. Избыточные вычисления
**Проблема**: Ключевые слова извлекались многократно для одних и тех же локаций.

**Решение**:
- Добавлено кеширование извлечения ключевых слов
- Создан метод `getAllKeywords()` с кешированием
- Реализована карта ключевых слов для группового анализа

## Реализованные оптимизации

### 1. Индексы базы данных

```sql
-- Основные индексы
CREATE INDEX idx_locations_group_id ON locations(location_group_id);
CREATE INDEX idx_locations_title ON locations(title);
CREATE INDEX idx_locations_title_custom ON locations(title_custom);
CREATE INDEX idx_locations_provider ON locations(provider_id);

-- Составные индексы
CREATE INDEX idx_locations_group_title ON locations(location_group_id, title);
CREATE INDEX idx_locations_group_provider_title ON locations(location_group_id, provider_id, title);

-- Полнотекстовые индексы (MySQL)
ALTER TABLE locations ADD FULLTEXT(title, title_custom);
ALTER TABLE location_groups ADD FULLTEXT(name, region, country);
```

### 2. Кеширование

#### Уровни кеширования:
- **Ключевые слова локаций**: 1 час
- **Схожие локации**: 10 минут  
- **Список локаций с похожими**: 5 минут
- **Статистика группировки**: 30 минут
- **Опции фильтров**: 1 час

#### Ключи кеша:
```php
'location_keywords_' . md5($text)
'similar_locations_' . $location->id
'locations_with_similar_' . md5(serialize($filters))
'grouping_stats'
'all_locations_for_grouping'
```

### 3. Оптимизированные запросы

#### До оптимизации:
```php
// N+1 проблема - отдельный запрос для каждой локации
foreach ($locations as $location) {
    $similar = Location::where('title', 'LIKE', '%keyword%')->get();
}
```

#### После оптимизации:
```php
// Один запрос с картой ключевых слов
$keywordMap = $this->buildKeywordMap($locations);
foreach ($locations as $location) {
    $similar = $this->hasSimilarLocationsOptimized($location, $keywordMap);
}
```

### 4. Транзакции и атомарность

```php
DB::transaction(function () use ($data, $record) {
    $group = LocationGroup::create($data);
    Location::whereIn('id', $locationIds)
        ->update(['location_group_id' => $group->id]);
});
```

## Новые возможности

### 1. LocationGroupingService

Централизованный сервис для работы с группировкой локаций:

```php
// Получение локаций с похожими
$locations = $groupingService->getLocationsWithSimilar($filters);

// Поиск схожих локаций
$similar = $groupingService->getSimilarLocations($location);

// Создание группы
$group = $groupingService->createLocationGroup($data, $location);

// Статистика
$stats = $groupingService->getGroupingStats();
```

### 2. Команды Artisan

```bash
# Очистка кеша группировки
php artisan location-grouping:clear-cache

# Просмотр статистики
php artisan location-grouping:stats
```

### 3. Полнотекстовый поиск

Поддержка полнотекстового поиска для MySQL и PostgreSQL:

```php
// MySQL
MATCH(title, title_custom) AGAINST(? IN BOOLEAN MODE)

// PostgreSQL  
to_tsvector('russian', title) @@ plainto_tsquery('russian', ?)
```

## Ожидаемые улучшения производительности

### 1. Время загрузки страницы группировки
- **До**: 5-15 секунд (в зависимости от количества локаций)
- **После**: 1-3 секунды

### 2. Поиск схожих локаций
- **До**: 200-500ms на локацию
- **После**: 10-50ms (с кешированием)

### 3. Создание групп
- **До**: 1-3 секунды
- **После**: 200-500ms

### 4. Использование памяти
- **До**: Высокое (N+1 запросы)
- **После**: Оптимизированное (кеширование, индексы)

## Мониторинг и обслуживание

### 1. Очистка кеша
```php
// Программная очистка
app(LocationGroupingService::class)->clearGroupingCache();

// Команда Artisan
php artisan location-grouping:clear-cache
```

### 2. Мониторинг производительности
```php
// Статистика группировки
$stats = app(LocationGroupingService::class)->getGroupingStats();
```

### 3. Рекомендации по группировке
```php
$recommendations = $groupingService->getGroupingRecommendations(20);
```

## Рекомендации по дальнейшему развитию

1. **Мониторинг**: Добавить логирование медленных запросов
2. **Индексы**: Регулярно анализировать использование индексов
3. **Кеш**: Настроить Redis для продакшена
4. **Алгоритмы**: Рассмотреть использование машинного обучения для улучшения алгоритма поиска схожих локаций
5. **API**: Создать API endpoints для внешнего доступа к функциям группировки

## Файлы, которые были изменены

- `app/Filament/Pages/LocationGroupingPage.php` - Основная страница группировки
- `app/Filament/Resources/LocationGroupResource.php` - Ресурс групп локаций  
- `app/Models/Location.php` - Модель локации с кешированием
- `app/Services/LocationGroupingService.php` - Новый сервис (создан)
- `app/Console/Commands/ClearLocationGroupingCache.php` - Команда очистки кеша (создана)
- `app/Console/Commands/LocationGroupingStats.php` - Команда статистики (создана)
- `database/migrations/2025_09_19_204547_add_indexes_for_location_grouping_optimization.php` - Индексы (создана)
- `database/migrations/2025_09_19_204953_add_fulltext_indexes_for_location_search.php` - Полнотекстовые индексы (создана)
