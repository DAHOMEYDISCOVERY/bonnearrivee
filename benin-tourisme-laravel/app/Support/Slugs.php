<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Adresses publiques des pages (voir config/slugs.php).
 *
 * En interne, chaque page garde son chemin français d'origine : contenus,
 * textes du back-office, traductions et référencement y restent rattachés.
 * Cette classe convertit ce chemin interne en adresse publique (fiche /offres
 * sans identifiant, segments traduits dans chaque langue) et fait l'inverse
 * pour une adresse reçue.
 */
final class Slugs
{
    /** @var array<string, string>|null adresse publique => chemin interne */
    private static ?array $alias = null;

    /** @var array<string, string>|null chemin interne => adresse publique */
    private static ?array $aliasInverse = null;

    /** @var array<string, array<string, string>> langue => (segment fr => segment traduit) */
    private static array $vers = [];

    /** @var array<string, array<string, string>> langue => (segment traduit => segment fr) */
    private static array $depuis = [];

    private const LANGUES = ['en' => 0, 'es' => 1, 'pt' => 2];

    /** Adresse française publique d'un chemin interne (fiches /offres sans identifiant). */
    public static function publicFr(string $interne): string
    {
        self::charger();

        return self::$aliasInverse[$interne] ?? $interne;
    }

    /** Chemin interne d'une adresse française publique, ou null si ce n'est pas un alias. */
    public static function interneFr(string $public): ?string
    {
        self::charger();

        return self::$alias[$public] ?? null;
    }

    /** L'adresse est-elle l'ancien chemin interne d'une fiche qui a une adresse propre ? */
    public static function aUneAdressePropre(string $interne): bool
    {
        self::charger();

        return isset(self::$aliasInverse[$interne]);
    }

    /** Traduit les segments d'une adresse française publique (« /explorez/x » -> « /explore/x »). */
    public static function traduire(string $code, string $cheminFr): string
    {
        $table = self::table($code);
        if ($table === [] || $cheminFr === '/' || $cheminFr === '') {
            return $cheminFr;
        }

        $segments = explode('/', trim($cheminFr, '/'));
        foreach ($segments as $i => $s) {
            $segments[$i] = $table[$s] ?? $s;
        }

        return '/'.implode('/', $segments);
    }

    /** Relit une adresse traduite en adresse française publique (« /explore/x » -> « /explorez/x »). */
    public static function relire(string $code, string $chemin): string
    {
        self::table($code);
        $inverse = self::$depuis[self::langueDeTable($code)] ?? [];
        if ($inverse === [] || $chemin === '/' || $chemin === '') {
            return $chemin;
        }

        $segments = explode('/', trim($chemin, '/'));
        foreach ($segments as $i => $s) {
            $segments[$i] = $inverse[$s] ?? $s;
        }

        return '/'.implode('/', $segments);
    }

    /** @return array<string, string> segment fr => segment traduit */
    private static function table(string $code): array
    {
        $langue = self::langueDeTable($code);
        if (! isset(self::LANGUES[$langue])) {
            return [];
        }
        if (! isset(self::$vers[$langue])) {
            $vers = [];
            foreach ((array) config('slugs.segments', []) as $fr => $trad) {
                $t = $trad[self::LANGUES[$langue]] ?? null;
                if (is_string($t) && $t !== '' && $t !== $fr) {
                    $vers[(string) $fr] = $t;
                }
            }
            self::$vers[$langue] = $vers;
            self::$depuis[$langue] = array_flip($vers);
        }

        return self::$vers[$langue];
    }

    private static function langueDeTable(string $code): string
    {
        return (string) (config('slugs.reprise.'.$code) ?? $code);
    }

    private static function charger(): void
    {
        if (self::$alias === null) {
            self::$alias = array_map('strval', (array) config('slugs.alias', []));
            self::$aliasInverse = array_flip(self::$alias);
        }
    }
}
