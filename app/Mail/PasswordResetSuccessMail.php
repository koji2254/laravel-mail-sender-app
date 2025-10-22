<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class PasswordResetSuccessMail extends Mailable
{
    use Queueable, SerializesModels;

    public $userName;
    public $resetTime;

    public function __construct($userName, $resetTime)
    {
        $this->userName = $userName;
        $this->resetTime = $resetTime;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('jjameskoji@gmail.com', 'Your Platform Name'),
            subject: 'Your Password Has Been Reset',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.password-reset-success',
            with: [
                'userName' => $this->userName,
                'resetTime' => $this->resetTime,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
