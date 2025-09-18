<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LocationGroupResource\Pages;
use App\Models\LocationGroup;
use App\Models\City;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LocationGroupResource extends Resource
{
    protected static ?string $model = LocationGroup::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $navigationLabel = 'Справочник автовокзалов';

    protected static ?string $modelLabel = 'Справочник автовокзалов';

    protected static ?string $pluralModelLabel = 'Справочники автовокзалов';

    protected static ?string $navigationGroup = 'Автовокзалы';

    // Указываем поле для идентификации записи
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->columns(1)
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Название')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Введите название справочника автовокзалов'),
                
                Forms\Components\Select::make('cities')
                    ->label('Города')
                    ->relationship('cities', 'name')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        Forms\Components\TextInput::make('name')
                            ->label('Название города')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('region')
                            ->label('Регион/область')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('country')
                            ->label('Страна')
                            ->default('Россия')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('timezone')
                            ->label('Часовой пояс')
                            ->default('Europe/Moscow')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('latitude')
                            ->label('Широта')
                            ->numeric()
                            ->step(0.00000001),
                        Forms\Components\TextInput::make('longitude')
                            ->label('Долгота')
                            ->numeric()
                            ->step(0.00000001),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Активен')
                            ->default(true),
                    ])
                    ->createOptionUsing(function (array $data): int {
                        return City::create($data)->getKey();
                    })
                    ->helperText('Выберите города, которые будут связаны с этой группой автовокзалов'),
            ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Название')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('locations_count')
                    ->label('Количество локаций')
                    ->counts('locations')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('cities.name')
                    ->label('Связанные города')
                    ->badge()
                    ->separator(', ')
                    ->limit(50)
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('cities_count')
                    ->label('Количество городов')
                    ->counts('cities')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Создано')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Обновлено')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->modal()
                    ->modalHeading('Редактировать группу автовокзалов')
                    ->modalSubmitActionLabel('Сохранить изменения')
                    ->modalCancelActionLabel('Отмена')
                    ->modalWidth('4xl')
                    ->slideOver()
                    ->successNotificationTitle('Группа автовокзалов обновлена'),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->modal()
                    ->modalHeading('Создать группу автовокзалов')
                    ->modalSubmitActionLabel('Создать')
                    ->modalCancelActionLabel('Отмена')
                    ->modalWidth('4xl')
                    ->slideOver()
                    ->successNotificationTitle('Группа автовокзалов создана'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLocationGroups::route('/'),
        ];
    }
}
