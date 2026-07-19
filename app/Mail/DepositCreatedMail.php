<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class DepositCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $deposit;

    public function __construct($deposit)
    {
        $this->deposit = $deposit;
    }

    public function build()
    {
        return $this->subject('Deposit Created Successfully')
                    ->view('emails.deposit_created')
                    ->with([
                        'name' => $this->deposit->name,
                        'amount' => $this->deposit->amount,
                        'bank_name' => $this->deposit->bank_name,
                        'account_number' => $this->deposit->account_number,
                    ]);
    }
}

