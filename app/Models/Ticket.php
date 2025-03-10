<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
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
