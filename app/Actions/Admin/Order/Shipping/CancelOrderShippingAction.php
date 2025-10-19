<?php

namespace App\Actions\Admin\Order\Shipping;

use App\Classes\JtSignature;
use App\Events\SendSms;
use App\Models\Shipment;
use App\Services\JtExpress;
use Lorisleiva\Actions\Concerns\AsAction;

class CancelOrderShippingAction
{
    use AsAction;


    public function handle()
    {

        $shipment = Shipment::query()->with('vendor')->find(request('id'));

        $shipping = new JtExpress();

        $signature = new JtSignature();

        $data = [
            "txlogisticId"=>$shipment->txlogisticId,
            "orderType"=> 2,
            "billCode"=>$shipment->billCode,
            "reason"=>"cancel order",
            "customerCode"=>"J0086004258",
            "digest"=> $signature->getContentDigest()
        ];

        $cancelResponse =  $shipping->cancelOrder($data);

        if ($cancelResponse->code == 1 && $cancelResponse->msg= "success"){

            $shipment->update(['status'=> Shipment::CANCELED]);

            $this->notifyVendor($shipment, $shipment->vendor);
        }

        return back()->with('success', __('Delivery has been cancelled'));
    }


    /**
     * @param $vendor
     * @return void
     */
    public function notifyVendor($shipment, $vendor): void
    {

        if ($vendor?->mobile)
        {

            event(new SendSms($vendor->mobile, __("Hello").' '
                .$vendor->name.' '.__("this message from Stocktech.your order has been canceled!").' '. $shipment->billCode));
        }
    }
}
