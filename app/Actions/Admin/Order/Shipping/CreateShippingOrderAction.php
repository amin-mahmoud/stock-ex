<?php

namespace App\Actions\Admin\Order\Shipping;

use App\Classes\GeneralSettings;
use App\Classes\JtSignature;
use App\Events\SendSms;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\Vendor;
use App\Notifications\OrderDeliveredNotification;
use App\Notifications\OrderShippedNotification;
use App\Services\JtExpress;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateShippingOrderAction
{
    use AsAction;

    public function rules()
    {
        return [
            'vendor_id' => 'required|exists:vendors,id',
        ];
    }
    public function handle(Order $order, GeneralSettings $settings)
    {
        $vendor = Vendor::query()->find(request('vendor_id'));

        if (!$vendor) {
            return back()->with('success', __('Vendor not found'));
        }

        $order->load( 'order_items.product');

        $order = $order->load('userAddress');

        $shipping = new JtExpress();

        $signature = new JtSignature();

        $weight = 0;
        $totalQuantity = 0;


        foreach ($order->order_items as $order_item) {

            $weight = $weight + (float) ( ($order_item->product?->weight * $order_item->quantity ) ?? 0);
            
            $totalQuantity = $totalQuantity + $order_item->quantity;
        }

        if (!$order->address) {
            $receiver = [
                "address" => str_replace('-', ' ', Str::slug($order->userAddress?->address1??' ')) ,
                "prov" => ' '.str_replace('-', ' ', Str::slug($order->userAddress?->state??' '))  .' ',
                "city" =>' '. str_replace('-', ' ', Str::slug($order->userAddress?->city??' '))  ,
                "mobile" => $order->userAddress?->phone ?? "966500001110",
                "phone" => "",
                "countryCode" => "KSA",
                "name" => str_replace('-', ' ', Str::slug($order?->user?->name??' ')) ,
            ];

            $data = [
                "customerCode"=>"J0086004258",
                "digest"=>$signature->getContentDigest(),
                "serviceType"=>"01",
                "orderType"=>"2",
                "deliveryType"=>"04",
                "countryCode"=>"KSA",
                "receiver"=> $receiver,
                "expressType"=>"EZKSA",
                "weight"=>($weight / 1000),
                "totalQuantity"=> $totalQuantity,
                "txlogisticId"=>"AAA1231233",
                "goodsType"=>"ITN5",
                "priceCurrency"=>"SAR",
                "sender"=>[
                    "address"=>str_replace('-', ' ', Str::slug($vendor->address)),
                    "city"=> str_replace('-', ' ', Str::slug($vendor->city)).' ',
                    "mobile"=>$vendor->mobile,
                    "phone"=>"",
                    "countryCode"=>"KSA",
                    "name"=>str_replace('-', ' ', Str::slug($vendor->name)),
                    "prov"=>' '.str_replace('-', ' ', Str::slug($vendor->prov)).' ',
                ],
                "itemsValue"=>"",
                "operateType"=>1,
                "payType"=>"PP_PM"];

            $createResponse =  $shipping->createOrder($data);


            if ($createResponse->code == 1 && $createResponse->msg= "success"){

                $shipment = Shipment::query()->firstOrCreate([
                    'txlogisticId'=> $createResponse->data?->txlogisticId,
                    'billCode'=> $createResponse->data?->billCode,
                ],[
                    'txlogisticId'=> $createResponse->data?->txlogisticId,
                    'billCode'=> $createResponse->data?->billCode,
                    'order_id'=> $order->id,
                    'vendor_id'=> $vendor->id,
                ]);

                $this->notifyVendor($vendor, $shipment);

                $this->notifyUser($vendor, $shipment, $settings);

            }
        }

        return back()->with('success', __('A request has been created'));
    }

    /**
     * @param $vendor
     * @return void
     */
    public function notifyVendor($vendor, $shipment): void
    {
        try {
            if ($vendor?->mobile)
            {
                event(new SendSms($vendor->mobile, __("Hello").' '
                    .$vendor->name.' '
                    .__("this message from Stocktech. Please expect a pickup from JT Express within a day. Thank you for your partnership!")
                    .' '.$shipment->billCode));
            }

        } catch (\Exception $e) {

            Log::error($e->getMessage());
        }



    }

    /**
     * @param $vendor
     * @return void
     */
    public function notifyUser($vendor, $shipment, $settings): void
    {

        try {

            Notification::send($shipment->order->user, new  OrderShippedNotification(
                $shipment->order->id,
                $settings,
                $shipment->order->user?->name,

                session('session-locale') ?? app()->getLocale(),
                'https://www.jtexpress.me/KSA/trajectoryQuery?waybillNo='.$shipment->billCode.'&type=0',));


        } catch (\Exception $e) {

            Log::error($e->getMessage());
        }
    }

}
