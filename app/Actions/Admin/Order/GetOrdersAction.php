<?php

namespace App\Actions\Admin\Order;

use App\Actions\BaseAction;
use App\Classes\Abilities;
use App\Models\Order;
use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\ActionRequest;

class GetOrdersAction extends BaseAction
{
    public Abilities $ability = Abilities::MODULE_ADMIN_ORDER_INDEX;


    public function handle(ActionRequest $request): Response
    {

        $orders = Order::with('order_items', 'user', 'userAddress','inquiryRequest')
            ->when($request->searchKey, function ($q) use ($request){
            $q->whereHas('user', function ($q) use ($request){

               $q->where('name', 'LIKE', '%'. strtolower($request->searchKey).'%' );
            });
        })->orderBy('id', 'desc')->paginate(20);


        return Inertia::render('Admin/Order/Index', compact('orders'));
    }

}
