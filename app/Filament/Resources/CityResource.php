<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CityResource\Pages;
use App\Models\City;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CityResource extends Resource
{
    protected static ?string $model = City::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $label = 'Города';

    protected static ?string $modelLabel = 'Город';

    protected static ?string $navigationLabel = 'Города';

    protected static ?string $pluralLabel = 'Города';

    protected static ?string $pluralModelLabel = 'Города';

    protected static ?string $navigationGroup = 'Справочники';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->columns(1)
            ->schema([
                Grid::make()
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Название города')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Введите название города'),

                        TextInput::make('region')
                            ->label('Регион/Область')
                            ->maxLength(255)
                            ->placeholder('Введите регион или область'),
                    ]),

                Grid::make()
                    ->columns(2)
                    ->schema([
                        TextInput::make('country')
                            ->label('Страна')
                            ->maxLength(255)
                            ->default('Россия')
                            ->placeholder('Введите страну'),

                        TextInput::make('timezone')
                            ->label('Часовой пояс')
                            ->maxLength(255)
                            ->default('Europe/Moscow')
                            ->placeholder('Введите часовой пояс'),
                    ]),

                Grid::make()
                    ->columns(2)
                    ->schema([
                        TextInput::make('latitude')
                            ->label('Широта')
                            ->numeric()
                            ->step(0.000001)
                            ->placeholder('55.7558')
                            ->helperText('Координата широты (например: 55.7558)'),

                        TextInput::make('longitude')
                            ->label('Долгота')
                            ->numeric()
                            ->step(0.000001)
                            ->placeholder('37.6176')
                            ->helperText('Координата долготы (например: 37.6176)'),
                    ]),

                Toggle::make('is_active')
                    ->label('Активный город')
                    ->default(true)
                    ->helperText('Отметьте, если город активен и должен отображаться в списках'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Название города')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('region')
                    ->label('Регион')
                    ->searchable()
                    ->sortable()
                    ->placeholder('Не указан'),

                TextColumn::make('country')
                    ->label('Страна')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                TextColumn::make('timezone')
                    ->label('Часовой пояс')
                    ->searchable()
                    ->sortable()
                    ->placeholder('Не указан'),

                TextColumn::make('coordinates')
                    ->label('Координаты')
                    ->formatStateUsing(function ($record) {
                        if ($record->latitude && $record->longitude) {
                            return "{$record->latitude}, {$record->longitude}";
                        }
                        return 'Не указаны';
                    })
                    ->searchable(false)
                    ->sortable(false)
                    ->placeholder('Не указаны'),

                ToggleColumn::make('is_active')
                    ->label('Активен')
                    ->sortable(),

                TextColumn::make('location_groups_count')
                    ->label('Групп автовокзалов')
                    ->counts('locationGroups')
                    ->sortable()
                    ->badge()
                    ->color('success'),

                TextColumn::make('created_at')
                    ->label('Создано')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Обновлено')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Фильтр по активности
                TernaryFilter::make('is_active')
                    ->label('Активность')
                    ->placeholder('Все города')
                    ->trueLabel('Только активные')
                    ->falseLabel('Только неактивные'),

                // Фильтр по стране
                SelectFilter::make('country')
                    ->label('Страна')
                    ->options(function () {
                        return City::distinct()
                            ->pluck('country', 'country')
                            ->filter()
                            ->toArray();
                    })
                    ->searchable()
                    ->placeholder('Все страны'),

                // Фильтр по региону
                SelectFilter::make('region')
                    ->label('Регион')
                    ->options(function () {
                        return City::distinct()
                            ->pluck('region', 'region')
                            ->filter()
                            ->toArray();
                    })
                    ->searchable()
                    ->placeholder('Все регионы'),

                // Фильтр по часовому поясу
                SelectFilter::make('timezone')
                    ->label('Часовой пояс')
                    ->options(function () {
                        return City::distinct()
                            ->pluck('timezone', 'timezone')
                            ->filter()
                            ->toArray();
                    })
                    ->searchable()
                    ->placeholder('Все часовые пояса'),

                // Фильтр по наличию координат
                TernaryFilter::make('has_coordinates')
                    ->label('Есть координаты')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('latitude')->whereNotNull('longitude'),
                        false: fn (Builder $query) => $query->where(function ($q) {
                            $q->whereNull('latitude')->orWhereNull('longitude');
                        }),
                    ),

                // Фильтр по количеству групп автовокзалов
                Filter::make('location_groups_count')
                    ->form([
                        TextInput::make('min_groups')
                            ->label('Минимум групп')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('max_groups')
                            ->label('Максимум групп')
                            ->numeric()
                            ->minValue(0),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['min_groups'],
                                fn (Builder $query, $count): Builder => $query->has('locationGroups', '>=', $count),
                            )
                            ->when(
                                $data['max_groups'],
                                fn (Builder $query, $count): Builder => $query->has('locationGroups', '<=', $count),
                            );
                    }),

                // Фильтр по длине названия города
                Filter::make('name_length')
                    ->form([
                        TextInput::make('name_min_length')
                            ->label('Минимальная длина названия')
                            ->numeric()
                            ->minValue(1),
                        TextInput::make('name_max_length')
                            ->label('Максимальная длина названия')
                            ->numeric()
                            ->minValue(1),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['name_min_length'],
                                fn (Builder $query, $length): Builder => $query->whereRaw('LENGTH(name) >= ?', [$length]),
                            )
                            ->when(
                                $data['name_max_length'],
                                fn (Builder $query, $length): Builder => $query->whereRaw('LENGTH(name) <= ?', [$length]),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->modal()
                    ->modalHeading('Редактировать город')
                    ->modalSubmitActionLabel('Сохранить изменения')
                    ->modalCancelActionLabel('Отмена')
                    ->modalWidth('4xl')
                    ->slideOver()
                    ->successNotificationTitle('Город обновлен'),

                Tables\Actions\DeleteAction::make()
                    ->successNotificationTitle('Город удален'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->successNotificationTitle('Выбранные города удалены'),
                ]),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->modal()
                    ->modalHeading('Создать город')
                    ->modalSubmitActionLabel('Создать')
                    ->modalCancelActionLabel('Отмена')
                    ->modalWidth('4xl')
                    ->slideOver()
                    ->successNotificationTitle('Город создан'),
            ])
            ->defaultSort('name', 'asc')
            ->defaultPaginationPageOption(25)
            ->striped();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCities::route('/'),
        ];
    }
}
