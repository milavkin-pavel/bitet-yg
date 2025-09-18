<?php

namespace App\Console\Commands;

use App\Services\SettingsService;
use App\Services\TicketBooking\TicketBookingServiceFactory;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Services\BiletAPI\BiletAPIException;

class RawApiCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'providers:raw 
                            {--provider=* : Test only specific providers}
                            {--format=json : Output format (json, pretty)}';

    /**
     * The console command description.
     */
    protected $description = 'Get raw API response from makeRequest(GET, from) for each provider';

    public function handle(TicketBookingServiceFactory $factory, SettingsService $settingsService): int
    {
        $this->info('Getting raw API responses from all providers...');
        $this->newLine();

        $providers = $this->option('provider') ?: $settingsService->getEnabledProviders();
        $format = $this->option('format');

        if (empty($providers)) {
            $this->error('No providers enabled or specified.');
            return self::FAILURE;
        }

        $results = [];

        foreach ($providers as $provider) {
            $this->info("Testing provider: {$provider}");
            
            try {
                $service = $factory->create($provider);
                $rawResponse = $this->getRawApiResponse($service, $provider);
                
                if ($rawResponse === null) {
                    $this->warn("  No raw response from {$provider}");
                    $results[$provider] = ['error' => 'No response'];
                } else {
                    $this->info("  Got raw response from {$provider}");
                    $results[$provider] = $rawResponse;
                }
                
            } catch (\Throwable $e) {
                $this->error("  Error testing {$provider}: " . $e->getMessage());
                $results[$provider] = ['error' => $e->getMessage()];
            }
            
            $this->newLine();
        }

        // Выводим результаты
        $this->displayResults($results, $format);

        return self::SUCCESS;
    }

    protected function getRawApiResponse($service, string $provider): ?array
    {
        try {
            // Используем рефлексию для доступа к protected методу makeRequest
            $reflection = new \ReflectionClass($service);
            $makeRequestMethod = $reflection->getMethod('makeRequest');
            $makeRequestMethod->setAccessible(true);
            
            // Вызываем makeRequest('GET', 'from') напрямую
            $rawResponse = $makeRequestMethod->invoke($service, 'GET', 'from');
            
            return $rawResponse;
            
        } catch (\Exception $e) {
            $this->error("  Failed to get raw response from {$provider}: " . $e->getMessage());
            return null;
        }
    }

    protected function displayResults(array $results, string $format): void
    {
        $this->info("Raw API Responses:");
        $this->newLine();

        foreach ($results as $provider => $response) {
            $this->info("=== Provider: {$provider} ===");
            
            if (isset($response['error'])) {
                $this->error("ERROR: {$response['error']}");
            } else {
                if ($format === 'pretty') {
                    $this->line(json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                } else {
                    $this->line(json_encode($response, JSON_UNESCAPED_UNICODE));
                }
            }
            
            $this->newLine();
        }
    }
}
