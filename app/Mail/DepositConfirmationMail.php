<?php
// app/Mail/DepositConfirmationMail.php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DepositConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $transaction;
    public $amount;
    public $transactionId;
    public $date;
    public $method;
    public $newBalance;
    public $platformName;
    public $supportEmail;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $transaction)
    {
        $this->user = $user;
        $this->transaction = $transaction;
        $this->amount = number_format($transaction->amount, 2);
        $this->transactionId = $transaction->transaction_id;
        $this->date = now()->format('F j, Y, g:i A');
        $this->method = ucfirst($transaction->metadata['method'] ?? 'Bank Transfer');
        $this->newBalance = number_format($user->wallet_balance, 2);
        $this->platformName = 'Monnified Earning Platform';
        $this->supportEmail = 'support@farmersmarketads.com';
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '💰 Deposit Confirmation - Monnified',
            from: 'support@farmersmarketads.com',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.deposit-confirmation',
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}