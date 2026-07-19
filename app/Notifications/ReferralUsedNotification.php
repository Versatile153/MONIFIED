<?php

namespace App\Notifications;

use App\Mail\ReferralUsedMail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReferralUsedNotification extends Notification
{
    use Queueable;

    protected $newUser;

    public function __construct($newUser)
    {
        $this->newUser = $newUser;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new ReferralUsedMail($this->newUser, $notifiable))->to($notifiable->email);
    }
}