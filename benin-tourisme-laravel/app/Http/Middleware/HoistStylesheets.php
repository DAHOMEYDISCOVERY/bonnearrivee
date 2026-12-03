<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Remonte dans le <head> les feuilles de style déclarées dans le <body>.
 *
 * Plusieurs gabarits (pages Organisez, Contact, Ambassades, Régie, bannières
 * publicitaires, pied de page…) déclarent leur CSS au fil du contenu. Le
 * navigateur affichait alors la page une première fois sans ces styles, puis la
 * redessinait une demi-seconde plus tard : l'effet de « saut » au chargement.
 *
 * Placées dans le <head>, ces feuilles sont chargées avant le premier affichage :
 * la page apparaît directement mise en forme. Les liens de préconnexion
 * (fonts.googleapis.com…) suivent le même chemin. Les doublons sont retirés ;
 * rien n'est modifié dans les <noscript>. En cas d'anomalie, la réponse est
 * renvoyée telle quelle.
 */
class HoistStylesheets
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        try {
            if ($request->is('admin', 'admin/*', 'livewire/*', 'filament/*')) {
                return $response;
            }
            if ($response instanceof StreamedResponse || $response instanceof BinaryFileResponse) {
                return $response;
            }
            $type = (string) $response->headers->get('Content-Type', '');
            if ($type !== '' && ! str_contains($type, 'text/html')) {
                return $response;
            }

            $html = (string) $response->getContent();
            $headEnd = stripos($html, '</head>');
            if ($headEnd === false) {
                return $response;
            }

            $head = substr($html, 0, $headEnd);
            $body = substr($html, $headEnd);

            // Zones <noscript> du corps : on n'y touche pas.
            $proteges = [];
            if (preg_match_all('#<noscript\b[^>]*>.*?</noscript>#is', $body, $ns, PREG_OFFSET_CAPTURE)) {
                foreach ($ns[0] as [$bloc, $pos]) {
                    $proteges[] = [$pos, $pos + strlen($bloc)];
                }
            }

            // Photo du héros : bon format servi d'emblée (aussi pour les héros écrits en dur),
            // puis préchargée dès le <head>, avant les feuilles de style.
            $body = $this->formatHeros($body);
            $head = $this->prechargerHeros($head, $body);
            $head = $this->affichageFluide($head);
            $body = $this->enHautDePage($body);

            if (! preg_match_all('#<link\b[^>]*\brel\s*=\s*["\']?(?:stylesheet|preconnect)["\']?[^>]*>#i', $body, $m, PREG_OFFSET_CAPTURE)) {
                $response->setContent($head.$body);

                return $response;
            }

            // href déjà présents dans le <head>, pour éviter les doublons.
            $vus = [];
            if (preg_match_all('#<link\b[^>]*\bhref\s*=\s*["\']([^"\']+)["\'][^>]*>#i', $head, $hh)) {
                foreach ($hh[1] as $h) {
                    $vus[html_entity_decode($h)] = true;
                }
            }

            $aRemonter = '';
            $nouveauCorps = '';
            $curseur = 0;
            foreach ($m[0] as [$balise, $pos]) {
                foreach ($proteges as [$a, $b]) {
                    if ($pos >= $a && $pos < $b) {
                        continue 2;
                    }
                }
                $nouveauCorps .= substr($body, $curseur, $pos - $curseur);
                $curseur = $pos + strlen($balise);

                $href = preg_match('#\bhref\s*=\s*["\']([^"\']+)["\']#i', $balise, $hm) ? html_entity_decode($hm[1]) : '';
                if ($href !== '' && isset($vus[$href])) {
                    continue; // doublon : simplement retiré du corps
                }
                if ($href !== '') {
                    $vus[$href] = true;
                }
                $aRemonter .= $balise;
            }
            $nouveauCorps .= substr($body, $curseur);


            $response->setContent($head.$aRemonter.$nouveauCorps);
        } catch (\Throwable $e) {
            report($e);
        }

        return $response;
    }

    /**
     * Premier héros sans format choisi (balisage écrit en dur) : version mobile carrée ou
     * portrait via <picture>, pour que le script ne remplace plus la photo après coup.
     */
    private function formatHeros(string $body): string
    {
        if (! preg_match('#<img\b[^>]*\bfetchpriority\s*=\s*["\']high["\'][^>]*>#i', $body, $im, PREG_OFFSET_CAPTURE)) {
            return $body;
        }
        [$tag, $pos] = $im[0];
        // Uniquement la photo de fond d'un héros (.hero-bg), jamais le carrousel d'accueil.
        if (! str_contains(substr($body, max(0, $pos - 800), min(800, $pos)), 'hero-bg')) {
            return $body;
        }
        if (str_contains($tag, 'data-ba-hero') || ! preg_match('#\bsrc\s*=\s*"([^"?]+)#i', $tag, $sm)) {
            return $body;
        }
        $v = \App\Support\HeroImage::variantes($sm[1]);
        if (! $v || ! $v['mobile']) {
            return $body;
        }
        $nouveau = '<picture style="display:contents"><source media="(max-width: 767.98px)" srcset="'.e($v['mobile']).'">'
            .preg_replace('#^<img\b#i', '<img data-ba-hero="1" data-ba-hero-mobile="'.e($v['mobile']).'"', $tag).'</picture>';

        return substr($body, 0, $pos).$nouveau.substr($body, $pos + strlen($tag));
    }

    /**
     * Titre du héros : simple fondu court, sans glissement, pour qu'il ne paraisse
     * pas « sauter » à l'ouverture de la page.
     */
    private function affichageFluide(string $head): string
    {
        if (str_contains($head, 'data-ba-fluide')) {
            return $head;
        }
        $bloc = '<style data-ba-fluide>@keyframes baHeroFondu{from{opacity:0}to{opacity:1}}'
            .'.woody-component-hero :is(.hero-title,.hero-pretitle){animation-name:baHeroFondu!important;animation-duration:.45s!important;animation-delay:0s!important}'
            .'main>.content-wrapper>.woody-component-hero.has-bgimg,main>.content-wrapper>.woody-component-hero.has-bgimg .hero-bg{background:#1b211e!important}'
            .'@media (prefers-reduced-motion:reduce){.woody-component-hero :is(.hero-title,.hero-pretitle){animation:none!important}}</style>';

        return str_ireplace('</title>', '</title>'.$bloc, $head) !== $head
            ? preg_replace('#</title>#i', '</title>'.$bloc, $head, 1)
            : $head.$bloc;
    }

    /**
     * La page s'ouvre en haut : l'en-tête prend d'emblée son apparence « haut de page »
     * (transparent sur la photo) au lieu de basculer quand le script du thème s'exécute.
     */
    private function enHautDePage(string $body): string
    {
        return preg_replace_callback('#<body\b([^>]*)\bclass\s*=\s*"([^"]*)"#i', function ($m) {
            return preg_match('#(^|\s)is-top(\s|$)#', $m[2]) ? $m[0] : '<body'.$m[1].'class="'.trim($m[2].' is-top').'"';
        }, $body, 1) ?? $body;
    }

    /** Ajoute en tête du <head> le préchargement de la première image prioritaire (le héros). */
    private function prechargerHeros(string $head, string $body): string
    {
        if (! preg_match('#<img\b[^>]*\bfetchpriority\s*=\s*["\']high["\'][^>]*>#i', $body, $im)) {
            return $head;
        }
        $attr = function (string $nom) use ($im): ?string {
            return preg_match('#\b'.$nom.'\s*=\s*"([^"]*)"#i', $im[0], $a) ? $a[1] : null;
        };
        $src = $attr('src');
        if (! $src || str_contains($head, 'rel="preload" as="image"')) {
            return $head;
        }
        $srcset = $attr('srcset');
        $mobile = $attr('data-ba-hero-mobile');
        $lien = '<link rel="preload" as="image" fetchpriority="high" href="'.$src.'"'
            .($srcset ? ' imagesrcset="'.$srcset.'" imagesizes="100vw"' : '')
            .($mobile ? ' media="(min-width: 768px)"' : '').'>';
        if ($mobile) {
            $lien .= '<link rel="preload" as="image" fetchpriority="high" href="'.$mobile.'" media="(max-width: 767.98px)">';
        }

        return preg_match('#<head\b[^>]*>#i', $head, $h, PREG_OFFSET_CAPTURE)
            ? substr($head, 0, $h[0][1] + strlen($h[0][0])).$lien.substr($head, $h[0][1] + strlen($h[0][0]))
            : $head;
    }
}
