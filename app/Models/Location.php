<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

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
    protected $appends = ['display_name'];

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
     * Получить группу автовокзалов, к которой принадлежит этот автовокзал
     */
    public function locationGroup(): BelongsTo
    {
        return $this->belongsTo(LocationGroup::class, 'location_group_id');
    }
}
