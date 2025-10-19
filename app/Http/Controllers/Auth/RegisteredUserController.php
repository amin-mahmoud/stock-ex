<?php

namespace App\Http\Controllers\Auth;

use App\Classes\GeneralSettings;
use App\Events\SendSms;
use App\Helper\Cart;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\NotifyAdminWithUserRegisterNotification;
use App\Notifications\WelcomeEmailNotification;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): Response
    {

        $settings = new  GeneralSettings();

        seo()->title(data_get($settings, 'site_name_'.(session('session-locale')??app()->getLocale())) .'-'.__('Register'))
            ->url(route('home'))
            ->image($settings->getLogo())
            ->description(data_get($settings, 'description_'.session('session-locale')??app()->getLocale()));


        return Inertia::render('Auth/Register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $cartItems = Cart::getCartItems();



        $request->validate([
            'type' => 'required|in:' . implode(',', User::$user_types),
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:' . User::class,
            'phone' => 'required|numeric|digits:10|unique:' . User::class . ',phone',
            'location' => 'required|string|max:100',
            'cr_number' => (in_array( $request->type , [User::SALES_REPRESENTATIVE, User::ONLINE_STORE])) ? 'nullable' : 'required|numeric|digits:10|unique:' . User::class . ',cr_number',
            'vat_number' =>(in_array( $request->type , [User::SALES_REPRESENTATIVE, User::ONLINE_STORE])) ? 'nullable' : 'required|numeric|digits:15|unique:' . User::class . ',vat_number',
            'self_employment_document' => ($request->type == 'self employment') ? 'nullable|file' : 'nullable',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);


        if ($request->hasFile('self_employment_document'))
        {
            $self_employment_document = $request->file('self_employment_document')
                ->store('public/users-documents');
        }

         $user = User::query()->create([
            'name' => $request->name,
            'type' => $request->type,
            'email' => $request->email,
            'phone' => $request->phone,
            'location' => $request->location,
            'cr_number' => $request->cr_number,
            'vat_number' => $request->vat_number,
            'is_active' => 1,
            'password' => bcrypt($request->password),
            'self_employment_document' => $self_employment_document??null,
        ]);


        Auth::login($user);

        event(new Registered($user));

        $settings = new GeneralSettings();

        $this->notifyAdmin($user, $settings );

        $this->sendUserWelcome($user);

        if (count($cartItems) && \auth()->user()) {

            Cart::moveCartItemsIntoDb();
        }
        return redirect(RouteServiceProvider::HOME);
    }


    public function sendUserWelcome($user): void
    {


        $generalSettings = new GeneralSettings();
        try {

            $lang = session('session-locale') ?? app()->getLocale();

            Notification::send($user, new  WelcomeEmailNotification($generalSettings, \auth()->user()?->name, $lang));

            if (env('EMAIL')){

                Notification::route('mail', env('EMAIL'))
                    ->notify(new  NotifyAdminWithUserRegisterNotification($generalSettings,$user->name , $lang, $user));

            }
            if ($user?->phone) {

                event(new SendSms($user?->phone,
                    __('Welcome to the Stoke Tech Electronic platform! Your account has been successfully activated. You can now explore the wholesale products at the best prices.')));
            }

        } catch (\Exception $e) {

            Log::error($e->getMessage());
        }
    }


    public function notifyAdmin($user, $settings)
    {
        try {

            if ($settings?->phone)
            {
                event(new SendSms($settings?->phone,
                    __('A new member has registered')
                    . ' :  '.$user->name   ));
            }

            if (env('PHONE'))
            {
                event(new SendSms(env('PHONE'),
                    __('A new member has registered')
                    . ' :  '.$user->name  ));
            }

        } catch (\Exception $e) {

            Log::error($e->getMessage());
        }
    }
}
