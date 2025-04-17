<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Radio;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Form;
use Filament\Forms\Components\Actions\Action;
use Illuminate\Support\Carbon;
use App\Exports\TicketPassengersExport;
use Maatwebsite\Excel\Facades\Excel;

class TicketExport extends Page
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-arrow-down';
    
    protected static ?string $navigationLabel = 'Экспорт билетов';

    protected static string $view = 'filament.pages.ticket-export';
    
    protected static ?string $title = 'Экспорт билетов';
    
    protected static ?string $slug = 'tickets-export';
    
    protected static ?int $navigationSort = 3;
    
    // Определяем переменные для формы
    public ?array $data = [];
    
    public function mount(): void
    {
        $this->form->fill([
            'date_from' => Carbon::now()->startOfMonth()->format('Y-m-d'),
            'date_to' => Carbon::now()->format('Y-m-d'),
            'bus_station_id' => null,
            'ticket_type' => 'Оплачен',
        ]);
    }
    
    public function form(Form $form): Form
    {
        // Получаем автовокзалы из конфигурации
        $busStations = [];
        $stationsConfig = config('app.bus_stations', []);
        
        // Преобразуем массив из конфигурации в формат для селекта
        foreach ($stationsConfig as $index => $station) {
            if (isset($station['name'])) {
                $busStations[$index] = $station['name'];
            }
        }
        
        return $form
            ->schema([
                Card::make()
                    ->schema([
                        DatePicker::make('date_from')
                            ->label('Дата с')
                            ->required(),
                        
                        DatePicker::make('date_to')
                            ->label('Дата по')
                            ->required(),
                        
                        Select::make('bus_station_id')
                            ->label('Автовокзал')
                            ->options($busStations)
                            ->placeholder('Все автовокзалы'),
                            
                        Select::make('ticket_type')
                            ->label('Тип билетов')
                            ->options([
                                'Оплачен' => 'Купленные',
                                'Отменен' => 'Возвращенные',
                            ])
                            ->disablePlaceholderSelection()
                            ->default('Оплачен'),
                    ])
                    ->columns(4)
            ])
            ->statePath('data');
    }
    
    public function export()
    {
        $data = $this->form->getState();
        
        // Экспортируем данные
        return Excel::download(
            new TicketPassengersExport(
                $data['date_from'], 
                $data['date_to'], 
                $data['bus_station_id'], 
                $data['ticket_type']
            ), 
            'Билеты-'. $data['ticket_type'] .'-' . Carbon::now()->format('Y-m-d-H-i-s') . '.xlsx'
        );
    }
    
    protected function getFormActions(): array
    {
        return [
            Action::make('export')
                ->label('Экспортировать')
                ->submit('export')
                ->color('primary'),
        ];
    }
}