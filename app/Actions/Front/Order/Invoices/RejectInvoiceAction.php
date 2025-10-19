<?php

namespace App\Actions\Front\Order\Invoices;

use App\Classes\GeneralSettings;
use App\Events\SendSms;
use App\Models\Invoice;
use App\Models\Order;
use App\Notifications\RejectPricesOfferNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Lorisleiva\Actions\Concerns\AsAction;

class RejectInvoiceAction
{
    use AsAction;

    public function handle($id, GeneralSettings $settings)
    {
        request()->validate([
            'cancellation_reason' => 'required',
            'details' => 'required_if:cancellation_reason,other',
        ]);

        $invoice = Invoice::query()->where([
            'type'=> Invoice::PRICE_OFFER,
            'id'=> request()->invoice_offer_id,
            ])->firstOrFail();

        if (auth()->id() == $invoice->user_id)
        {
            $invoice->update([
                'status'=> Invoice::REJECTED,
                'cancellation_reason'=> request()->cancellation_reason,
                'cancellation_reason_text'=> request()->details,
            ]);

            $order = $invoice->order;
            $order?->update(['status'=> Order::CANCELLED]);

            $this->notifyUser($invoice, $settings);

            return back()->with('error', __('Price Offer has been Rejected '));
        }
        return back()->with('error', __('Prices Inquiry has been Rejected '));
    }

    public function notifyUser($invoice, $settings)
    {
        try {

            Notification::send(auth()->user(), new  RejectPricesOfferNotification(
                $invoice->order_id,
                $settings,
                $invoice->user?->name,
                session('session-locale') ?? app()->getLocale(),));

            if (auth()->user()?->phone)
            {

                event(new SendSms(auth()->user()?->phone,
                    __('Welcome to Stock Technology! You have rejected the quote for the order'). ' #'.$invoice->order_id .'.' ));
            }

            $generalSettings = new GeneralSettings();

            if ($generalSettings->phone)
            {

                event(new SendSms($generalSettings->phone,
                    __("The price offer request for the order was rejected")
                    .
                    ' '
                    . __('order')
                    .' #'.$invoice->order_id.'  '));
            }


        } catch (\Exception $e) {

            Log::error($e->getMessage());
        }
    }
}






