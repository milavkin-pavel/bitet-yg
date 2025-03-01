<?php

namespace App\Filament\Resources\PopularBusRouteResource\Pages;

use App\Filament\Resources\PopularBusRouteResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPopularBusRoutes extends ListRecords
{
    protected static string $resource = PopularBusRouteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
