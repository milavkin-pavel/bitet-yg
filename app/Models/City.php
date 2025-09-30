<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

class City extends Model
{
    protected $fillable = [
        'name',
        'region',
        'country',
        'timezone',
        'latitude',
        'longitude',
        'is_active',
        'description',
        'seo_title',
        'seo_description',
        'yandex_map_script',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    /**
     * Получить группы локаций, связанные с этим городом
     */
    public function locationGroups(): BelongsToMany
    {
        return $this->belongsToMany(LocationGroup::class, 'city_location_group');
    }

    /**
     * Получить все локации через группы локаций
     */
    public function locations()
    {
        return $this->hasManyThrough(
            Location::class,
            LocationGroup::class,
            'id', // Foreign key on location_groups table
            'location_group_id', // Foreign key on locations table
            'id', // Local key on cities table
            'id' // Local key on location_groups table
        )->whereHas('locationGroup', function ($query) {
            $query->whereHas('cities', function ($cityQuery) {
                $cityQuery->where('cities.id', $this->id);
            });
        });
    }

    /**
     * Scope для активных городов
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope для поиска по названию
     */
    public function scopeByName($query, $name)
    {
        return $query->where('name', 'like', "%{$name}%");
    }

    /**
     * Scope для поиска по региону
     */
    public function scopeByRegion($query, $region)
    {
        return $query->where('region', 'like', "%{$region}%");
    }
}
