<?php
namespace App\Services\ImageCompress;

use Illuminate\Support\Facades\Facade;

class ImageCompressFacade  extends Facade{

    protected static function getFacadeAccessor(): string
    {
        return 'image_compress';
    }

}