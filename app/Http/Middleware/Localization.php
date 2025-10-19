<?php

namespace App\Http\Middleware;

use App\Classes\Localization as locale;
use Closure;
use Illuminate\Http\Request;

class Localization
{
    /**
     * handeling language by set locale language depending on
     * Content-Language header
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */

    public function handle(Request $request, Closure $next)
    {
        $locale = request()->header('content-language') ?? 'ar';

        dd();
        $locale = in_array($locale, ['ar', 'en', '*']) ? $locale : 'ar';

        locale::setLocaleHeader($locale);

        return $next($request);
    }
}
