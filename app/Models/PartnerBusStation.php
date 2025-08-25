<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class PartnerBusStation extends Model
{
    use SoftDeletes;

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

}
