<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ActivateAccountEmailNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected string $status;
    protected   $settings;
    protected   $lang;
    protected   $user;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($settings, $lang, $user)
    {
        $this->settings = $settings;
        $this->lang = $lang;
        $this->user = $user;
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
                'مرحبًا بك في ستوك تك! تفعيل حسابك'
                : 'Welcome to Stock Tech! Activate Your Account' )
                ->view('emails.activate-account-'.$this->lang.'-email',
                [
                    'settings'=> $this->settings,
                    'name'=> $this->user?->name,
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
