<?php

namespace App\Filament\Resources\BusRentalRequestResource\Pages;

use App\Filament\Resources\BusRentalRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBusRentalRequest extends EditRecord
{
    protected static string $resource = BusRentalRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
