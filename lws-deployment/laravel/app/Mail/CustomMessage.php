<?php

namespace App\Mail;

use App\Models\BirthCertificateRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CustomMessage extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public BirthCertificateRequest $request,
        public string $emailSubject,
        public string $emailMessage
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->emailSubject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.custom-message',
        );
    }
}

