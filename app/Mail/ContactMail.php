<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $validated;

    /**
     * Create a new message instance.
     */
    public function __construct(array $validated)
    {
        $this->validated = $validated;
    }

    /**
     * Get the message envelope.
     */

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('no-reply@kfi.agency', $this->validated['name']), // sender name = input name
            replyTo: [
                new Address($this->validated['email'], $this->validated['name']),
            ],
            subject: $this->validated['subject'] ?? 'Contact Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'front.contact-mail', // <-- create resources/views/emails/contact.blade.php
            with: [
                'name'        => $this->validated['name'],
                'email'       => $this->validated['email'],
                'phone'       => $this->validated['phone'],
                'subject'     => $this->validated['subject'],
                'description' => $this->validated['description'],
            ],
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
