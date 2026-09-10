<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public $token;
    public $resetUrl;
    public $companyName;
    public $userName;

    public function __construct($token, $userName = null)
    {
        $this->token = $token;
        $this->userName = $userName;
        $this->companyName = \App\Models\AppSetting::where('key', 'company_name')->value('value') ?? 'Building Dreams';
        $this->resetUrl = route('password.reset', $token);
    }

    public function build()
    {
        return $this->subject('Reset Your ' . $this->companyName . ' Password')
                    ->view('emails.password_reset');
    }
}
