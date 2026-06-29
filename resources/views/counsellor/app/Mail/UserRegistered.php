<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class UserRegistered extends Mailable
{
    use SerializesModels;

    public User $user;
    public array $details;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, array $details = [])
    {
        $this->user = $user;
        $this->details = $details;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope 
    {
        return new Envelope(
            subject: '🎉 Welcome to Asra Circle — Your Account is Ready!',
        );
    }

    /**
     * Get the message content definition. 
     */
    public function content(): Content
    { 
        return new Content(
            view: 'emails.erp.user-registered',
            with: [
                'user' => $this->user,
                'details' => $this->details,
                'appName' => config('app.name', 'Asra Circle'),
                'loginUrl' => route('login'),
                'supportEmail' => 'support@asracircle.com',
            ],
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