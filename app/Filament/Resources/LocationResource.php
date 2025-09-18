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
use Illuminate\Support\Facades\Artisan;

class LocationResource extends Resource
{
    protected static ?string $model = Location::class;
    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    protected static ?string $label = 'Автовокзалы';
    protected static ?string $modelLabel = 'Автовокзалы';
    protected static ?string $navigationLabel = 'Автовокзалы';
    protected static ?string $pluralLabel = 'Автовокзалы';
    protected static ?string $pluralModelLabel = 'Автовокзалы';
    protected static ?string $navigationGroup = 'Автовокзалы';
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
                            ->label('Автовокзал'),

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
                
                TextInput::make('address')
                    ->label('Адрес')
                    ->maxLength(255)
                    ->nullable(),

                Select::make('location_group_id')
                    ->label('Город')
                    ->relationship('locationGroup', 'name', fn ($query) => $query->orderBy('created_at', 'desc'))
                    ->searchable()
                    ->preload()
                    ->nullable()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->label('Название города')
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
                    })
                    ->badge()
                    ->color(function ($state) {
                        if ($state === null) {
                            return 'gray';
                        }
                        
                        // Цвета для разных провайдеров
                        $colors = [
                            0 => 'info',      // Нальчик Северный
                            1 => 'success',   // Нальчик Южный
                            2 => 'warning',   // Краснодар
                            3 => 'danger',    // РегионБИлет
                        ];
                        
                        return $colors[$state] ?? 'gray';
                    }),

                TextColumn::make('title')
                    ->label('Автовокзал')
                    ->sortable()
                    ->searchable(),
                
                TextColumn::make('title_custom')
                    ->label('Кастомное название')
                    ->sortable()
                    ->searchable()
                    ->placeholder('Не указано'),
                
                TextColumn::make('address')
                    ->label('Адрес')
                    ->sortable()
                    ->searchable()
                    ->placeholder('Не указан'),

                TextColumn::make('locationGroup.name')
                    ->label('Город')
                    ->sortable()
                    ->searchable()
                    ->placeholder('Без города'),

                TextColumn::make('is_from')
                    ->label('Тип автовокзала')
                    ->sortable()
                    ->formatStateUsing(fn ($state) => $state ? 'Отправление' : 'Прибытие')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'info'),
            ])
            ->filters([
                // Фильтр по типу автовокзала (отправление/прибытие)
                SelectFilter::make('is_from')
                    ->label('Тип автовокзала')
                    ->options([
                        true => 'Отправление',
                        false => 'Прибытие',
                    ])
                    ->placeholder('Все типы'),

                // Фильтр по группе локаций
                SelectFilter::make('location_group_id')
                    ->label('Город')
                    ->relationship('locationGroup', 'name')
                    ->searchable()
                    ->preload()
                    ->placeholder('Все города'),

                // Фильтр для локаций без группы
                TernaryFilter::make('without_group')
                    ->label('Без города')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNull('location_group_id'),
                        false: fn (Builder $query) => $query->whereNotNull('location_group_id'),
                    ),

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

                // Фильтр по длине названия автовокзала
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
                Tables\Actions\EditAction::make()
                    ->after(function () {
                        // Очищаем весь кеш сайта после сохранения
                        Artisan::call('cache:clear');
                        Artisan::call('config:clear');
                        Artisan::call('route:clear');
                        Artisan::call('view:clear');
                    }),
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
