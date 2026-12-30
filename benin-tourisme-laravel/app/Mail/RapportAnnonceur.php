<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\AdCampaign;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * E-mail envoyé à un annonceur avec le lien unique de son rapport de diffusion
 * (affichages, clics, taux de clic, en direct, sur toutes ses pages).
 */
final class RapportAnnonceur extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $annonceur, public string $mot = '')
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre rapport de diffusion sur Bonne Arrivée',
            replyTo: [new Address('contact@bonnearrivee.bj', 'Bonne Arrivée')],
        );
    }

    public function content(): Content
    {
        $campagnes = AdCampaign::query()->where('advertiser', $this->annonceur)->visible()->get();

        return new Content(view: 'emails.rapport-annonceur', with: [
            'annonceur' => $this->annonceur,
            'lien' => AdCampaign::lienRapport($this->annonceur),
            'titres' => $campagnes->pluck('title')->unique()->values()->all(),
            'pages' => $campagnes->map(fn ($c) => trim(explode(' — ', AdCampaign::libelleEmplacement($c->placement))[0]))->unique()->values()->all(),
            'mot' => trim($this->mot),
        ]);
    }
}
