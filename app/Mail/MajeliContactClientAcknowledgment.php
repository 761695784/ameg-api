<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Accusé de réception envoyé au client qui a rempli le formulaire Majeli Connect.
 */
class MajeliContactClientAcknowledgment extends Mailable
{
    public function __construct(public array $demande)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('majeli.from_address'), config('majeli.from_name')),
            replyTo: [new Address(config('majeli.admin_email'), config('majeli.admin_name'))],
            subject: 'Nous avons bien reçu votre demande - Majeli Connect',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.majeli.client',
            with: ['d' => $this->demande],
        );
    }
}
