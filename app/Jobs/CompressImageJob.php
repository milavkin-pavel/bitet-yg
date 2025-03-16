<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\Process\Process;

class CompressImageJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $imageAbsolutePath
    )
    {
    }

    /**
     * The number of seconds after which the job's unique lock will be released.
     *
     * @var int
     */
    public int $uniqueFor = 3600;

    /**
     * Get the unique ID for the job.
     */
    public function uniqueId(): string
    {
        return $this->imageAbsolutePath;
    }

    /**
     * Execute the job.
     * @throws \Exception
     */
    public function handle(): void
    {
        $imageType = mime_content_type($this->imageAbsolutePath);

        echo "File ($imageType) :: {$this->imageAbsolutePath}\r\n";

        if ($imageType == 'image/jpeg') {
            $result = \Illuminate\Support\Facades\Process::run(
                implode(" ", [
                    'jpegoptim -f -s -m 85',
                    escapeshellarg($this->imageAbsolutePath)
                ])
            );

            if ($result->failed()) {
                throw new \Exception("Fail jpegoptim: " . $result->errorOutput());
            }
        }

        if ($imageType == 'image/png') {
            $tmpFile = tempnam('/tmp', 'pngquant');

            $result = \Illuminate\Support\Facades\Process::run(
                implode(" ", [
                    'pngquant -f --strip',
                    '-o ' . escapeshellarg($tmpFile),
                    escapeshellarg($this->imageAbsolutePath),
                ])
            );

            if ($result->failed()) {
                throw new \Exception("Fail pngquant: " . $result->errorOutput());
            }

            copy($tmpFile, $this->imageAbsolutePath);
            unlink($tmpFile);
        }

    }

}
