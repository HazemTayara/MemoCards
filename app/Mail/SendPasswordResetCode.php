<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendPasswordResetCode extends Mailable
{
    use Queueable, SerializesModels;

    public $code;

    public function __construct($code)
    {
        $this->code = $code;
    }

public function build()
{
    return $this->subject('Password Reset Code')
                ->view('emails.password_reset_code') // Updated view path
                ->with(['code' => $this->code]);
}
}