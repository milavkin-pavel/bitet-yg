<?php

namespace App\Traits;

use App\Models\Image;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasImages
{
    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable')
                    ->orderBy('order');
    }

    public function firstImage(): ?Image
    {
        return $this->images()->first();
    }

    public function getFirstImageUrlAttribute(): ?string
    {
        $firstImage = $this->firstImage();
        return $firstImage ? $firstImage->url : null;
    }
}