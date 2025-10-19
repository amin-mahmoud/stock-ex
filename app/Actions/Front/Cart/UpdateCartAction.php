<?php

namespace App\Actions\Front\Cart;

use App\Helper\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateCartAction
{
    use AsAction;

    /**
     * @param ActionRequest $request
     * @param Product $product
     * @return RedirectResponse
     */
    public function handle(ActionRequest $request, Product $product): RedirectResponse
    {
        $quantity = $request->integer('quantity');


        $user = $request->user();

        if($request->integer('quantity') >= $product->min_per_order) {

            if ($user) {

                CartItem::query()->where(['user_id' => $user->id, 'product_id' => $product->id])->update(['quantity' => $quantity]);
            } else {
                $cartItems = Cart::getCookieCartItems();
                foreach ($cartItems as &$item) {
                    if ($item['product_id'] === $product->id) {
                        $item['quantity'] = $quantity;
                        break;
                    }
                }
                Cart::setCookieCartItems($cartItems);
            }

            return redirect()->back()->with('success', __('updated'));
        } else {

            return redirect()->back()->with('error', __('Min per order for this product is '. $product->min_per_order .' ' .__('products')));
        }
    }

}
