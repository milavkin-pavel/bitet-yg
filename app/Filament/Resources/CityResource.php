<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CityResource\Pages;
use App\Models\City;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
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
use Illuminate\Support\Facades\Artisan;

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

                // Новые поля для контента
                RichEditor::make('description')
                    ->label('Детальное описание города')
                    ->default('')
                    ->toolbarButtons([
                        'blockquote',
                        'bold',
                        'bulletList',
                        'codeBlock',
                        'h1',
                        'h2',
                        'h3',
                        'h4',
                        'h5',
                        'h6',
                        'italic',
                        'link',
                        'orderedList',
                        'redo',
                        'strike',
                        'underline',
                        'undo',
                    ])
                    ->columnSpanFull()
                    ->helperText('Подробное описание города для отображения на странице (необязательно)'),

                TextInput::make('seo_title')
                    ->label('SEO заголовок')
                    ->maxLength(255)
                    ->placeholder('SEO заголовок для поисковых систем')
                    ->helperText('Заголовок для SEO (рекомендуется до 60 символов)'),

                Textarea::make('seo_description')
                    ->label('SEO описание')
                    ->rows(3)
                    ->maxLength(160)
                    ->placeholder('Краткое описание для поисковых систем')
                    ->helperText('Описание для SEO (рекомендуется до 160 символов)'),

                Textarea::make('yandex_map_script')
                    ->label('Yandex Map Script')
                    ->rows(8)
                    ->placeholder('Вставьте HTML код для встраивания Яндекс.Карты')
                    ->helperText('HTML код для отображения Яндекс.Карты на странице города')
                    ->columnSpanFull(),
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
            ])
            ->filters([
                // Фильтр по активности
                TernaryFilter::make('is_active')
                    ->label('Активность')
                    ->placeholder('Все города')
                    ->trueLabel('Только активные')
                    ->falseLabel('Только неактивные'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->modal()
                    ->modalHeading('Редактировать город')
                    ->modalSubmitActionLabel('Сохранить изменения')
                    ->modalCancelActionLabel('Отмена')
                    ->modalWidth('4xl')
                    ->successNotificationTitle('Город обновлен')
                    ->after(function () {
                        // Очищаем весь кеш сайта после сохранения
                        Artisan::call('cache:clear');
                        Artisan::call('config:clear');
                        Artisan::call('route:clear');
                        Artisan::call('view:clear');
                    }),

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
                    ->successNotificationTitle('Город создан')
                    ->after(function () {
                        // Очищаем весь кеш сайта после создания
                        Artisan::call('cache:clear');
                        Artisan::call('config:clear');
                        Artisan::call('route:clear');
                        Artisan::call('view:clear');
                    }),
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
