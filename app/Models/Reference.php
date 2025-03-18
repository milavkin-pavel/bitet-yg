<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Arr;

class Reference extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'title',
        'content',
        'show_at_home_page',
    ];

    protected $casts = [
        'show_at_home_page' => 'boolean',
    ];

    public function getWrappedContent()
    {
        $contentArr = explode("\n", $this->content);
        $contentArr = Arr::map($contentArr, fn ($v, $k) => "<p>{$v}</p>" );
        return implode("", $contentArr);
    }

}
