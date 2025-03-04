<?php

namespace App\Filament\Resources\BusRentalRequestResource\Pages;

use App\Filament\Resources\BusRentalRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBusRentalRequests extends ListRecords
{
    protected static string $resource = BusRentalRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
