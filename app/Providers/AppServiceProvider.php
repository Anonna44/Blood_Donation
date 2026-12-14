<?php

namespace App\Providers;

use App\Services\MatchingService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Smart matching engine is stateless, share one instance per request.
        $this->app->singleton(MatchingService::class);
    }

    public function boot(): void
    {
        // The UI uses Bootstrap 5, so paginate with Bootstrap markup.
        \Illuminate\Pagination\Paginator::useBootstrapFive();
    }
}