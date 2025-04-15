
<x-filament::page>
    <div class="space-y-6">
        <!-- Форма экспорта -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center space-x-2 mb-4">
                <x-heroicon-o-adjustments-horizontal class="w-6 h-6 text-primary-500" />
                <h2 class="text-xl font-bold text-gray-900">Параметры экспорта</h2>
            </div>
            
            <form wire:submit.prevent="export">
                {{ $this->form }}
                
                <div class="mt-6">
                    <x-filament::button type="submit" size="lg" class="w-full md:w-auto">
                        <div class="flex items-center gap-2">
                            <x-heroicon-o-arrow-down-tray class="w-5 h-5" />
                            <span>Экспортировать</span>
                        </div>
                    </x-filament::button>
                </div>
            </form>
        </div>
        
        <!-- Информация о прибыли -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center space-x-2 mb-4">
                <x-heroicon-o-chart-bar class="w-6 h-6 text-primary-500" />
                <h2 class="text-xl font-bold text-gray-900">Информация о прибыли</h2>
            </div>
            
            <p class="text-gray-600 mb-4 flex items-center">
                <x-heroicon-o-information-circle class="w-5 h-5 mr-2 text-blue-500" />
                Сумма прибыли отображается только в интерфейсе и не экспортируется в Excel файл.
            </p>
            
            @php
                // Получаем данные для расчета
                $dateFrom = $this->data['date_from'] ?? \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d');
                $dateTo = $this->data['date_to'] ?? \Carbon\Carbon::now()->format('Y-m-d');
                $busStationId = $this->data['bus_station_id'] ?? null;
                
                // Базовый запрос
                $baseQuery = \App\Models\TicketPassenger::query()
                    ->whereHas('ticket', function ($query) use ($dateFrom, $dateTo, $busStationId) {
                        $query->whereDate('departDate', '>=', $dateFrom)
                              ->whereDate('departDate', '<=', $dateTo);
                        
                        if ($busStationId !== null) {
                            $query->where('bus_station_id', $busStationId);
                        }
                    });
                
                // Продажи
                $salesQuery = clone $baseQuery;
                $salesQuery->where('status', 'Оплачен');
                
                $sales = $salesQuery->with('ticket')->get()->sum(function ($record) {
                    return ( $record->price + ($record->priceBaggage * $record->numberBaggage ?: 0) + ($record->priceServiceCharge ?: 0) ) * $record->ticket->getExtraChargeMultiFactor();
                });
                
                $salesCount = $salesQuery->count();
                
                // Возвраты
                $returnsQuery = clone $baseQuery;
                $returnsQuery->where('status', 'Отменен');
                
                $returns = $returnsQuery->with('ticket')->get()->sum(function ($record) {
                    return $record->totalReturn;
                });
                
                $returnsCount = $returnsQuery->count();
                
                // Удержания
                $retentions = $returnsQuery->with('ticket')->get()->sum(function ($record) {
                    $totalPrice = $record->price + ($record->priceBaggage * $record->numberBaggage ?: 0) + ($record->priceServiceCharge ?: 0);
                    return $totalPrice - $record->totalReturn;
                });
                
                // Итоговая прибыль
                $profitQuery = clone $baseQuery;
                $profit = $profitQuery->whereIn('status', ['Оплачен', 'Отменен'])->get()->sum(function ($record) {
                    $basePrice = $record->price + ($record->priceBaggage * $record->numberBaggage ?: 0) + ($record->priceServiceCharge ?: 0);
                    $factor = $record->ticket->getExtraChargeMultiFactor();
                    
                    return $basePrice * ($factor - 1);
                });
                
                // Получаем название автовокзала для отображения
                $busStationName = "Все автовокзалы";
                if ($busStationId !== null) {
                    $busStations = config('app.bus_stations', []);
                    if (isset($busStations[$busStationId]['name'])) {
                        $busStationName = $busStations[$busStationId]['name'];
                    }
                }
            @endphp
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
                <!-- Продажи -->
                <div class="bg-green-50 rounded-xl p-5 shadow-sm border border-green-200 transition-all hover:shadow-md">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-green-700 text-lg font-semibold mb-1 flex items-center">
                                <x-heroicon-o-banknotes class="w-5 h-5 mr-2" />
                                Продажи
                            </div>
                            <div class="text-gray-800 text-2xl font-bold">{{ number_format($sales, 2, ',', ' ') }} ₽</div>
                        </div>
                        <div class="bg-green-100 p-2 rounded-full">
                            <x-heroicon-o-shopping-cart class="w-6 h-6 text-green-600" />
                        </div>
                    </div>
                    <div class="text-gray-600 mt-2 flex items-center text-sm">
                        <x-heroicon-o-ticket class="w-4 h-4 mr-1" />
                        Количество: {{ $salesCount }}
                    </div>
                </div>
                
                <!-- Возвраты -->
                <div class="bg-red-50 rounded-xl p-5 shadow-sm border border-red-200 transition-all hover:shadow-md">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-red-700 text-lg font-semibold mb-1 flex items-center">
                                <x-heroicon-o-arrow-uturn-left class="w-5 h-5 mr-2" />
                                Возвраты
                            </div>
                            <div class="text-gray-800 text-2xl font-bold">{{ number_format($returns, 2, ',', ' ') }} ₽</div>
                        </div>
                        <div class="bg-red-100 p-2 rounded-full">
                            <x-heroicon-o-arrow-path class="w-6 h-6 text-red-600" />
                        </div>
                    </div>
                    <div class="text-gray-600 mt-2 flex items-center text-sm">
                        <x-heroicon-o-ticket class="w-4 h-4 mr-1" />
                        Количество: {{ $returnsCount }}
                    </div>
                </div>
                
                <!-- Удержания -->
                <div class="bg-amber-50 rounded-xl p-5 shadow-sm border border-amber-200 transition-all hover:shadow-md">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-amber-700 text-lg font-semibold mb-1 flex items-center">
                                <x-heroicon-o-scale class="w-5 h-5 mr-2" />
                                Удержания автовокзалом
                            </div>
                            <div class="text-gray-800 text-2xl font-bold">{{ number_format($retentions, 2, ',', ' ') }} ₽</div>
                        </div>
                        <div class="bg-amber-100 p-2 rounded-full">
                            <x-heroicon-o-currency-dollar class="w-6 h-6 text-amber-600" />
                        </div>
                    </div>
                    <div class="text-gray-600 mt-2 flex items-center text-sm">
                        <x-heroicon-o-ticket class="w-4 h-4 mr-1" />
                        От возвратов: {{ $returnsCount }}
                    </div>
                </div>
                
                <!-- Итоговая прибыль -->
                <div class="col-span-1 md:col-span-3 bg-blue-50 rounded-xl p-5 shadow-sm border border-blue-200 transition-all hover:shadow-md">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-blue-700 text-lg font-semibold mb-1 flex items-center">
                                <x-heroicon-o-chart-pie class="w-5 h-5 mr-2" />
                                Итоговая прибыль
                            </div>
                            <div class="text-gray-800 text-3xl font-bold">{{ number_format($profit, 2, ',', ' ') }} ₽</div>
                        </div>
                        <div class="bg-blue-100 p-2 rounded-full">
                            <x-heroicon-o-calculator class="w-6 h-6 text-blue-600" />
                        </div>
                    </div>
                    <div class="text-gray-600 mt-2 flex items-center gap-2 text-sm">
                        <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded-full text-xs font-medium">
                            Период: {{ \Carbon\Carbon::parse($dateFrom)->format('d.m.Y') }} - {{ \Carbon\Carbon::parse($dateTo)->format('d.m.Y') }}
                        </span>
                        <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded-full text-xs font-medium">
                            Автовокзал: {{ $busStationName }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Инструкция -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center space-x-2 mb-4">
                <x-heroicon-o-light-bulb class="w-6 h-6 text-primary-500" />
                <h2 class="text-xl font-bold text-gray-900">Инструкция по экспорту</h2>
            </div>
            
            <div class="space-y-4">
                <div class="flex">
                    <div class="flex-shrink-0 mr-3">
                        <div class="bg-primary-100 rounded-full w-8 h-8 flex items-center justify-center text-primary-700 font-bold">1</div>
                    </div>
                    <div>
                        <h3 class="text-md font-medium text-gray-900 flex items-center">
                            <x-heroicon-o-calendar class="w-5 h-5 mr-2 text-primary-500" />
                            Выберите диапазон дат
                        </h3>
                        <p class="text-gray-600 text-sm">Укажите период, за который хотите выгрузить данные о билетах</p>
                    </div>
                </div>
                
                <div class="flex">
                    <div class="flex-shrink-0 mr-3">
                        <div class="bg-primary-100 rounded-full w-8 h-8 flex items-center justify-center text-primary-700 font-bold">2</div>
                    </div>
                    <div>
                        <h3 class="text-md font-medium text-gray-900 flex items-center">
                            <x-heroicon-o-building-office class="w-5 h-5 mr-2 text-primary-500" />
                            Выберите автовокзал
                        </h3>
                        <p class="text-gray-600 text-sm">Выберите конкретный автовокзал или оставьте "Все автовокзалы"</p>
                    </div>
                </div>
                
                <div class="flex">
                    <div class="flex-shrink-0 mr-3">
                        <div class="bg-primary-100 rounded-full w-8 h-8 flex items-center justify-center text-primary-700 font-bold">3</div>
                    </div>
                    <div>
                        <h3 class="text-md font-medium text-gray-900 flex items-center">
                            <x-heroicon-o-ticket class="w-5 h-5 mr-2 text-primary-500" />
                            Выберите тип билетов
                        </h3>
                        <p class="text-gray-600 text-sm">Укажите, какие билеты нужно выгрузить - оплаченные или отмененные</p>
                    </div>
                </div>
                
                <div class="flex">
                    <div class="flex-shrink-0 mr-3">
                        <div class="bg-primary-100 rounded-full w-8 h-8 flex items-center justify-center text-primary-700 font-bold">4</div>
                    </div>
                    <div>
                        <h3 class="text-md font-medium text-gray-900 flex items-center">
                            <x-heroicon-o-arrow-down-tray class="w-5 h-5 mr-2 text-primary-500" />
                            Нажмите кнопку "Экспортировать"
                        </h3>
                        <p class="text-gray-600 text-sm">После нажатия начнется загрузка файла Excel с данными</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-filament::page>
