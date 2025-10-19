<?php

namespace App\Actions\Front\Order\Invoices;

use App\Classes\GeneralSettings;
use App\Events\SendSms;
use App\Models\Invoice;
use App\Notifications\RejectPricesOfferNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Lorisleiva\Actions\Concerns\AsAction;
class RequestNewInquiryAction
{
    use AsAction;
    public function handle($id, GeneralSettings $settings)
    {
        request()->validate([
            'new_inquiry_reason' => 'required',
            'details' => 'required_if:new_inquiry_reason,other',
        ]);

        $invoice = Invoice::query()->where([
            'type'=> Invoice::PRICE_OFFER,
            'user_id'=> auth()->id(),
            'id'=> request()->invoice_offer_id,
            ])->firstOrFail();

        $invoice->order->inquiryRequest()->create([
            'inquiry_reason'=> request()->new_inquiry_reason,
            'inquiry_reason_text'=> request()->details,
        ]);

        $this->notifyAdmin($invoice, $settings);

      return back()->with('success', __('New inquiry request has been sent'));
    }

    public function notifyAdmin($invoice, $settings)
    {
        try {

            if ($settings?->phone)
            {
                event(new SendSms($settings?->phone,
                    __('A new price offer has been requested')
                    . ' #'.$invoice->order_id .'.' ));
            }

        } catch (\Exception $e) {

            Log::error($e->getMessage());
        }
    }
}






