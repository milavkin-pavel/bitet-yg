<?php

namespace App\Filament\Widgets;

use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Filament\Widgets\ChartWidget;

class TicketsChart extends ChartWidget
{
	protected static ?string $heading = 'Динамика продаж';
    protected static ?string $pollingInterval = null;
    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $dates = collect(CarbonPeriod::create(now()->subDays(6), now()))
            ->map(fn($date) => $date->format('Y-m-d'));

        $tickets = Ticket::where('created_at', '>=', now()->subDays(7))
            ->where('status', '=', 'Оплачен')
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->pluck('count', 'date');

        $users = User::where('created_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->pluck('count', 'date');

        // Заполнение отсутствующих дат нулями
        $ticketsData = $dates->map(fn($date) => $tickets[$date] ?? 0);
        $usersData = $dates->map(fn($date) => $users[$date] ?? 0);

        return [
            'datasets' => [
                [
                    'label' => 'Билеты',
                    'data' => $ticketsData,
                    'borderColor' => '#6366f1',
                    'backgroundColor' => '#6366f1',
                    'tension' => 0.4,
                ],
                [
                    'label' => 'Пользователи',
                    'data' => $usersData,
                    'borderColor' => '#10b981',
                    'backgroundColor' => '#10b981',
                    'tension' => 0.4,
                ],
            ],
            'labels' => $dates->map(fn($date) => Carbon::parse($date)->format('d M'))->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
    	
}