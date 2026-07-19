<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReferralUsedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $newUser;
    public $notifiable;

    public function __construct(User $newUser, $notifiable)
    {
        $this->newUser = $newUser;
        $this->notifiable = $notifiable;
    }

    public function build()
    {
        return $this->subject('Someone Used Your Referral Code!')
                    ->markdown('emails.referral-used')
                    ->with([
                        'newUserName' => $this->newUser->name,
                        'dashboardUrl' => url('/home'),
                        'notifiable' => $this->notifiable,
                    ]);
    }
}