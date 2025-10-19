<?php

namespace App\Actions\Front\Order;

use App\Models\Invoice;
use App\Models\Order;
use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class GetOrderDetailsAction
{
    use AsAction;
    public function handle(ActionRequest $request): Response
    {
        $order = Order::with('order_items.product.product_images', 'inquiryRequest','userAddress')
            ->where('created_by', auth()->id())->findOrFail($request->id);

        $priceOffer = Invoice::query()->where([
            'order_id'=>$order->id,
            'type'=>Invoice::PRICE_OFFER,
        ])->latest()->first();

        $invoice = Invoice::query()->where([
            'order_id'=>$order->id,
        ])->latest()->first();

        $lastShipment = null;
        if ($invoice?->type !== 'invoice')
        {
         $invoice = null;
        } else {
//            $lastShipment = $invoice->order->shipments()->where('status', '!=', 104)->latest()->first();
            $lastShipment = $invoice->order->shipments() ->latest()->first();
        }

        return Inertia::render('Front/Profile/Orders/OrderDetails',
            compact('order', 'invoice', 'priceOffer', 'lastShipment'));
    }
}
