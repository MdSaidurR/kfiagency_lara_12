<?php

namespace App\Mail;
use App\Models\Manpower;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class InquiryNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $inquiry;

    public function __construct(Manpower $inquiry)
    {
        $this->inquiry = $inquiry;
    }

    /**
     * Get the message envelope.
     */

    public function envelope(): Envelope
        {
            return new Envelope(
                from: new Address('no-reply@kfi.agency', $this->inquiry['contact_name']), // sender name = input name
                replyTo: [
                    new Address($this->inquiry['contact_email'], $this->inquiry['contact_name']),
                ],
                subject: 'Inquiry Email via Website',
            );
        }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'front.inquiry',
            with: [
                'inquiry' => $this->inquiry,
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
