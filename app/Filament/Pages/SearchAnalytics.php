<?php

namespace App\Filament\Pages;

use App\Models\UserEvent;
use App\Models\Location;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class SearchAnalytics extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static string $view = 'filament.pages.search-analytics';
    protected static ?string $title = 'Аналитика поиска поездок';
    protected static ?string $navigationLabel = 'Аналитика поиска';
    protected static ?string $navigationGroup = 'Аналитика';
    protected static ?int $navigationSort = 10;

    public ?array $data = [];
    public Collection $departureStats;
    public Collection $arrivalStats;
    public Collection $routeStats;
    public Collection $noTicketsStats;
    public int $totalSearches = 0;
    public int $uniqueRoutes = 0;

    public function mount(): void
    {
        $this->form->fill([
            'date_from' => Carbon::now()->subDays(30)->format('Y-m-d'),
            'date_to' => Carbon::now()->format('Y-m-d'),
        ]);
        
        $this->loadAnalytics();
    }

    protected function getForms(): array
    {
        return [
            'form' => $this->form(
                $this->makeForm()
                    ->schema([
                        Section::make('Период анализа')
                            ->description('Выберите период для анализа поисковых запросов')
                            ->schema([
                                DatePicker::make('date_from')
                                    ->label('Дата начала')
                                    ->required()
                                    ->default(Carbon::now()->subDays(30))
                                    ->reactive()
                                    ->afterStateUpdated(fn () => $this->loadAnalytics()),
                                DatePicker::make('date_to')
                                    ->label('Дата окончания')
                                    ->required()
                                    ->default(Carbon::now())
                                    ->reactive()
                                    ->afterStateUpdated(fn () => $this->loadAnalytics()),
                            ])
                            ->columns(2),
                    ])
                    ->statePath('data')
            ),
        ];
    }

    public function form(Form $form): Form
    {
        return $form;
    }

    public function loadAnalytics(): void
    {
        $dateFrom = Carbon::parse($this->data['date_from'] ?? Carbon::now()->subDays(30));
        $dateTo = Carbon::parse($this->data['date_to'] ?? Carbon::now())->endOfDay();

        // Получаем все события поиска за период
        $searchEvents = UserEvent::where('event_type', 'search_trip')
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->get();

        $this->totalSearches = $searchEvents->count();

        // Анализ пунктов отправления
        $this->departureStats = $this->analyzeDeparturePoints($searchEvents);

        // Анализ пунктов прибытия
        $this->arrivalStats = $this->analyzeArrivalPoints($searchEvents);

        // Анализ направлений
        $this->routeStats = $this->analyzeRoutes($searchEvents);

        // Анализ направлений без билетов
        $this->noTicketsStats = $this->analyzeNoTicketsRoutes($searchEvents);

        $this->uniqueRoutes = $this->routeStats->count();
    }

    /**
     * Анализ пунктов отправления
     */
    private function analyzeDeparturePoints(Collection $searchEvents): Collection
    {
        $departureCounts = $searchEvents
            ->groupBy('event_data.from')
            ->map(function ($events, $location) {
                return [
                    'location' => $this->normalizeLocationName($location),
                    'count' => $events->count(),
                    'percentage' => 0, // Будет вычислено позже
                ];
            })
            ->sortByDesc('count')
            ->take(20);

        $total = $departureCounts->sum('count');
        
        return $departureCounts->map(function ($item) use ($total) {
            $item['percentage'] = $total > 0 ? round(($item['count'] / $total) * 100, 1) : 0;
            return $item;
        });
    }

    /**
     * Анализ пунктов прибытия
     */
    private function analyzeArrivalPoints(Collection $searchEvents): Collection
    {
        $arrivalCounts = $searchEvents
            ->groupBy('event_data.to')
            ->map(function ($events, $location) {
                return [
                    'location' => $this->normalizeLocationName($location),
                    'count' => $events->count(),
                    'percentage' => 0, // Будет вычислено позже
                ];
            })
            ->sortByDesc('count')
            ->take(20);

        $total = $arrivalCounts->sum('count');
        
        return $arrivalCounts->map(function ($item) use ($total) {
            $item['percentage'] = $total > 0 ? round(($item['count'] / $total) * 100, 1) : 0;
            return $item;
        });
    }

    /**
     * Анализ направлений (маршрутов)
     */
    private function analyzeRoutes(Collection $searchEvents): Collection
    {
        $routeCounts = $searchEvents
            ->groupBy(function ($event) {
                $from = $this->normalizeLocationName($event->event_data['from'] ?? 'Неизвестно');
                $to = $this->normalizeLocationName($event->event_data['to'] ?? 'Неизвестно');
                return "{$from} → {$to}";
            })
            ->map(function ($events, $route) {
                return [
                    'route' => $route,
                    'count' => $events->count(),
                    'percentage' => 0, // Будет вычислено позже
                ];
            })
            ->sortByDesc('count')
            ->take(30);

        $total = $routeCounts->sum('count');
        
        return $routeCounts->map(function ($item) use ($total) {
            $item['percentage'] = $total > 0 ? round(($item['count'] / $total) * 100, 1) : 0;
            return $item;
        });
    }

    /**
     * Анализ направлений без билетов
     */
    private function analyzeNoTicketsRoutes(Collection $searchEvents): Collection
    {
        // Группируем по направлениям и ищем те, где в event_data есть информация об отсутствии билетов
        $noTicketsRoutes = $searchEvents
            ->filter(function ($event) {
                // Проверяем, есть ли в данных события информация об отсутствии билетов
                $eventData = $event->event_data;
                return isset($eventData['no_tickets']) && $eventData['no_tickets'] === true;
            })
            ->groupBy(function ($event) {
                $from = $this->normalizeLocationName($event->event_data['from'] ?? 'Неизвестно');
                $to = $this->normalizeLocationName($event->event_data['to'] ?? 'Неизвестно');
                return "{$from} → {$to}";
            })
            ->map(function ($events, $route) {
                return [
                    'route' => $route,
                    'count' => $events->count(),
                    'percentage' => 0, // Будет вычислено позже
                ];
            })
            ->sortByDesc('count')
            ->take(20);

        $total = $noTicketsRoutes->sum('count');
        
        return $noTicketsRoutes->map(function ($item) use ($total) {
            $item['percentage'] = $total > 0 ? round(($item['count'] / $total) * 100, 1) : 0;
            return $item;
        });
    }

    /**
     * Нормализация названия локации
     * Убирает ID и оставляет только читаемое название
     */
    private function normalizeLocationName(string $locationName): string
    {
        if (empty($locationName)) {
            return 'Неизвестно';
        }

        // Если это ID локации (содержит префиксы), пытаемся получить название
        if (str_contains($locationName, 'location_group-') || str_contains($locationName, 'location-')) {
            return $this->getLocationNameById($locationName);
        }

        // Если это уже нормальное название, возвращаем как есть
        return $locationName;
    }

    /**
     * Получить название локации по ID
     */
    private function getLocationNameById(string $locationId): string
    {
        try {
            // Обработка групп локаций
            if (str_starts_with($locationId, 'location_group-')) {
                $groupId = str_replace('location_group-', '', $locationId);
                $locationGroup = \App\Models\LocationGroup::find($groupId);
                return $locationGroup && $locationGroup->title ? $locationGroup->title : $locationId;
            }
            
            // Обработка отдельных локаций
            if (str_starts_with($locationId, 'location-')) {
                $locationIdNum = str_replace('location-', '', $locationId);
                $location = \App\Models\Location::find($locationIdNum);
                return $location && $location->display_name ? $location->display_name : $locationId;
            }
            
            return $locationId;
            
        } catch (\Exception $e) {
            return $locationId;
        }
    }

    /**
     * Получить цвет для прогресс-бара в зависимости от процента
     */
    public function getProgressColor(float $percentage): string
    {
        if ($percentage >= 20) return 'success';
        if ($percentage >= 10) return 'warning';
        if ($percentage >= 5) return 'info';
        return 'gray';
    }

    /**
     * Получить иконку для типа статистики
     */
    public function getStatIcon(string $type): string
    {
        return match ($type) {
            'departure' => 'heroicon-o-map-pin',
            'arrival' => 'heroicon-o-flag',
            'route' => 'heroicon-o-arrow-right',
            'no_tickets' => 'heroicon-o-x-circle',
            default => 'heroicon-o-chart-bar',
        };
    }

    /**
     * Получить цвет для типа статистики
     */
    public function getStatColor(string $type): string
    {
        return match ($type) {
            'departure' => 'primary',
            'arrival' => 'success',
            'route' => 'info',
            'no_tickets' => 'danger',
            default => 'gray',
        };
    }
}
