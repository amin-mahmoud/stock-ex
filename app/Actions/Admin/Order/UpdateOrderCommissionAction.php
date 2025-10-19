<?php

namespace App\Actions\Admin\Order;

use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateOrderCommissionAction
{
    use AsAction;

    /**
     * @return string[]
     */
    public function rules()
    {
        return [
            'commission'=> 'required|numeric'
        ];
    }

    /**
     * @param ActionRequest $request
     * @return RedirectResponse
     */
    public function handle(ActionRequest $request): RedirectResponse
    {
        $request->validated();

        $order = Order::query()->findOrFail($request->order_id);

        $invoice = Invoice::query()->where('order_id', $order->id)->latest()->first();

        if($invoice?->type == Invoice::PRICE_OFFER) {

            $order->update(['commission'=> $request->commission]);
            $invoice->update(['commission'=> $request->commission]);
        }

        if($invoice?->type == Invoice::INVOICE) {

            return redirect()->back()->with('success', __('The commission cannot be updated once the invoice has been issued. Please issue another quotation'));
        }

        return redirect()->back()->with('success', __('Updated'));

    }
}
