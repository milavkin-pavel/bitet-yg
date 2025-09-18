<?php

namespace App\Console\Commands;

use App\Services\TicketBooking\TicketBookingAggregator;
use App\Models\Location;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SyncLocationsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'locations:sync 
                            {--provider=* : Sync only specific providers}
                            {--force : Force sync even if data exists}
                            {--dry-run : Show what would be synced without actually syncing}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronize locations from ticket booking providers to locations table';

    protected TicketBookingAggregator $aggregator;

    public function __construct(TicketBookingAggregator $aggregator)
    {
        parent::__construct();
        $this->aggregator = $aggregator;
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Starting locations synchronization...');
        
        try {
            $providers = $this->option('provider') ?: config('app.enabled_providers', []);
            $force = $this->option('force');
            $dryRun = $this->option('dry-run');
            
            if ($dryRun) {
                $this->warn('DRY RUN MODE - No data will be saved to database');
            }
            
            DB::beginTransaction();
            
            $totalSynced = 0;
            $totalSkipped = 0;
            
            foreach ($providers as $provider_id => $provider) {
                $this->info("Syncing locations for provider: {$provider}");
                
                $result = $this->syncProviderLocations($provider, $provider_id, $force, $dryRun);
                $totalSynced += $result['synced'];
                $totalSkipped += $result['skipped'];
            }
            
            if (!$dryRun) {
                DB::commit();
                $this->info("Successfully synced {$totalSynced} locations, skipped {$totalSkipped}");
            } else {
                DB::rollBack();
                $this->info("DRY RUN: Would sync {$totalSynced} locations, skip {$totalSkipped}");
            }
            
            return Command::SUCCESS;
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error("Error during synchronization: " . $e->getMessage());
            Log::error('Location sync failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return Command::FAILURE;
        }
    }

    protected function syncProviderLocations(string $provider, int $provider_id, bool $force, bool $dryRun): array
    {
        $synced = 0;
        $skipped = 0;
        
        try {
            // Создаем сервис для конкретного провайдера
            $service = $this->aggregator->factory->create($provider);
            
            // Синхронизация From location
            $this->line("  Fetching 'from' locations...");
            $fromLocations = $service->from();

            $progressBar = $this->output->createProgressBar( count($fromLocations) );
            $progressBar->start();
            
            foreach ($fromLocations as $locationData) {
                $result = $this->syncLocation($provider, $provider_id, $locationData, $force, $dryRun, true);
                
                if ($result === 'synced') {
                    $synced++;
                } else {
                    $skipped++;
                }
                
                $progressBar->advance();
            }
            
            $progressBar->finish();
            $this->newLine();

            // Синхронизация To location
            foreach ($fromLocations as $fromLocation) {
                $this->line("  Fetching 'to' locations...");
                $toLocations = $service->to($fromLocation['id']);
                
                $this->line("  Found " . count($toLocations) . " unique locations");
            
                $progressBar = $this->output->createProgressBar(count($toLocations));
                $progressBar->start();
                
                foreach ($toLocations as $locationData) {
                    $result = $this->syncLocation($provider, $provider_id, $locationData, $force, $dryRun, false);
                    
                    if ($result === 'synced') {
                        $synced++;
                    } else {
                        $skipped++;
                    }
                    
                    $progressBar->advance();
                }
                
                $progressBar->finish();
                $this->newLine();

            }
            
        } catch (\Exception $e) {
            $this->error("  Failed to sync locations for provider {$provider}: " . $e->getMessage());
            Log::warning('Provider sync failed', [
                'provider' => $provider,
                'error' => $e->getMessage()
            ]);
        }
        
        return ['synced' => $synced, 'skipped' => $skipped];
    }

    protected function syncLocation(string $provider, int $provider_id, array $locationData, bool $force, bool $dryRun, $is_from = false): string
    {

        // Извлекаем необходимые данные из ответа API
        $apiLocationId = $locationData['id'] ?? null;
        $title = $locationData['name'] ?? 'Unknown';

        $this->info("Sync provider($provider) id($apiLocationId) location($title)");
        
        if (!$apiLocationId) {
            $this->warn("  Skipping location without API ID: {$title}");
            return 'skipped';
        }
        
        // Проверяем существует ли уже такой автовокзал
        $existingLocation = Location::where('api_location_id', $apiLocationId)
            ->where('provider_id', $provider_id)
            ->first();
        
        if ($existingLocation && !$force) {
            return 'skipped';
        }
        
        if ($dryRun) {
            if ($existingLocation) {
                $this->line("  Would update: {$title} (ID: {$apiLocationId}) for provider: {$provider}");
            } else {
                $this->line("  Would create: {$title} (ID: {$apiLocationId}) for provider: {$provider}");
            }
            return 'synced';
        }
        
        // Создаем или обновляем локацию
        Location::updateOrCreate(
            [
                'api_location_id' => $apiLocationId,
                'provider_id' => $provider_id
            ],
            [
                'title' => $title,
                'is_from' => $is_from,
                'updated_at' => now()
            ]
        );
        
        return 'synced';
    }
}
