<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\AdCampaign;
use App\Models\SiteSetting;

/**
 * Régie publicitaire de bonnearrivee.bj (page /regie-publicitaire).
 *
 * - Les TARIFS sont fixés par position dans la page (haut, milieu, bas) et se
 *   modifient dans l'admin : Espace publicitaire › Tarifs de la régie
 *   (réglage « regie.tarifs »). Sans réglage enregistré, les valeurs ci-dessous.
 * - Les EMPLACEMENTS vendus sont les bannières des pages Organisez ; leur clé est
 *   celle de AdCampaign::EMPLACEMENTS, ce qui permet d'afficher la disponibilité
 *   réelle (campagne active ou non) et le prix dans la liste des campagnes.
 */
final class Regie
{
    public const CLE = 'regie.tarifs';

    /** Tarifs par défaut, en F CFA par mois et par emplacement. */
    public const TARIFS_DEFAUT = [
        'haut' => 90000,
        'milieu' => 70000,
        'bas' => 50000,
    ];

    public const POSITIONS = [
        'haut' => 'Haut de page',
        'milieu' => 'Milieu de page',
        'bas' => 'Bas de page',
    ];

    /**
     * Les pages porteuses de bannières, avec la maquette de la page (blocs dans l'ordre).
     * Types de bloc : hd (en-tête / pied), l (grand visuel), b (bloc), ad (bannière : clé d'emplacement).
     */
    public const PAGES = [
        'ou-dormir' => [
            'nom' => 'Où dormir', 'url' => '/sejourner/hebergements',
            'qui' => 'Hôtels, gîtes et chambres d’hôtes, de Cotonou à Parakou, avec réservation en ligne. C’est la première page ouverte par un visiteur qui prépare son voyage.',
            'pour' => 'Hôtels, résidences, compagnies aériennes, agences de voyage, assurances voyage.',
            'maquette' => [['hd', 'En-tête et menu'], ['l', 'Visuel « Hébergement »'], ['b', 'Introduction et types d’hébergement'], ['ad', 'ou-dormir-haut'], ['l', 'Hôtels, gîtes, chambres d’hôtes'], ['b', 'Sélection à réserver'], ['ad', 'ou-dormir-bas'], ['b', 'Un portail, trois marques'], ['hd', 'Pied de page']],
        ],
        'ou-manger' => [
            'nom' => 'Où manger', 'url' => '/sejourner/restaurants',
            'qui' => 'Le guide gourmand 2026 : quarante-huit adresses dans quatre villes, restaurants, maquis, cafés et bars, dont huit testées sur place par l’équipe de Bonne Arrivée.',
            'pour' => 'Restaurants, maquis, traiteurs, marques de boissons et d’alimentation, livraison de repas.',
            'maquette' => [['hd', 'En-tête et menu'], ['l', 'Guide gourmand · 48 adresses, 4 villes'], ['b', 'Fil d’Ariane'], ['ad', 'restaurants'], ['l', 'Adresses testées et répertoire'], ['ad', 'ou-manger-bas'], ['b', 'Vous tenez un restaurant ?'], ['hd', 'Pied de page']],
        ],
        'ou-sortir' => [
            'nom' => 'Où sortir', 'url' => '/sejourner/ou-sortir',
            'qui' => 'Le visiteur y choisit sa soirée : Haie Vive, Fidjrossè, musique live, bars de Cotonou, plages au couchant jusqu’à Grand-Popo, scènes de l’Institut français. Quinze adresses en cinq thèmes.',
            'pour' => 'Bars, restaurants, salles de concert, marques de boissons, transport de nuit.',
            'maquette' => [['hd', 'En-tête et menu'], ['l', 'Visuel « Où sortir au Bénin »'], ['b', 'Introduction « Ce soir »'], ['ad', 'ou-sortir-haut'], ['b', 'Filtres par thème et par ville'], ['l', 'Quartiers, musique live, bars, plages, scènes'], ['b', 'Avant de sortir · bloc chauffeur'], ['ad', 'ou-sortir-bas'], ['b', 'Vous tenez une adresse ?'], ['hd', 'Pied de page']],
        ],
        'se-deplacer' => [
            'nom' => 'Se déplacer', 'url' => '/sejourner/se-deplacer',
            'qui' => 'Location de véhicules, transferts depuis l’aéroport, déplacements en ville, liaisons entre villes, trajets sur l’eau : quatorze solutions de transport, avec conseils de conduite et de négociation.',
            'pour' => 'Loueurs, compagnies de bus, taxis et VTC, assureurs, opérateurs mobiles, stations-service.',
            'maquette' => [['hd', 'En-tête et menu'], ['l', 'Visuel « Se déplacer »'], ['b', 'Introduction'], ['ad', 'se-deplacer-haut'], ['b', 'Ville de départ · 14 solutions'], ['l', 'Location, aéroport, ville, entre villes, eau'], ['b', 'Conseils · véhicules à réserver'], ['ad', 'se-deplacer-bas'], ['b', 'Vous êtes loueur ou transporteur ?'], ['hd', 'Pied de page']],
        ],
        'se-divertir' => [
            'nom' => 'Se divertir', 'url' => '/sejourner/se-divertir',
            'qui' => 'Vingt-trois lieux en six salles : musées et patrimoine (Ouidah, palais royaux d’Abomey), art contemporain avec la Fondation Zinsou, cinéma, nature, sorties en famille. Filtre sur dix villes.',
            'pour' => 'Lieux culturels, festivals, hôtels, galeries, organisateurs d’événements.',
            'maquette' => [['hd', 'En-tête et menu'], ['l', 'Visuel « Se divertir au Bénin »'], ['b', 'Introduction'], ['ad', 'se-divertir-haut'], ['b', 'Plan de visite · 10 villes'], ['l', 'Salles I à VI · 23 lieux'], ['b', 'Guide de visite'], ['ad', 'se-divertir-bas'], ['b', 'Vous tenez un lieu culturel ?'], ['hd', 'Pied de page']],
        ],
        'se-depenser' => [
            'nom' => 'Se dépenser', 'url' => '/sejourner/se-depenser',
            'qui' => 'Trente-neuf adresses sportives dans dix villes : courses, cyclisme, stades, padel, golf, glisse, randonnée, équitation, arts martiaux, fitness. La page publie aussi les clubs de Ligue 1 et le calendrier des épreuves.',
            'pour' => 'Équipementiers, salles de sport, boissons et nutrition, organisateurs de courses, assureurs.',
            'maquette' => [['hd', 'En-tête et menu'], ['b', 'Visuel et chiffres clés'], ['ad', 'se-depenser-haut'], ['b', 'Choisissez votre couloir'], ['b', 'Courses, cyclisme, stades'], ['ad', 'se-depenser-milieu'], ['l', 'Padel, golf, glisse, randonnée, combat, fitness'], ['b', 'Ligue 1 · calendrier · conseils'], ['ad', 'se-depenser-bas'], ['b', 'Vous organisez une course ?'], ['hd', 'Pied de page']],
        ],
    ];

