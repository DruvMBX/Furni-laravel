<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class NewsletterWelcome extends Mailable
{
    public $email;

    public function __construct($email)
    {
        $this->email = $email;
    }

    public function build()
    {
        return $this->subject('Welcome to the FURNI Newsletter!')
            ->view('emails.newsletter-welcome');
    }
}