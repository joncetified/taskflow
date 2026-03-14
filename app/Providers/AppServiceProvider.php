<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;
use App\Models\Setting;
use App\Models\Menu;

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
        try {
            if (Schema::hasTable('settings')) {
                View::share('global_setting', Setting::first());
            }
        } catch (Throwable) {
            View::share('global_setting', null);
        }

        Blade::if('hasAccess', function ($route) {
            if (!Auth::check()) {
                return false;
            }

            if (Auth::user()->role === 'superadmin') {
                return true;
            }

            try {
                if (!Schema::hasTable('menus') || !Schema::hasTable('role_menu')) {
                    return false;
                }

                $menu = Menu::where('route', $route)->first();
                if (!$menu) {
                    return true;
                }

                return DB::table('role_menu')
                    ->where('role', Auth::user()->role)
                    ->where('menu_id', $menu->id)
                    ->exists();
            } catch (Throwable) {
                return false;
            }
        });
    }
}
