<?php

namespace App\Filament\Resources\LeftMessageResource\Pages;

use App\Filament\Resources\LeftMessageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLeftMessage extends EditRecord
{
    protected static string $resource = LeftMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
