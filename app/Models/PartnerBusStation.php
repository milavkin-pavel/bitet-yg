<?php

namespace App\Models;

use App\Traits\HasImages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class PartnerBusStation extends Model
{
    use SoftDeletes, HasImages;

    protected $fillable = [
    	'title',
        'images',
        'content',
        'seo_title',
        'seo_description',
    ];

    protected $casts = [
        'images' => 'array',
    ];

    protected $attributes = [
        'images' => '[]',
    ];

    /**
     * Получить slug из title без сохранения в БД
     */
    public function getSlugAttribute(): string
    {
        return Str::slug(Str::transliterate($this->title));
    }

    /**
     * Получить полный URL-путь для партнерской станции
     */
    public function getUrlAttribute(): string
    {
        return route('partner-station', [
            'id' => $this->id,
            'slug' => $this->slug
        ]);
    }

    // Scope для загрузки первого изображения
    public function scopeWithFirstImage($query)
    {
        return $query->addSelect([
            'first_image_path' => \App\Models\Image::select('path')
                ->whereColumn('imageable_id', 'partner_bus_stations.id')
                ->where('imageable_type', self::class)
                ->orderBy('order')
                ->limit(1)
        ]);
    }


}
