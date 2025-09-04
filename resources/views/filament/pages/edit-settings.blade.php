<x-filament-panels::page>
    <div class="space-y-6">
        <!-- Форма настроек -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <x-filament-panels::form wire:submit="save">
                <div class="p-6">
                    {{ $this->form }}
                </div>

                <!-- Кнопки действий -->
                <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 rounded-b-xl border-t border-gray-200 dark:border-gray-600">
                    <div class="flex justify-between items-center">
                        <div class="text-sm text-gray-500 dark:text-gray-400">
                            <x-heroicon-o-information-circle class="w-4 h-4 inline mr-1" />
                            Изменения сохраняются автоматически и применяются немедленно
                        </div>
                        <div class="flex justify-end">
                            <x-filament::button
                                type="submit"
                                color="primary"
                                icon="heroicon-o-check"
                            >
                                Сохранить настройки
                            </x-filament::button>
                        </div>
                    </div>
                </div>
            </x-filament-panels::form>
        </div>

        <!-- Дополнительная информация -->
        <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <x-heroicon-o-exclamation-triangle class="w-5 h-5 text-amber-400" />
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-amber-800 dark:text-amber-200">
                        Важная информация
                    </h3>
                    <div class="mt-2 text-sm text-amber-700 dark:text-amber-300">
                        <ul class="list-disc list-inside space-y-1">
                            <li>После изменения настроек API рекомендуется протестировать подключения</li>
                            <li>Изменения в настройках провайдеров влияют на доступность поиска билетов</li>
                            <li>Наценка на билеты применяется ко всем новым бронированиям</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>