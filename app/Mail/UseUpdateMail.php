<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $password;
    public $emailChanged;

    public function __construct($user, $password = null, $emailChanged = false)
    {
        $this->user = $user;
        $this->password = $password;
        $this->emailChanged = $emailChanged;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Account Update Notification',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.user-updated', 
        );
    }
}