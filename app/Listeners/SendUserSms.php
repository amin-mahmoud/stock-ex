<?php

namespace App\Listeners;

use App\Classes\SMS;
use App\Events\SendSms;

class SendUserSms
{
    /**
     * Handle the event.
     */
    public function handle(SendSms $event): void
    {
        $mobile = SMS::formatNumber($event->mobile);

        (new SMS())->setPhone($mobile)->SetMessage($event->message)->build();
    }
}
