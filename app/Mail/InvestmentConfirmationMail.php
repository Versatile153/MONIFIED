<?php
// app/Mail/InvestmentConfirmationMail.php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvestmentConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $package;
    public $investment;
    public $firstEarning;
    public $amountInvested;
    public $dailyReturn;
    public $durationDays;
    public $totalReturn;
    public $date;
    public $paymentMethod;
    public $platformName;
    public $supportEmail;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $package, $investment, $firstEarning, $deductionDetails)
    {
        $this->user = $user;
        $this->package = $package;
        $this->investment = $investment;
        $this->firstEarning = number_format($firstEarning, 2);
        $this->amountInvested = number_format($package->price, 2);
        $this->dailyReturn = number_format($package->daily_return, 2);
        $this->durationDays = $package->duration_days;
        $this->totalReturn = number_format($package->total_return, 2);
        $this->date = now()->format('F j, Y, g:i A');
        $this->paymentMethod = implode(' + ', $deductionDetails);
        $this->platformName = 'Monnified Earning Platform';
        $this->supportEmail = 'support@farmersmarketads.com';
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '📈 Investment Confirmation - Monnified',
            from: 'support@farmersmarketads.com',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.investment-confirmation',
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