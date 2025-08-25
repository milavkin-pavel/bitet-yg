<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Intervention\Image\Laravel\Facades\Image;

class GenerateResponsiveImages extends Command
{
    protected $signature = 'images:generate {filename}';
    protected $description = 'Generate responsive images in different sizes and formats';

    private $sizes = [
        640, 1024, 1280, 1920, 2048, 3840
    ];

    private $formats = ['webp'];

    public function handle()
    {
        $filename = $this->argument('filename');
        $sourcePath = resource_path("img/{$filename}.png");
        
        if (!file_exists($sourcePath)) {
            $this->error("File not found: {$sourcePath}");
            return 1;
        }

        $nameWithoutExtension = pathinfo($filename, PATHINFO_FILENAME);
        
        foreach ($this->sizes as $width) {
            $this->info("Generating {$width}px versions...");
            
            $image = Image::read($sourcePath);
            $image->scaleDown(width: $width);
            
            // Сохраняем в разных форматах
            foreach ($this->formats as $format) {
                $outputPath = resource_path("img/{$nameWithoutExtension}-{$width}.{$format}");
                
                switch ($format) {
                    case 'webp':
                        $image->toWebp(quality: 85)->save($outputPath);
                        break;
                    case 'avif':
                        $image->toAvif(quality: 85)->save($outputPath);
                        break;
                }
                
                $this->info("✓ Created: {$nameWithoutExtension}-{$width}.{$format}");
            }
        }
        
        $this->info('All images generated successfully!');
        return 0;
    }
}