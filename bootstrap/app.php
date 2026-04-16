<?php

use App\Http\Middleware\Language;
use App\Http\Middleware\Admin;
use App\Http\Middleware\Agency;
use App\Http\Middleware\Agent;
use App\Http\Middleware\RolesPerm;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            //admin route file
            Route::middleware(['web', 'auth', Admin::class])
                ->prefix('admin')
                ->name('admin.')
                ->group(base_path('routes/admin.php'));

            //agency route file
            Route::middleware(['web', 'auth', Agency::class])
                ->prefix('agency')
                ->name('agency.')
                ->group(base_path('routes/agency.php'));
            
            //agent route file
            Route::middleware(['web', 'auth', Agent::class])
                ->prefix('agent')
                ->name('agent.')
                ->group(base_path('routes/agent.php'));

            //agent route file
            Route::middleware(['web', 'auth', RolesPerm::class])
                ->prefix('rolesPerm')
                ->name('rolesPerm.')
                ->group(base_path('routes/rolesPerm.php'));    
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            Language::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
