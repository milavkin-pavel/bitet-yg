<x-filament::page>
    <div class="space-y-8 font-sans antialiased bg-gradient-to-br from-gray-50 to-blue-50">
        <!-- Форма экспорта с улучшенным дизайном -->
        <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-3xl">
            <div class="bg-gradient-to-r from-indigo-50 to-blue-50 p-6">
                <div class="flex items-center space-x-4 mb-4">
                    <x-heroicon-o-adjustments-horizontal class="w-8 h-8 text-indigo-600 bg-indigo-100 rounded-full p-1.5 shadow-md" />
                    <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Параметры экспорта</h2>
                </div>
                
                <form wire:submit.prevent="export" class="space-y-4">
                    {{ $this->form }}
                    
                    <div class="mt-6">
                        <x-filament::button 
                            type="submit" 
                            size="lg" 
                            class="export-button w-full md:w-auto 
                                   bg-gradient-to-r from-emerald-600 to-emerald-700 
                                   text-white font-semibold tracking-wide 
                                   rounded-xl shadow-md hover:shadow-lg 
                                   transition-all duration-300 
                                   transform hover:-translate-y-1"
                        >
                            <div class="flex items-center gap-3">
                                <x-heroicon-o-arrow-down-tray class="w-6 h-6" />
                                <span>Экспортировать</span>
                            </div>
                        </x-filament::button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Информация о прибыли с улучшенной визуализацией -->
        <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-50 to-green-50 p-6">
                <div class="flex items-center space-x-4 mb-4">
                    <x-heroicon-o-chart-bar class="w-8 h-8 text-emerald-600 bg-emerald-100 rounded-full p-1.5 shadow-md" />
                    <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Информация о прибыли</h2>
                </div>
                
                <p class="text-gray-600 mb-4 flex items-center bg-blue-50 p-3 rounded-xl shadow-sm">
                    <x-heroicon-o-information-circle class="w-7 h-7 mr-3 text-blue-500" />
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
                    <div class="bg-white rounded-3xl p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:scale-[1.02]">
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="text-emerald-700 text-lg font-semibold mb-2 flex items-center">
                                    <x-heroicon-o-banknotes class="w-7 h-7 mr-3 bg-emerald-100 rounded-full p-1.5" />
                                    Продажи
                                </div>
                                <div class="text-gray-800 text-3xl font-bold tracking-tight">{{ number_format($sales, 2, ',', ' ') }} ₽</div>
                            </div>
                            <div class="bg-emerald-50 p-3 rounded-xl shadow-md">
                                <x-heroicon-o-shopping-cart class="w-7 h-7 text-emerald-600" />
                            </div>
                        </div>
                        <div class="text-gray-600 mt-3 flex items-center text-sm bg-emerald-50 p-2 rounded-lg">
                            <x-heroicon-o-ticket class="w-5 h-5 mr-2" />
                            Количество: {{ $salesCount }}
                        </div>
                    </div>
                    
                    <!-- Возвраты -->
                    <div class="bg-white rounded-3xl p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:scale-[1.02]">
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="text-red-700 text-lg font-semibold mb-2 flex items-center">
                                    <x-heroicon-o-arrow-uturn-left class="w-7 h-7 mr-3 bg-red-100 rounded-full p-1.5" />
                                    Возвраты
                                </div>
                                <div class="text-gray-800 text-3xl font-bold tracking-tight">{{ number_format($returns, 2, ',', ' ') }} ₽</div>
                            </div>
                            <div class="bg-red-50 p-3 rounded-xl shadow-md">
                                <x-heroicon-o-arrow-path class="w-7 h-7 text-red-600" />
                            </div>
                        </div>
                        <div class="text-gray-600 mt-3 flex items-center text-sm bg-red-50 p-2 rounded-lg">
                            <x-heroicon-o-ticket class="w-5 h-5 mr-2" />
                            Количество: {{ $returnsCount }}
                        </div>
                    </div>
                    
                    <!-- Удержания -->
                    <div class="bg-white rounded-3xl p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:scale-[1.02]">
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="text-amber-700 text-lg font-semibold mb-2 flex items-center">
                                    <x-heroicon-o-scale class="w-7 h-7 mr-3 bg-amber-100 rounded-full p-1.5" />
                                    Удержания
                                </div>
                                <div class="text-gray-800 text-3xl font-bold tracking-tight">{{ number_format($retentions, 2, ',', ' ') }} ₽</div>
                            </div>
                            <div class="bg-amber-50 p-3 rounded-xl shadow-md">
                                <x-heroicon-o-currency-dollar class="w-7 h-7 text-amber-600" />
                            </div>
                        </div>
                        <div class="text-gray-600 mt-3 flex items-center text-sm bg-amber-50 p-2 rounded-lg">
                            <x-heroicon-o-ticket class="w-5 h-5 mr-2" />
                            От возвратов: {{ $returnsCount }}
                        </div>
                    </div>
                    
                    <!-- Итоговая прибыль -->
                    <div class="col-span-1 md:col-span-3 bg-white rounded-3xl p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:scale-[1.01]">
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="text-blue-700 text-lg font-semibold mb-2 flex items-center">
                                    <x-heroicon-o-chart-pie class="w-7 h-7 mr-3 bg-blue-100 rounded-full p-1.5" />
                                    Итоговая прибыль
                                </div>
                                <div class="text-gray-800 text-4xl font-bold tracking-tight">{{ number_format($profit, 2, ',', ' ') }} ₽</div>
                            </div>
                            <div class="bg-blue-50 p-3 rounded-xl shadow-md">
                                <x-heroicon-o-calculator class="w-7 h-7 text-blue-600" />
                            </div>
                        </div>
                        <div class="text-gray-600 mt-3 flex items-center gap-2 text-sm">
                            <span class="bg-blue-50 text-blue-700 px-3 py-1.5 rounded-full text-xs font-medium shadow-sm">
                                Период: {{ \Carbon\Carbon::parse($dateFrom)->format('d.m.Y') }} - {{ \Carbon\Carbon::parse($dateTo)->format('d.m.Y') }}
                            </span>
                            <span class="bg-blue-50 text-blue-700 px-3 py-1.5 rounded-full text-xs font-medium shadow-sm">
                                Автовокзал: {{ $busStationName }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Инструкция с современным дизайном -->
        <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-purple-50 to-pink-50 p-6">
                <div class="flex items-center space-x-4 mb-4">
                    <x-heroicon-o-light-bulb class="w-8 h-8 text-purple-600 bg-purple-100 rounded-full p-1.5 shadow-md" />
                    <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Инструкция по экспорту</h2>
                </div>
                
                <div class="space-y-6">
                    @php $steps = [
                        ['icon' => 'calendar', 'title' => 'Выберите диапазон дат', 'description' => 'Укажите период, за который хотите выгрузить данные о билетах'],
                        ['icon' => 'building-office', 'title' => 'Выберите автовокзал', 'description' => 'Выберите конкретный автовокзал или оставьте "Все автовокзалы"'],
                        ['icon' => 'ticket', 'title' => 'Выберите тип билетов', 'description' => 'Укажите, какие билеты нужно выгрузить - оплаченные или отмененные'],
                        ['icon' => 'arrow-down-tray', 'title' => 'Нажмите кнопку "Экспортировать"', 'description' => 'После нажатия начнется загрузка файла Excel с данными']
                    ]; @endphp
                    
                    @foreach($steps as $index => $step)
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <div class="bg-purple-100 text-purple-700 w-10 h-10 rounded-full flex items-center justify-center font-bold shadow-md">
                                    {{ $index + 1 }}
                                </div>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                    <x-dynamic-component 
                                        :component="'heroicon-o-' . $step['icon']" 
                                        class="w-6 h-6 mr-2 text-purple-500 bg-purple-100 rounded-full p-1" 
                                    />
                                    {{ $step['title'] }}
                                </h3>
                                <p class="text-gray-600 text-sm">{{ $step['description'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-filament::page>
