<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PopularBusRouteResource\Pages;
use App\Filament\Resources\PopularBusRouteResource\RelationManagers;
use App\Models\Location;
use App\Models\PopularBusRoute;
use Filament\Forms;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Support\Facades\Log;

class PopularBusRouteResource extends Resource
{
    protected static ?string $model = PopularBusRoute::class;
    protected static ?string $navigationIcon = 'heroicon-o-map';
    protected static ?string $label = 'Популярные направления';
    protected static ?string $modelLabel = 'Популярные направления';
    protected static ?string $navigationLabel = 'Популярные направления';
    protected static ?string $pluralLabel = 'Популярные направления';
    protected static ?string $pluralModelLabel = 'Популярные направления';
    
    public static function form(Form $form): Form
    {
        return $form
            ->columns(1)
            ->schema([

                // Forms\Components\FileUpload::make('images')
                //     ->required()
                //     ->label('Изображение')
                //     ->multiple()
                //     ->maxWidth(300)
                //     ->reorderable()
                //     ->appendFiles()
                //     ->minFiles(1)
                //     ->panelLayout('grid'),

                Fieldset::make('Автовокзалы')
                    ->schema([

                        Select::make('provider_id')
                            ->required()
                            ->label('Провайдер')
                            ->options(function () {
                                $settingsService = app(\App\Services\SettingsService::class);
                                $enabledProviders = $settingsService->getEnabledProviders();
                                $busStations = config('app.bus_stations', []);
                                
                                $options = [];
                                foreach ($busStations as $provider_id => $station) {
                                    if (in_array($station['code'], $enabledProviders)) {
                                        $options[$provider_id] = $station['name'];
                                    }
                                }
                                
                                return $options;
                            })
                            ->live()
                            ->afterStateUpdated(function ($state, Set $set) {
                                $set('from_location_id', null);
                                $set('to_location_id', null);
                            })
                            ->disabled(fn (string $operation): bool => $operation === 'edit')
                            ->searchable(),

                        Select::make('from_location_id')
                            ->required()
                            ->label('Отправление')
                            ->options(function (Get $get) {
                                $providerId = $get('provider_id');
                                
                                if (is_null($providerId)) {
                                    return [];
                                }
                                
                                return Location::where('provider_id', $providerId)
                                    ->where("is_from", true)
                                    ->get()
                                    ->pluck('title', 'id')
                                    ->toArray();
                            })
                            ->getSearchResultsUsing(function (string $search, Get $get): array {
                                $query = Location::where('title', 'like', "%{$search}%");
                                
                                if ($providerId = $get('provider_id')) {
                                    $query->where('provider_id', $providerId);
                                }
                                
                                return $query->limit(50)->pluck('title', 'id')->toArray();
                            })
                            ->getOptionLabelUsing(fn ($value): ?string => Location::find($value)?->title)
                            ->searchable()
                            ->live()
                            ->placeholder('Сначала выберите провайдера'),

                        Select::make('to_location_id')
                            ->required()
                            ->label('Прибытие')
                            ->options(function (Get $get) {
                                $providerId = $get('provider_id');
                                
                                if (is_null($providerId)) {
                                    return [];
                                }
                                
                                return Location::where('provider_id', $providerId)
                                    ->where("is_from", false)
                                    ->get()
                                    ->pluck('title', 'id')
                                    ->toArray();
                            })
                            ->getSearchResultsUsing(function (string $search, Get $get): array {
                                $query = Location::where('title', 'like', "%{$search}%");
                                
                                if ($providerId = $get('provider_id')) {
                                    $query->where('provider_id', $providerId);
                                }
                                
                                return $query->limit(50)->pluck('title', 'id')->toArray();
                            })
                            ->getOptionLabelUsing(fn ($value): ?string => Location::find($value)?->title)
                            ->searchable()
                            ->live()
                            ->placeholder('Сначала выберите провайдера'),

                    ])
                    ->columns(3),

                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->label('Цена билета (руб.)'),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Tables\Columns\ImageColumn::make('images')->width(120)
                //     ->label('Фото')
                //     ->height(120)
                //     ->stacked()
                //     ->limit(1)
                //     ->limitedRemainingText()
                //     ->square(),

                TextColumn::make('provider_id')
                    ->label('Провайдер')
                    ->formatStateUsing(function ($state) {
                        $busStations = config('app.bus_stations', []);
                        $station = $busStations[$state];
                        return $station ? $station['name'] : $state;
                    }),

                TextColumn::make('fromLocation.title')
                    ->label('Отправление'),
                    
                TextColumn::make('toLocation.title')
                    ->label('Прибытие'),
                    
                TextColumn::make('price')
                    ->label('Цена билета')
                    ->money('RUB'),
                    
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->reorderable('order_column')
            ->defaultSort('order_column');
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
            'index' => Pages\ListPopularBusRoutes::route('/'),
            'create' => Pages\CreatePopularBusRoute::route('/create'),
            'edit' => Pages\EditPopularBusRoute::route('/{record}/edit'),
        ];
    }
}
