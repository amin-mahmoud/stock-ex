<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;

class LocaleSessionRedirect
{
    public function handle($request, Closure $next)
    {
        // Check if locale is set in session
        $locale = session('locale', config('app.locale'));

        // Set the application's locale
        App::setLocale($locale);

        return $next($request);
    }
}
