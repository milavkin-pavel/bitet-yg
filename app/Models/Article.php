<?php

namespace App\Models;

use App\Traits\HasImages;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Carbon\Carbon;

/**
 * Модель статьи
 * 
 * @property int $id
 * @property string $title
 * @property string $content
 * @property array $images
 * @property string|null $seo_title
 * @property string|null $seo_description
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon|null $deleted_at
 * 
 * @property-read string $slug
 * @property-read string $url
 * @property-read string|null $first_image_url
 * @property-read string $excerpt
 * @property-read string $reading_time
 */
class Article extends Model
{
    use SoftDeletes, HasFactory, HasImages;

    /**
     * Поля, которые можно массово заполнять
     */
    protected $fillable = [
        'title',
        'content',
        'images',
        'seo_title',
        'seo_description',
    ];

    /**
     * Приведение типов атрибутов
     */
    protected $casts = [
        'images' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Значения по умолчанию для атрибутов
     */
    protected $attributes = [
        'images' => '[]',
    ];

    /**
     * Получить slug статьи на основе заголовка
     */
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

    /**
     * Получить краткое описание статьи (первые 150 символов)
     */
    public function getExcerptAttribute(): string
    {
        $content = strip_tags($this->content);
        return Str::limit($content, 150, '...');
    }

    /**
     * Получить примерное время чтения статьи
     */
    public function getReadingTimeAttribute(): string
    {
        $wordCount = str_word_count(strip_tags($this->content));
        $readingTime = ceil($wordCount / 200); // 200 слов в минуту
        
        return $readingTime . ' мин. чтения';
    }

    /**
     * Scope для поиска статей по заголовку
     */
    public function scopeSearchByTitle($query, string $title)
    {
        return $query->where('title', 'like', "%{$title}%");
    }

    /**
     * Scope для получения опубликованных статей
     */
    public function scopePublished($query)
    {
        return $query->whereNull('deleted_at');
    }

    /**
     * Scope для получения последних статей
     */
    public function scopeLatest($query, int $limit = 10)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    /**
     * Scope для получения популярных статей (по количеству изображений)
     */
    public function scopePopular($query, int $limit = 5)
    {
        return $query->orderByRaw('JSON_LENGTH(images) DESC')
                    ->limit($limit);
    }
}