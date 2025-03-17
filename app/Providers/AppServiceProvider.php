<?php

namespace App\Providers;

use App\Services\BiletAPI\BiletAPI;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::macro('image', fn(string $asset) => $this->asset("resources/img/{$asset}"));
        Blade::directive('money', function($value){
            return "<?php echo number_format($value, 2, '.', ' ');?>";
        });

        $this->app->bind('bilet_api', function () {
            return new BiletAPI();
        });

        $this->app->bind('image_compress', function () {
            return new \App\Services\ImageCompress\ImageCompress();
        });

    }
}
