<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NotifyAdminWithNewOrderNotification extends Notification implements ShouldQueue
{
    use Queueable;
    protected int $orderId;
    protected   $settings;
    protected   $name;
    protected   $lang;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($orderId, $settings, $name, $lang)
    {
        $this->orderId = $orderId;
        $this->settings = $settings;
        $this->name = $name;
        $this->lang = $lang;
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
            ->subject( $this->lang == 'ar'
                ? 'تم استلام طلب عرض سعر جديد' : 'A new quote request has been received')
            ->view('emails.notify-admin-order-placed-'. $this->lang.'-email',
                [
                    'orderId'=> $this->orderId,
                    'settings'=> $this->settings,
                    'name'=> $this->name,
                ]);
    }
}
