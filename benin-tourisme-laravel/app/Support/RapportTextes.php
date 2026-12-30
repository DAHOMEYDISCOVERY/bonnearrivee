<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\AdCampaign;
use Carbon\CarbonInterface;

/**
 * Textes, dates et nombres du rapport annonceur et de son e-mail, dans la langue
 * choisie (resources/data/pub-rapport-textes.php : fr, en, es, pt, zh).
 */
final class RapportTextes
{
    /** Emplacement => [page, position] (clés du fichier de textes). */
    private const EMPLACEMENTS = [
        'ou-dormir-haut' => ['ou-dormir', 'haut'], 'ou-dormir-bas' => ['ou-dormir', 'bas'],
        'restaurants' => ['ou-manger', 'carrousel'], 'ou-manger-bas' => ['ou-manger', 'bas'],
        'ou-sortir-haut' => ['ou-sortir', 'haut'], 'ou-sortir-bas' => ['ou-sortir', 'bas'],
        'se-deplacer-haut' => ['se-deplacer', 'haut'], 'se-deplacer-bas' => ['se-deplacer', 'bas'],
        'se-divertir-haut' => ['se-divertir', 'haut'], 'se-divertir-bas' => ['se-divertir', 'bas'],
        'se-depenser-haut' => ['se-depenser', 'haut'], 'se-depenser-milieu' => ['se-depenser', 'milieu'], 'se-depenser-bas' => ['se-depenser', 'bas'],
        'agences' => ['liens-utiles', 'carrousel'], 'compagnies' => ['comment-venir', 'lateral'],
    ];

    /** @var array<string, array<string, mixed>>|null */
    private static ?array $textes = null;

    /** @return array<string, array<string, mixed>> */
    private static function tout(): array
    {
        return self::$textes ??= require resource_path('data/pub-rapport-textes.php');
    }

    /** @return array<string, string> code => nom de la langue */
    public static function langues(): array
    {
        return array_map(fn ($t) => (string) $t['nom'], self::tout());
    }

    public static function valide(?string $langue): string
    {
        $langue = strtolower(trim((string) $langue));

        return array_key_exists($langue, self::tout()) ? $langue : 'fr';
    }

    /** Texte traduit, avec remplacement des variables :nom. */
    public static function t(string $langue, string $cle, array $vars = []): string
    {
        $txt = self::tout()[self::valide($langue)][$cle] ?? self::tout()['fr'][$cle] ?? $cle;
        if (! is_string($txt)) {
            return $cle;
        }
        foreach ($vars as $k => $v) {
            $txt = str_replace(':'.$k, (string) $v, $txt);
        }

        return $txt;
    }

    /** Valeur brute (tableau : périodes, états, mois…). */
    public static function brut(string $langue, string $cle): mixed
    {
        return self::tout()[self::valide($langue)][$cle] ?? self::tout()['fr'][$cle] ?? null;
    }

    public static function date(string $langue, CarbonInterface $d): string
    {
        $mois = (array) self::brut($langue, 'mois');

        return self::t($langue, 'date', ['j' => $d->day, 'm' => $mois[$d->month - 1] ?? $d->month, 'a' => $d->year]);
    }

    public static function nombre(string $langue, int|float $n, int $decimales = 0): string
    {
        [$virgule, $milliers] = (array) self::brut($langue, 'nombre') + [',', ' '];

        return number_format($n, $decimales, $virgule, $milliers);
    }

    public static function taux(string $langue, int $vues, int $clics): string
    {
        return $vues > 0 ? self::t($langue, 'pct', ['n' => self::nombre($langue, $clics * 100 / $vues, 1)]) : '—';
    }

    /** Nom de la page d'un emplacement (« Où manger », « Where to eat »…). */
    public static function page(string $langue, ?string $placement): string
    {
        $e = self::EMPLACEMENTS[(string) $placement] ?? null;

        return $e ? (string) (((array) self::brut($langue, 'pages'))[$e[0]] ?? $e[0]) : trim(explode(' — ', AdCampaign::libelleEmplacement($placement))[0]);
    }

    /** Page et position d'un emplacement (« Où manger — carrousel principal »…). */
    public static function emplacement(string $langue, ?string $placement): string
    {
        $e = self::EMPLACEMENTS[(string) $placement] ?? null;
        if (! $e) {
            return AdCampaign::libelleEmplacement($placement);
        }
        $position = (string) (((array) self::brut($langue, 'positions'))[$e[1]] ?? '');

        return self::page($langue, $placement).($position !== '' ? (self::valide($langue) === 'zh' ? ' · ' : ' — ').$position : '');
    }
}
