<?php

namespace App\Filament\Resources\LocationGroupResource\Pages;

use App\Filament\Resources\LocationGroupResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLocationGroups extends ListRecords
{
    protected static string $resource = LocationGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Кнопка создания теперь в headerActions таблицы
        ];
    }

    public function getMaxContentWidth(): ?string
    {
        return 'w-full';
    }
}
