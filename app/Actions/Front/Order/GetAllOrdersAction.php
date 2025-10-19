<?php

namespace App\Actions\Front\Order;

use App\Models\Invoice;
use App\Models\Order;
use Inertia\Inertia;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class GetAllOrdersAction
{
    use AsAction;
    public function handle(ActionRequest $request)
    {

        $orders = Order::query()->where([
            'created_by'=> auth()->id(),
        ])->when($request->status, function ($q) use ($request){
            if ($request->status == 'current'){
                $q->where('status', '!=', Order::DELIVERED);
            }else {
                $q->where('status',  Order::DELIVERED);
            }
        })->paginate(10);

        $status = $request->status;
        return Inertia::render('Front/Profile/Orders/Orders',
            compact('orders', 'status'));
    }
}
