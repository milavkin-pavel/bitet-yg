<?php

namespace App\Console\Commands;

use App\Services\SettingsService;
use App\Services\TicketBooking\TicketBookingServiceFactory;
use Illuminate\Console\Command;

class ProvidersFromCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Accepts a provider code from config('app.enabled_providers').
     */
    protected $signature = 'providers:from {provider : Provider code from config(app.enabled_providers)}';

    /**
     * The console command description.
     */
    protected $description = 'Calls from() on the given provider and outputs the name fields.';

    public function handle(TicketBookingServiceFactory $factory, SettingsService $settingsService): int
    {
        $provider = (string) $this->argument('provider');

        $enabledProviders = $settingsService->getEnabledProviders();

        if (!in_array($provider, $enabledProviders, true)) {
            $this->error("Provider '{$provider}' is not enabled. Enabled: " . implode(', ', $enabledProviders));
            return self::FAILURE;
        }

        try {
            $service = $factory->create($provider);
        } catch (\Throwable $e) {
            $this->error('Failed to create provider service: ' . $e->getMessage());
            return self::FAILURE;
        }

        try {
            $results = $service->from();
        } catch (\Throwable $e) {
            $this->error('Error calling from(): ' . $e->getMessage());
            return self::FAILURE;
        }

        if (empty($results) || !is_array($results)) {
            $this->warn('No results.');
            return self::SUCCESS;
        }

        foreach ($results as $item) {
            $name = $item['name'] ?? ($item['Name'] ?? null);
            if ($name === null) {
                // Skip rows without a recognizable name key
                continue;
            }
            $this->line((string) $name);
        }

        return self::SUCCESS;
    }
}


