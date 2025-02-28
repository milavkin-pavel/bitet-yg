<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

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

}
