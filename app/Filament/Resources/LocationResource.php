<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LocationResource\Pages;
use App\Filament\Resources\LocationResource\RelationManagers;
use App\Models\Location;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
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
                TextInput::make('title')
                    ->required()
                    ->disabled()
                    ->label('Локация'),
                
                TextInput::make('title_custom')
                    ->label('Пользовательское название')
                    ->maxLength(255)
                    ->nullable(),
                
                TextInput::make('region_title')
                    ->label('Название региона')
                    ->maxLength(255)
                    ->nullable(),

                Select::make('provider_id')
                    ->label('Провайдер')
                    ->options($providerOptions)
                    ->nullable()
                    ->searchable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Локация')
                    ->sortable()
                    ->searchable(),
                
                TextColumn::make('title_custom')
                    ->label('Пользовательское название')
                    ->sortable()
                    ->searchable()
                    ->placeholder('Не указано'),
                
                TextColumn::make('region_title')
                    ->label('Регион')
                    ->sortable()
                    ->searchable()
                    ->placeholder('Не указано'),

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
            ])
            ->filters([
                //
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
