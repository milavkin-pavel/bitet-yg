<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class YooNotification extends Controller
{
    
    public function __invoke()
    {
        Log::debug( var_export(request()->post(), true) );

        return response()->json(["status" => "ok"]);
    }

}
