<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Menu; // 👈 IMPORTANTE

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        view()->composer('*', function ($view) {
            $menus = Menu::whereNull('parent_id')
                ->with('children')
                ->orderBy('ordem')
                ->get();

            $view->with('menus', $menus);
        });
    }
}