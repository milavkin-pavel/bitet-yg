<?php

namespace App\Exports;

use App\Models\TicketPassenger;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class TicketPassengersExport implements FromQuery, WithHeadings, WithMapping, 
                                        WithStyles, WithTitle, WithColumnWidths, WithEvents, WithCustomStartCell
{
    protected $dateFrom;
    protected $dateTo;
    protected $busStationId;
    protected $ticketType;

    protected $ticketsCount = 0;
    protected $baggageCount = 0;
    protected $totalSum = 0;
    protected $retentionSum = 0;
    
    public function __construct($dateFrom, $dateTo, $busStationId, $ticketType)
    {
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->busStationId = $busStationId;
        $this->ticketType = $ticketType;

        // Выполняем предварительный расчет итогов
        $this->calculateTotals();
    }

    private function calculateTotals()
    {
        $query = $this->query()->get();
        
        $this->ticketsCount = $query->count();
        
        // Подсчет количества багажа на основе количества элементов в массиве listBaggage
        $this->baggageCount = $query->sum(function($record) {
            if (empty($record->listBaggage)) {
                return 0;
            }
            
            return count($record->listBaggage);
        });
        
        // Сумма всех билетов
        $this->totalSum = $query->sum(function($record) {
            if ($record->ticket) {
                return ($record->price + ($record->priceBaggage * $record->numberBaggage) + $record->priceServiceCharge) * $record->ticket->getExtraChargeMultiFactor();
            }
            return 0;
        });

        // Сумма всех возвратов
        $this->retentionSum = $query->sum(function($record) {
            return ($record->price + ($record->priceBaggage * $record->numberBaggage) + $record->priceServiceCharge) * ($record->ticket->getExtraChargeMultiFactor() - 1 );
        });
    }


    /**
     * Указывает с какой ячейки начинать экспорт данных
     * (оставляем место для заголовка)
     */
    public function startCell(): string
    {
        return 'A2';
    }
    
    public function query()
    {
        $query = TicketPassenger::query()
            ->with(['ticket'])
            ->where('status', $this->ticketType)
            ->whereHas('ticket', function ($query) {
                $query->whereDate('created_at', '>=', $this->dateFrom)
                      ->whereDate('created_at', '<=', $this->dateTo);
                
                if ($this->busStationId !== null) {
                    $query->where('bus_station_id', $this->busStationId);
                }
            });
            
        return $query;
    }
    
    public function headings(): array
    {
        $headers = [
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
        ];
        
        // Если тип билета "Отменен", добавляем колонки удержаний
        if ($this->ticketType === 'Отменен') {
            $headers[] = 'Процент удержания';
            $headers[] = 'Сумма удержания';
        }
        
        return $headers;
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
        
        // Рассчитываем общую сумму по новой формуле
        $totalPrice = 0;
        if ($record->ticket) {
            $totalPrice = ($record->price + ($record->priceBaggage * $record->numberBaggage) + $record->priceServiceCharge) * $record->ticket->getExtraChargeMultiFactor();
        }
        
        // Определяем процент удержания (если билет отменен)
        $retentionPercent = $record->status === 'Отменен' ? $record->ticket->extra_charge_ticket : 0; // Предполагаемый процент
        
        // Определяем сумму удержания
        $retentionAmount = 0;
        if ($record->status === 'Отменен') {
            $retentionAmount = $totalPrice * ($record->ticket->getExtraChargeMultiFactor() - 1);
        }
        
        // Форматируем дату отправления
        $departureDate = '';
        if ($record->ticket && $record->ticket->departDate && $record->ticket->departTime) {
            $departureDate = Carbon::parse("{$record->ticket->departDate} {$record->ticket->departTime}")
                ->format('Y-m-d H:i:s');
        }
        
        // Обработка номеров багажа из поля listBaggage
        $baggageNumbers = '-';
        if (!empty($record->listBaggage)) {
            $baggageArray = $record->listBaggage;
            
            // Если это строка JSON, декодируем её
            if (is_string($record->listBaggage)) {
                $baggageArray = json_decode($record->listBaggage, true);
            }
            
            // Проверяем, что получили массив
            if (is_array($baggageArray) && !empty($baggageArray)) {
                // Извлекаем номера багажа и объединяем их через запятую
                $baggageNumbers = implode(', ', array_map(function ($item) {
                    return isset($item['numberBaggageTicket']) ? $item['numberBaggageTicket'] : '';
                }, $baggageArray));
                
                // Если в результате получилась пустая строка, возвращаем '-'
                if (empty($baggageNumbers)) {
                    $baggageNumbers = '-';
                }
            }
        }
        
        $result = [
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
            $baggageNumbers, // Вместо $record->numberBaggage используем номера из listBaggage
            $totalPrice,
        ];
        
        // Если тип билета "Отменен", добавляем данные о удержаниях
        if ($this->ticketType === 'Отменен') {
            $result[] = $retentionPercent . '%';
            $result[] = $retentionAmount;
        }
        
        return $result;
    }
    
    public function styles(Worksheet $sheet)
    {
        return [
            // Стиль для заголовка
            1 => ['font' => ['bold' => true]],
            2 => ['font' => ['bold' => true]],
        ];
    }
    
    public function title(): string
    {
        return $this->ticketType === 'Оплачен' ? 'Купленные билеты' : 'Возвращенные билеты';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20, // Автовокзал
            'B' => 30, // ФИО пассажира
            'C' => 20, // Дата операции
            'D' => 20, // Дата отправления
            'E' => 15, // Вид операции
            'F' => 15, // Тип билета
            'G' => 25, // Пункт отправления
            'H' => 25, // Пункт назначения
            'I' => 20, // Рейс
            'J' => 15, // № билета
            'K' => 15, // № багажа
            'L' => 15, // Сумма
            'M' => 20, // Процент удержания
            'N' => 20, // Сумма удержания
        ];
    }

    /**
     * Регистрирует события для экспорта
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Получаем объект листа
                $sheet = $event->sheet->getDelegate();
                
                // Получаем описание типа билетов
                $ticketTypeText = $this->ticketType === 'Оплачен' ? 'КУПЛЕННЫЕ БИЛЕТЫ' : 'ВОЗВРАЩЕННЫЕ БИЛЕТЫ';
                
                // Определяем последнюю колонку в зависимости от типа билетов
                $lastColumn = $this->ticketType === 'Оплачен' ? 'L' : 'N';
                
                // Определяем диапазон заголовка
                $headerRange = 'A1:' . $lastColumn . '1';
                
                // Записываем текст в первую ячейку
                $sheet->setCellValue('A1', $ticketTypeText);
                
                // Объединяем ячейки для заголовка
                $sheet->mergeCells($headerRange);
                
                // Устанавливаем стиль заголовка
                $sheet->getStyle($headerRange)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14,
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => 'FFFF00', // Желтый цвет
                        ],
                    ],
                ]);
                
                // Устанавливаем высоту строки заголовка
                $sheet->getRowDimension(1)->setRowHeight(30);
                
                // Добавляем автофильтр к основному заголовку с данными
                $dataHeaderRange = 'A2:' . $lastColumn . '2';
                $sheet->setAutoFilter($dataHeaderRange);
                
                // Получаем номер последней строки с данными
                $lastRow = $sheet->getHighestRow();
                
                // Определяем номера строк для итогов
                $ticketsCountRow = $lastRow + 2; // Пропускаем одну строку после данных
                $baggageCountRow = $lastRow + 3;
                $totalSumRow = $lastRow + 5; // Пропускаем строку перед итоговой суммой
                $retentionSumRow = $lastRow + 6;
                
                // Добавляем строку с количеством билетов
                $sheet->setCellValue('A' . $ticketsCountRow, 'Количество билетов');
                $sheet->setCellValue('C' . $ticketsCountRow, $this->ticketsCount);
                $sheet->mergeCells('A' . $ticketsCountRow . ':B' . $ticketsCountRow);
                
                // Добавляем строку с количеством багажа
                $sheet->setCellValue('A' . $baggageCountRow, 'Количество багажа');
                $sheet->setCellValue('C' . $baggageCountRow, $this->baggageCount);
                $sheet->mergeCells('A' . $baggageCountRow . ':B' . $baggageCountRow);
                
                // Добавляем строку с итоговой суммой
                $sheet->setCellValue('A' . $totalSumRow, 'Итоговая сумма');
                $sheet->setCellValue('C' . $totalSumRow, $this->totalSum);
                $sheet->mergeCells('A' . $totalSumRow . ':B' . $totalSumRow);

                // Добавляем строку с суммой возврата
                if ($this->ticketType === 'Отменен') {
                    $sheet->setCellValue('A' . $retentionSumRow, 'Возврат');
                    $sheet->setCellValue('C' . $retentionSumRow, $this->retentionSum);
                    $sheet->mergeCells('A' . $retentionSumRow . ':B' . $retentionSumRow);
                }
                
                // Устанавливаем стиль для строк итогов
                $totalRowsStyle = [
                    'font' => [
                        'bold' => true,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                        ],
                    ],
                ];
                
                // Применяем стиль к ячейкам с итогами
                $sheet->getStyle('A' . $ticketsCountRow . ':C' . $ticketsCountRow)->applyFromArray($totalRowsStyle);
                $sheet->getStyle('A' . $baggageCountRow . ':C' . $baggageCountRow)->applyFromArray($totalRowsStyle);
                $sheet->getStyle('A' . $totalSumRow . ':C' . $totalSumRow)->applyFromArray($totalRowsStyle);
                $sheet->getStyle('A' . $retentionSumRow . ':C' . $retentionSumRow)->applyFromArray($totalRowsStyle);
                
                // Устанавливаем формат ячейки с суммой как денежный
                $sheet->getStyle('C' . $totalSumRow)->getNumberFormat()->setFormatCode('#,##0.00 ₽');
                $sheet->getStyle('C' . $retentionSumRow)->getNumberFormat()->setFormatCode('#,##0.00 ₽');
            },
        ];
    }

}
