<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PricesOfferIssuedNotification extends Notification
{
    protected int $orderId;
    protected   $settings;
    protected   $name;
    protected   $lang;
    protected   $note;
    /**
     * Create a new notification instance.
     *
     * @return void
     */

    public function __construct($orderId, $settings, $name, $lang, $note)
    {
        $this->orderId = $orderId;
        $this->settings = $settings;
        $this->name = $name;
        $this->lang = $lang;
        $this->note = $note;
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
            ->subject( $this->lang == 'ar' ? 'عرض السعر الخاص بك من ستوك تك' : 'Your Wholesale Offer from Stock Tech')
            ->view('emails.prices-offer-issued-'. $this->lang.'-email',
                [
                    'orderId'=> $this->orderId,
                    'settings'=> $this->settings,
                    'name'=> $this->name,
                    'note'=> $this->note,
                ]);
    }
}
