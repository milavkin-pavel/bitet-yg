<?php

namespace App\Console\Commands;

use App\Services\LocationGroupingService;
use Illuminate\Console\Command;

class ClearLocationGroupingCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'location-grouping:clear-cache';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear location grouping cache';

    /**
     * Execute the console command.
     */
    public function handle(LocationGroupingService $groupingService)
    {
        $this->info('Clearing location grouping cache...');
        
        $groupingService->clearGroupingCache();
        
        $this->info('Cache cleared successfully!');
        
        // Опционально предварительно кешируем данные
        if ($this->confirm('Do you want to warm up the cache with frequently used data?')) {
            $this->info('Warming up cache...');
            $groupingService->warmUpCache();
            $this->info('Cache warmed up successfully!');
        }
        
        return Command::SUCCESS;
    }
}