<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Scripts chargés seulement quand la page en a l'usage.
 *
 * Le thème déclare sur toutes les pages des bibliothèques qui ne servent qu'à
 * quelques composants : lecteur vidéo (Plyr), dates des réservations et des
 * agendas (Moment), curseurs de filtres (noUiSlider). Quand la page ne contient
 * aucun de ces composants, la balise <script> correspondante est retirée :
 * moins de JavaScript à télécharger et à analyser, surtout sur mobile.
 *
 * Sur les fiches offre, le démarrage Angular hérité du thème n'est chargé que si
 * Angular l'est aussi (seul, il provoquait l'erreur « angular is not defined »),
 * et reCAPTCHA, Google JSAPI et Highcharts seulement si un formulaire ou un
 * graphique les utilise.
 *
 * Les bibliothèques appelées dès le démarrage du script principal du thème
 * (jQuery, Flatpickr, Swiper, lazysizes, iFrameResize) restent toujours chargées.
 */
final class AllegerScripts
{
    /**
     * Bibliothèque => [motif de ses balises <script>, indices d'usage dans la page].
     *
     * @var array<string, array{0: string, 1: list<string>}>
     */
    private const A_LA_DEMANDE = [
        'plyr' => ['#<script\b[^>]*\bsrc="[^"]*/plyr/dist/plyr\.min\.js[^"]*"[^>]*>\s*</script>#i', ['plyr', '<video', 'data-video', 'youtube.com/embed', 'player.vimeo', 'dailymotion']],
        // Moment et sa traduction française (qui a besoin de Moment) vont ensemble.
        'moment' => ['#<script\b[^>]*\bsrc="[^"]*/moment/(?:min/moment\.min|locale/fr)\.js[^"]*"[^>]*>\s*</script>#i', ['highlight-item-date', 'bookblock', 'moment(']],
        // Démarrage et configuration d'un module Angular du thème d'origine (fiches
        // offre) : sans la bibliothèque Angular sur la page, ils s'arrêtent en erreur.
        'angular' => ['#<script\b[^>]*\bsrc="[^"]*/(?:angular-config\.min|ng_init\.min)\.js[^"]*"[^>]*>\s*</script>#i', ['angular.min.js', 'angular.js"', 'ng-app']],
        // Fiches offre : reCAPTCHA (≈ 850 Ko chargés depuis Google), Google JSAPI et
        // Highcharts déclarés sans formulaire ni graphique sur la page.
        'recaptcha' => ['#<script\b[^>]*\bsrc="https://www\.google\.com/recaptcha/api\.js[^"]*"[^>]*>\s*</script>#i', ['g-recaptcha', 'grecaptcha', 'data-sitekey']],
        'jsapi' => ['#<script\b[^>]*\bsrc="https://www\.google\.com/jsapi[^"]*"[^>]*>\s*</script>#i', ['google.load', 'google.charts', 'google.visualization']],
        'highcharts' => ['#<script\b[^>]*\bsrc="[^"]*/lib/custom/highcharts\.min\.js[^"]*"[^>]*>\s*</script>#i', ['highcharts.chart(', 'highcharts.stockchart(', 'highcharts.mapchart(', 'highcharts-container', 'data-highcharts', 'woody-component-chart']],
        'nouislider' => ['#<script\b[^>]*\bsrc="[^"]*/nouislider\.min\.js[^"]*"[^>]*>\s*</script>#i', ['rangeslider', 'nouislider']],
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            if ($response instanceof StreamedResponse || $response instanceof BinaryFileResponse) {
                return $response;
            }
            $type = (string) $response->headers->get('Content-Type', '');
            if ($type !== '' && ! str_contains($type, 'text/html')) {
                return $response;
            }
            $html = (string) $response->getContent();
            if (stripos($html, '</html>') === false) {
                return $response;
            }

            $modifie = false;
            foreach (self::A_LA_DEMANDE as [$motif, $indices]) {
                if (! preg_match_all($motif, $html, $m)) {
                    continue;
                }
                // Page sans les balises du script : y a-t-il un usage du composant ?
                $reste = strtolower(str_replace($m[0], '', $html));
                $utilise = false;
                foreach ($indices as $indice) {
                    if (str_contains($reste, strtolower($indice))) {
                        $utilise = true;
                        break;
                    }
                }
                if (! $utilise) {
                    $html = str_replace($m[0], '', $html);
                    $modifie = true;
                }
            }

            if ($modifie) {
                $response->setContent($html);
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return $response;
    }
}
