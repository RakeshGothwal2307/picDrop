<?php

namespace App\Mail;

use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;

class PicDropMailer extends Mailable
{
    use Queueable, SerializesModels;

    public $data;
    public $view;
    public $subject;
    /**
     * Create a new message instance.
     */
    public function __construct($view, $data = [], $subject = null)
    {
        $this->view = $view;
        $this->data = $data;
        $this->subject = $subject ?? Setting::get('web_name') . ' - Service';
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
            view: $this->view,
            with: $this->data,
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
