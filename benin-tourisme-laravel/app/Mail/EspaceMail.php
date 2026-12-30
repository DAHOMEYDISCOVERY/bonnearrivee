<?php

declare(strict_types=1);

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * E-mails de « Mon espace » (bienvenue, demande reçue, réponse, mot de passe oublié,
 * alerte à l'équipe) : un seul gabarit, des paragraphes et un bouton facultatif.
 */
final class EspaceMail extends Mailable
{
    use Queueable, SerializesModels;

    /** @param list<string> $paragraphes */
    public function __construct(
        public string $sujet,
        public string $titre,
        public array $paragraphes,
        public ?string $bouton = null,
        public ?string $lien = null,
        public array $lignes = [],
        public string $langue = 'fr',
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->sujet, replyTo: [new Address('contact@bonnearrivee.bj', 'Bonne Arrivée')]);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.espace', with: [
            'titreMail' => $this->titre, 'paras' => $this->paragraphes, 'libelleBouton' => $this->bouton, 'url' => $this->lien, 'infos' => $this->lignes,
            'langueMail' => \App\Support\EspaceTextes::valide($this->langue),
            'marque' => \App\Support\EspaceTextes::t($this->langue, 'mail_marque'),
        ]);
    }
}
