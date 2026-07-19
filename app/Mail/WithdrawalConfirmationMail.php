<?php
// app/Mail/WithdrawalConfirmationMail.php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WithdrawalConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $withdrawal;
    public $amount;
    public $charge;
    public $netAmount;
    public $bankName;
    public $accountNumber;
    public $accountName;
    public $date;
    public $status;
    public $platformName;
    public $supportEmail;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $withdrawal)
    {
        $this->user = $user;
        $this->withdrawal = $withdrawal;
        $this->amount = number_format($withdrawal->amount, 2);
        $this->charge = number_format($withdrawal->charge, 2);
        $this->netAmount = number_format($withdrawal->net_amount, 2);
        $this->bankName = $withdrawal->bank_name;
        $this->accountNumber = $withdrawal->account_number;
        $this->accountName = $withdrawal->account_name;
        $this->date = now()->format('F j, Y, g:i A');
        $this->status = ucfirst($withdrawal->status);
        $this->platformName = 'Monnified Earning Platform';
        $this->supportEmail = 'support@farmersmarketads.com';
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🏦 Withdrawal Request Confirmation - Monnified',
            from: 'support@farmersmarketads.com',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.withdrawal-confirmation',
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