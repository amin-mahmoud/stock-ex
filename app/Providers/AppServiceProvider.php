<?php

namespace App\Providers;

use App\Classes\GeneralSettings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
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
        app()->setLocale(session()->get('session-locale')??'ar');

        if (DB::table('settings')->where('name',  'keywords')->exists()) {

            view()->share('keywords', (new GeneralSettings())->keywords);
        }

    }
}
