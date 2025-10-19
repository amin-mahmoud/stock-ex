<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeEmailNotification extends Notification
{
     protected string $status;
     protected   $settings;
     protected   $name;
     protected   $lang;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($settings, $name, $lang)
    {
        $this->settings = $settings;
        $this->name = $name;
        $this->lang = $lang??'ar';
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
                ->subject(  $this->lang == 'ar' ?
                    ' مرحبًا بك في ستوك تك!'
                    : 'Welcome to Stock Tech!' )
                ->view('emails.welcome-'. $this->lang.'-email',
                [
                    'settings'=> $this->settings,
                    'name'=> $this->name,
               ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray(mixed $notifiable): array
    {
        return [];
    }
}
