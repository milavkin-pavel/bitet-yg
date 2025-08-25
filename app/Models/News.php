<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class News extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'content',
        'news_date',
        'images',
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
     * Получить полный URL-путь для новости
     */
    public function getUrlAttribute(): string
    {
        return route('news-item', [
            'id' => $this->id,
            'slug' => $this->slug
        ]);
    }


}
