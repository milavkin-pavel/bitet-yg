<?php

namespace App\Filament\Pages;

use App\Exports\BusStationExport;
use App\Exports\TicketsExport;
use App\Models\BusStation;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Livewire\Attributes\Computed;
use Maatwebsite\Excel\Facades\Excel;

class ExportTickets extends Page
{
    use InteractsWithForms;

    protected static string $view = 'filament.pages.export-bus-station-data';
    protected static ?string $title = 'Экспорт билетов';
    protected static ?string $navigationGroup = 'Экспорт';

    public ?array $data = [];
    public ?int $count = null;

    public function mount(): void
    {
        $this->form->fill([
            'start_date' => Carbon::now()->startOfMonth()->format('Y-m-d'),
            'end_date' => Carbon::now()->endOfMonth()->format('Y-m-d'),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('bus_station_id')
                    ->label('Автовокзал')
                    // ->selectablePlaceholder(false)
                    ->options(array_column(config('app.bus_stations'), 'name'))
                    ->required(),
                    
                DatePicker::make('start_date')
                    ->label('Дата начала')
                    ->required(),
                    
                DatePicker::make('end_date')
                    ->label('Дата окончания')
                    ->required(),
            ])
            ->statePath('data');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')
                ->label('Экспорт в Excel')
                ->submit('export')
                // ->disabled(!$this->count)
        ];
    }

    public function updated($name, $value): void
    {
        $this->count = $this->calculateCount();
    }

     #[Computed]
    public function calculateCount(): int
    {
        $data = $this->form->getState();
        
        return time();
    }

    public function export()
    {
        $data = $this->form->getState();
        
        return Excel::download(
            new TicketsExport(
                $data['bus_station_id'],
                $data['start_date'],
                $data['end_date']
            ),
            'bus-station-data.xlsx'
        );
    }
}