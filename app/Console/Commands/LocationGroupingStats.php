<?php

namespace App\Console\Commands;

use App\Services\LocationGroupingService;
use Illuminate\Console\Command;

class LocationGroupingStats extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'location-grouping:stats';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Show location grouping statistics';

    /**
     * Execute the console command.
     */
    public function handle(LocationGroupingService $groupingService)
    {
        $this->info('Location Grouping Statistics');
        $this->line('============================');
        
        $stats = $groupingService->getGroupingStats();
        
        $this->table(
            ['Metric', 'Value'],
            [
                ['Total Locations', $stats['total_locations']],
                ['Grouped Locations', $stats['grouped_locations']],
                ['Ungrouped Locations', $stats['ungrouped_locations']],
                ['Total Groups', $stats['total_groups']],
                ['Locations with Similar', $stats['locations_with_similar']],
                ['Grouping Percentage', $stats['grouping_percentage'] . '%'],
            ]
        );
        
        return Command::SUCCESS;
    }
}