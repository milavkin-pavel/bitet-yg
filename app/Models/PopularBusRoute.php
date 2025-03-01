<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PopularBusRoute extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'images',
        'from_location_id',
        'to_location_id',
        'price',
    ];

    protected $casts = [
        'images' => 'array',
    ];

    public function fromLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'from_location_id');
    }

    public function toLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'to_location_id');
    }

}
