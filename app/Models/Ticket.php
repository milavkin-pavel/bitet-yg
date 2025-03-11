<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    protected $guarded = [];
    
    protected $attributes = [
        "flagAirConditioner" => 0,
        "flagTV" => 0,
        "flagSeatsShiftedSide" => 0,
        "flagSteward" => 0,
        "flagWC" => 0,
    ];

    /**
     * @return HasMany<TicketPassenger,Ticket>
     */
    public function passengers(): HasMany{
        return $this->hasMany(TicketPassenger::class);
    }
    
    /**
     * @return BelongsTo<User,Ticket>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}
