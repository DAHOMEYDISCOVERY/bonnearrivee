<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Support\ContentLayer;
use App\Support\Locales;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Données structurées et balises de langue de chaque page (audit SEO, déc. 2026).
 *
 * Traite la page finale (traduction comprise) :
 *  - remplace l'ancien graphe JSON-LD hérité du thème d'origine (adresses en
 *    www., dates et descriptions périmées) par un graphe calculé : WebSite,
 *    Organization sur l'accueil, WebPage, BreadcrumbList tiré du fil d'Ariane
 *    affiché, et TouristDestination / TouristAttraction sur les pages de lieux
 *    (config/seo.php, clé « lieux ») ;
 *  - ramène les adresses www.bonnearrivee.bj des autres blocs JSON-LD au domaine
 *    officiel (config app.url) ;
 *  - écrit og:locale selon la langue de la page, avec les og:locale:alternate.
 *
 * En cas d'erreur, la page est servie telle quelle (erreur journalisée).
 */
final class SeoMarkup
{
    private const EXCLUDED = ['admin', 'admin/*', 'livewire/*', 'filament/*', 'storage/*', 'mes-restos/*', 'restaurants/*', 'recherche/suggest', 'sitemap.xml'];

    private const OG = ['fr' => 'fr_FR', 'en' => 'en_US', 'es' => 'es_ES', 'pt' => 'pt_BR', 'zh' => 'zh_CN'];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET')
            || $response->getStatusCode() !== 200
            || $response instanceof StreamedResponse
            || $response instanceof BinaryFileResponse
            || $request->is(...self::EXCLUDED)) {
            return $response;
        }

        $type = (string) $response->headers->get('Content-Type', '');
        if ($type !== '' && ! str_contains($type, 'text/html')) {
            return $response;
        }

        $html = (string) $response->getContent();
        if (stripos($html, '<html') === false || stripos($html, '</head>') === false) {
            return $response;
        }

        try {
            $response->setContent($this->traiter($html));
        } catch (\Throwable $e) {
            report($e);
        }

        return $response;
    }

    private function traiter(string $html): string
    {
        $base = rtrim((string) config('app.url'), '/');
        if ($base === '') {
            $base = rtrim(url('/'), '/');
        }
        $locale = app()->getLocale();
        $partage = \Illuminate\Support\Facades\View::shared('baUrlFr');
        $cheminFr = ContentLayer::normalisePath(is_string($partage) && $partage !== '' ? $partage : request()->getPathInfo());
        $url = Locales::absolute(Locales::supported($locale) ? $locale : 'fr', $cheminFr);

        // 0. « Bon à savoir » et « À voir aussi » juste après le contenu de la
        //    page : les sections circuits et partenaires (écosystème) passent
        //    en fin de page.
        $html = self::remonterSeoPlus($html);

        // 0 bis. Sections de l'écosystème (circuits, hébergements partenaires,
        //    articles Dahomey Mag et Wanilo, transferts, ateliers…) : toujours
        //    en fin de page, sauf sur l'accueil et les actualités, dont elles
        //    sont le contenu.
        if (! in_array($cheminFr, ['/', '/actualites'], true)) {
            $html = self::descendreEcosysteme($html, \App\Support\Seo::theme($cheminFr));
        }
        $html = self::descendreEnvies($html);

        // 1. Ancien graphe du thème d'origine : retiré.
        $html = (string) preg_replace('#<script\b[^>]*class="benin-schema-graph"[^>]*>.*?</script>#is', '', $html);

        // 2. Autres blocs JSON-LD : domaine officiel.
        $html = (string) preg_replace_callback(
            '#(<script\b[^>]*application/ld\+json[^>]*>)(.*?)(</script>)#is',
            static fn ($m) => $m[1].str_replace(
                ['https:\/\/www.bonnearrivee.bj', 'https://www.bonnearrivee.bj', 'http:\/\/www.bonnearrivee.bj', 'http://www.bonnearrivee.bj'],
                [str_replace('/', '\/', $base), $base, str_replace('/', '\/', $base), $base],
                $m[2]
            ).$m[3],
            $html
        );

        // 2 bis. Descriptions de plus de 155 caractères (saisies au back-office) :
        // raccourcies au dernier mot entier, comme Google les couperait.
        $html = (string) preg_replace_callback(
            '#(<meta\s+(?:name|property)="(?:description|og:description|twitter:description)"\s+content=")([^"]*)(")#i',
            static function ($m) {
                $texte = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                if (mb_strlen($texte) <= 155) {
                    return $m[0];
                }

                return $m[1].htmlspecialchars((string) \App\Support\Seo::court($texte), ENT_QUOTES | ENT_HTML5, 'UTF-8').$m[3];
            },
            $html
        );

        // 2 bis bis. Langues étrangères : titres, descriptions et slogans
        // rédigés à la main (config/seo_i18n.php) ; graphie de la marque.
        $html = self::traductionsSoignees($html, $locale, $cheminFr);

        // 2 ter. Partage sur les réseaux : og:image et twitter:image en adresse
        // absolue, avec dimensions ; hreflang sans doublon.
        $html = self::imagesDePartage($html, $base);
        $html = self::hreflangUniques($html);

        // 2 quater. Liens vers les partenaires avec paramètres UTM (suivi des
        // visiteurs envoyés par le portail).
        $html = self::liensPartenaires($html, $cheminFr);

        // 2 sexies. Accueil : titres des cartes de lieux en H3 (sous les H2).
        if ($cheminFr === '/') {
            $html = self::cartesEnH3($html);
        }

        // 2 quinquies. Images : largeur et hauteur déclarées (pas de saut de mise
        // en page) et chargement différé sous la ligne de flottaison.
        $html = self::dimensionsImages($html);

        // 3. Graphe calculé.
        $titre = self::texte((string) (preg_match('#<title>(.*?)</title>#is', $html, $t) ? $t[1] : ''));
        $description = preg_match('#<meta\s+name="description"\s+content="([^"]*)"#i', $html, $d) ? self::texte($d[1]) : '';
        $langue = preg_match('#<html\b[^>]*\blang="([^"]+)"#i', $html, $l) ? $l[1] : $locale;

        $site = ['@type' => 'WebSite', '@id' => $base.'/#website', 'url' => $base.'/', 'name' => 'Bonne Arrivée', 'inLanguage' => ['fr', 'en', 'es', 'pt', 'zh-Hans'],
            'publisher' => ['@id' => $base.'/#organization'],
            'potentialAction' => ['@type' => 'SearchAction', 'target' => ['@type' => 'EntryPoint', 'urlTemplate' => $base.'/recherche?q={search_term_string}'], 'query-input' => 'required name=search_term_string']];
        $graphe = [$site];

        if ($cheminFr === '/') {
            $graphe[] = array_filter([
                '@type' => 'Organization',
                '@id' => $base.'/#organization',
                'name' => 'Bonne Arrivée',
                'url' => $base.'/',
                'logo' => $base.'/assets/img/logo-bonne-arrivee-180.webp',
                'email' => self::footer('email'),
                'telephone' => self::footer('phone'),
                'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Cotonou', 'addressCountry' => 'BJ'],
                'sameAs' => array_values(array_filter(array_map(static fn ($s) => $s['url'] ?? null, (array) (\App\Support\SiteLayout::footer()['socials'] ?? [])))),
            ]);
        }

        $page = array_filter([
            '@type' => 'WebPage',
            '@id' => $url.'#webpage',
            'url' => $url,
            'name' => $titre,
            'description' => $description,
            'inLanguage' => $langue,
            'isPartOf' => ['@id' => $base.'/#website'],
        ]);

        $fil = $this->filAriane($html, $base, $locale, $url);
        if (count($fil) >= 2) {
            $graphe[] = ['@type' => 'BreadcrumbList', '@id' => $url.'#breadcrumb', 'itemListElement' => $fil];
            $page['breadcrumb'] = ['@id' => $url.'#breadcrumb'];
        }

        $lieu = (array) (config('seo.lieux')[$cheminFr] ?? []);
        if (! empty($lieu['name'])) {
            $graphe[] = array_filter([
                '@type' => $lieu['type'] ?? 'TouristDestination',
                '@id' => $url.'#lieu',
                'name' => $lieu['name'],
                'description' => $description,
                'url' => $url,
                'image' => preg_match('#<meta\s+property="og:image"\s+content="([^"]+)"#i', $html, $im) ? (str_starts_with($im[1], 'http') ? $im[1] : $base.$im[1]) : null,
                'address' => array_filter(['@type' => 'PostalAddress', 'addressLocality' => $lieu['locality'] ?? null, 'addressRegion' => $lieu['region'] ?? null, 'addressCountry' => 'BJ']),
                'geo' => isset($lieu['geo']) ? ['@type' => 'GeoCoordinates', 'latitude' => $lieu['geo'][0], 'longitude' => $lieu['geo'][1]] : null,
                'touristType' => $lieu['touristType'] ?? null,
            ]);
            $page['about'] = ['@id' => $url.'#lieu'];
        }

        array_splice($graphe, 1, 0, [$page]);

        $script = '<script type="application/ld+json" data-ba-seo>'.json_encode(
            ['@context' => 'https://schema.org', '@graph' => $graphe],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG
        ).'</script>';

        // 4. og:locale de la langue affichée, et les autres langues en alternatives.
        $og = self::OG[$locale] ?? 'fr_FR';
        $alternatives = '';
        foreach (self::OG as $code => $valeur) {
            if ($code !== $locale) {
                $alternatives .= '<meta property="og:locale:alternate" content="'.$valeur.'"/>';
            }
        }
        $avant = $html;
        $html = (string) preg_replace('#<meta\s+property="og:locale"\s+content="[^"]*"\s*/?>#i', '<meta property="og:locale" content="'.$og.'"/>'.$alternatives, $html, 1);
        if ($html === $avant) {
            $script = '<meta property="og:locale" content="'.$og.'"/>'.$alternatives.$script;
        }

        $fin = stripos($html, '</head>');

        return substr($html, 0, $fin).$script.substr($html, $fin);
    }

    /**
     * Fil d'Ariane affiché dans la page : premier <ol> d'un bloc dont la classe
     * contient « breadcrumb » ou « crumb ».
     *
     * @return list<array<string, mixed>>
     */
    private function filAriane(string $html, string $base, string $locale, string $url): array
    {
        if (! preg_match('#<(?:div|nav)\b[^>]*class="[^"]*(?:breadcrumb|crumb)[^"]*"[^>]*>\s*(?:<[^>]+>\s*)*?<ol\b[^>]*>(.*?)</ol>#is', $html, $m)) {
            return [];
        }

        $items = [];
        if (preg_match_all('#<li\b[^>]*>(.*?)</li>#is', $m[1], $lis)) {
            foreach ($lis[1] as $li) {
                $nom = self::texte(strip_tags($li));
                if ($nom === '' || $nom === '/' || $nom === '›') {
                    continue;
                }
                $lien = preg_match('#href=["\']([^"\']+)["\']#i', $li, $h) ? $h[1] : null;
                if ($lien !== null && str_starts_with($lien, '/')) {
                    // Lien français dans la page à ce stade : adresse dans la langue affichée.
                    $lien = Locales::absolute(Locales::supported($locale) ? $locale : 'fr', (string) parse_url($lien, PHP_URL_PATH));
                }
                $items[] = ['nom' => $nom, 'lien' => $lien];
            }
        }

        $liste = [];
        foreach (array_values($items) as $i => $it) {
            $liste[] = array_filter([
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $it['nom'],
                'item' => $it['lien'] ?? ($i === count($items) - 1 ? $url : null),
            ]);
        }

        return $liste;
    }

    /**
     * Déplace le bloc compris entre <!--ba-seoplus--> et <!--/ba-seoplus-->
     * (partials/seo-plus) juste après le conteneur principal de la page
     * (div.content-wrapper ou div.site-content). Tout ce qui suivait ce
     * conteneur (circuits, hébergements partenaires, publicités…) se
     * retrouve ainsi après lui. En cas de doute, la page reste inchangée.
     */
    private static function remonterSeoPlus(string $html): string
    {
        $ouv = '<!--ba-seoplus-->';
        $ferm = '<!--/ba-seoplus-->';
        $d = strpos($html, $ouv);
        $f = $d === false ? false : strpos($html, $ferm, $d);
        if ($d === false || $f === false) {
            return $html;
        }
        $fin = $f + strlen($ferm);
        $avant = substr($html, 0, $d);
        $corps = stripos($avant, '<body');
        if ($corps === false) {
            return $html;
        }

        if (! preg_match_all('#<div\b[^>]*\bclass="(?:[^"]*\s)?(?:content-wrapper|site-content)(?:\s[^"]*)?"[^>]*>#i', $avant, $cands, PREG_OFFSET_CAPTURE, $corps)) {
            return $html;
        }
        foreach ($cands[0] as [, $pos]) {
            $finRacine = self::finDiv($avant, (int) $pos);
            if ($finRacine === null) {
                continue;
            }
            $entre = substr($avant, $finRacine);
            $sansScripts = (string) preg_replace('#<(script|style)\b.*?</\1\s*>#is', '', $entre);
            if (! preg_match('#<(?:div|section|aside|article)\b#i', $sansScripts)) {
                return $html; // rien à faire passer après
            }

            return substr($avant, 0, $finRacine).substr($html, $d, $fin - $d).$entre.substr($html, $fin);
        }

        return $html;
    }

    /**
     * Rassemble les blocs entre <!--ba-eco--> et <!--/ba-eco-->
     * (components/aggregator/*) et les place, dans leur ordre d'origine,
     * en fin de page : avant </main>, ou avant le pied de page quand le
     * <main> se ferme plus haut. En cas de doute, la page reste inchangée.
     */
    private static function descendreEcosysteme(string $html, array $theme = []): string
    {
        if (! preg_match_all('#<!--ba-eco-->.*?<!--/ba-eco-->#s', $html, $blocs)) {
            return $html;
        }
        $reste = (string) preg_replace('#<!--ba-eco-->.*?<!--/ba-eco-->#s', '', $html);

        // Point de départ : là où se trouvait le premier bloc, ou après le bloc
        // « Bon à savoir / À voir aussi » s'il vient plus bas.
        $depart = (int) strpos($html, '<!--ba-eco-->');
        $f = strpos($reste, '<!--/ba-seoplus-->');
        if ($f !== false) {
            $depart = max($depart, $f + strlen('<!--/ba-seoplus-->'));
        }

        $cibles = array_filter([
            stripos($reste, '</main>', $depart),
            stripos($reste, '<div class="site-footer-container"', $depart),
        ], static fn ($p) => $p !== false);
        if ($cibles === []) {
            return $html;
        }
        $ici = min($cibles);

        // Ordre de lecture : circuits, hébergements, activités, déplacements,
        // puis lectures (articles, galerie). Ordre d'origine conservé à égalité.
        $rang = ['circuits-block' => 1, 'hebergements-onglets' => 2, 'accommodations-block' => 2,
            'attractions-block' => 3, 'petit-train-block' => 3, 'vehicles-transfers-block' => 4,
            'gallery-block' => 5, 'dahomey-articles-block' => 6, 'wanilo-articles-block' => 6, 'actualites-featured' => 6];
        $liste = [];
        foreach ($blocs[0] as $i => $b) {
            $type = preg_match('#data-ba-ecosysteme="([^"]+)"#', $b, $t) ? $t[1] : '';
            $liste[] = [$rang[$type] ?? 5, $i, $b];
        }
        usort($liste, static fn ($a, $b) => [$a[0], $a[1]] <=> [$b[0], $b[1]]);

        // Couleurs de la page (App\Support\Seo::theme) : fonds unis qui
        // alternent clair / teinté, la section hébergements en aplat foncé.
        $zone = '';
        $clair = true;
        foreach ($liste as [, , $bloc]) {
            if (str_contains($bloc, 'data-ba-ecosysteme="hebergements-onglets"')) {
                $ton = 'fonce';
            } else {
                $ton = $clair ? 'clair' : 'doux';
                $clair = ! $clair;
            }
            $zone .= '<div class="ba-eco-item ba-eco-item--'.$ton.'">'.$bloc.'</div>'."\n";
        }
        $c = static fn (string $k, string $defaut) => preg_match('/^#[0-9a-f]{3,8}$/i', (string) ($theme[$k] ?? '')) ? $theme[$k] : $defaut;
        $style = '--z-fonce:'.$c('fonce', '#0b3d2c').';--z-accent:'.$c('accent', '#fcd116').';--z-doux:'.$c('doux', '#f6f3ec');

        return substr($reste, 0, $ici)
            .'<div class="ba-eco-zone" style="'.$style.'">'.self::stylesPartenaires().$zone.'</div><!--/ba-eco-zone-->'
            .substr($reste, $ici);
    }

    /** Couleurs de la zone partenaires (aplats unis aux couleurs de la page). */
    private static function stylesPartenaires(): string
    {
        return '<style>'
            .'.ba-eco-item--clair{background:#fff}.ba-eco-item--doux{background:var(--z-doux)}.ba-eco-item--fonce{background:var(--z-fonce)}'
            .'.ba-eco-zone section.section{background-color:transparent!important;background-image:none!important}'
            .'.ba-eco-zone .section-title{color:var(--z-fonce)!important}'
            .'.ba-eco-zone .section-pretitle{color:var(--z-fonce)!important;opacity:.72}'
            .'.ba-eco-item--fonce .section-title,.ba-eco-item--fonce .section-pretitle{color:#fff!important;opacity:1}'
            .'.ba-eco-zone .bg-filigrane::before,.ba-eco-zone .bg-filigrane::after{opacity:.08}'
            .'</style>';
    }

    /**
     * Sections « D'autres envies ? / La vie s'invente au Bénin » (repères
     * <!--ba-envies--> posés dans les vues) : tout en bas, juste avant le pied
     * de page, après les sections partenaires.
     */
    private static function descendreEnvies(string $html): string
    {
        if (! preg_match_all('#<!--ba-envies-->.*?<!--/ba-envies-->#s', $html, $blocs)) {
            return $html;
        }
        $depart = (int) strpos($html, '<!--ba-envies-->');
        $reste = (string) preg_replace('#<!--ba-envies-->.*?<!--/ba-envies-->#s', '', $html);
        foreach (['<!--/ba-seoplus-->', '<!--/ba-eco-zone-->'] as $repere) {
            $f = strpos($reste, $repere);
            if ($f !== false) {
                $depart = max($depart, $f + strlen($repere));
            }
        }
        $cibles = array_filter([
            stripos($reste, '</main>', $depart),
            stripos($reste, '<div class="site-footer-container"', $depart),
        ], static fn ($p) => $p !== false);
        if ($cibles === []) {
            return $html;
        }
        $ici = min($cibles);

        return substr($reste, 0, $ici)
            .'<div class="ba-envies"><style>.ba-envies .bg-primary .section-pretitle{color:#fff!important;opacity:.9}</style>'
            .implode("\n", $blocs[0]).'</div>'
            .substr($reste, $ici);
    }

    /** Position juste après le </div> qui ferme le <div> ouvert en $debut, ou null. */
    private static function finDiv(string $s, int $debut): ?int
    {
        if (! preg_match_all('#<!--.*?-->|<(script|style)\b.*?</\1\s*>|<(/?)div\b[^>]*>#is', $s, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE, $debut)) {
            return null;
        }
        $prof = 0;
        foreach ($m as $t) {
            if (! isset($t[2]) || $t[2][1] < 0) {
                continue; // commentaire, script ou style
            }
            $prof += $t[2][0] === '/' ? -1 : 1;
            if ($prof === 0) {
                return $t[0][1] + strlen($t[0][0]);
            }
        }

        return null;
    }

    /**
     * og:image relative -> https://bonnearrivee.bj/... (Facebook, WhatsApp et
     * LinkedIn ignorent les adresses relatives), og:image:width/height lus sur
     * le fichier, et twitter:image (attribut name) ajouté s'il manque.
     */
    private static function imagesDePartage(string $html, string $base): string
    {
        $absolu = static fn (string $u) => preg_match('#^https?://#i', $u) ? $u : $base.'/'.ltrim($u, '/');
        $html = (string) preg_replace_callback(
            '#(<meta\s+(?:property|name)="(?:og:image|og:image:url|og:image:secure_url|twitter:image)"\s+content=")([^"]+)(")#i',
            static fn ($m) => $m[1].htmlspecialchars($absolu(html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5)), ENT_QUOTES | ENT_HTML5, 'UTF-8').$m[3],
            $html
        );
        if (! preg_match('#<meta\s+property="og:image"\s+content="([^"]+)"\s*/?>#i', $html, $m, PREG_OFFSET_CAPTURE)) {
            return $html;
        }
        $image = html_entity_decode($m[1][0], ENT_QUOTES | ENT_HTML5);
        $ajout = '';
        if (stripos($html, 'og:image:width') === false) {
            $chemin = parse_url($image, PHP_URL_PATH);
            $hote = parse_url($image, PHP_URL_HOST);
            $local = is_string($chemin) && ($hote === null || $hote === parse_url($base, PHP_URL_HOST) || str_ends_with((string) $hote, 'bonnearrivee.bj'))
                ? public_path(ltrim(rawurldecode($chemin), '/')) : null;
            $taille = $local && is_file($local) ? @getimagesize($local) : false;
            if ($taille) {
                $ajout .= '<meta property="og:image:width" content="'.$taille[0].'"/><meta property="og:image:height" content="'.$taille[1].'"/>';
            }
        }
        if (! preg_match('#<meta\s+name="twitter:image"#i', $html)) {
            $ajout .= '<meta name="twitter:image" content="'.htmlspecialchars($image, ENT_QUOTES | ENT_HTML5, 'UTF-8').'"/>';
        }
        $fin = $m[0][1] + strlen($m[0][0]);

        return substr($html, 0, $fin).$ajout.substr($html, $fin);
    }

    private static function traductionsSoignees(string $html, string $locale, string $cheminFr): string
    {
        // « Bonne arrivée » (minuscule) -> « Bonne Arrivée » dans le titre et les métadonnées.
        $html = (string) preg_replace_callback(
            '#(<title>[^<]*</title>|<meta\s+(?:name|property)="(?:description|og:title|og:description|twitter:title|twitter:description|og:site_name)"\s+content="[^"]*")#i',
            static fn ($m) => str_replace(['¡Bonne Arrivée!', '¡Bonne arrivée!', 'Bonne arrivée', '— Bonne Arrivée</title>'], ['Bonne Arrivée', 'Bonne Arrivée', 'Bonne Arrivée', '| Bonne Arrivée</title>'], $m[0]),
            $html
        );
        if ($locale === 'fr') {
            return $html;
        }

        $page = (array) (config('seo_i18n.pages.'.$locale)[$cheminFr] ?? []);
        if (count($page) === 2) {
            $titre = \App\Support\Seo::titre((string) $page[0]);
            $e = static fn (string $t) => htmlspecialchars($t, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $html = (string) preg_replace('#<title>.*?</title>#is', '<title>'.$e($titre).'</title>', $html, 1);
            $html = (string) preg_replace('#(<meta\s+(?:name|property)="(?:og:title|twitter:title)"\s+content=")[^"]*(")#i', '${1}'.str_replace('$', '\$', $e($titre)).'${2}', $html);
            $html = (string) preg_replace('#(<meta\s+(?:name|property)="(?:description|og:description|twitter:description)"\s+content=")[^"]*(")#i', '${1}'.str_replace('$', '\$', $e((string) $page[1])).'${2}', $html);
        }

        $textes = (array) config('seo_i18n.textes.'.$locale, []);
        if ($textes === []) {
            return $html;
        }
        $corps = stripos($html, '<body');
        if ($corps === false) {
            return $html;
        }

        return substr($html, 0, $corps).(string) preg_replace_callback(
            '#>(\s*)([^<>]+?)(\s*)<#u',
            static function ($m) use ($textes) {
                $brut = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                if (! isset($textes[$brut])) {
                    return $m[0];
                }

                return '>'.$m[1].htmlspecialchars($textes[$brut], ENT_NOQUOTES | ENT_HTML5, 'UTF-8').$m[3].'<';
            },
            substr($html, $corps)
        );
    }

    /**
     * Ajoute width/height (lus sur le fichier) aux <img> locales qui n'en ont
     * pas, et loading="lazy" à partir de la troisième image de la page. La
     * hauteur reste pilotée par le CSS existant (:where, spécificité nulle).
     */
    private static function dimensionsImages(string $html): string
    {
        $corps = stripos($html, '<body');
        if ($corps === false) {
            return $html;
        }
        static $tailles = [];
        $rang = 0;
        $avecDim = false;
        $corpsHtml = substr($html, $corps);
        $suite = (string) preg_replace_callback('#<img\b[^>]*>#i', static function ($m) use (&$tailles, &$rang, &$avecDim, $corpsHtml) {
            [$tag, $pos] = $m[0];
            $rang++;
            // Texte alternatif manquant : titre de la carte ou légende qui suit
            // l'image, sinon nom du fichier rendu lisible.
            if (! preg_match('#\balt=#i', $tag)) {
                $alt = self::altDeContexte(substr($corpsHtml, $pos + strlen($tag), 2500), $tag);
                $tag = preg_replace('#^<img\b#i', '<img alt="'.htmlspecialchars($alt, ENT_QUOTES | ENT_HTML5, 'UTF-8').'"', $tag, 1);
            } elseif (preg_match('#\balt=(["\'])\1#i', $tag) && ! preg_match('#\baria-hidden=|\bhidden\b|role=(["\'])presentation\1#i', $tag)) {
                // alt="" sur une image porteuse de sens (carte, logo, drapeau) :
                // titre de la carte qui suit, ou nom du partenaire pour un logo.
                // Sans titre exploitable, l'image reste décorative.
                $alt = self::altDeContexte(substr($corpsHtml, $pos + strlen($tag), 2500), $tag, false);
                if ($alt === '' && preg_match('#/partenaires/(?:ba-)?logo-([a-z0-9-]+)\.#i', $tag, $lg)) {
                    $alt = 'Logo '.ucwords(str_replace('-', ' ', $lg[1]));
                }
                if ($alt !== '') {
                    $tag = preg_replace('#\balt=(["\'])\1#i', 'alt="'.htmlspecialchars($alt, ENT_QUOTES | ENT_HTML5, 'UTF-8').'"', $tag, 1);
                }
            }
            if (! preg_match('#\bsrc=(["\'])([^"\']+)\1#i', $tag, $src)) {
                return $tag;
            }
            $chemin = (string) parse_url(html_entity_decode($src[2], ENT_QUOTES | ENT_HTML5), PHP_URL_PATH);
            $hote = parse_url(html_entity_decode($src[2], ENT_QUOTES | ENT_HTML5), PHP_URL_HOST);
            if (! preg_match('#\bwidth=#i', $tag) && ! preg_match('#\bheight=#i', $tag) && $hote === null && str_starts_with($chemin, '/assets/')) {
                if (! array_key_exists($chemin, $tailles)) {
                    $f = public_path(ltrim(rawurldecode($chemin), '/'));
                    $tailles[$chemin] = is_file($f) && ! str_ends_with(strtolower($f), '.svg') ? (@getimagesize($f) ?: null) : null;
                }
                if ($tailles[$chemin]) {
                    $tag = preg_replace('#^<img\b#i', '<img width="'.$tailles[$chemin][0].'" height="'.$tailles[$chemin][1].'" data-ba-dim', $tag, 1);
                    $avecDim = true;
                }
            }
            if ($rang > 2 && ! preg_match('#\bloading=#i', $tag) && ! preg_match('#fetchpriority=(["\'])high\1#i', $tag)) {
                $tag = preg_replace('#^<img\b#i', '<img loading="lazy" decoding="async"', $tag, 1);
            }

            return $tag;
        }, $corpsHtml, -1, $_n, PREG_OFFSET_CAPTURE);

        if ($avecDim) {
            $fin = stripos($html, '</head>');
            if ($fin !== false && $fin < $corps) {
                return substr($html, 0, $fin).'<style>:where(img[data-ba-dim]){height:auto}</style>'.substr($html, $fin, $corps - $fin).$suite;
            }
        }

        return substr($html, 0, $corps).$suite;
    }

    /** Texte alternatif tiré du titre ou de la légende qui suit l'image. */
    private static function altDeContexte(string $apres, string $tag, bool $nomDeFichier = true): string
    {
        $fin = stripos($apres, '<img');
        if ($fin !== false) {
            $apres = substr($apres, 0, $fin);
        }
        if (preg_match('#<(?:h[2-4]|figcaption|span|p|div)\b[^>]*class="[^"]*(?:card-title|title|caption|legend|legende|titre|name|nom)[^"]*"[^>]*>(.*?)</#is', $apres, $m)
            || preg_match('#<(?:h[2-4]|figcaption)\b[^>]*>(.*?)</#is', $apres, $m)) {
            $t = trim(preg_replace('#\s+#u', ' ', html_entity_decode(strip_tags($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            if (mb_strlen($t) >= 3 && mb_strlen($t) <= 140 && $t !== '©') {
                return $t;
            }
        }
        if ($nomDeFichier && preg_match('#\bsrc=(["\'])([^"\']+)\1#i', $tag, $src)) {
            $nom = pathinfo((string) parse_url($src[2], PHP_URL_PATH), PATHINFO_FILENAME);
            $nom = preg_replace('#[-_]?\d{2,4}x\d{2,4}$#', '', (string) $nom);
            $nom = trim(str_replace(['-', '_'], ' ', (string) $nom));
            if ($nom !== '' && ! preg_match('#^\d+$#', $nom)) {
                return ucfirst($nom);
            }
        }

        return '';
    }

    private static function cartesEnH3(string $html): string
    {
        $main = stripos($html, '<main');
        if ($main === false) {
            return $html;
        }
        $suite = (string) preg_replace(
            '#<span class="card-title block-span">([^<]*)</span>#',
            '<h3 class="card-title block-span ba-h3-carte">$1</h3>',
            substr($html, $main),
            -1,
            $n
        );
        if ($n === 0) {
            return $html;
        }

        return substr($html, 0, $main).'<style>.ba-h3-carte{margin:0}</style>'.$suite;
    }

    /** Domaines partenaires suivis par UTM. */
    private const PARTENAIRES = ['dahomeydiscovery.com', 'petit-train-cotonou.com'];

    /**
     * Ajoute utm_source=bonnearrivee&utm_medium=referral&utm_campaign=portail
     * et utm_content (emplacement : bloc-partenaires, footer, fiche, carte,
     * bulle, page) aux liens vers les partenaires. Les liens qui portent déjà
     * un utm_source sont laissés tels quels.
     */
    private static function liensPartenaires(string $html, string $cheminFr): string
    {
        $zoneEco = [strpos($html, '<div class="ba-eco-zone"'), strpos($html, '<!--/ba-eco-zone-->')];

        return self::marquerEmplacements($html, $zoneEco, stripos($html, '<footer'), $cheminFr);
    }

    /**
     * Pose l'emplacement (utm_content) sur chaque lien partenaire selon sa
     * position dans la page, avant l'ajout des autres paramètres.
     *
     * @param  array{0:int|false,1:int|false}  $zoneEco
     */
    private static function marquerEmplacements(string $html, array $zoneEco, int|false $pied, string $cheminFr): string
    {
        $motif = '#(<a\b[^>]*?\bhref=)(["\'])(https?://(?:www\.)?(?:'.implode('|', array_map('preg_quote', self::PARTENAIRES)).')[^"\']*)\2#i';
        if (! preg_match_all($motif, $html, $liens, PREG_OFFSET_CAPTURE | PREG_SET_ORDER)) {
            return $html;
        }
        $sortie = '';
        $curseur = 0;
        foreach ($liens as $l) {
            [$tout, $pos] = $l[0];
            $url = html_entity_decode($l[3][0], ENT_QUOTES | ENT_HTML5);
            if (stripos($url, 'utm_source=') === false) {
                $balise = substr($html, $pos, (int) (strpos($html, '>', $pos) - $pos));
                $emplacement = match (true) {
                    $zoneEco[0] !== false && $zoneEco[1] !== false && $pos > $zoneEco[0] && $pos < $zoneEco[1] => 'bloc-partenaires',
                    $pied !== false && $pos > $pied => 'footer',
                    str_contains($balise, 'ba-eco') => 'bulle',
                    str_starts_with($cheminFr, '/offres/') => 'fiche',
                    $cheminFr === '/carte-du-benin' => 'carte',
                    default => 'page',
                };
                $tout = $l[1][0].$l[2][0].htmlspecialchars(self::avecUtm($url, $emplacement), ENT_QUOTES | ENT_HTML5, 'UTF-8').$l[2][0];
            }
            $sortie .= substr($html, $curseur, $pos - $curseur).$tout;
            $curseur = $pos + strlen($l[0][0]);
        }

        return $sortie.substr($html, $curseur);
    }

    private static function avecUtm(string $url, string $emplacement): string
    {
        $ancre = '';
        if (($h = strpos($url, '#')) !== false) {
            $ancre = substr($url, $h);
            $url = substr($url, 0, $h);
        }
        $params = http_build_query([
            'utm_source' => 'bonnearrivee',
            'utm_medium' => 'referral',
            'utm_campaign' => 'portail',
            'utm_content' => $emplacement,
        ]);

        return $url.(str_contains($url, '?') ? '&' : '?').$params.$ancre;
    }

    /**
     * Une seule balise <link rel="alternate" hreflang> par langue. La dernière
     * gagne : c'est celle que le gabarit calcule (adresse absolue, propre et
     * traduite), placée après les balises écrites à la main dans les pages
     * (dont certaines visaient encore l'ancienne adresse avec identifiant).
     */
    private static function hreflangUniques(string $html): string
    {
        $motif = '#<link\b[^>]*\bhreflang=(["\'])([^"\']+)\1[^>]*>\s*#i';
        $total = [];
        if (preg_match_all($motif, $html, $tous, PREG_SET_ORDER)) {
            foreach ($tous as $m) {
                if (preg_match('#\brel=(["\'])alternate\1#i', $m[0])) {
                    $cle = strtolower($m[2]);
                    $total[$cle] = ($total[$cle] ?? 0) + 1;
                }
            }
        }
        $vus = [];

        return (string) preg_replace_callback(
            $motif,
            static function ($m) use (&$vus, $total) {
                if (! preg_match('#\brel=(["\'])alternate\1#i', $m[0])) {
                    return $m[0];
                }
                $cle = strtolower($m[2]);
                $vus[$cle] = ($vus[$cle] ?? 0) + 1;

                return $vus[$cle] < ($total[$cle] ?? 1) ? '' : $m[0];
            },
            $html
        );
    }

    private static function texte(string $s): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }

    private static function footer(string $cle): ?string
    {
        try {
            $v = \App\Support\SiteLayout::footer()[$cle] ?? null;

            return is_string($v) && $v !== '' ? $v : null;
        } catch (\Throwable) {
            return null;
        }
    }
}
