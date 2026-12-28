<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\SiteSetting;

/**
 * Contenu de l'en-tête et du pied de page.
 *
 * Priorité : la version enregistrée dans le back-office (table site_settings),
 * sinon les valeurs par défaut de config/site_layout.php. Le balisage, lui,
 * reste dans les partials Blade : le code et le back-office ne se marchent
 * donc plus dessus.
 */
final class SiteLayout
{
    public const HEADER_KEY = 'layout.header';
    public const FOOTER_KEY = 'layout.footer';

    /** Ancien numéro du portail, remplacé par +229 01 67 11 01 10. */
    private const ANCIEN_TELEPHONE = '+2290167110220';

    /** @var array<string, array{src:string, srcset:?string}> */
    private static array $images = [];

    /** @return array{menu: list<array<string, mixed>>} */
    public static function header(bool $avecEpingles = true): array
    {
        $saved = SiteSetting::read(self::HEADER_KEY);
        $header = (is_array($saved) && isset($saved['menu']) && is_array($saved['menu']) && $saved['menu'] !== [])
            ? $saved
            : self::defaultHeader();

        // Le back-office édite le menu sans les entrées épinglées par le code.
        return $avecEpingles ? self::avecEntreesEpinglees($header) : $header;
    }

    /**
     * Entrées de menu ajoutées par le code (config site_layout.header.pinned) :
     * affichées après celles du back-office, même quand un menu y a été
     * enregistré, sans doublon si l'admin a déjà une entrée à la même adresse.
     *
     * @param  array<string, mixed>  $header
     * @return array<string, mixed>
     */
    private static function avecEntreesEpinglees(array $header): array
    {
        $chemin = fn ($url) => rtrim((string) parse_url((string) $url, PHP_URL_PATH), '/');
        $presentes = array_map(fn ($i) => $chemin($i['url'] ?? ''), (array) ($header['menu'] ?? []));
        foreach ((array) config('site_layout.header.pinned', []) as $entree) {
            if (! empty($entree['url']) && ! in_array($chemin($entree['url']), $presentes, true)) {
                $header['menu'][] = $entree;
            }
        }

        return $header;
    }

    /** @return array<string, mixed> */
    public static function footer(): array
    {
        $saved = SiteSetting::read(self::FOOTER_KEY);
        if (is_array($saved) && $saved !== []) {
            // Ancien numéro du portail (remplacé en décembre 2026) : un pied de page
            // enregistré avec ce numéro affiche le numéro actuel des valeurs par défaut.
            if (isset($saved['phone']) && self::telHref((string) $saved['phone']) === self::ANCIEN_TELEPHONE) {
                unset($saved['phone']);
            }
            // Anciens liens sociaux (comptes du partenaire Dahomey Discovery) : un pied de
            // page enregistré avec ces liens affiche les comptes de Bonne Arrivée.
            if (isset($saved['socials']) && str_contains((string) json_encode($saved['socials']), 'dahomeydiscovery')) {
                unset($saved['socials']);
            }
            // Ancien crédit « Site web réalisé par Wanilo Studio » (remplacé en décembre 2026 par
            // « Site édité et réalisé par Tip Top Media ») : un pied de page enregistré avec
            // l'ancien crédit affiche le crédit actuel des valeurs par défaut.
            if (isset($saved['credit']) && str_contains(strtolower((string) json_encode($saved['credit'])), 'wanilo')) {
                unset($saved['credit']);
            }

            return $saved + self::defaultFooter();
        }

        return self::defaultFooter();
    }

    /** @return array{menu: list<array<string, mixed>>} */
    public static function defaultHeader(): array
    {
        return (array) config('site_layout.header', ['menu' => []]);
    }

    /** @return array<string, mixed> */
    public static function defaultFooter(): array
    {
        return (array) config('site_layout.footer', []);
    }

    public static function hasSavedHeader(): bool
    {
        return SiteSetting::read(self::HEADER_KEY) !== null;
    }

    public static function hasSavedFooter(): bool
    {
        return SiteSetting::read(self::FOOTER_KEY) !== null;
    }

    /**
     * Source et jeu de résolutions d'une image de carte.
     *
     * Les images du site existent en quatre largeurs (`nom-640x320.webp`,
     * `nom-360x180.webp`…). Quand l'image choisie suit ce schéma et que les
     * variantes existent, on reconstruit le srcset d'origine ; sinon (image
     * téléversée depuis le back-office) l'image est servie seule.
     *
     * @return array{src:string, srcset:?string}
     */
    public static function image(string $src): array
    {
        if (isset(self::$images[$src])) {
            return self::$images[$src];
        }

        $srcset = null;
        if (preg_match('#^(/assets/img/.+)-(\d+)x(\d+)\.(webp|jpe?g|png)$#', $src, $m)) {
            $parts = [];
            foreach ([360, 640, 1200, 1920] as $w) {
                $candidate = sprintf('%s-%dx%d.%s', $m[1], $w, intdiv($w, 2), $m[4]);
                if (is_file(public_path(ltrim($candidate, '/')))) {
                    $parts[] = $candidate.' '.$w.'w';
                }
            }
            $srcset = $parts !== [] ? implode(', ', $parts) : null;
        }

        return self::$images[$src] = ['src' => $src, 'srcset' => $srcset];
    }

    /**
     * Libellés du menu alignés sur le titre et l'adresse de la page visée
     * (« Le littoral, un terrain de jeu unique » -> « Le littoral et les lacs »).
     * S'applique aussi au menu enregistré dans le back-office.
     */
    private const LIBELLES = [
        '/explorez/le-littoral-et-les-lacs' => 'Le littoral et les lacs',
        '/activites/safari-et-randonnee' => 'Safari et randonnée',
    ];

    public static function libelle(?string $url, string $titre): string
    {
        $chemin = rtrim((string) parse_url((string) $url, PHP_URL_PATH), '/');

        return self::LIBELLES[$chemin] ?? $titre;
    }

    /**
     * Libellé lu par les lecteurs d'écran : le titre, « & » écrit « et »
     * (« Cafés & bars » → « Cafés et bars »), comme dans le menu d'origine.
     */
    public static function aria(string $title): string
    {
        return str_replace(' & ', ' et ', $title);
    }

    /**
     * Numéro de téléphone affiché → valeur de lien `tel:` (chiffres et « + »).
     * « +229 01 67 11 01 10 » → « +2290167110110 ».
     */
    public static function telHref(string $display): string
    {
        $digits = preg_replace('/[^\d+]/', '', $display) ?? '';

        return $digits;
    }
}
