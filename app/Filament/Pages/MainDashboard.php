<?php

namespace App\Filament\Pages;

use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Filament\Widgets\StatsOverview;

class MainDashboard extends \Filament\Pages\Dashboard
{
    protected static ?string $title = 'Статистика';
    protected static ?int $navigationSort = -20;

    protected function getHeaderWidgets(): array
    {
        return [
            // StatsOverview::class,
            // TicketsChart::class,
        ];
    }

}