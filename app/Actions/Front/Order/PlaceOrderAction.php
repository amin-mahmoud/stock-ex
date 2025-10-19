<?php

namespace App\Actions\Front\Order;

use App\Classes\GeneralSettings;
use App\Events\SendSms;
use App\Helper\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Notifications\ContactUs;
use App\Notifications\NotifyAdminWithNewOrderNotification;
use App\Notifications\OrderPlacedNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class PlaceOrderAction
{
    use AsAction;

    public function handle(ActionRequest $request, GeneralSettings $generalSettings)
    {
        $user = $request->user();

        $cartItems = CartItem::where(['user_id' => $user->id])->get();

        if (!$cartItems->count())
        {
            return redirect()->back()->with('error', __('Cart is empty !'));
        }
        $carts = $request->carts;
        $products = $request->products;

        $mergedData = [];

        foreach ($carts as $cartItem) {
            foreach ($products as $product) {
                if ($cartItem["product_id"] == $product["id"]) {
                    $mergedData[] = array_merge($cartItem, ["title" => $product["title"], 'price' => $product['price']]);
                }
            }
        }

        $mainAddress = $user->user_address()->where('isMain', 1)->first();

        if ($mainAddress) {

            $order = Order::query()->create(
                [
                    'status' => Order::PENDING_FOR_PRICING,
                    'total_price' => $request->total,
                    'session_id' => "1234",
                    'created_by' => $user->id,
                    'user_address_id' => $mainAddress->id,
                ]
            );

            try {
                Notification::send(auth()->user(), new  OrderPlacedNotification(
                        $order->id,
                        $generalSettings,
                        auth()->user()?->name,
                        session('session-locale') ?? app()->getLocale(),)
                );

                $email = $generalSettings->email;


                if ($email)
                {
                    Notification::route('mail',$email)->notify(new  NotifyAdminWithNewOrderNotification(
                        $order->id,
                        $generalSettings,
                        auth()->user()?->name,
                        session('session-locale') ?? app()->getLocale(),));
                }

                if (env('EMAIL'))
                {
                    Notification::route('mail', env('EMAIL'))
                        ->notify(new  NotifyAdminWithNewOrderNotification(
                        $order->id,
                        $generalSettings,
                        auth()->user()?->name,
                        session('session-locale') ?? app()->getLocale(),));
                }

                if (auth()->user()?->phone)
                {
                    event(new SendSms(auth()->user()?->phone,
                        __("Your price offer request has been received successfully! Our team is diligently searching for the best prices for you. We'll get back to you shortly with our findings.")
                        .
                        ' '
                       . __('order')
                        .' #'.$order->id.'  '));
                }


                if ($generalSettings->phone)
                {

                    event(new SendSms($generalSettings->phone,
                        __("A new request has been received")
                        .
                        ' '
                       . __('order')
                        .' #'.$order->id.'  '));

                }

                if (env('PHONE')){
                    event(new SendSms(env('PHONE'),
                        __("A new request has been received")
                        .
                        ' '
                        . __('order')
                        .' #'.$order->id.'  '));
                }

            } catch (\Exception $e) {

                Log::error($e->getMessage());
            }

            foreach ($cartItems as $cartItem) {

                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $cartItem->product->price,
                ]);
                $cartItem->delete();
                $cartItems = Cart::getCookieCartItems();

                foreach ($cartItems as $item) {
                    unset($item);
                }

                array_splice($cartItems, 0, count($cartItems));
                Cart::setCookieCartItems($cartItems);
            }
        }

        return to_route('front.orders.status', $order->id);
    }

}
