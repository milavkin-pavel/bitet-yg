<?php

namespace App\Filament\Widgets;

use App\Models\Ticket;
use App\Models\User;
use Carbon\CarbonPeriod;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        // Периоды для сравнения
        $currentWeekStart = now()->subDays(7);
        $previousWeekStart = now()->subDays(14);
        $currentWeekEnd = now()->subDays(1);

        // Данные по билетам
        $currentTickets = Ticket::where('status', '=', 'Оплачен')
            ->whereBetween('created_at', [$currentWeekStart, $currentWeekEnd])->count();
        $previousTickets = Ticket::where('status', '=', 'Оплачен')
            ->whereBetween('created_at', [$previousWeekStart, $currentWeekStart])->count();
        $ticketsChange = $this->calculatePercentageChange($currentTickets, $previousTickets);

        // Данные по пользователям
        $currentUsers = User::whereBetween('created_at', [$currentWeekStart, $currentWeekEnd])->count();
        $previousUsers = User::whereBetween('created_at', [$previousWeekStart, $currentWeekStart])->count();
        $usersChange = $this->calculatePercentageChange($currentUsers, $previousUsers);

        // Данные по суммам
        $currentAmount = Ticket::where('status', '=', 'Оплачен')
            ->whereBetween('created_at', [$currentWeekStart, $currentWeekEnd])->sum('price');
        $previousAmount = Ticket::where('status', '=', 'Оплачен')
            ->whereBetween('created_at', [$previousWeekStart, $currentWeekStart])->sum('price');
        $amountChange = $this->calculatePercentageChange($currentAmount, $previousAmount);

        // Генерация данных для графиков
        $ticketsChartData = $this->getChartData(Ticket::class);
        $usersChartData = $this->getChartData(User::class);

        return [
            Stat::make('Билетов за неделю', $currentTickets)
                ->description($this->formatPercentageChange($ticketsChange))
                ->descriptionIcon($this->getChangeIcon($ticketsChange))
                ->color($this->getChangeColor($ticketsChange))
                ->chart($ticketsChartData)
                ->extraAttributes(['class' => 'bg-gradient-to-r from-indigo-50 to-purple-50']),

            Stat::make('Новых пользователей', $currentUsers)
                ->description($this->formatPercentageChange($usersChange))
                ->descriptionIcon($this->getChangeIcon($usersChange))
                ->color($this->getChangeColor($usersChange))
                ->chart($usersChartData)
                ->extraAttributes(['class' => 'bg-gradient-to-r from-green-50 to-emerald-50']),

            Stat::make('Сумма продаж', number_format($currentAmount, 2) . ' ₽')
                ->description($this->formatPercentageChange($amountChange))
                ->descriptionIcon($this->getChangeIcon($amountChange))
                ->color($this->getChangeColor($amountChange))
                ->chart($this->getAmountChartData())
                ->extraAttributes(['class' => 'bg-gradient-to-r from-amber-50 to-orange-50']),
        ];
    }

    private function calculatePercentageChange($current, $previous): float
    {
        if ($previous == 0) return 0;
        return (($current - $previous) / $previous) * 100;
    }

    private function getChartData($model): array
    {
        $period = CarbonPeriod::create(now()->subDays(6), now());
        $data = [];

        foreach ($period as $date) {
            $data[] = $model::whereDate('created_at', $date)->count();
        }

        return $data;
    }

    private function getAmountChartData(): array
    {
        $period = CarbonPeriod::create(now()->subDays(6), now());
        $data = [];

        foreach ($period as $date) {
            $data[] = Ticket::whereDate('created_at', $date)->sum('price');
        }

        return $data;
    }

    private function formatPercentageChange($change): string
    {
        $sign = $change > 0 ? '+' : '';
        return sprintf('%s%.1f%% за неделю', $sign, $change);
    }

    private function getChangeIcon($change): string
    {
        return $change >= 0 ? 'heroicon-o-arrow-trending-up' : 'heroicon-o-arrow-trending-down';
    }

    private function getChangeColor($change): string
    {
        return $change >= 0 ? 'success' : 'danger';
    }
}