<?php

namespace App\Jobs;

use App\Models\Location;
use App\Services\BiletAPI\BiletAPIFacade;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class BiletAPIUpdateLocation implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $locations = BiletAPIFacade::from();
        foreach($locations as $location){

            Location::query()->firstOrCreate([
                "title" => $location['name'],
            ], [
                "api_location_id" => $location['id']
            ]);

        }

        $locations = BiletAPIFacade::to();
        foreach($locations as $location){

            Location::query()->firstOrCreate([
                "title" => $location['name'],
            ], [
                "api_location_id" => $location['id']
            ]);

        }

    }
}
