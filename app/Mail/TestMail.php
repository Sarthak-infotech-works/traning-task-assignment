<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TestMail extends Mailable
{
    use Queueable, SerializesModels;


    public $otp;
    public function __construct($otp)
    {
        $this->otp = $otp;
    }


    public function build()
    {
        return $this->subject('Your One-Time Password (OTP)')
            ->view('content.project.emails.test')
            ->with([
                'otp' => $this->otp,
            ]);
    }
}
