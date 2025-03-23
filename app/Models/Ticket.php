<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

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

    public function getExtraChargeMultiFactor()
    {
        return 1 + ($this->extra_charge_ticket / 100);
    }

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

    public function getDepartCarbon(): Carbon
    {
        return new Carbon("{$this->departDate} {$this->departTime}:00");
    }

}
