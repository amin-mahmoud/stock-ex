<?php

namespace App\Actions\Front\Profile;

use App\Models\Order;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Inertia\Inertia;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class Dashboard
{
    use AsAction;
    public function handle(ActionRequest $request)
    {

        $currentOrders = Order::with('order_items.product')->where('created_by', auth()->id())->where('status', '!=', Order::DELIVERED)->latest()->take(8)->get();
        $previousOrders = Order::with('order_items.product')->where('created_by', auth()->id())->where('status', '=', Order::DELIVERED)->latest()->take(8)->get();

        return Inertia::render('Front/Profile/Dashboard', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'currentOrders' => $currentOrders,
            'previousOrders' => $previousOrders,
            'status' => session('status'),
        ]);

   }

}
