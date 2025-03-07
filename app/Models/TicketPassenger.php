<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketPassenger extends Model
{
    
    protected $casts = [
        "listBaggage" => "array",
    ];

}
