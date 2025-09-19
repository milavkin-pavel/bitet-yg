<?php

namespace App\Filament\Pages;

use App\Models\Location;
use App\Models\LocationGroup;
use App\Services\LocationGroupingService;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class LocationGroupingPage extends Page implements HasTable
{
    use InteractsWithTable;

    protected LocationGroupingService $groupingService;

    public function __construct()
    {
        $this->groupingService = app(LocationGroupingService::class);
    }

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';
    protected static string $view = 'filament.pages.location-grouping';
    protected static ?string $navigationLabel = 'Группировка локаций';
    protected static ?string $title = 'Группировка локаций по схожим названиям';
    protected static ?string $navigationGroup = 'Автовокзалы';

    public function getMaxContentWidth(): ?string
    {
        return 'full';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->groupingService->getLocationsWithSimilar(request()->query()))
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Название локации')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->getStateUsing(function ($record) {
                        // Функция для проверки, что текст состоит из одного слова
                        $isSingleWord = function($text) {
                            if (empty($text)) return false;
                            $trimmed = trim($text);
                            // Проверяем, что в тексте нет пробелов и символов "/"
                            return strpos($trimmed, ' ') === false && strpos($trimmed, '/') === false;
                        };
                        
                        // Показываем title_custom если он есть и состоит из одного слова, иначе title
                        $displayTitle = !empty($record->title_custom) && 
                                      $isSingleWord($record->title_custom)
                                      ? $record->title_custom 
                                      : $record->title;
                        
                        // Дополнительная проверка, что название состоит из одного слова
                        if ($isSingleWord($displayTitle)) {
                            return $displayTitle;
                        }
                        
                        return $record->title;
                    }),

                Tables\Columns\TextColumn::make('similar_locations')
                    ->label('Возможные связи')
                    ->getStateUsing(function ($record) {
                        $similar = $this->groupingService->getSimilarLocations($record);
                        
                        if ($similar->isEmpty()) {
                            return '<span class="text-gray-400">Нет схожих локаций</span>';
                        }
                        
                        $totalCount = $similar->count();
                        
                        if ($totalCount <= 4) {
                            return $similar->map(function ($location) {
                                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mr-1 mb-1">' . 
                                       e($location->display_name) . 
                                       '</span>';
                            })->join('');
                        } else {
                            $firstFour = $similar->take(4);
                            $remainingCount = $totalCount - 4;
                            
                            $displayed = $firstFour->map(function ($location) {
                                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mr-1 mb-1">' . 
                                       e($location->display_name) . 
                                       '</span>';
                            })->join('');
                            
                            $countBadge = '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 mr-1 mb-1">' . 
                                         '+ еще ' . $remainingCount . 
                                         '</span>';
                            
                            return $displayed . $countBadge;
                        }
                    })
                    ->html(),

                Tables\Columns\TextColumn::make('actions')
                    ->label('Действия')
                    ->getStateUsing(function ($record) {
                        $similar = $this->groupingService->getSimilarLocations($record);
                        
                        if ($similar->isEmpty()) {
                            return '<span class="text-gray-400">Нет схожих локаций</span>';
                        }
                        
                        return '<button type="button" 
                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                wire:click="openGroupingModal(' . $record->id . ')">
                                Сгруппировать
                            </button>';
                    })
                    ->html(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('provider_id')
                    ->label('Провайдер')
                    ->options(config('app.bus_stations', []))
                    ->searchable(),
            ])
            ->actions([
                Tables\Actions\Action::make('group')
                    ->label('Сгруппировать')
                    ->icon('heroicon-o-squares-2x2')
                    ->color('primary')
                    ->visible(fn ($record) => $this->groupingService->hasSimilarLocations($record))
                    ->form([
                        Forms\Components\TextInput::make('group_name')
                            ->label('Название группы')
                            ->required()
                            ->default(fn ($record) => $this->generateGroupName($record)),
                        
                        Forms\Components\Select::make('selected_locations')
                            ->label('Выберите локации для группировки')
                            ->multiple()
                            ->options(function ($record) {
                                $similar = $this->groupingService->getSimilarLocations($record);
                                return $similar->pluck('display_name', 'id');
                            })
                            ->default(function ($record) {
                                $similar = $this->groupingService->getSimilarLocations($record);
                                return $similar->pluck('id')->toArray();
                            })
                            ->required(),
                    ])
                    ->action(function (array $data, $record) {
                        $this->createLocationGroup($data, $record);
                    }),
            ]);
    }


    protected function generateGroupName(Location $location): string
    {
        $keywords = $location->extractKeywords($location->title);
        $keywords = array_merge($keywords, $location->extractKeywords($location->title_custom));
        $keywords = array_unique($keywords);
        
        if (empty($keywords)) {
            return $location->title;
        }
        
        // Берем первое ключевое слово как основу для названия группы
        return $keywords[0];
    }

    protected function createLocationGroup(array $data, Location $record): void
    {
        $this->groupingService->createLocationGroup($data, $record);
        
        Notification::make()
            ->title('Группа создана успешно')
            ->success()
            ->send();
    }


}
