<?php

namespace App\Providers;

use App\Support\Currency;
use Illuminate\Support\Facades\Blade;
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
        Blade::directive('kes', function ($expression) {
            return "<?php echo \\App\\Support\\Currency::kes($expression); ?>";
        });
    }
}
