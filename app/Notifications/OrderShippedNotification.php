<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderShippedNotification extends Notification
{
    protected int $orderId;
    protected   $settings;
    protected   $name;
    protected   $lang;
    protected   $trackingUrl;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($orderId, $settings, $name, $lang, $trackingUrl=null)
    {
        $this->orderId = $orderId;
        $this->settings = $settings;
        $this->name = $name;
        $this->lang = $lang;
        $this->trackingUrl = $trackingUrl;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via(mixed $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return MailMessage
     */
    public function toMail(mixed $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject( $this->lang == 'ar' ? 'تم شحن طلبك بنجاح' : 'Your Order Has Been Shipped!')
            ->view('emails.order-shipped-'. $this->lang.'-email',
                [
                    'orderId'=> $this->orderId,
                    'settings'=> $this->settings,
                    'name'=> $this->name,
                    'trackingUrl'=> $this->trackingUrl,
                ]);
    }
}
