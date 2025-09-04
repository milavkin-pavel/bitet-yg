<?php

namespace App\Console\Commands;

use App\Models\Settings;
use Illuminate\Console\Command;

class InitializeSettingsCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'settings:initialize';

    /**
     * The console command description.
     */
    protected $description = 'Initialize settings with default enabled_providers from config';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Initializing settings...');

        $settings = Settings::query()->firstOrNew();
        
        // Если enabled_providers не задан, инициализируем значениями из конфига
        if (!$settings->enabled_providers || empty($settings->enabled_providers)) {
            $defaultProviders = config('app.enabled_providers', []);
            $settings->enabled_providers = $defaultProviders;
            $settings->save();
            
            $this->info('Settings initialized with default providers: ' . implode(', ', $defaultProviders));
        } else {
            $this->info('Settings already initialized with providers: ' . implode(', ', $settings->enabled_providers));
        }

        $this->info('Done!');
    }
}
