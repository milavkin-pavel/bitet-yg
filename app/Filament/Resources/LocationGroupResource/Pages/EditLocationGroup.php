<?php

namespace App\Filament\Resources\LocationGroupResource\Pages;

use App\Filament\Resources\LocationGroupResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLocationGroup extends EditRecord
{
    protected static string $resource = LocationGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
