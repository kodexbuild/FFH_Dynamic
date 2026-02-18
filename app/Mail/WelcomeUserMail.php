<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeUserMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public string $defaultPassword;
    public string $companyName;
    public string $loginUrl;


    /**
     * Create a new message instance.
     */
    public function __construct(User $user, string $defaultPassword, string $companyName = 'FFH Dynamic Concepts')
    {
        $this->user = $user;
        $this->defaultPassword = $defaultPassword;
        $this->companyName = $companyName;
        $this->loginUrl = route('login.form');
    }


    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "FFH Dynamic Concepts - Welcome to a new world!",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.welcome_user',
            with: [
                'user' => $this->user,
                'defaultPassword' => $this->defaultPassword,
                'companyName' => $this->companyName,
                'loginUrl' => $this->loginUrl,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
