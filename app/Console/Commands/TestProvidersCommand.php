<?php

namespace App\Console\Commands;

use App\Services\SettingsService;
use App\Services\TicketBooking\TicketBookingServiceFactory;
use Illuminate\Console\Command;

class TestProvidersCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'providers:test 
                            {--provider=* : Test only specific providers}
                            {--format=table : Output format (table, json, simple)}';

    /**
     * The console command description.
     */
    protected $description = 'Test all providers by calling from() method and display full API response data';

    public function handle(TicketBookingServiceFactory $factory, SettingsService $settingsService): int
    {
        $this->info('Testing all enabled providers...');
        $this->newLine();

        $providers = $this->option('provider') ?: $settingsService->getEnabledProviders();
        $format = $this->option('format');

        if (empty($providers)) {
            $this->error('No providers enabled or specified.');
            return self::FAILURE;
        }

        $results = [];
        $totalResults = 0;

        foreach ($providers as $provider) {
            $this->info("Testing provider: {$provider}");
            
            try {
                $service = $factory->create($provider);
                $providerResults = $service->from();
                
                if (empty($providerResults) || !is_array($providerResults)) {
                    $this->warn("  No results from {$provider}");
                    $results[$provider] = [];
                } else {
                    $this->info("  Found " . count($providerResults) . " locations");
                    $results[$provider] = $providerResults;
                    $totalResults += count($providerResults);
                }
                
            } catch (\Throwable $e) {
                $this->error("  Error testing {$provider}: " . $e->getMessage());
                $results[$provider] = ['error' => $e->getMessage()];
            }
            
            $this->newLine();
        }

        // Выводим результаты в выбранном формате
        $this->displayResults($results, $format, $totalResults);

        return self::SUCCESS;
    }

    protected function displayResults(array $results, string $format, int $totalResults): void
    {
        $this->info("Total results: {$totalResults}");
        $this->newLine();

        switch ($format) {
            case 'json':
                $this->displayJsonResults($results);
                break;
            case 'simple':
                $this->displaySimpleResults($results);
                break;
            case 'table':
            default:
                $this->displayTableResults($results);
                break;
        }
    }

    protected function displayTableResults(array $results): void
    {
        foreach ($results as $provider => $providerResults) {
            if (isset($providerResults['error'])) {
                $this->error("Provider {$provider}: ERROR - {$providerResults['error']}");
                continue;
            }

            if (empty($providerResults)) {
                $this->warn("Provider {$provider}: No results");
                continue;
            }

            $this->info("Provider {$provider}:");
            
            // Выводим полный JSON ответ для каждого элемента
            foreach ($providerResults as $index => $item) {
                $this->line("Item #" . ($index + 1) . ":");
                $this->line(json_encode($item, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                $this->newLine();
            }
        }
    }

    protected function displaySimpleResults(array $results): void
    {
        foreach ($results as $provider => $providerResults) {
            if (isset($providerResults['error'])) {
                $this->error("{$provider}: ERROR - {$providerResults['error']}");
                continue;
            }

            if (empty($providerResults)) {
                $this->warn("{$provider}: No results");
                continue;
            }

            $this->info("{$provider}:");
            foreach ($providerResults as $index => $item) {
                $this->line("Item #" . ($index + 1) . ":");
                $this->line(json_encode($item, JSON_UNESCAPED_UNICODE));
                $this->newLine();
            }
        }
    }

    protected function displayJsonResults(array $results): void
    {
        $this->line(json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}
