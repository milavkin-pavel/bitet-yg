<?php

namespace App\Filament\Resources\PartnerBusStationResource\Pages;

use App\Filament\Resources\PartnerBusStationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPartnerBusStation extends EditRecord
{
    protected static string $resource = PartnerBusStationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
