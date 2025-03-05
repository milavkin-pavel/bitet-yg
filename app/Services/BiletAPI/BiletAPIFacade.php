<?php
namespace App\Services\BiletAPI;

use Illuminate\Support\Facades\Facade;

/**
 * BiletAPIFacade
 *
 * @method static array from() Get from locations
 * @method static array to() Get to locations
 * @method static array gettrip() Get trips
 */
class BiletAPIFacade  extends Facade{

    protected static function getFacadeAccessor(): string
    {
        return 'bilet_api';
    }

}