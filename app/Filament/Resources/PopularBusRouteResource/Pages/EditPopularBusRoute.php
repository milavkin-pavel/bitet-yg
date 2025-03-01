<?php

namespace App\Filament\Resources\PopularBusRouteResource\Pages;

use App\Filament\Resources\PopularBusRouteResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPopularBusRoute extends EditRecord
{
    protected static string $resource = PopularBusRouteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
