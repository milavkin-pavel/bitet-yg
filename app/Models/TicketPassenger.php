<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketPassenger extends Model
{
    protected $guarded = [];
    
    protected $casts = [
        "listBaggage" => "array",
    ];

    /**
     * Получить билет, к которому относится пассажир
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }
    
    /**
     * Получить полное имя пассажира
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->family} {$this->name} {$this->otchestvo}";
    }
    
    /**
     * Получить общую стоимость билета с учетом багажа и сервисного сбора
     */
    public function getTotalPriceAttribute(): float
    {
        return $this->price + ($this->priceBaggage ?: 0) + ($this->priceServiceCharge ?: 0);
    }

}
