<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
}
