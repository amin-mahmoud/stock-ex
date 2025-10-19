<?php
namespace App\Actions\Admin\Order;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class ToggleItemAvailableAction
{
    use AsAction;

    public function handle(ActionRequest $request): RedirectResponse
    {


        $order = Order::query()->where('id', $request->order_id)->first();

        if ($order) {

            $orderItem = $order->order_items->where('id', $request->id)->first();
            $orderItem?->update(['is_available' => !$orderItem->is_available]);

            $this->reCalcTotal($order);

            return redirect()->back()->with('success', __('Updated'));
        } else {

            return redirect()->back()->with('error', __('Order Not Found !'));
        }
    }

    public function reCalcTotal($order)
    {
        $order_items = $order->order_items->where('is_available', 1);
        $updated_total_price = 0;

        foreach ($order_items??[] as $item) {
            $updated_total_price = $updated_total_price + ($item->quantity * $item->updated_unit_price);
        }

        $order->update(['updated_total_price' => $updated_total_price]);
    }

}
