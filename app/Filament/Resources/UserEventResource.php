<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserEventResource\Pages;
use App\Models\UserEvent;
use App\Models\User;
use App\Models\Location;
use App\Models\LocationGroup;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class UserEventResource extends Resource
{
    protected static ?string $model = UserEvent::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'События пользователей';

    protected static ?string $modelLabel = 'Событие пользователя';

    protected static ?string $pluralModelLabel = 'События пользователей';

    protected static ?string $navigationGroup = 'Аналитика';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->label('Пользователь')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('event_type')
                    ->label('Тип события')
                    ->options([
                        'search_trip' => 'Поиск поездки',
                        'view_trip' => 'Просмотр поездки',
                        'book_ticket' => 'Бронирование билета',
                    ])
                    ->required(),
                Forms\Components\Textarea::make('event_data')
                    ->label('Данные события')
                    ->formatStateUsing(fn ($state) => json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
                    ->rows(10),
                Forms\Components\TextInput::make('ip_address')
                    ->label('IP адрес'),
                Forms\Components\Textarea::make('user_agent')
                    ->label('User Agent')
                    ->rows(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Пользователь')
                    ->formatStateUsing(function ($state, $record) {
                        if ($state) {
                            return "👤 {$state}";
                        }
                        return '🌐 Анонимный пользователь';
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('event_type')
                    ->label('Тип события')
                    ->colors([
                        'primary' => 'search_trip',
                        'success' => 'view_trip',
                        'warning' => 'book_ticket',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'search_trip' => 'Поиск поездки',
                        'view_trip' => 'Просмотр поездки',
                        'book_ticket' => 'Бронирование билета',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('event_data')
                    ->label('Данные поиска'),

                Tables\Columns\TextColumn::make('ip_address')
                    ->label('IP адрес')
                    ->formatStateUsing(function ($state) {
                        if (!$state) {
                            return '❓ Неизвестно';
                        }
                        return "🌐 {$state}";
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Дата создания')
                    ->formatStateUsing(function ($state) {
                        $date = $state->format('d.m.Y');
                        $time = $state->format('H:i');
                        $diff = $state->diffForHumans();
                        return "🕒 {$date} в {$time}<br><small class='text-gray-500'>{$diff}</small>";
                    })
                    ->html()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('event_type')
                    ->label('Тип события')
                    ->options([
                        'search_trip' => 'Поиск поездки',
                        'view_trip' => 'Просмотр поездки',
                        'book_ticket' => 'Бронирование билета',
                    ]),
                Tables\Filters\SelectFilter::make('user_id')
                    ->label('Пользователь')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->label('С даты'),
                        Forms\Components\DatePicker::make('created_until')
                            ->label('По дату'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUserEvents::route('/'),
            'view' => Pages\ViewUserEvent::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->orderBy('created_at', 'desc');
    }

    /**
     * Получить отображаемое название локации
     */
    public static function getLocationDisplayName(string $locationId): string
    {
        if (empty($locationId)) {
            return '';
        }

        // Если это уже название (не ID), возвращаем как есть
        if (!str_starts_with($locationId, 'location') && !str_starts_with($locationId, 'location_group')) {
            return $locationId;
        }

        // Проверяем, является ли это группой локаций
        if (str_starts_with($locationId, 'location_group-')) {
            $groupId = (int) str_replace('location_group-', '', $locationId);
            $locationGroup = LocationGroup::find($groupId);
            if ($locationGroup) {
                return $locationGroup->name . ($locationGroup->region ? ', ' . $locationGroup->region : '');
            }
        }
        
        // Проверяем, является ли это отдельной локацией
        if (str_starts_with($locationId, 'location-')) {
            $locationId = (int) str_replace('location-', '', $locationId);
            $location = Location::find($locationId);
            if ($location) {
                return $location->display_name;
            }
        }
        
        // Если не удалось найти, возвращаем оригинальный ID
        return $locationId;
    }
}
