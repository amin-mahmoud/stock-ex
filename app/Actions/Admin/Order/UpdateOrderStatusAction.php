<?php

namespace App\Actions\Admin\Order;

use App\Classes\GeneralSettings;
use App\Events\SendSms;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\User;
use App\Notifications\OrderConfirmedNotification;
use App\Notifications\OrderDeliveredNotification;
use App\Notifications\OrderShippedNotification;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateOrderStatusAction
{
    use AsAction;
    /**
     * @return string[]
     */
    public function rules()
    {

        return [
            'status'=> 'required' ,
        ];
    }

    /**
     * @param ActionRequest $request
     * @return RedirectResponse
     */
    public function handle(ActionRequest $request, GeneralSettings $generalSettings)
    {

        $request->validated();

        $order = Order::query()->where('id', $request->order_id)->first();

        if ($order)
        {
            $order->update([

                'status'=> $request->status,
                'order_on_way_at'=> $request->status == Order::ON_THE_WAY ? now() : $order->order_on_way_at,
                'order_delivered_at'=> $request->status == Order::DELIVERED ? now() :  $order->order_delivered_at,
            ]);

            $priceOffer = $order->priceOffers->where('status', '!=',Invoice::REJECTED)->first();

           
            if( $priceOffer && ($request->status == Order::DELIVERED))
            {

                $this->generateQrCode($priceOffer);
                $priceOffer->update(['type'=> Invoice::INVOICE]);

            }

            $settings = new GeneralSettings();
            if ($request->status == Order::ON_THE_WAY)
            {
                $this->notifyOrderShipped($order, $settings);
            }

            if ($request->status == Order::DELIVERED)
            {
                $this->notifyOrderDelivered($order, $settings);


            }

            return redirect()->back()->with('success', __('Updated'));
        } else {

            return redirect()->back()->with('error', __('Order Not Found !'));
        }
    }

    /**
     * @param $order
     * @return void
     */
    public function notifyOrderShipped($order, $settings): void
    {

        try {

            Notification::send($order->user, new  OrderShippedNotification(
                $order->id,
                $settings,
                $order->user?->name,
                session('session-locale') ?? app()->getLocale()));

            if ($order->user?->phone)
            {

                event(new SendSms($order->user?->phone,  __('Great news! Your order has been shipped. You can track it using the provided link.')
                    .' '.__('Order'). ' #'. __($order->id) ));
            }
        } catch (\Exception $e) {

            Log::error($e->getMessage());
        }
    }

    /**
     * @param $order
     * @return void
     */
    public function notifyOrderDelivered($order, $settings): void
    {
        try {

            Notification::send($order->user, new  OrderDeliveredNotification(
                $order->id,
                $settings,
                $order->user?->name,
                session('session-locale') ?? app()->getLocale()));

            if ($order->user?->phone)
            {

                event(new SendSms($order->user?->phone,  __('Your order has been successfully delivered. Thank you for choosing Stock Tech!')
                    .' '.__('Order'). ' #'. __($order->id) ));
            }
        } catch (\Exception $e) {

            Log::error($e->getMessage());
        }
    }


    public function generateQrCode($invoice)
    {

        $writer = new PngWriter();

        $qrCode = QrCode::create(route('front.export-invoice', $invoice?->id))
            ->setEncoding(new Encoding('UTF-8'))
            ->setErrorCorrectionLevel(ErrorCorrectionLevel::Low)
            ->setSize(300)
            ->setMargin(10)
            ->setRoundBlockSizeMode(RoundBlockSizeMode::Margin)
            ->setForegroundColor(new Color(0, 0, 0))
            ->setBackgroundColor(new Color(255, 255, 255));

        $logo = Logo::create(public_path('/logo.png'))
            ->setResizeToWidth(50)
            ->setPunchoutBackground(true);

        $label = Label::create('stock-tech')
            ->setTextColor(new Color(255, 0, 0));

        $result = $writer->write($qrCode, $logo, $label);

        $path = 'public/invoices/qrcodes/';

        if (!Storage::exists($path)) {
            Storage::makeDirectory($path, 0777, true);
        }


        $result->saveToFile( storage_path().'/app/public/invoices/qrcodes/invoice-'.$invoice->id.'.png');
    }

}
