<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NotifyAdminWithUserRegisterNotification extends Notification
{
     protected string $status;
     protected $settings;
     protected $name;
     protected $lang;
     protected $user;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($settings, $name, $lang, $user)
    {
        $this->settings = $settings;
        $this->name = $name;
        $this->user = $user;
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
                ->subject(  $this->lang == 'ar' ? ' تم تسجيل مستخدم جديد بالمنصة '
                    : 'A new user has been registered on the platform!' )

                ->view('emails.notify-admin-with-user-register-'. $this->lang.'-email',
                [
                    'settings'=> $this->settings,
                    'name'=> $this->name,
                    'user'=> $this->user,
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
