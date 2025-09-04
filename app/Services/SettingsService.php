<?php

namespace App\Services;

use App\Models\Settings;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class SettingsService
{
    /**
     * Получить настройки с кешированием
     */
    public function getSettings(): Settings
    {
        return Cache::remember('settings', 3600, function () {
            return Settings::query()->firstOrNew();
        });
    }

    /**
     * Получить список активных провайдеров
     */
    public function getEnabledProviders(): array
    {
        $settings = $this->getSettings();
        return $settings->getEnabledProviders();
    }

    /**
     * Очистить кеш настроек
     */
    public function clearCache(): void
    {
        Cache::forget('settings');
        Cache::flush();
    }

    /**
     * Обновить настройки и очистить кеш
     */
    public function updateSettings(array $data): Settings
    {
        $settings = Settings::query()->firstOrNew();
        $settings->fill($data);
        $settings->save();
        
        $this->clearCache();
        
        return $settings;
    }

    /**
     * Проверить, активен ли провайдер
     */
    public function isProviderEnabled(string $provider): bool
    {
        $enabledProviders = $this->getEnabledProviders();
        return in_array($provider, $enabledProviders, true);
    }

    /**
     * Получить список всех доступных провайдеров
     */
    public function getAvailableProviders(): array
    {
        return Settings::getAvailableProviders();
    }
}
