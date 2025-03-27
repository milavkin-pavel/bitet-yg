<?php

namespace App\Exports;

use App\Models\Ticket;
use App\Models\TicketPassenger;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Border;

class TicketsExport implements FromCollection, WithHeadings, WithEvents, WithStyles
{
	protected string $stationName;
    protected string $period;

    protected int $totalRows;
    protected int $totalSeats = 0;

    public function __construct(
        protected int $busStationId,
        protected string $startDate,
        protected string $endDate
    ) {
    	$this->stationName = config("app.bus_stations.{$busStationId}.name");
        $this->period = $this->formatPeriod($startDate, $endDate);
        $this->totalRows = $this->getTicketPassengersBuilder()->count();
    }

    public function styles(Worksheet $sheet)
    {
    	// Установка шрифта по умолчанию для всего листа
    	$sheet->getParent()->getDefaultStyle()->applyFromArray([
            'font' => [
                'name' => 'Arial',
                'size' => 11,
            ],
        ]);

        // Установка ширины колонок
        $sheet->getColumnDimension('A')->setWidth(20);
        $sheet->getColumnDimension('B')->setWidth(40);
        $sheet->getColumnDimension('C')->setWidth(25);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(25);
        $sheet->getColumnDimension('F')->setWidth(25);
    }

    private function getTicketPassengersBuilder()
    {
		return TicketPassenger::query()
        	// ->where('bus_station_id', $this->busStationId)
            ->whereBetween('created_at', [$this->startDate, $this->endDate])
            ->where('numberTicket', '!=', 'Пусто')
            ->whereIn('status', ['Оплачен', 'Отменен']);
    }

    public function collection()
    {
        return $this->getTicketPassengersBuilder()
            ->get()
            ->map(function($ticketPassenger) {

            	$totalTicketPrice = $ticketPassenger->price + $ticketPassenger->priceBaggage + $ticketPassenger->priceServiceCharge;

                return [
                    '№ билета' => $ticketPassenger->numberTicket,
                    'ФИО' => "{$ticketPassenger->family} {$ticketPassenger->name} {$ticketPassenger->otchestvo}",
                    'Дата и время операции' => $ticketPassenger->created_at,
                    'Операция' => ($ticketPassenger->status == 'Оплачен') ? 'Оплата' : 'Возврат',
                    'Покупка: цена + багаж' => ($ticketPassenger->status == 'Оплачен') ? $totalTicketPrice : '',
            		'Возврат: цена + багаж' => ($ticketPassenger->status == 'Отменен') ? $totalTicketPrice : '',
                ];
            });
    }

    public function headings(): array
    {
        return [
            '№ билета',
            'ФИО',
            'Дата и время операции',
            'Операция',
            'Покупка: цена + багаж',
            'Возврат: цена + багаж',
        ];
    }

    public function registerEvents(): array
    {

        return [

            BeforeSheet::class => function(BeforeSheet $event) {
                $event->sheet->append([
                    ['Автовокзал:', $this->stationName],
                    ['Период:', $this->period],
                    ['', '', '', '', '', ''] // Пустая строка для разделения
                ]);
            },

            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Стиль для заголовков
                $headerStyle = [
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => '000000'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'EEEEEE'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_LEFT,
                    ],
                ];

                // Применяем стили к первым двум строкам
                $sheet->getStyle('A1:A2')->applyFromArray($headerStyle);

                // Делаем текст жирным
                $sheet->getStyle('A1:A2')->getFont()->setBold(true);

                $sheet->getStyle('A3:F3')->applyFromArray(array_merge($headerStyle, [
                	'borders' => [
                        'top' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => Color::COLOR_BLACK],
                        ],
                    ],
                ]));
                $sheet->getStyle('A3:F3')->getFont()->setBold(true);


                // Добавляем итоговую строку
                $lastDataRow = 4 + $this->totalRows; // 4 - начальная строка данных
                $totalRow = $lastDataRow + 1;

                $sumPaid = $this->getTicketPassengersBuilder()->where('status', 'Оплачен')->sum('price')
                	+ $this->getTicketPassengersBuilder()->where('status', 'Оплачен')->sum('priceBaggage');
                	+ $this->getTicketPassengersBuilder()->where('status', 'Оплачен')->sum('priceServiceCharge');
                
                $sumСancelled = $this->getTicketPassengersBuilder()->where('status', 'Отменен')->sum('price')
                	+ $this->getTicketPassengersBuilder()->where('status', 'Отменен')->sum('priceBaggage');
                	+ $this->getTicketPassengersBuilder()->where('status', 'Отменен')->sum('priceServiceCharge');
                
                $event->sheet->setCellValue("A{$totalRow}", 'Итого');
                $event->sheet->setCellValue("B{$totalRow}", '');
                $event->sheet->setCellValue("C{$totalRow}", 'Количество билетов');
                $event->sheet->setCellValue("D{$totalRow}", $this->totalRows);
                $event->sheet->setCellValue("E{$totalRow}", $sumPaid);
                $event->sheet->setCellValue("F{$totalRow}", $sumСancelled);
                
                // Стили для итоговой строки
                $event->sheet->getStyle("A{$totalRow}:F{$totalRow}")->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'D9EAD3'], // Светло-зеленый
                    ],
                    'borders' => [
                        'top' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => Color::COLOR_BLACK],
                        ],
                    ],
                ]);

            }

        ];
    }

    private function formatPeriod(string $start, string $end): string
    {
        $startDate = Carbon::parse($start)->translatedFormat('d.m.Y');
        $endDate = Carbon::parse($end)->translatedFormat('d.m.Y');
        return "c $startDate по $endDate";
    }

}