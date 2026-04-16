<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\View;

use Illuminate\Support\ServiceProvider;
use App\Repositories\PropertyRepository;
use App\Interfaces\PropertyRepositoryInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->bind(PropertyRepositoryInterface::class, PropertyRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.header', function ($view) {
            $view->with('categories', Category::all());
        });
    }
}
