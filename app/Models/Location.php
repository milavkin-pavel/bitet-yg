<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;

class Location extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'title_custom',
        'region_title',
        'address',
        'api_location_id',
        'provider_id',
        'location_group_id',
        'is_from',
    ];

    protected $casts = [
        'is_from' => 'boolean',
    ];

    // Добавляем атрибут в массив appends для автоматического включения в JSON
    protected $appends = ['display_name', 'provider_name', 'display_name_with_provider'];

    /**
     * Получить название провайдера
     */
    protected function providerName(): Attribute
    {
        return Attribute::make(
            get: function () {
                $busStations = config('app.bus_stations', []);
                return $busStations[$this->provider_id]['name'] ?? 'Неизвестный провайдер';
            }
        );
    }

    /**
     * Получить отображаемое название автовокзала
     */
    protected function displayName(): Attribute
    {
        return Attribute::make(
            get: fn () => !empty($this->title_custom) 
                ? $this->title_custom . ', ' . $this->region_title 
                : $this->title
        );
    }

    /**
     * Получить отображаемое название автовокзала с провайдером
     */
    protected function displayNameWithProvider(): Attribute
    {
        return Attribute::make(
            get: function () {
                $locationName = !empty($this->title_custom) 
                    ? $this->title_custom 
                    : $this->title;
                
                $providerName = $this->provider_name;
                
                return $locationName . ' [' . $providerName . ']';
            }
        );
    }

    /**
     * Получить группу автовокзалов, к которой принадлежит этот автовокзал
     */
    public function locationGroup(): BelongsTo
    {
        return $this->belongsTo(LocationGroup::class, 'location_group_id');
    }

    /**
     * Получить группы автовокзалов (алиас для locationGroup для совместимости)
     */
    public function locationGroups(): BelongsTo
    {
        return $this->locationGroup();
    }

    /**
     * Получить схожие локации на основе ключевых слов
     */
    public function similarLocations()
    {
        $keywords = $this->extractKeywords($this->title);
        $keywords = array_merge($keywords, $this->extractKeywords($this->title_custom));
        $keywords = array_unique($keywords);
        
        if (empty($keywords)) {
            return Location::query()->whereRaw('1 = 0'); // Возвращаем пустой запрос
        }
        
        return Location::query()
            ->where('id', '!=', $this->id)
            ->whereNull('location_group_id')
            ->where(function ($query) use ($keywords) {
                foreach ($keywords as $keyword) {
                    if (strlen($keyword) > 2) {
                        $query->orWhere('title', 'LIKE', '%' . $keyword . '%')
                              ->orWhere('title_custom', 'LIKE', '%' . $keyword . '%');
                    }
                }
            });
    }

    /**
     * Извлечь ключевые слова из текста с кешированием
     */
    public function extractKeywords(?string $text): array
    {
        if (empty($text)) {
            return [];
        }
        
        $cacheKey = 'location_keywords_' . md5($text);
        
        return Cache::remember($cacheKey, 3600, function () use ($text) { // Кеш на 1 час
            // Убираем лишние символы и разбиваем на слова
            $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);
            $words = preg_split('/\s+/', $text);
            
            // Фильтруем слова
            $keywords = array_filter($words, function ($word) {
                return strlen($word) >= 5 && !in_array(strtolower($word), ['авто', 'вокзал', 'станция', 'автобус']);
            });
            
            return array_values($keywords);
        });
    }

    /**
     * Получить все ключевые слова локации с кешированием
     */
    public function getAllKeywords(): array
    {
        $cacheKey = 'location_all_keywords_' . $this->id;
        
        return Cache::remember($cacheKey, 3600, function () { // Кеш на 1 час
            $keywords = $this->extractKeywords($this->title);
            $keywords = array_merge($keywords, $this->extractKeywords($this->title_custom));
            return array_unique($keywords);
        });
    }
}
