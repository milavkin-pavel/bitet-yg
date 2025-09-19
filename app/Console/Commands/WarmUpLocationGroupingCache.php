<?php

namespace App\Console\Commands;

use App\Services\LocationGroupingService;
use Illuminate\Console\Command;

class WarmUpLocationGroupingCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'location-grouping:warm-cache';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Warm up location grouping cache with frequently used data';

    /**
     * Execute the console command.
     */
    public function handle(LocationGroupingService $groupingService)
    {
        $this->info('Warming up location grouping cache...');
        
        $groupingService->warmUpCache();
        
        $this->info('Cache warmed up successfully!');
        
        return Command::SUCCESS;
    }
}
