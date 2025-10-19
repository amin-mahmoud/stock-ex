<?php

namespace App\Actions\Admin\Order;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateOrderItemQtyAction
{
    use AsAction;

    /**
     * @param ActionRequest $request
     * @return RedirectResponse
     */
    public function handle(ActionRequest $request): RedirectResponse
    {

        $order = Order::query()->where('id', $request->order_id)->first();

        if ($order)
        {
            $order->order_items->where('id', $request->id)->first()?->update(['quantity' => $request->value]);
            $this->reCalcTotal($order);
            return redirect()->back()->with('success', __('Updated'));
        } else {
            return redirect()->back()->with('error', __('Order Not Found !'));
        }
    }

    public function reCalcTotal($order)
    {
        $order_items = $order->order_items;
        $updated_total_price = 0;

        foreach ($order_items??[] as $item) {
            $updated_total_price = $updated_total_price + ($item->quantity * $item->updated_unit_price);
        }

        $order->update(['updated_total_price' => $updated_total_price]);
    }

}
