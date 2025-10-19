<?php

namespace App\Actions\Admin\Order\InquiryRequests;

use App\Classes\GeneralSettings;
use App\Events\SendSms;
use App\Models\InquiryRequest;
use App\Notifications\InquiryRequestRejectedNotification;
use App\Notifications\PricesOfferIssuedNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateInquiryRequestNoteAction
{
    use AsAction;

    public function handle(ActionRequest $request )
    {

        $inquiryRequest = InquiryRequest::query()->where([
            'id' => $request->id,
        ])->with('order')->firstOrFail();

        $inquiryRequest->update([
            'notes' => $request->notes
        ]);

        return back()->with('success', __('Inquiry request Notes has been updated'));
    }


}
