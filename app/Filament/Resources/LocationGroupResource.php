<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LocationGroupResource\Pages;
use App\Models\LocationGroup;
use App\Models\City;
use App\Models\Location;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Artisan;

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
            ->schema([
                // Основная информация
                Forms\Components\Section::make('Основная информация')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Название')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Введите название справочника автовокзалов')
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('region')
                            ->label('Регион')
                            ->maxLength(255)
                            ->placeholder('Введите название региона')
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('country')
                            ->label('Страна')
                            ->maxLength(255)
                            ->placeholder('Введите название страны')
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                // Связи
                Forms\Components\Section::make('Связи')
                    ->schema([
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
                            ])
                            ->createOptionUsing(function (array $data): int {
                                return City::create($data)->getKey();
                            })
                            ->helperText('Выберите города, которые будут связаны с этой группой автовокзалов')
                            ->columnSpan(1),

                        Forms\Components\Select::make('location_ids')
                            ->label('Автовокзалы')
                            ->options(Location::all()->pluck('display_name_with_provider', 'id'))
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->optionsLimit(10000)
                            ->afterStateUpdated(function ($state, callable $set, $get, $record) {
                                if ($record) {
                                    // Сначала убираем все связи
                                    Location::where('location_group_id', $record->id)->update(['location_group_id' => null]);

                                    // Затем устанавливаем новые связи
                                    if (!empty($state)) {
                                        Location::whereIn('id', $state)->update(['location_group_id' => $record->id]);
                                    }
                                }
                            })
                            ->dehydrated(false)
                            ->helperText('Выберите автовокзалы, которые будут принадлежать этой группе')
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                // SEO настройки
                Forms\Components\Section::make('SEO настройки')
                    ->schema([
                        Forms\Components\TextInput::make('seo_title')
                            ->label('SEO заголовок')
                            ->maxLength(255)
                            ->placeholder('Введите SEO заголовок')
                            ->columnSpan(1),

                        Forms\Components\Textarea::make('seo_description')
                            ->label('SEO описание')
                            ->rows(3)
                            ->placeholder('Введите SEO описание')
                            ->columnSpan(1),
                    ])
                    ->columns(2)
                    ->collapsible(),

                // Контактная информация
                Forms\Components\Section::make('Контактная информация')
                    ->schema([
                        Forms\Components\TextInput::make('address')
                            ->label('Адрес')
                            ->maxLength(255)
                            ->placeholder('Введите адрес')
                            ->columnSpan(2),

                        Forms\Components\TextInput::make('phone')
                            ->label('Телефон')
                            ->maxLength(255)
                            ->placeholder('Введите телефон')
                            ->columnSpan(1),

                        Forms\Components\Textarea::make('working_hours')
                            ->label('Режим работы')
                            ->rows(3)
                            ->placeholder('Введите режим работы')
                            ->columnSpan(1),
                    ])
                    ->columns(2)
                    ->collapsible(),

                // Дополнительная информация
                Forms\Components\Section::make('Дополнительная информация')
                    ->schema([
                        Forms\Components\Textarea::make('how_to_get')
                            ->label('Как добраться')
                            ->rows(4)
                            ->placeholder('Опишите, как добраться до автовокзала')
                            ->columnSpan(1),

                        Forms\Components\RichEditor::make('description')
                            ->label('Детальное описание')
                            ->placeholder('Введите детальное описание автовокзала')
                            ->columnSpan(1),
                    ])
                    ->columns(1)
                    ->collapsible(),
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

                Tables\Columns\TextColumn::make('region')
                    ->label('Регион')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('country')
                    ->label('Страна')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('locations.display_name')
                    ->label('Автовокзалы')
                    ->badge()
                    ->separator(', ')
                    ->limit(50)
                    ->searchable(),

                Tables\Columns\TextColumn::make('cities.name')
                    ->label('Связанные города')
                    ->badge()
                    ->separator(', ')
                    ->limit(50)
                    ->searchable(),

                Tables\Columns\TextColumn::make('address')
                    ->label('Адрес')
                    ->limit(50)
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label('Телефон')
                    ->searchable()
                    ->toggleable(),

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
                Tables\Filters\SelectFilter::make('cities')
                    ->label('Город')
                    ->relationship('cities', 'name')
                    ->searchable()
                    ->preload()
                    ->multiple(),

                Tables\Filters\SelectFilter::make('region')
                    ->label('Регион')
                    ->options(fn () => LocationGroup::distinct()->pluck('region', 'region')->filter())
                    ->searchable()
                    ->multiple(),

                Tables\Filters\SelectFilter::make('country')
                    ->label('Страна')
                    ->options(fn () => LocationGroup::distinct()->pluck('country', 'country')->filter())
                    ->searchable()
                    ->multiple(),

                Tables\Filters\Filter::make('has_locations')
                    ->label('С автовокзалами')
                    ->query(fn ($query) => $query->has('locations')),

                Tables\Filters\Filter::make('no_locations')
                    ->label('Без автовокзалов')
                    ->query(fn ($query) => $query->doesntHave('locations')),

                Tables\Filters\Filter::make('has_address')
                    ->label('С адресом')
                    ->query(fn ($query) => $query->whereNotNull('address')->where('address', '!=', '')),

                Tables\Filters\Filter::make('has_phone')
                    ->label('С телефоном')
                    ->query(fn ($query) => $query->whereNotNull('phone')->where('phone', '!=', '')),

                Tables\Filters\Filter::make('has_seo')
                    ->label('С SEO данными')
                    ->query(fn ($query) => $query->where(function ($q) {
                        $q->whereNotNull('seo_title')->where('seo_title', '!=', '')
                          ->orWhere(function ($q2) {
                              $q2->whereNotNull('seo_description')->where('seo_description', '!=', '');
                          });
                    })),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->modal()
                    ->modalHeading('Редактировать группу автовокзалов')
                    ->modalSubmitActionLabel('Сохранить изменения')
                    ->modalCancelActionLabel('Отмена')
                    ->modalWidth('7xl')
                    ->successNotificationTitle('Группа автовокзалов обновлена')
                    ->after(function () {
                        // Очищаем весь кеш сайта после сохранения
                        Artisan::call('cache:clear');
                        Artisan::call('config:clear');
                        Artisan::call('route:clear');
                        Artisan::call('view:clear');
                    }),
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
                    ->modalWidth('7xl')
                    ->successNotificationTitle('Группа автовокзалов создана')
                    ->after(function () {
                        // Очищаем весь кеш сайта после создания
                        Artisan::call('cache:clear');
                        Artisan::call('config:clear');
                        Artisan::call('route:clear');
                        Artisan::call('view:clear');
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLocationGroups::route('/'),
        ];
    }
}
