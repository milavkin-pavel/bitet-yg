<?php

namespace App\Jobs;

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
        // var_dump(BiletAPIFacade::from());
        // var_dump(BiletAPIFacade::to(12));

        // from 12 to 433
        var_dump(BiletAPIFacade::gettrip(12, 443, "2025-03-06"));

    }
}
