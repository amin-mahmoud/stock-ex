<?php

namespace App\Actions\Admin\Order\Invoices;

use App\Classes\GeneralSettings;
use App\Events\SendSms;
use App\Models\InquiryRequest;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Order;
use App\Notifications\PricesOfferIssuedNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;


class IssueInvoiceAction
{
    use AsAction;

    public function handle(ActionRequest $request, GeneralSettings $generalSettings)
    {


        $order = Order::query()->with('order_items', 'invoices',
            'user', 'userAddress')->where('id', $request->id)->firstOrFail();

        $order->update(['offers_count' => $order->offers_count + 1]);

        $this->createInvoiceFromOrder($order, $generalSettings,$request);

        return back()->with('success', __('A new price offer has been issued'));
    }

    function createInvoiceFromOrder($order, $generalSettings,   $request): Model|Builder
    {

        if ($order->priceOffers?->where('status', Invoice::ISSUED)?->count()) {
            $priceOffer = $order->priceOffers?->where('status', Invoice::ISSUED)?->first();
            $priceOffer->delete();
        }


        $invoice = Invoice::query()->create([
            'order_id' => $order->id,
            'user_id' => $order->created_by,
            'status' => Invoice::ISSUED,
            'address_id' => $order->user_address_id,
            'total' => $order->updated_total_price,
            'vat' => 0,
            'transaction_id' => null,
            'shipment_id' => $order->shipment_id,
            'shipment_fees' => $request->shipping_fees,
            'commission' => $request->commission,
            'is_paid' => false,
            'type' => Invoice::PRICE_OFFER,
            'notes' => $request->notes,
        ]);


        foreach ($order->order_items as $orderItem) {
            InvoiceItem::query()->create([
                'invoice_id' => $invoice->id,
                'product_id' => $orderItem->product_id,
                'quantity' => $orderItem->quantity,
                'is_available' => $orderItem->is_available,
                'price' => $orderItem->updated_unit_price
            ]);
        }

        $order->status = Order::WAITING_FOR_CONFIRMATION;
        $order->shipment_fees = $request->shipping_fees;

        $order->save();

        if ($order->inquiryRequest?->status == InquiryRequest::ACCEPTED) {

            $order->inquiryRequest?->update(['status' => InquiryRequest::COMPLETED]);
        }
        $this->notifyUser($order, $generalSettings);

        return $invoice;
    }

    public function notifyUser($order, $generalSettings): void
    {

        try {
            Notification::send($order->user, new  PricesOfferIssuedNotification(
                $order->id,
                $generalSettings,
                $order->user?->name,
                session('session-locale') ?? app()->getLocale(),
                request()->notes) );


            if ($order->user?->phone) {


                event(new SendSms($order->user?->phone,
                    __("Good news! We've found an offer for your price offer. Check your email for details. You can accept, request a modified offer, or cancel through the website.")
                    .
                    ' '
                    . __('order')
                    . ' #' . $order->id . '  '));
            }

        } catch (\Exception $e) {

            Log::error($e->getMessage());
        }
    }

}
