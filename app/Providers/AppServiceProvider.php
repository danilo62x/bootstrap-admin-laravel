<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use App\Support\MenuRegistry;
use App\Support\MockUsers;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(MenuRegistry::class, fn () => new MenuRegistry());
        $this->app->singleton(MockUsers::class, fn () => new MockUsers());
    }

    public function boot(): void
    {
        // Bind <x-icon> to our inline-SVG anonymous component.
        Blade::component('components.icon', 'icon');

        // Make the menu and current user available to every view
        View::composer('*', function ($view) {
            $view->with('menu', app(MenuRegistry::class));
            $view->with('currentUser', session('user'));
        });
    }
}
