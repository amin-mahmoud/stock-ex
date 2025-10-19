<?php

namespace App\Actions\Admin\Order\InquiryRequests;

use App\Classes\GeneralSettings;
use App\Events\SendSms;
use App\Models\InquiryRequest;
use App\Notifications\InquiryRequestAcceptedNotification;
use App\Notifications\InquiryRequestRejectedNotification;
use App\Notifications\PricesOfferIssuedNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class RejectInquiryRequestAction
{
    use AsAction;

    public function handle(ActionRequest $request, GeneralSettings $generalSettings)
    {

        $inquiryRequest = InquiryRequest::query()->where([
            'order_id' => $request->id,
        ])->with('order')->firstOrFail();

        $inquiryRequest->update([
            'status' => InquiryRequest::REJECTED
        ]);

        $this->notifyUser($inquiryRequest->order, $generalSettings);

        return back()->with('error', __('Inquiry request has been rejected'));
    }


    public function notifyUser($order, $generalSettings): void
    {

        try {

            Notification::send($order->user, new  PricesOfferIssuedNotification(
                    $order->id,
                    $generalSettings,
                    $order->user?->name,
                    session('session-locale') ?? app()->getLocale(),)
            );

            Notification::send($order->user, new  InquiryRequestRejectedNotification(
                    $order->id,
                    $generalSettings,
                    $order->user?->name,
                    session('session-locale') ?? app()->getLocale(),)
            );

            if ($order->user?->phone) {
                event(new SendSms($order->user?->phone,
                    __('Order') . ' #' . $order->id
                    . ' ' . __('Your order status has been changed to')
                    . ' ' . __($order->status) . ' '
                    . route('front.orders.status', $order->id)
                ));

                event(new SendSms($order->user?->phone,
                    __("Good news! We've found an offer for your inquiry. Check your email for details. You can accept, request a modified offer, or cancel through the website.")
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
