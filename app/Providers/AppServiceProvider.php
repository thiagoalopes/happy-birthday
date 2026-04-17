<?php

namespace App\Providers;

use App\Console\Commands\GenerateBirthdayCardsCommand;
use App\Console\Commands\GeneratePlaceholderPhotosCommand;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->commands([
            GenerateBirthdayCardsCommand::class,
            GeneratePlaceholderPhotosCommand::class,
        ]);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
