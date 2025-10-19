<?php

namespace App\Actions\Admin\Order\Shipping;

use App\Classes\JtSignature;
use App\Models\Shipment;
use App\Services\JtExpress;
use Lorisleiva\Actions\Concerns\AsAction;

class CheckShippingOrderAction
{
    use AsAction;


    public function handle($id=null)
    {

        $shipment = Shipment::query()->find($id??request('id'));

        $shipping = new JtExpress();

        $signature = new JtSignature();

        $data = [
            "txlogisticId"=>$shipment->txlogisticId,
            "orderType"=> 2,
            "billCode"=> $shipment->billCode,
            "customerCode"=>"J0086004258",
            "digest"=> $signature->getContentDigest(),
            'command'=> 2,
            'serialNumber'=> [$shipment->billCode],

        ];


      return $shipping->checkingOrder($data);


    }

}
