<?php

namespace App\Providers;

use App\Contracts\TasteProfileProvider;
use App\Services\Recommendation\RecipeModelStoreService;
use App\Services\Recommendation\RecipeTasteProfileService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(RecipeModelStoreService::class);
        $this->app->bind(TasteProfileProvider::class, RecipeTasteProfileService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
