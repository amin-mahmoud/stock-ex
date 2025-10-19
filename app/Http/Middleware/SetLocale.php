<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class SetLocale
{

    public function handle(Request $request, Closure $next, ...$route)
    {
        $locale =session()->get('locale')??'ar';

        if ( in_array($locale,['ar', 'en'])) {


            $currentLocale = app()->getLocale();
            $url = URL::current();

            $urlWithLocale = "/$currentLocale" .'/'. ltrim(parse_url($url, PHP_URL_PATH), '/');

            // return redirect($urlWithLocale);
         }

        if (!in_array($locale, ['ar', 'en'])) {
            $locale = 'en';
        }



        app()->setLocale($locale);
        URL::defaults(['locale' => $locale]);


        return $next($request);
    }
}
