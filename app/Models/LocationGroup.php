<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class LocationGroup extends Model
{
    protected $fillable = [
        'name',
        'region',
        'country',
        'seo_title',
        'seo_description',
        'address',
        'phone',
        'working_hours',
        'how_to_get',
        'description',
        'yandex_map_script',
    ];

    protected $casts = [
        'location_ids' => 'array',
    ];

    protected $appends = ['location_ids'];

    /**
     * Получить все автовокзалы, принадлежащие этой группе
     */
    public function locations(): HasMany
    {
        return $this->hasMany(Location::class, 'location_group_id');
    }

    /**
     * Получить города, связанные с этой группой локаций
     */
    public function cities(): BelongsToMany
    {
        return $this->belongsToMany(City::class, 'city_location_group');
    }

    /**
     * Получить slug из name без сохранения в БД
     */
    public function getSlugAttribute(): string
    {
        return Str::slug(Str::transliterate($this->name));
    }

    /**
     * Получить полный URL-путь для группы локаций
     */
    public function getUrlAttribute(): string
    {
        return route('location-group.detail', [
            'id' => $this->id,
            'slug' => $this->slug
        ]);
    }

    /**
     * Получить location_ids для формы
     */
    public function getLocationIdsAttribute(): array
    {
        return $this->locations->pluck('id')->toArray();
    }

    /**
     * Установить location_ids и обновить связи
     */
    public function setLocationIdsAttribute(array $locationIds): void
    {
        // Сначала убираем все связи
        \App\Models\Location::where('location_group_id', $this->id)->update(['location_group_id' => null]);
        
        // Затем устанавливаем новые связи
        if (!empty($locationIds)) {
            \App\Models\Location::whereIn('id', $locationIds)->update(['location_group_id' => $this->id]);
        }
    }
}
