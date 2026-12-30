<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Support\PageRepository;
use Illuminate\Http\Response;

/**
 * Génère /sitemap.xml à partir du registre des pages.
 *
 * Sortie conforme au protocole sitemaps.org 0.9 : une <url> par page et par
 * langue (fr, en, es, pt, zh), avec ses versions alternées (hreflang), chaque URL
 * construite en absolu à partir de APP_URL, avec lastmod : date de la
 * dernière modification du fichier de la page (vue Blade ou données). Pas de
 * priority (Google les ignore).
 */
final class SitemapController extends Controller
{
    /** Guides ajoutés après l'audit du 5 décembre 2026 (contenu : resources/data/guides.php). */
    private const GUIDES_2026_12 = [
        '/explorez/itineraires/benin-en-7-jours', '/explorez/itineraires/benin-en-10-jours', '/explorez/itineraires/benin-en-14-jours',
        '/explorez/les-cinq-benin/le-centre-mystique/dassa-zoume', '/explorez/les-cinq-benin/le-grand-nord/natitingou', '/explorez/les-cinq-benin/le-grand-nord/parakou',
        '/explorez/les-cinq-benin/le-grand-nord/djougou', '/explorez/les-cinq-benin/le-grand-nord/tata-somba', '/explorez/le-littoral-et-les-lacs/lac-aheme-possotome',
    ];

    public function __construct(private readonly PageRepository $pages) {}

    public function xml(): Response
    {
        $base = rtrim(config('app.url', 'http://127.0.0.1:8010'), '/');
        // Pages internes (rédaction, débogage) que Google ne doit pas indexer.
        // Elles portent déjà `<meta robots="noindex">`, on les retire aussi ici
        // pour ne pas gaspiller le crawl budget.
        $excluded = ['/fiche-de-relecture', '/hors-ligne', '/credits-photos'];

        $paths = [];
        foreach ($this->pages->all() as $path => $_page) {
            if (in_array($path, $excluded, true)) {
                continue;
            }
            $paths[] = $path === '' ? '/' : $path;
        }
        // Routes publiées en dehors du registre (voir routes/web.php).
        foreach ([
            '/carte-du-benin', '/benin-en-fete', '/a-propos',
            '/sejourner/restaurants', '/quand-partir', '/agenda', '/checklist', '/ambassades-au-benin', '/regie-publicitaire',
            '/explorez/que-voir-au-benin', '/explorez/cotonou', '/sejourner/toutes-les-infos-pratiques/budget', '/activites/sur-les-traces-de-lhistoire/retour-aux-racines',
            '/explorez/itineraires/benin-en-7-jours', '/explorez/itineraires/benin-en-10-jours', '/explorez/itineraires/benin-en-14-jours',
            '/explorez/les-cinq-benin/le-centre-mystique/dassa-zoume', '/explorez/les-cinq-benin/le-grand-nord/natitingou', '/explorez/les-cinq-benin/le-grand-nord/parakou', '/explorez/les-cinq-benin/le-grand-nord/djougou', '/explorez/les-cinq-benin/le-grand-nord/tata-somba', '/explorez/le-littoral-et-les-lacs/lac-aheme-possotome',
            '/guide-conversation', '/timeline-benin', '/convertisseur',
            '/explorez/la-vie-semerveille-au-benin',
            '/sejourner/ou-sortir', '/sejourner/se-deplacer', '/sejourner/se-divertir', '/sejourner/se-depenser',
            '/benin-en-fete/vodun-days',
            '/benin-en-fete/weloveya',
            '/benin-en-fete/festival-des-masques',
            '/benin-en-fete/jistna',
            '/benin-en-fete/la-gaani',
        ] as $extra) {
            $paths[] = $extra;
        }
        // Rubrique « Le Bénin en questions ».
        $paths[] = '/conseils-voyage';
        // Articles déjà publiés seulement (publication programmée : clé « date »).
        foreach (array_keys(\App\Support\Conseils::publies()) as $slug) {
            $paths[] = '/conseils-voyage/'.$slug;
        }

        // Une <url> par langue (fr, en, es, pt), chacune listant toutes ses
        // versions (xhtml:link hreflang) : format multilingue recommandé par Google.
        $esc = static fn (string $u): string => htmlspecialchars($u, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $urls = [];
        foreach (array_unique($paths) as $path) {
            $alts = '';
            foreach (\App\Support\Locales::ALL as $code => $l) {
                $alts .= "\n    <xhtml:link rel=\"alternate\" hreflang=\"{$l['hreflang']}\" href=\"".$esc($base.\App\Support\Locales::path($code, $path))."\"/>";
            }
            $alts .= "\n    <xhtml:link rel=\"alternate\" hreflang=\"x-default\" href=\"".$esc($base.$path)."\"/>";
            $date = self::derniereModification($path);
            $lastmod = $date ? '<lastmod>'.$date.'</lastmod>' : '';
            foreach (\App\Support\Locales::codes() as $code) {
                $urls[] = '  <url><loc>'.$esc($base.\App\Support\Locales::path($code, $path)).'</loc>'.$lastmod.$alts."\n  </url>";
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
             .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n"
             .implode("\n", $urls)."\n"
             .'</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /** Date (AAAA-MM-JJ) du fichier le plus récent qui produit la page, ou null. */
    private static function derniereModification(string $path): ?string
    {
        $rel = trim($path, '/');
        $vues = resource_path('views/pages');
        $candidats = $rel === ''
            ? [$vues.'/accueil.blade.php', resource_path('views/components/accueil')]
            : [
                $vues.'/'.$rel.'/index.blade.php',
                $vues.'/'.$rel.'.blade.php',
                $vues.'/sejourner/organisez/'.basename($rel).'.blade.php',
            ];
        if (str_starts_with($path, '/explorez/que-voir') || str_contains($path, '/budget') || str_ends_with($path, '/retour-aux-racines') || $path === '/explorez/cotonou' || in_array($path, self::GUIDES_2026_12, true)) {
            $candidats[] = resource_path('data/guides.php');
        }
        // Fiches des fêtes : gabarit commun, mise en page propre et données.
        if (str_starts_with($path, '/benin-en-fete/')) {
            $candidats[] = $vues.'/benin-en-fete/event.blade.php';
            $candidats[] = $vues.'/benin-en-fete/designs/'.basename($rel).'.blade.php';
            $candidats[] = resource_path('data/benin-events.php');
        }
        if (str_starts_with($path, '/conseils-voyage')) {
            $candidats[] = resource_path('data/conseils.php');
            $candidats[] = $vues.'/conseils';
        }
        if ($path === '/ambassades-au-benin') {
            $candidats[] = $vues.'/ambassades.blade.php';
        }

        $max = 0;
        foreach ($candidats as $f) {
            if (is_dir($f)) {
                foreach ((array) glob($f.'/*.blade.php') as $g) {
                    $max = max($max, (int) @filemtime($g));
                }
            } elseif (is_file($f)) {
                $max = max($max, (int) @filemtime($f));
            }
        }

        return $max > 0 ? gmdate('Y-m-d', $max) : null;
    }
}
