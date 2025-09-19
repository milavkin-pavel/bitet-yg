<?php

namespace App\Filament\Pages;

use App\Models\Location;
use App\Models\LocationGroup;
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

class LocationGroupingPage extends Page implements HasTable
{
    use InteractsWithTable;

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
            ->query($this->getLocationsWithSimilar())
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Название локации')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('similar_locations')
                    ->label('Возможные связи')
                    ->getStateUsing(function ($record) {
                        $similar = $this->getSimilarLocations($record);
                        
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
                        $similar = $this->getSimilarLocations($record);
                        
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
                    ->visible(fn ($record) => $this->hasSimilarLocations($record))
                    ->form([
                        Forms\Components\TextInput::make('group_name')
                            ->label('Название группы')
                            ->required()
                            ->default(fn ($record) => $this->generateGroupName($record)),
                        
                        Forms\Components\Select::make('selected_locations')
                            ->label('Выберите локации для группировки')
                            ->multiple()
                            ->options(function ($record) {
                                $similar = $this->getSimilarLocations($record);
                                return $similar->pluck('display_name', 'id');
                            })
                            ->default(function ($record) {
                                $similar = $this->getSimilarLocations($record);
                                return $similar->pluck('id')->toArray();
                            })
                            ->required(),
                    ])
                    ->action(function (array $data, $record) {
                        $this->createLocationGroup($data, $record);
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkAction::make('bulk_group')
                    ->label('Сгруппировать выбранные')
                    ->icon('heroicon-o-squares-2x2')
                    ->color('primary')
                    ->form([
                        Forms\Components\TextInput::make('group_name')
                            ->label('Название группы')
                            ->required(),
                    ])
                    ->action(function (Collection $records, array $data) {
                        $this->createBulkLocationGroup($data, $records);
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
        $group = LocationGroup::create([
            'name' => $data['group_name'],
            'region' => $record->region_title,
        ]);
        
        // Включаем текущую локацию в список для обновления
        $locationIds = array_merge($data['selected_locations'], [$record->id]);
        
        // Привязываем выбранные локации к группе
        Location::whereIn('id', $locationIds)
            ->update(['location_group_id' => $group->id]);
        
        Notification::make()
            ->title('Группа создана успешно')
            ->success()
            ->send();
    }

    protected function createBulkLocationGroup(array $data, Collection $records): void
    {
        $group = LocationGroup::create([
            'name' => $data['group_name'],
        ]);
        
        // Привязываем все выбранные локации к группе
        $records->each(function ($record) use ($group) {
            $record->update(['location_group_id' => $group->id]);
        });
        
        Notification::make()
            ->title('Группа создана успешно')
            ->success()
            ->send();
    }

    protected function getLocationsWithSimilar(): Builder
    {
        $ungroupedLocations = Location::whereNull('location_group_id')->get();
        $locationsWithSimilar = collect();
        
        foreach ($ungroupedLocations as $location) {
            if ($this->hasSimilarLocations($location)) {
                $locationsWithSimilar->push($location->id);
            }
        }
        
        return Location::query()->whereIn('id', $locationsWithSimilar);
    }

    protected function hasSimilarLocations(Location $location): bool
    {
        $keywords = $location->extractKeywords($location->title);
        $keywords = array_merge($keywords, $location->extractKeywords($location->title_custom));
        $keywords = array_unique($keywords);
        
        if (empty($keywords)) {
            return false;
        }
        
        return Location::query()
            ->where('id', '!=', $location->id)
            ->whereNull('location_group_id')
            ->where(function ($query) use ($keywords) {
                foreach ($keywords as $keyword) {
                    if (strlen($keyword) >= 5) {
                        $query->orWhere('title', 'LIKE', '%' . $keyword . '%')
                              ->orWhere('title_custom', 'LIKE', '%' . $keyword . '%');
                    }
                }
            })
            ->exists();
    }

    protected function getSimilarLocations(Location $location): Collection
    {
        $keywords = $location->extractKeywords($location->title);
        $keywords = array_merge($keywords, $location->extractKeywords($location->title_custom));
        $keywords = array_unique($keywords);
        
        if (empty($keywords)) {
            return collect();
        }
        
        return Location::query()
            ->where('id', '!=', $location->id)
            ->whereNull('location_group_id')
            ->where(function ($query) use ($keywords) {
                foreach ($keywords as $keyword) {
                    if (strlen($keyword) >= 5) {
                        $query->orWhere('title', 'LIKE', '%' . $keyword . '%')
                              ->orWhere('title_custom', 'LIKE', '%' . $keyword . '%');
                    }
                }
            })
            ->limit(10)
            ->get();
    }
}
