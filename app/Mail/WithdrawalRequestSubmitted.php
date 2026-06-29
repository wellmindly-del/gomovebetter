<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\WithdrawalRequest;
use App\Models\TherapistDetails;
use App\Models\User;

class WithdrawalRequestSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public WithdrawalRequest $withdrawal;
    public TherapistDetails $therapist;
    public string $recipientType; // 'counsellor' or 'admin'

    /**
     * Create a new message instance.
     */
    public function __construct(WithdrawalRequest $withdrawal, TherapistDetails $therapist, string $recipientType = 'counsellor')
    {
        $this->withdrawal = $withdrawal;
        $this->therapist = $therapist;
        $this->recipientType = $recipientType;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->recipientType === 'admin' 
            ? '💰 New Withdrawal Request — ' . ($this->therapist->full_name ?? 'Counsellor')
            : '💰 Withdrawal Request Submitted — ₹' . number_format($this->withdrawal->amount, 2);

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.erp.withdrawal-submitted',
            with: [
                'withdrawal' => $this->withdrawal,
                'therapist' => $this->therapist,
                'recipientType' => $this->recipientType,
                'appName' => config('app.name', 'Asra Circle'),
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