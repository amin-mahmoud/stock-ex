<?php

namespace App\Http\Middleware;

use App\Classes\GeneralSettings;
use App\Helper\Cart;
use App\Http\Resources\CartResource;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Middleware;
use Tightenco\Ziggy\Ziggy;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    public function rootView(Request $request): string
    {
        if (str_contains(Route::currentRouteName(),'admin.')) {

            return 'admin';
        }

        return 'app';
    }
    /**
     * Determine the current asset version.
     */
    public function version(Request $request): string|null
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {

        if (in_array(data_get(request()->segments(), 0 ), ['en', 'ar'])) {

            if(session()->get('session-locale') !== data_get(request()->segments(), 0 )){

                session()->put('session-locale', data_get(request()->segments(), 0 ));
            }

        }

        app()->setLocale(session()->get('session-locale')??'ar');

         $generalSettings  = new GeneralSettings();
         return [
            ...parent::share($request),
            'auth' => [
                'user' => auth('web')->user(),
                'admin' => auth('admin')->user(),
            ],
             'abilities' => auth('admin')->user()?->getAbilities()?->pluck('name')->toArray(),

             'ziggy' => fn () => [
                ...(new Ziggy)->toArray(),
                'location' => $request->url(),
            ],

            'cart'=> new CartResource(Cart::getProductsAndCartItems()),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'warning' => fn () => $request->session()->get('warning'),
                'info' => fn () => $request->session()->get('info'),
                'response' => fn () => $request->session()->get('response'),
            ],

            'locale' => session()->get('session-locale')??'ar',
            'supportedLocales' => [
                ['code'=> 'ar', 'name'=> 'العربية'],
                ['code'=> 'en', 'name'=> 'English'],
            ],
            'canLogin' => app('router')->has('login'),
            'canRegister' => app('router')->has('register'),
            'laravelVersion' => Application::VERSION,
            'phpVersion' => PHP_VERSION,

            'currentRouteName'=> Route::currentRouteName(),
            'query_string' => request()?->getQueryString(),
            'settings' => $generalSettings,
            'logo' =>  $generalSettings->getLogo(),
            'responsive_logo' =>  $generalSettings->getResponsiveLogo(),
            'site_name_text' =>  data_get($generalSettings, 'site_name_'.(session()->get('session-locale')??app()->getLocale())),
        ];
    }
}
