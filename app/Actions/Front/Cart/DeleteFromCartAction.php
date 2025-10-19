<?php

namespace App\Actions\Front\Cart;

use App\Helper\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class DeleteFromCartAction
{
    use AsAction;

    /**
     * @param ActionRequest $request
     * @param Product $product
     * @return RedirectResponse
     */
    public function handle(ActionRequest $request, Product $product): RedirectResponse
    {

        $user = $request->user();
        if ($user) {
            CartItem::query()->where(['user_id' => $user->id, 'product_id' => $product->id])->first()?->delete();
            if (CartItem::count() <= 0) {


                return redirect()->back()->with('success', __('Item removed successfully'));
            } else {
                return redirect()->back()->with('success', __('Item removed successfully'));
            }
        } else {

            $cartItems = Cart::getCookieCartItems();
            foreach ($cartItems as $i => &$item) {
                if ($item['product_id'] === $product->id) {
                    array_splice($cartItems, $i, 1);
                    break;
                }
            }

            Cart::setCookieCartItems($cartItems);
            if (count($cartItems) <= 0) {

                return redirect()->back()->with('success', __('Item removed successfully'));
            } else {
                return redirect()->back()->with('success', __('Item removed successfully'));
            }
        }

    }

}
