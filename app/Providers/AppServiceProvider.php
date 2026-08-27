<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Model;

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
        //unguard all models to allow mass assignment of all attributes
        Model::unguard();
        Model::shouldBeStrict();
        //Model::automaticallyEagerRelations();
    }
}
