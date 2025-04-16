<?php

namespace App\Providers;

use App\Services\BiletAPI\BiletAPI;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('global', function (Request $request) {
            return Limit::perSecond(10)->by($request->ip());
        });
        
        Vite::macro('image', fn(string $asset) => $this->asset("resources/img/{$asset}"));

        Blade::directive('money', function($value){
            return "<?php echo number_format($value, 2, '.', ' ');?>";
        });

        Blade::directive('day_and_month_rus', function($timestamp){
            return "<?php echo get_day_and_month_rus($timestamp);?>";
        });

        $this->app->bind('bilet_api', function () {
            return new BiletAPI();
        });

        $this->app->bind('image_compress', function () {
            return new \App\Services\ImageCompress\ImageCompress();
        });

        Carbon::setLocale('ru');

    }
}
