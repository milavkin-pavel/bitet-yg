<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    
    public function passengers(){
        return $this->hasMany(TicketPassenger::class);
    }

}
