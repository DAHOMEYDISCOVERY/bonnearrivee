<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\AdCampaign;
use App\Support\RapportTextes as T;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * E-mail envoyé à un annonceur avec le lien unique de son rapport de diffusion
 * (affichages, clics, taux de clic, en direct, sur toutes ses pages), dans sa langue.
 */
final class RapportAnnonceur extends Mailable
{
    use Queueable, SerializesModels;

    public string $langue;

    public function __construct(public string $annonceur, public string $mot = '', ?string $langue = null)
    {
        $this->langue = T::valide($langue ?? AdCampaign::langueAnnonceur($annonceur));
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: T::t($this->langue, 'sujet'),
            replyTo: [new Address('contact@bonnearrivee.bj', 'Bonne Arrivée')],
        );
    }

    public function content(): Content
    {
        $l = $this->langue;
        $campagnes = AdCampaign::query()->where('advertiser', $this->annonceur)->visible()->get();
        $titres = $campagnes->pluck('title')->unique()->values()->all();
        $pages = $campagnes->map(fn ($c) => T::page($l, $c->placement))->unique()->values()->all();
        $sep = $l === 'zh' ? '、' : ', ';

        return new Content(view: 'emails.rapport-annonceur', with: [
            'l' => $l,
            'lien' => AdCampaign::lienRapport($this->annonceur, $l),
            'intro' => count($titres)
                ? T::t($l, 'intro_campagne', ['titres' => implode($l === 'fr' ? ' », « ' : ($l === 'es' ? '», «' : ($l === 'zh' ? '”“' : '”, “')), $titres)])
                : T::t($l, 'intro_espace'),
            'detailPages' => count($pages) ? T::t($l, 'li_pages', ['pages' => implode($sep, $pages)]) : T::t($l, 'li_pages_seul'),
            'mot' => trim($this->mot),
        ]);
    }
}
