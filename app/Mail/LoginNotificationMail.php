<?php
// app/Mail/LoginNotificationMail.php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LoginNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $ipAddress;
    public $userAgent;
    public $loginTime;
    public $location;

    public function __construct(User $user, $ipAddress, $userAgent, $location = null)
    {
        $this->user = $user;
        $this->ipAddress = $ipAddress;
        $this->userAgent = $userAgent;
        $this->loginTime = now()->format('F j, Y \a\t g:i A');
        $this->location = $location ?: 'Unknown Location';
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🔐 New Login Detected - Monnified Account',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.login-notification',
            with: [
                'user' => $this->user,
                'ipAddress' => $this->ipAddress,
                'userAgent' => $this->userAgent,
                'loginTime' => $this->loginTime,
                'location' => $this->location,
                'changePasswordUrl' => url('/password/reset'),
                'supportEmail' => 'support@monnified.com',
            ]
        );
    }
}