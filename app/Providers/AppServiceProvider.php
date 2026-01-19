<?php

namespace App\Providers;

use App\Services\AdService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(AdService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $isLocalOrTesting = \in_array(app()->environment(), ['local', 'testing']);

        Model::preventLazyLoading($isLocalOrTesting);

        Model::preventSilentlyDiscardingAttributes($isLocalOrTesting);

        Model::preventAccessingMissingAttributes($isLocalOrTesting);
    }
}
