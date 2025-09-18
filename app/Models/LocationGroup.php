<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class LocationGroup extends Model
{
    protected $fillable = [
        'name',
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
}
