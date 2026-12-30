<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\AdCampaign;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

/**
 * Diffuse la campagne Yela Travel eSIM dans toutes les pages « Organisez »
 * (une bannière par page). Sans effet sur les autres campagnes : elle s'ajoute à côté.
 * Relancer la commande met la campagne à jour au lieu de la dupliquer.
 *
 *   php artisan pub:yela              diffuser (ou mettre à jour)
 *   php artisan pub:yela --retirer    suspendre la diffusion (les fiches restent dans l'admin)
 *   php artisan pub:yela --email=contact@yela.com   envoie aussi à Yela l'e-mail avec le lien de son rapport
 *
 * Ensuite, tout se règle dans l'admin : Espace publicitaire › Campagnes partenaires.
 */
final class PubYela extends Command
{
    protected $signature = 'pub:yela {--retirer : suspend la campagne sans la supprimer} {--url= : lien de destination (lien affilié)} {--email= : envoie le lien du rapport à cette adresse} {--langue= : langue de l’e-mail et du rapport (fr, en, es, pt, zh)}';

    protected $description = 'Diffuse la bannière Yela Travel eSIM sur toutes les pages Organisez';

    /** Une bannière par page Organisez (« Où manger » : carrousel principal, en haut de page). */
    private const EMPLACEMENTS = [
        'ou-dormir-haut',
        'restaurants',
        'ou-sortir-haut',
        'se-deplacer-haut',
        'se-divertir-haut',
        'se-depenser-haut',
    ];

    /** Anciens emplacements de la campagne : suspendus (jamais supprimés) pour éviter un doublon sur la même page. */
    private const ANCIENS = ['ou-manger-bas'];

    private const ANNONCEUR = 'Yela Travel eSIM';

    private const TITRE = 'Voyagez connecté au Bénin';

    public function handle(): int
    {
        if (! Schema::hasTable('ad_campaigns')) {
            $this->error('La table ad_campaigns n’existe pas : lancez d’abord php artisan migrate.');

            return self::FAILURE;
        }

        if ($this->option('retirer')) {
            $n = AdCampaign::query()->where('title', self::TITRE)->whereIn('placement', [...self::EMPLACEMENTS, ...self::ANCIENS])->update(['is_active' => false]);
            $this->info($n.' bannière(s) Yela suspendue(s).');

            return self::SUCCESS;
        }

        $url = (string) ($this->option('url') ?: 'https://yelabylam.com/app');
        foreach (self::EMPLACEMENTS as $i => $emplacement) {
            AdCampaign::query()->updateOrCreate(
                ['placement' => $emplacement, 'title' => self::TITRE],
                [
                    'advertiser' => self::ANNONCEUR,
                    'image_path' => '/assets/img/partenaires/yela-esim-1600x500.webp',
                    'image_alt' => 'Yela Travel eSIM : voyagez connecté, internet dès l’atterrissage dans plus de 200 pays, à partir de 2 700 FCFA',
                    'description' => 'Internet dès l’atterrissage au Bénin et dans plus de 200 pays, sans SIM physique ni Wi-Fi à chercher. À partir de 2 700 FCFA.',
                    'button_label' => 'Télécharger l’application',
                    'url' => $url,
                    'starts_at' => now()->startOfDay(),
                    'ends_at' => null,
                    'is_active' => true,
                    'sort_order' => 0,
                ]
            );
            $this->line('  ✓ '.AdCampaign::libelleEmplacement($emplacement));
        }
        AdCampaign::query()->where('title', self::TITRE)->whereIn('placement', self::ANCIENS)->update(['is_active' => false]);
        $this->line('Rapport privé de l’annonceur : '.AdCampaign::lienRapport(self::ANNONCEUR));
        if ($email = mb_strtolower(trim((string) $this->option('email')))) {
            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->error('Adresse e-mail invalide : rien n’a été envoyé.');
            } else {
                $langue = \App\Support\RapportTextes::valide($this->option('langue') ?: AdCampaign::langueAnnonceur(self::ANNONCEUR));
                AdCampaign::query()->where('advertiser', self::ANNONCEUR)->update(['advertiser_email' => $email, 'advertiser_locale' => $langue]);
                try {
                    \Illuminate\Support\Facades\Mail::to($email)->send(new \App\Mail\RapportAnnonceur(self::ANNONCEUR, '', $langue));
                    $this->info('E-mail avec le lien du rapport envoyé à '.$email.'.');
                } catch (\Throwable $e) {
                    $this->error('L’e-mail n’a pas pu partir : '.$e->getMessage());
                }
            }
        }
        $this->info('Campagne Yela diffusée sur '.count(self::EMPLACEMENTS).' pages Organisez (lien : '.$url.').');

        return self::SUCCESS;
    }
}
