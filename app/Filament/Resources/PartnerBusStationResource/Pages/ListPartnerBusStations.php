<?php

namespace App\Filament\Resources\PartnerBusStationResource\Pages;

use App\Filament\Resources\PartnerBusStationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPartnerBusStations extends ListRecords
{
    protected static string $resource = PartnerBusStationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
