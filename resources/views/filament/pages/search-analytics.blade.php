<x-filament-panels::page>
    <div class="space-y-6">
        <!-- Форма фильтров -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            {{ $this->form }}
        </div>

        <!-- Общая статистика -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <x-heroicon-o-magnifying-glass class="h-8 w-8 text-blue-600" />
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Всего поисков</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($totalSearches) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <x-heroicon-o-arrow-right class="h-8 w-8 text-green-600" />
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Уникальных направлений</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($uniqueRoutes) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <x-heroicon-o-x-circle class="h-8 w-8 text-red-600" />
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Направлений без билетов</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($noTicketsStats->count()) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Статистика по пунктам отправления -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center">
                    <x-heroicon-o-map-pin class="h-5 w-5 text-blue-600 mr-2" />
                    Топ пунктов отправления
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Самые популярные пункты отправления за выбранный период
                </p>
            </div>
            <div class="p-6">
                @if($departureStats->count() > 0)
                    <div class="space-y-4">
                        @foreach($departureStats as $stat)
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $stat['location'] }}
                                        </span>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $stat['count'] }} ({{ $stat['percentage'] }}%)
                                        </span>
                                    </div>
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                        <div class="bg-blue-600 h-2 rounded-full transition-all duration-300" 
                                             style="width: {{ min($stat['percentage'], 100) }}%"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <x-heroicon-o-magnifying-glass class="h-12 w-12 text-gray-400 mx-auto mb-4" />
                        <p class="text-gray-500 dark:text-gray-400">Нет данных за выбранный период</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Статистика по пунктам прибытия -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center">
                    <x-heroicon-o-flag class="h-5 w-5 text-green-600 mr-2" />
                    Топ пунктов прибытия
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Самые популярные пункты прибытия за выбранный период
                </p>
            </div>
            <div class="p-6">
                @if($arrivalStats->count() > 0)
                    <div class="space-y-4">
                        @foreach($arrivalStats as $stat)
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $stat['location'] }}
                                        </span>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $stat['count'] }} ({{ $stat['percentage'] }}%)
                                        </span>
                                    </div>
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                        <div class="bg-green-600 h-2 rounded-full transition-all duration-300" 
                                             style="width: {{ min($stat['percentage'], 100) }}%"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <x-heroicon-o-magnifying-glass class="h-12 w-12 text-gray-400 mx-auto mb-4" />
                        <p class="text-gray-500 dark:text-gray-400">Нет данных за выбранный период</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Статистика по направлениям -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center">
                    <x-heroicon-o-arrow-right class="h-5 w-5 text-purple-600 mr-2" />
                    Популярные направления
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Самые востребованные маршруты за выбранный период
                </p>
            </div>
            <div class="p-6">
                @if($routeStats->count() > 0)
                    <div class="space-y-4">
                        @foreach($routeStats as $stat)
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $stat['route'] }}
                                        </span>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $stat['count'] }} ({{ $stat['percentage'] }}%)
                                        </span>
                                    </div>
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                        <div class="bg-purple-600 h-2 rounded-full transition-all duration-300" 
                                             style="width: {{ min($stat['percentage'], 100) }}%"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <x-heroicon-o-magnifying-glass class="h-12 w-12 text-gray-400 mx-auto mb-4" />
                        <p class="text-gray-500 dark:text-gray-400">Нет данных за выбранный период</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Направления без билетов -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center">
                    <x-heroicon-o-x-circle class="h-5 w-5 text-red-600 mr-2" />
                    Направления без билетов
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Маршруты, по которым пользователи искали билеты, но не нашли
                </p>
            </div>
            <div class="p-6">
                @if($noTicketsStats->count() > 0)
                    <div class="space-y-4">
                        @foreach($noTicketsStats as $stat)
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $stat['route'] }}
                                        </span>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $stat['count'] }} поисков
                                        </span>
                                    </div>
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                        <div class="bg-red-600 h-2 rounded-full transition-all duration-300" 
                                             style="width: {{ min(($stat['count'] / max($noTicketsStats->max('count'), 1)) * 100, 100) }}%"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <x-heroicon-o-check-circle class="h-12 w-12 text-green-400 mx-auto mb-4" />
                        <p class="text-gray-500 dark:text-gray-400">Все направления имеют доступные билеты</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-filament-panels::page>
