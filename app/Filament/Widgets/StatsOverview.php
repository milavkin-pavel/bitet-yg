<?php

namespace App\Filament\Widgets;

use App\Models\Ticket;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class StatsOverview extends BaseWidget
{
    protected static ?string $component = 'stats-overview';
    
    protected function getStats(): array
    {
        $weekStart = Carbon::now()->subDays(7);

        return [
            Stat::make('Билетов за неделю', Ticket::where('created_at', '>=', $weekStart)->count())
                ->description('+7% за последнюю неделю')
                ->descriptionIcon('heroicon-o-ticket')
                ->color('primary')
                ->chart([7, 2, 5, 8, 3, 10, 15])
                ->extraAttributes(['class' => 'bg-gradient-to-r from-indigo-50 to-purple-50']),

            Stat::make('Новых пользователей', User::where('created_at', '>=', $weekStart)->count())
                ->description('+12% за неделю')
                ->descriptionIcon('heroicon-o-user-plus')
                ->color('success')
                ->chart([3, 5, 2, 10, 4, 8, 12])
                ->extraAttributes(['class' => 'bg-gradient-to-r from-green-50 to-emerald-50']),

            Stat::make('Сумма продаж', number_format(Ticket::where('created_at', '>=', $weekStart)->sum('price'), 2) . ' ₽')
                ->description('+23% к прошлой неделе')
                ->descriptionIcon('heroicon-o-currency-dollar')
                ->color('warning')
                ->chart([10, 15, 8, 20, 12, 25, 30])
                ->extraAttributes(['class' => 'bg-gradient-to-r from-amber-50 to-orange-50']),
        ];
    }
}