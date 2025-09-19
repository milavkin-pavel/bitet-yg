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
        'seo_title',
        'seo_description',
        'address',
        'phone',
        'working_hours',
        'how_to_get',
        'description',
    ];

    /**
     * Получить все автовокзалы, принадлежащие этой группе
     */
    public function locations(): HasMany
    {
        return $this->hasMany(Location::class);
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
}