    /** Les emplacements vendus : clé (AdCampaign::EMPLACEMENTS) => page, n°, position, situation, format. */
    public const EMPLACEMENTS = [
        'ou-dormir-haut' => ['page' => 'ou-dormir', 'n' => 1, 'position' => 'haut', 'ou' => 'Au-dessus des hôtels, gîtes et chambres d’hôtes', 'format' => '1920 × 600'],
        'ou-dormir-bas' => ['page' => 'ou-dormir', 'n' => 2, 'position' => 'bas', 'ou' => 'Après la sélection à réserver', 'format' => '1920 × 600'],
        'restaurants' => ['page' => 'ou-manger', 'n' => 1, 'position' => 'haut', 'ou' => 'Espace partenaires, sous le guide gourmand', 'format' => '1600 × 900'],
        'ou-manger-bas' => ['page' => 'ou-manger', 'n' => 2, 'position' => 'bas', 'ou' => 'Après le répertoire des adresses', 'format' => '1920 × 600'],
        'ou-sortir-haut' => ['page' => 'ou-sortir', 'n' => 1, 'position' => 'haut', 'ou' => 'Sous l’introduction « Ce soir »', 'format' => '1920 × 600'],
        'ou-sortir-bas' => ['page' => 'ou-sortir', 'n' => 2, 'position' => 'bas', 'ou' => 'Après le bloc chauffeur', 'format' => '1920 × 600'],
        'se-deplacer-haut' => ['page' => 'se-deplacer', 'n' => 1, 'position' => 'haut', 'ou' => 'Sous l’introduction', 'format' => '1920 × 600'],
        'se-deplacer-bas' => ['page' => 'se-deplacer', 'n' => 2, 'position' => 'bas', 'ou' => 'Après les offres de véhicules', 'format' => '1920 × 600'],
        'se-divertir-haut' => ['page' => 'se-divertir', 'n' => 1, 'position' => 'haut', 'ou' => 'Avant le plan de visite', 'format' => '1920 × 600'],
        'se-divertir-bas' => ['page' => 'se-divertir', 'n' => 2, 'position' => 'bas', 'ou' => 'Après le guide de visite', 'format' => '1920 × 600'],
        'se-depenser-haut' => ['page' => 'se-depenser', 'n' => 1, 'position' => 'haut', 'ou' => 'Sous les chiffres clés', 'format' => '1920 × 600'],
        'se-depenser-milieu' => ['page' => 'se-depenser', 'n' => 2, 'position' => 'milieu', 'ou' => 'Entre les stades et le padel', 'format' => '1920 × 400'],
        'se-depenser-bas' => ['page' => 'se-depenser', 'n' => 3, 'position' => 'bas', 'ou' => 'Avant l’appel aux organisateurs', 'format' => '1920 × 600'],
    ];

