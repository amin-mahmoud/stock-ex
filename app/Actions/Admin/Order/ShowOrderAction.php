<?php

namespace App\Actions\Admin\Order;

use App\Actions\Admin\Order\Shipping\CheckShippingOrderAction;
use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Order;
use App\Models\Vendor;
use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\ActionRequest;

class ShowOrderAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_ORDER_SHOW;

    public function handle(ActionRequest $request): Response
    {

        $order = Order::with([
            'order_items.product.product_images',
            'inquiryRequest',
            'user',
            'userAddress',
            'shipments' => function ($query) {
                $query->orderBy('created_at', 'desc'); // Sort shipments by created_at column in descending order
            },
            'invoices',
            'priceOffers' => function ($query) {
                $query->orderBy('id', 'desc');
            }
        ])->findOrFail($request->id);


        $vendors = Vendor::query()->where('is_active', 1)->get();

        $statuses = [

            Order::ON_THE_WAY,
            Order::DELIVERED,
            Order::ORDER_RECEIVED,
        ];


        foreach ($order->shipments as $shipment) {

            if ($shipment->status !== 104 && ($data = CheckShippingOrderAction::make()->handle($shipment->id))) {
                $shipment->update(['status' => data_get(data_get($data, 'data'), '0.orderStatus', $shipment->status)]);
            }
        }

        $lastShipment = $order->shipments()->latest()->first();

        if ($lastShipment?->status == 102) {

            # dispatched by the sales person
            $order->update(['status' => Order::ON_THE_WAY]);
        }

        return Inertia::render('Admin/Order/Show', compact('order',
            'statuses', 'vendors', 'lastShipment'));
    }
}
