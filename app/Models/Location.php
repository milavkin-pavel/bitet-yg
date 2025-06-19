<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Location extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'title',
        'title_custom',
        'region_title',
        'api_location_id',
        'provider_id',
    ];

}
