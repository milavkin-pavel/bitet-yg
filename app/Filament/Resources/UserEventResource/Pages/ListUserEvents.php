<?php

namespace App\Filament\Resources\UserEventResource\Pages;

use App\Filament\Resources\UserEventResource;
use Filament\Resources\Pages\ListRecords;

class ListUserEvents extends ListRecords
{
    protected static string $resource = UserEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Убираем кнопку создания события
        ];
    }

    public function getTableRecordsPerPage(): int
    {
        return 50; // Показываем 50 записей на странице
    }
}
