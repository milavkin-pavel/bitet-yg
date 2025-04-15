<?php

namespace App\Exports;

use App\Models\TicketPassenger;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class TicketPassengersExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $dateFrom;
    protected $dateTo;
    protected $busStationId;
    protected $ticketType;
    
    public function __construct($dateFrom, $dateTo, $busStationId, $ticketType)
    {
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->busStationId = $busStationId;
        $this->ticketType = $ticketType;
    }
    
    public function query()
    {
        $query = TicketPassenger::query()
            ->with(['ticket'])
            ->where('status', $this->ticketType)
            ->whereHas('ticket', function ($query) {
                $query->whereDate('departDate', '>=', $this->dateFrom)
                      ->whereDate('departDate', '<=', $this->dateTo);
                
                if ($this->busStationId !== null) {
                    $query->where('bus_station_id', $this->busStationId);
                }
            });
            
        return $query;
    }
    
    public function headings(): array
    {
        return [
            'Автовокзал',
            'ФИО пассажира',
            'Дата операции',
            'Дата отправления',
            'Вид операции',
            'Тип билета',
            'Пункт отправления',
            'Пункт назначения',
            'Рейс',
            '№ билета',
            '№ багажа',
            'Сумма',
            'Процент удержания',
            'Сумма удержания'
        ];
    }
    
    public function map($record): array
    {
        // Получаем данные об автовокзале
        $busStationName = 'Неизвестный';
        if ($record->ticket && isset($record->ticket->bus_station_id)) {
            $busStations = config('app.bus_stations', []);
            $stationId = $record->ticket->bus_station_id;
            
            if (isset($busStations[$stationId]['name'])) {
                $busStationName = $busStations[$stationId]['name'];
            }
        }
        
        // Рассчитываем общую сумму
        $totalPrice = $record->price + ($record->priceBaggage ?: 0) + ($record->priceServiceCharge ?: 0);
        
        // Определяем процент удержания (если билет отменен)
        $retentionPercent = $record->status === 'Отменен' ? 10 : 0; // Предполагаемый процент
        
        // Определяем сумму удержания
        $retentionAmount = $record->status === 'Отменен' 
            ? ($record->ticket->totalReturn ?? ($totalPrice * 0.1)) 
            : 0;
        
        // Форматируем дату отправления
        $departureDate = '';
        if ($record->ticket && $record->ticket->departDate && $record->ticket->departTime) {
            $departureDate = Carbon::parse("{$record->ticket->departDate} {$record->ticket->departTime}")
                ->format('Y-m-d H:i:s');
        }
        
        return [
            $busStationName,
            "{$record->family} {$record->name} {$record->otchestvo}",
            $record->created_at->format('Y-m-d H:i:s'),
            $departureDate,
            $record->status === 'Оплачен' ? 'Продажа' : 'Возврат',
            $record->type === 'child' ? 'Детский' : 'Взрослый',
            $record->ticket->departName ?? '-',
            $record->ticket->arrivalName ?? '-',
            $record->ticket->nameRoute ?? '-',
            $record->numberTicket ?: ($record->ticket->id ?? '-'),
            $record->numberBaggage ?: '-',
            $totalPrice,
            $retentionPercent . '%',
            $retentionAmount
        ];
    }
    
    public function styles(Worksheet $sheet)
    {
        return [
            // Стиль для заголовка
            1 => ['font' => ['bold' => true]],
        ];
    }
    
    public function title(): string
    {
        return $this->ticketType === 'Оплачен' ? 'Купленные билеты' : 'Возвращенные билеты';
    }
}
