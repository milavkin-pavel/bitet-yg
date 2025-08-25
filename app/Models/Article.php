<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Article extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'title',
        'content',
        'images',
        'seo_title',
        'seo_description',
    ];

    protected $casts = [
        'images' => 'array',
    ];

    public function getSlugAttribute(): string
    {
        return Str::slug(Str::transliterate($this->title));
    }

    /**
     * Получить полный URL-путь для статьи
     */
    public function getUrlAttribute(): string
    {
        return route('article', [
            'id' => $this->id,
            'slug' => $this->slug
        ]);
    }
}