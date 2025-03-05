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
        var_dump(BiletAPIFacade::from());

    }
}
