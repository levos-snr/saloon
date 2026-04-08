<?php

namespace App\Providers;

use App\Support\Currency;
use App\Models\InAppNotification;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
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

        View::composer('components.navbar', function ($view) {
            $userId = session('user_id');
            if (!$userId) {
                $view->with('notificationUnreadCount', 0)
                    ->with('notificationPreview', collect());
                return;
            }

            $view->with('notificationUnreadCount', InAppNotification::where('Reg_id', $userId)->where('Is_read', 0)->count())
                ->with('notificationPreview', InAppNotification::where('Reg_id', $userId)->orderByDesc('Created_at')->limit(5)->get());
        });
    }
}
