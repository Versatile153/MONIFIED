<?php
// app/Mail/WelcomeMail.php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $loginUrl;
    public $dashboardUrl;
    public $referralUrl;

    public function __construct(User $user)
    {
        $this->user = $user;
        $this->loginUrl = url('/login');
        $this->dashboardUrl = url('/dashboard');
        $this->referralUrl = url('/register?ref=' . $user->referral_code);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🎉 Welcome to Monnified - Start Earning Daily!',
            from: env('MAIL_FROM_ADDRESS', 'noreply@monnified.com'),
            replyTo: env('MAIL_FROM_ADDRESS', 'noreply@monnified.com'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.welcome',
            with: [
                'user' => $this->user,
                'loginUrl' => $this->loginUrl,
                'dashboardUrl' => $this->dashboardUrl,
                'referralUrl' => $this->referralUrl,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}