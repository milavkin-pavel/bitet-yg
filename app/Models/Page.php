<?php

namespace App\Models;

use App\Traits\HasImages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    use SoftDeletes, HasImages;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'description',
        'images',
        'seo_title',
        'seo_description',
    ];

    protected $casts = [
        'images' => 'array',
    ];

    protected $attributes = [
        'images' => '[]',
    ];

    // Scope для загрузки первого изображения
    public function scopeWithFirstImage($query)
    {
        return $query->addSelect([
            'first_image_path' => \App\Models\Image::select('path')
                ->whereColumn('imageable_id', 'pages.id')
                ->where('imageable_type', self::class)
                ->orderBy('order')
                ->limit(1)
        ]);
    }


}
