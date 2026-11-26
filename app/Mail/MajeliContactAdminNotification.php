<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Str;

/**
 * Alerte « nouveau prospect » envoyée à l'équipe Majeli Connect.
 * Envoi immédiat (pas de file d'attente) : le site sait tout de suite si
 * l'email est parti et peut proposer WhatsApp en cas d'échec.
 */
class MajeliContactAdminNotification extends Mailable
{
    public function __construct(public array $demande)
    {
    }

    public function envelope(): Envelope
    {
        // Objet en texte brut, sans retour à la ligne
        $nom = Str::limit(preg_replace('/[\r\n]+/', ' ', $this->demande['full_name']), 80);
        $objet = ($this->demande['selected_plan'] ?? '') ?: $this->demande['request_type'];
        $objet = Str::limit(preg_replace('/[\r\n]+/', ' ', $objet), 60);

        return new Envelope(
            from: new Address(config('majeli.from_address'), 'Site Majeli Connect'),
            // « Répondre » dans la boîte mail répond directement au prospect
            replyTo: [new Address($this->demande['email'], $this->demande['full_name'])],
            subject: "🚨 [NOUVEAU PROSPECT] {$nom} - {$objet}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.majeli.admin',
            with: [
                'd' => $this->demande,
                'whatsappProspect' => preg_replace('/\D+/', '', $this->demande['phone']),
            ],
        );
    }
}
