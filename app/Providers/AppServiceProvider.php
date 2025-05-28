<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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
        $this->setQueryListener();
    }

    /**
     * 設置Query監聽器
     *
     * @return void
     */
    private function setQueryListener(): void
    {
        if (app('env') === 'local') {
            DB::listen(function ($query) {
                Log::channel('query')->info(
                    'query',
                    [
                        'sql'      => $query->sql,
                        'bindings' => $query->bindings,
                        'time'     => $query->time,
                    ]
                );
            });
        }
    }
}
