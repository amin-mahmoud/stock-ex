<?php

namespace App\Http\Controllers\Auth;

use App\Classes\GeneralSettings;
use App\Helper\Cart;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\CartResource;
use App\Models\CartItem;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): Response
    {
        $settings = new  GeneralSettings();

        seo()->title(data_get($settings, 'site_name_'.(session('session-locale')??app()->getLocale())) .'-'.__('Login'))
            ->url(route('home'))
            ->image($settings->getLogo())
            ->description(data_get($settings, 'description_'.session('session-locale')??app()->getLocale()));


        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {

        $cartItems = Cart::getCartItems();

        $request->authenticate();

        $request->session()->regenerate();

         if (count($cartItems) && \auth()->user())
         {
              Cart::moveCartItemsIntoDb();
         }

         return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
