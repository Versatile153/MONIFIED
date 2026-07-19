<?php

// app/Mail/DepositNotification.php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DepositNotification extends Mailable
{
    use SerializesModels;

    public $deposit;

    public function __construct($deposit)
    {
        $this->deposit = $deposit;
    }

    public function build()
    {
        return $this->subject('Deposit Confirmation')
                    ->view('emails.deposit_notification')
                    ->with([
                        'amount' => $this->deposit->amount,
                        'payment_method' => $this->deposit->payment_method,
                        'user_name' => $this->deposit->user->name,
                    ]);
    }
}

