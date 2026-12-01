<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** A message from the contact form, to the newsroom. Replying answers the reader. */
class ContactMessage extends Mailable
{
    public function __construct(public array $data) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->data['email'], $this->data['name'])],
            subject: 'Reader message: '.$this->data['subject'],
        );
    }

    public function content(): Content
    {
        return new Content(text: 'emails.contact');
    }
}
