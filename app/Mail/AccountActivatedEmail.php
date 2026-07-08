<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class AccountActivatedEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $expDate;
    public $durationMonths;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, string $expDate, int $durationMonths = 12)
    {
        $this->user = $user;
        $this->expDate = $expDate;
        $this->durationMonths = $durationMonths;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🎉 Akun AiWhat.in Anda Telah Diaktifkan!',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.account_activated',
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
