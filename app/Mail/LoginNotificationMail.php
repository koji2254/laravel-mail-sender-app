<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class LoginNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $userName;
    public $loginTime;

    public function __construct($userName, $loginTime)
    {
        $this->userName = $userName;
        $this->loginTime = $loginTime;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('jjameskoji@gmail.com', 'Your Platform Name'),
            subject: 'Login Notification - Account Accessed',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.login-notification',
            with: [
                'userName' => $this->userName,
                'loginTime' => $this->loginTime,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
