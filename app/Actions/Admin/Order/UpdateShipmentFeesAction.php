<?php

namespace App\Actions\Admin\Order;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateShipmentFeesAction
{
    use AsAction;

    /**
     * @return string[]
     */
    public function rules()
    {
        return [
            'shipment_fees'=> 'required|numeric'
        ];
    }

    /**
     * @param ActionRequest $request
     * @return RedirectResponse
     */
    public function handle(ActionRequest $request)
    {
        $request->validated();

        $order = Order::query()->where('id', $request->order_id)->first();

        if ($order) {

            $order->update(['shipment_fees'=> $request->shipment_fees]);
            return redirect()->back()->with('success', __('Updated'));
        } else {
            return redirect()->back()->with('error', __('Order Not Found !'));
        }
    }
}
