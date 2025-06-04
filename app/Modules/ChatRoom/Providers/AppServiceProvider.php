<?php

namespace App\Modules\ChatRoom\Providers;


use Illuminate\Support\Facades\Route;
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
        $this->loadMigrationsFrom(base_path('app/Modules/ChatRoom/database/migrations'));

        // 載入 API 路由，含 prefix 與 middleware
        Route::middleware(['api', 'auth:api'])
            ->prefix('api')
            ->group(base_path('app/Modules/ChatRoom/routes/api.php'));
    }
}
