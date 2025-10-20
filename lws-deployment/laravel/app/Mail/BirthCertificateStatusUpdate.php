<?php

namespace App\Mail;

use App\Models\BirthCertificateRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BirthCertificateStatusUpdate extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public BirthCertificateRequest $request
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Mise à jour de votre demande - ' . $this->request->reference_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.birth-certificate-status-update',
        );
    }
}

