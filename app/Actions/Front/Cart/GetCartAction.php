<?php

namespace App\Actions\Front\Cart;

use App\Classes\GeneralSettings;
use App\Helper\Cart;
use App\Http\Resources\CartResource;
use App\Models\CartItem;
use App\Models\UserAddress;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class GetCartAction
{
    use AsAction;

    /**
     * @param ActionRequest $request
     * @return RedirectResponse|Response|void
     */
    public function handle(ActionRequest $request, GeneralSettings $settings)
    {
        seo()
            ->type('article')
            ->title(data_get($settings, 'site_name_'.(session('session-locale')??app()->getLocale())) .' | '. __('Cart'))
            ->url(route('home'))
            ->site(data_get($settings, 'site_name_'.(session('session-locale')??app()->getLocale())))
            ->image($settings->getLogo())
            ->twitter(true)
            ->description(data_get($settings, 'description_'.session('session-locale')??app()->getLocale()));

        $user = $request->user();
        if ($user) {
            $cartItems = CartItem::query()->with('product.product_images')->where('user_id', $user->id)->get();
            $userAddress = UserAddress::where([
                'user_id'=> $user->id,
                'isMain'=> 1,
                ])->latest()->first();

            if ($cartItems->count() > 0) {

                return Inertia::render(
                    'Front/Cart/Cart',
                    [
                        'cartItems' => $cartItems,
                        'userAddress' => $userAddress
                    ]
                );
            } else {

                return Inertia::render(
                    'Front/Cart/Cart',
                    [
                        'cartItems' => $cartItems,
                        'userAddress' => $userAddress
                    ]
                );
            }
        }  else {
            $cartItems = Cart::getCookieCartItems();

            if (count($cartItems) > 0)
            {
                $cartItems = new CartResource(Cart::getProductsAndCartItems());
                return  Inertia::render('Front/Cart/Cart', [
                    'cartItems' => $cartItems
                ]);

            } else {
                dd(3);
                $cartItems = new CartResource(Cart::getProductsAndCartItems());
                return  Inertia::render('Front/Cart/Cart', [
                    'cartItems' => $cartItems
                ]);
            }
        }
     }
}
