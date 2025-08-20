<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class RenewalNotice extends Mailable
{
    public $delivery;
    
    public function __construct($delivery)
    {
        $this->delivery = $delivery;
    }

    public function build()
    {
        $product_name = $this->delivery->orderProduct->product->name;
        $subject      = "Renew Your $product_name – Don’t Lose Access!";
        
        return $this->subject("Renew Your $product_name – Don’t Lose Access!")
                    ->view('emails.renewal')
                    ->with(
                        [
                            'delivery' => $this->delivery,
                            'subject' => $subject
                        ]
                    );
    }
}
