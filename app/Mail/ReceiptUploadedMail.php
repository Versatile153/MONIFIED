<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReceiptUploadedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $deposit;

    public function __construct($deposit)
    {
        $this->deposit = $deposit;
    }

    public function build()
    {
        return $this->subject('Receipt Uploaded Successfully')
                    ->view('emails.receipt_uploaded')
                    ->with([
                        'name' => $this->deposit->name,
                        'amount' => $this->deposit->amount,
                        'receipt' => $this->deposit->receipt,
                    ]);
    }
}

