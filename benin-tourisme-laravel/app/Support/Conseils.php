<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Rubrique « Le Bénin en questions » (resources/data/conseils.php).
 *
 * Un article peut porter sa propre date de publication (clé « date ») : il reste
 * invisible (sommaire, bloc de la page Actualités, plan du site) et sa page répond 404
 * jusqu'à ce jour-là, à minuit heure du Bénin. Les routes, elles, existent toujours,
 * ce qui reste compatible avec le cache des routes en production.
 */
final class Conseils
{
    /** Heure de référence pour la publication programmée : le Bénin. */
    public const FUSEAU = 'Africa/Porto-Novo';

    /** @var array<string, mixed>|null */
    private static ?array $donnees = null;

    /** @return array<string, mixed> */
    public static function donnees(): array
    {
        return self::$donnees ??= (array) require resource_path('data/conseils.php');
    }

    /** Date de publication (AAAA-MM-JJ) : la sienne, sinon la date commune de la rubrique. */
    public static function date(array $article): string
    {
        return (string) ($article['date'] ?? self::donnees()['date']);
    }

    public static function auteur(array $article): string
    {
        return (string) ($article['auteur'] ?? self::donnees()['auteur']);
    }

    public static function estPublie(array $article): bool
    {
        return self::date($article) <= Carbon::now(self::FUSEAU)->toDateString();
    }

    /** Articles déjà publiés, dans l'ordre du fichier. @return array<string, array<string, mixed>> */
    public static function publies(): array
    {
        return array_filter(self::donnees()['articles'], [self::class, 'estPublie']);
    }

    /**
     * Articles publiés avec une date propre, du plus récent au plus ancien (les nouveautés
     * ajoutées après la première série). @return array<string, array<string, mixed>>
     */
    public static function nouveautes(): array
    {
        $liste = array_filter(self::publies(), static fn (array $a) => isset($a['date']));
        uksort($liste, static fn ($x, $y) => strcmp(self::date($liste[$y]), self::date($liste[$x])) ?: ($liste[$x]['n'] <=> $liste[$y]['n']));

        return $liste;
    }

    /** Date au format « 28 décembre 2026 ». */
    public static function dateLisible(string $date): string
    {
        $mois = ['01' => 'janvier', '02' => 'février', '03' => 'mars', '04' => 'avril', '05' => 'mai', '06' => 'juin', '07' => 'juillet', '08' => 'août', '09' => 'septembre', '10' => 'octobre', '11' => 'novembre', '12' => 'décembre'];

        return (int) substr($date, 8, 2).' '.$mois[substr($date, 5, 2)].' '.substr($date, 0, 4);
    }
}
