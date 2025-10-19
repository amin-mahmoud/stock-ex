<?php

namespace App\Actions\Front\Paymob;

use App\Models\Order;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class CreditAction
{

    use AsAction;

    public function handle(ActionRequest $request)
    {

        $localOrder = Order::where([
            'id'=> $request->orderId,
            'created_by'=> auth()->id(),
        ])->firstOrFail();

        $token = GetAuthToken::make()->handle();
        $order = CreateOrder::make()->handle($localOrder,$token);

        $paymentToken = GetPaymentToken::make()->handle($localOrder,$order, $token);

        return back()->with('response','https://ksa.paymob.com/api/acceptance/iframes/' . env('PAYMOB_IFRAME_ID') . '?payment_token=' . $paymentToken ) ;
    }
}
