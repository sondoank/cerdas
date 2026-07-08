<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Helpers\MyFunction;
use Illuminate\Support\Facades\DB;

class DynamicNotificationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $htmlContent;
    public $subject;

    /**
     * Create a new message instance.
     */
    public function __construct($notificationId, $replacements = [])
    {
        $notif = DB::table('notifications')->where('id', $notificationId)->first();
        
        if ($notif) {
            $this->subject = $notif->title;
            $this->htmlContent = MyFunction::ReplaceArray($replacements, $notif->content_email ?? $notif->content);
        } else {
            $this->subject = "AiWhat.in Notification";
            $this->htmlContent = "No content available.";
        }
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.dynamic',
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
