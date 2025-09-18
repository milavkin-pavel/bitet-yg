<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LocationResource\Pages;
use App\Filament\Resources\LocationResource\RelationManagers;
use App\Models\Location;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LocationResource extends Resource
{
    protected static ?string $model = Location::class;
    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    protected static ?string $label = 'Локации';
    protected static ?string $modelLabel = 'Локации';
    protected static ?string $navigationLabel = 'Локации';
    protected static ?string $pluralLabel = 'Локации';
    protected static ?string $pluralModelLabel = 'Локации';
    protected static ?string $navigationGroup = 'Локации';
    // protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        $busStations = config('app.bus_stations', []);
        $providerOptions = collect($busStations)->mapWithKeys(function ($station, $index) {
            return [$index => $station['name']];
        })->toArray();

        return $form
            ->columns(1)
            ->schema([

                Grid::make()
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->disabled()
                            ->label('Локация'),

                        Select::make('provider_id')
                            ->label('Провайдер')
                            ->options($providerOptions)
                            ->nullable()
                            ->disabled()
                            ->searchable(),

                    ]),

                TextInput::make('title_custom')
                    ->label('Кастомное название')
                    ->maxLength(255)
                    ->nullable(),
                
                TextInput::make('region_title')
                    ->label('Название региона')
                    ->maxLength(255)
                    ->nullable(),

                Select::make('location_group_id')
                    ->label('Группа локаций')
                    ->relationship('locationGroup', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->label('Название группы')
                            ->required()
                            ->maxLength(255),
                    ]),
                
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]))
            ->columns([
                
                TextColumn::make('api_location_id')
                    ->label('API ID')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('title')
                    ->label('Локация')
                    ->sortable()
                    ->searchable(),
                
                TextColumn::make('title_custom')
                    ->label('Кастомное название')
                    ->sortable()
                    ->searchable()
                    ->placeholder('Не указано'),
                
                TextColumn::make('region_title')
                    ->label('Регион')
                    ->sortable()
                    ->searchable()
                    ->placeholder('Не указано'),

                TextColumn::make('locationGroup.name')
                    ->label('Группа')
                    ->sortable()
                    ->searchable()
                    ->placeholder('Без группы'),

                TextColumn::make('provider_id')
                    ->label('Провайдер')
                    ->sortable()
                    ->formatStateUsing(function ($state) {
                        if ($state === null) {
                            return 'Не указан';
                        }
                        
                        $busStations = config('app.bus_stations', []);
                        
                        if (isset($busStations[$state])) {
                            return $busStations[$state]['name'];
                        }
                        
                        return "ID: {$state}";
                    }),

                TextColumn::make('is_from')
                    ->label('Тип локации')
                    ->sortable()
                    ->formatStateUsing(fn ($state) => $state ? 'Отправление' : 'Прибытие')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'info'),
            ])
            ->filters([
                // Фильтр по типу локации (отправление/прибытие)
                SelectFilter::make('is_from')
                    ->label('Тип локации')
                    ->options([
                        true => 'Отправление',
                        false => 'Прибытие',
                    ])
                    ->placeholder('Все типы'),

                // Фильтр по группе локаций
                SelectFilter::make('location_group_id')
                    ->label('Группа локаций')
                    ->relationship('locationGroup', 'name')
                    ->searchable()
                    ->preload()
                    ->placeholder('Все группы'),

                // Фильтр по провайдеру
                SelectFilter::make('provider_id')
                    ->label('Провайдер')
                    ->options(function () {
                        $busStations = config('app.bus_stations', []);
                        return collect($busStations)->mapWithKeys(function ($station, $index) {
                            return [$index => $station['name']];
                        })->toArray();
                    })
                    ->placeholder('Все провайдеры'),

                // Фильтр по наличию кастомного названия
                TernaryFilter::make('has_custom_title')
                    ->label('Есть кастомное название')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('title_custom'),
                        false: fn (Builder $query) => $query->whereNull('title_custom'),
                    ),

                // Фильтр по наличию региона
                TernaryFilter::make('has_region')
                    ->label('Есть регион')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('region_title'),
                        false: fn (Builder $query) => $query->whereNull('region_title'),
                    ),

                // Фильтр по наличию API ID
                TernaryFilter::make('has_api_id')
                    ->label('Есть API ID')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('api_location_id'),
                        false: fn (Builder $query) => $query->whereNull('api_location_id'),
                    ),

                // Фильтр по дате создания
                Filter::make('created_at')
                    ->form([
                        DatePicker::make('created_from')
                            ->label('Создано с'),
                        DatePicker::make('created_until')
                            ->label('Создано до'),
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

                // Фильтр по дате обновления
                Filter::make('updated_at')
                    ->form([
                        DatePicker::make('updated_from')
                            ->label('Обновлено с'),
                        DatePicker::make('updated_until')
                            ->label('Обновлено до'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['updated_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('updated_at', '>=', $date),
                            )
                            ->when(
                                $data['updated_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('updated_at', '<=', $date),
                            );
                    }),

                // Фильтр по длине названия локации
                Filter::make('title_length')
                    ->form([
                        TextInput::make('title_min_length')
                            ->label('Минимальная длина названия')
                            ->numeric()
                            ->minValue(1),
                        TextInput::make('title_max_length')
                            ->label('Максимальная длина названия')
                            ->numeric()
                            ->minValue(1),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['title_min_length'],
                                fn (Builder $query, $length): Builder => $query->whereRaw('LENGTH(title) >= ?', [$length]),
                            )
                            ->when(
                                $data['title_max_length'],
                                fn (Builder $query, $length): Builder => $query->whereRaw('LENGTH(title) <= ?', [$length]),
                            );
                    }),

                // Фильтр по мягкому удалению
                TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
               
            ])
            ->defaultSort('id', 'desc')
            ->defaultPaginationPageOption(50);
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
            'index' => Pages\ListLocations::route('/'),
        ];
    }
}
