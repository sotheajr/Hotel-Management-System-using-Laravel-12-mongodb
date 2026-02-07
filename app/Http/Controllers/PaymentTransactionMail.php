<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentTransactionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $customerName;
    public $amount;
    public $currency;
    public $transactionCode;
    public $invoiceNumber;

    public function __construct($customerName, $amount, $currency, $transactionCode, $invoiceNumber)
    {
        $this->customerName = $customerName;
        $this->amount = $amount;
        $this->currency = $currency;
        $this->transactionCode = $transactionCode;
        $this->invoiceNumber = $invoiceNumber;
    }

    public function build()
    {
        return $this->subject('Payment Transaction Code')
                    ->view('emails.payment_transaction');
    }
}