    /** Tarifs en vigueur (admin, sinon valeurs par défaut). @return array{haut:int, milieu:int, bas:int} */
    public static function tarifs(): array
    {
        $t = self::TARIFS_DEFAUT;
        $saved = SiteSetting::read(self::CLE);
        if (is_array($saved)) {
            foreach (array_keys($t) as $k) {
                if (isset($saved[$k]) && is_numeric($saved[$k]) && (int) $saved[$k] >= 0) {
                    $t[$k] = (int) $saved[$k];
                }
            }
        }

        return $t;
    }

    /** Mention sur les frais de création (admin), facultative. */
    public static function mention(): string
    {
        $saved = SiteSetting::read(self::CLE);
        $m = is_array($saved) ? trim((string) ($saved['mention'] ?? '')) : '';

        return $m !== '' ? $m : 'Tarifs hors frais de création de visuel.';
    }

    /** Prix mensuel d'un emplacement, ou null s'il n'est pas commercialisé par la régie. */
    public static function prix(?string $cle): ?int
    {
        $e = self::EMPLACEMENTS[(string) $cle] ?? null;

        return $e ? self::tarifs()[$e['position']] : null;
    }

    public static function format(int $montant): string
    {
        return number_format($montant, 0, ',', "\u{202F}").' F CFA';
    }

    /**
     * Emplacements enrichis : prix, page, disponibilité réelle.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function emplacements(): array
    {
        $tarifs = self::tarifs();
        $out = [];
        foreach (self::EMPLACEMENTS as $cle => $e) {
            $campagnes = AdCampaign::pour($cle);
            $fin = null;
            if ($campagnes->isNotEmpty()) {
                $fins = $campagnes->pluck('ends_at')->filter();
                $fin = $fins->count() === $campagnes->count() ? $fins->max() : null;
            }
            $out[$cle] = $e + [
                'cle' => $cle,
                'nom_page' => self::PAGES[$e['page']]['nom'],
                'prix' => $tarifs[$e['position']],
                'libelle_position' => self::POSITIONS[$e['position']],
                'occupe' => $campagnes->isNotEmpty(),
                'jusqua' => $fin?->format('d/m/Y'),
            ];
        }

        return $out;
    }
}
