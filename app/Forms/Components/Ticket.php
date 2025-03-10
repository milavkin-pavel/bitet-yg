<?php

namespace App\Forms\Components;

use Filament\Forms\Components\Component;

class Ticket extends Component
{
    protected string $view = 'forms.components.ticket';

    public static function make(): static
    {
        return app(static::class);
    }
}
