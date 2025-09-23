<?php

namespace App\Filament\Resources\UserEventResource\Pages;

use App\Filament\Resources\UserEventResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class ViewUserEvent extends ViewRecord
{
    protected static string $resource = UserEventResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Информация о событии')
                    ->schema([
                        Infolists\Components\TextEntry::make('id')
                            ->label('ID'),
                        Infolists\Components\TextEntry::make('user.name')
                            ->label('Пользователь'),
                        Infolists\Components\TextEntry::make('event_type')
                            ->label('Тип события')
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'search_trip' => 'Поиск поездки',
                                'view_trip' => 'Просмотр поездки',
                                'book_ticket' => 'Бронирование билета',
                                default => $state,
                            }),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Дата создания')
                            ->dateTime('d.m.Y H:i:s'),
                    ])
                    ->columns(2),
                
                Infolists\Components\Section::make('Данные события')
                    ->schema([
                        Infolists\Components\TextEntry::make('event_data')
                            ->label('JSON данные')
                            ->formatStateUsing(fn ($state) => json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
                            ->columnSpanFull(),
                    ]),
                
                Infolists\Components\Section::make('Техническая информация')
                    ->schema([
                        Infolists\Components\TextEntry::make('ip_address')
                            ->label('IP адрес'),
                        Infolists\Components\TextEntry::make('user_agent')
                            ->label('User Agent')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
