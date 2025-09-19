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
}
