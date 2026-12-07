<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Langues du site, en un seul endroit.
 *
 * Le français est la langue source (URLs sans préfixe). Chaque langue étrangère
 * est servie sous son préfixe (/en, /es, /pt, /zh) et traduite par DeepL ; ses
 * adresses ont des segments traduits (/en/explore/…, voir config/slugs.php).
 *
 *  - deepl     : langue cible DeepL (EN-GB : anglais britannique ; ES : espagnol
 *                d'Espagne ; PT-BR : portugais du Brésil, choisi pour les liens
 *                historiques Bénin-Brésil — Agudas, Ouidah ; PT-PT possible).
 *  - formality : registre DeepL. « prefer_more » = vouvoiement (usted / o senhor),
 *                cohérent avec le « vous » du site. L'anglais n'en a pas besoin.
 */
final class Locales
{
    public const SOURCE = 'fr';

    /** @var array<string, array{name:string, flag:string, hreflang:string, deepl:?string, formality:?string}> */
    public const ALL = [
        'fr' => ['name' => 'Français',  'flag' => '🇫🇷', 'hreflang' => 'fr', 'deepl' => null,    'formality' => null],
        'en' => ['name' => 'English',   'flag' => '🇬🇧', 'hreflang' => 'en', 'deepl' => 'EN-GB', 'formality' => null],
        'es' => ['name' => 'Español',   'flag' => '🇪🇸', 'hreflang' => 'es', 'deepl' => 'ES',    'formality' => 'prefer_more'],
        'pt' => ['name' => 'Português', 'flag' => '🇧🇷', 'hreflang' => 'pt', 'deepl' => 'PT-BR', 'formality' => 'prefer_more'],
        // Chinois simplifié (Chine continentale) ; DeepL ne gère pas de registre pour le chinois.
        'zh' => ['name' => '中文',      'flag' => '🇨🇳', 'hreflang' => 'zh-Hans', 'deepl' => 'ZH-HANS', 'formality' => null],
    ];

    /** @return list<string> toutes les langues, français compris */
    public static function codes(): array
    {
        return array_keys(self::ALL);
    }

    /** @return list<string> langues traduites (sans le français) */
    public static function targets(): array
    {
        return array_values(array_diff(self::codes(), [self::SOURCE]));
    }

    public static function supported(string $code): bool
    {
        return isset(self::ALL[$code]);
    }

    public static function isTarget(string $code): bool
    {
        return $code !== self::SOURCE && self::supported($code);
    }

    public static function deepl(string $code): ?string
    {
        return self::ALL[$code]['deepl'] ?? null;
    }

    public static function formality(string $code): ?string
    {
        return self::ALL[$code]['formality'] ?? null;
    }

    /** Chemin dans une langue à partir du chemin français (« / » -> « /en »). */
    public static function path(string $code, string $frPath): string
    {
        $frPath = '/'.ltrim($frPath, '/');
        // Adresse publique : fiche /offres sans identifiant, segments traduits
        // dans la langue (voir config/slugs.php et App\Support\Slugs).
        $public = Slugs::publicFr($frPath);
        if (! self::isTarget($code)) {
            return $public;
        }

        return '/'.$code.($public === '/' ? '' : Slugs::traduire($code, $public));
    }

    /**
     * Chemin interne (français d'origine) d'une adresse publique reçue dans une
     * langue, préfixe déjà retiré (« en », « /explore/cotonou » -> « /explorez/cotonou »).
     */
    public static function interne(string $code, string $chemin): string
    {
        $chemin = '/'.ltrim($chemin, '/');
        $fr = self::isTarget($code) ? Slugs::relire($code, $chemin) : $chemin;

        return Slugs::interneFr($fr) ?? $fr;
    }

    /**
     * Adresse absolue d'une page sur le domaine officiel (config app.url),
     * quel que soit l'hôte de la requête (www., http://) : sert aux balises
     * canonical et hreflang, comme dans le sitemap.
     */
    public static function absolute(string $code, string $frPath): string
    {
        $base = rtrim((string) config('app.url'), '/');
        if ($base === '') {
            $base = rtrim(url('/'), '/');
        }

        return $base.self::path($code, $frPath);
    }

    /**
     * URL canonique de la page affichée : celle de SA langue (/en/… pour une
     * page anglaise), et non la version française que le site sert en interne.
     */
    public static function canonical(): string
    {
        $shared = \Illuminate\Support\Facades\View::shared('baUrlFr');
        $fr = is_string($shared) && $shared !== '' ? $shared : '/'.ltrim(request()->getPathInfo(), '/');
        $code = app()->getLocale();

        return self::absolute(self::supported($code) ? $code : self::SOURCE, $fr);
    }

    /** Alternation regex des préfixes étrangers (« en|es|pt »). */
    public static function prefixPattern(): string
    {
        return implode('|', array_map('preg_quote', self::targets()));
    }
}
