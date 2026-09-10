<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TwoFactorMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;
    public $companyName;
    public $userName;

    public function __construct($otp, $userName = null)
    {
        $this->otp = $otp;
        $this->userName = $userName;
        $this->companyName = \App\Models\AppSetting::where('key', 'company_name')->value('value') ?? 'Building Dreams';
    }

    public function build()
    {
        return $this->subject('Your ' . $this->companyName . ' Login Security Code')
                    ->view('emails.twofactor');
    }
}
