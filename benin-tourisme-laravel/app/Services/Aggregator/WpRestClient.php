<?php

declare(strict_types=1);

namespace App\Services\Aggregator;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Client HTTP mutualisé pour les APIs WordPress REST des sites externes.
 *
 * Politique choisie : le portail doit rester debout même si un site
 * externe est lent ou indisponible. Chaque appel a un timeout court,
 * un cache long, et un fallback silencieux (tableau vide) plutôt qu'une
 * exception qui casserait la page hôte.
 *
 * Pattern de cache : « stale-while-revalidate ».
 *   - Réponse en cache et jeune  → renvoyée telle quelle
 *   - Réponse en cache mais expirée → renvoyée quand même, ET rafraîchie en
 *     tâche de fond après que la réponse du client soit envoyée
 *     (fastcgi_finish_request). Aucun visiteur ne subit d'attente.
 *   - Pas de réponse en cache → appel synchrone (premier chargement post-deploy)
 */
final class WpRestClient
{
    private const TIMEOUT     = 12;      // secondes — laisser le temps aux réponses _embed
    private const FRESH_FOR   = 21600;   // 6 h — au-delà, on tente un refresh en arrière-plan
    private const STORE_FOR   = 604800;  // 7 j  — durée maximale de conservation du dernier bon résultat
    private const CONNECT_TIMEOUT = 4;   // secondes — un hôte injoignable est abandonné vite
    private const FAILED_FOR  = 600;     // 10 min — après un échec sans cache, on ne retente pas à chaque visite

    public function __construct(
        private readonly string $baseUrl,
        private readonly ?string $consumerKey = null,
        private readonly ?string $consumerSecret = null,
        private readonly bool $verifySsl = true,
    ) {
    }

    /**
     * Magasin de cache des sources externes. Il est séparé du cache général
     * pour que `php artisan cache:clear` / `optimize:clear` (lancés à chaque
     * déploiement) ne vident pas les dernières réponses connues : sinon le
     * premier visiteur de chaque page attend l'appel réseau (jusqu'à 12 s).
     */
    private static function cache(): Repository
    {
        if (app()->environment('testing') || ! is_array(config('cache.stores.aggregator'))) {
            return Cache::store();
        }

        return Cache::store('aggregator');
    }

    /** Temps réseau (secondes) qu'un affichage de page peut consacrer aux pages publiques des sources. */
    private static float $budgetPages = 3.0;

    /** Lève la limite de temps (commande aggregator:warm, hors affichage de page). */
    public static function sansLimiteDeTemps(): void
    {
        self::$budgetPages = INF;
        self::$budgetImages = INF;
    }

    /**
     * Donnée tirée d'une page publique d'un site source, en cache « stale-while-revalidate ».
     *
     *  - en cache et récente → renvoyée telle quelle ;
     *  - en cache mais ancienne → renvoyée, puis rafraîchie après l'envoi de la réponse (PHP-FPM)
     *    ou par `php artisan aggregator:warm` ;
     *  - absente → calculée tout de suite, dans la limite du budget de temps de la requête ;
     *    au-delà, null (le bloc affiche ce qui est déjà prêt, les visites suivantes complètent).
     *
     * @template T
     * @param  callable(): (T|null)  $produire
     * @return T|null
     */
    public function memoire(string $cle, int $fraisPendant, callable $produire, bool $forcer = false): mixed
    {
        $cle = 'agg:src:' . $cle;
        $data = self::cache()->get($cle);
        $fraisJusqua = (int) self::cache()->get($cle . ':fresh_until', 0);

        if ($data !== null && ! $forcer) {
            if (time() >= $fraisJusqua) {
                $this->rafraichirPlusTard($cle, $fraisPendant, $produire);
            }

            return $data;
        }
        if (! $forcer && (self::cache()->has($cle . ':failed') || self::$budgetPages <= 0)) {
            return $data;
        }

        return $this->produireEtStocker($cle, $fraisPendant, $produire) ?? $data;
    }

    /** Corps d'une page publique (HTML, XML), null en cas d'échec. */
    public function texte(string $url): ?string
    {
        try {
            $response = Http::timeout(self::TIMEOUT)->connectTimeout(self::CONNECT_TIMEOUT)
                ->withUserAgent('BonneArriveePortal/1.0 (+https://bonnearrivee.bj)')
                ->withOptions(['verify' => $this->verifySsl])
                ->get($url);

            return $response->successful() ? $response->body() : null;
        } catch (Throwable $e) {
            Log::info('Aggregator: page injoignable', ['url' => $url, 'msg' => $e->getMessage()]);

            return null;
        }
    }

    private function produireEtStocker(string $cle, int $fraisPendant, callable $produire): mixed
    {
        $debut = microtime(true);
        try {
            $valeur = $produire();
        } catch (Throwable $e) {
            Log::warning('Aggregator: lecture impossible', ['cle' => $cle, 'msg' => $e->getMessage()]);
            $valeur = null;
        }
        self::$budgetPages -= microtime(true) - $debut;

        if ($valeur === null) {
            self::cache()->put($cle . ':failed', 1, 1800);

            return null;
        }
        self::cache()->put($cle, $valeur, 60 * 86400);
        self::cache()->put($cle . ':fresh_until', time() + $fraisPendant, 60 * 86400);
        self::cache()->forget($cle . ':failed');

        return $valeur;
    }

    private function rafraichirPlusTard(string $cle, int $fraisPendant, callable $produire): void
    {
        static $programmes = 0;
        if (! function_exists('fastcgi_finish_request') || $programmes >= 12 || self::cache()->get($cle . ':refreshing')) {
            return;
        }
        $programmes++;
        self::cache()->put($cle . ':refreshing', 1, 60);
        register_shutdown_function(function () use ($cle, $fraisPendant, $produire): void {
            fastcgi_finish_request();
            try {
                self::$budgetPages = 20.0;
                $this->produireEtStocker($cle, $fraisPendant, $produire);
            } finally {
                self::cache()->forget($cle . ':refreshing');
            }
        });
    }

    /** Temps total (secondes) qu'une requête de page peut consacrer à retrouver des images. */
    private static float $budgetImages = 4.0;

    /**
     * Image de partage (og:image) d'une page du site source, mise en cache 7 jours.
     *
     * Sert quand une ancienne adresse d'image ne répond plus (Dahomey Discovery a quitté
     * WordPress : les fichiers /wp-content/uploads/ renvoient 404, mais chaque fiche publie
     * sa nouvelle image dans ses balises Open Graph). Délai court, budget limité par page et
     * échec mémorisé un jour : un visiteur n'attend jamais plus de quelques secondes, et les
     * suivants profitent du cache.
     */
    public function ogImage(string $pageUrl): ?string
    {
        $key = 'agg:og:' . md5($pageUrl);
        $cached = self::cache()->get($key);
        if (is_string($cached)) {
            return $cached !== '' ? $cached : null;
        }
        if (self::$budgetImages <= 0) {
            return null;
        }

        $debut = microtime(true);
        $image = null;
        try {
            $response = Http::timeout(4)->connectTimeout(3)
                ->withUserAgent('BonneArriveePortal/1.0 (+https://bonnearrivee.bj)')
                ->withOptions(['verify' => $this->verifySsl])
                ->get($pageUrl);
            if ($response->successful()
                && preg_match('/<meta[^>]+property=["\']og:image["\'][^>]+content=["\']([^"\']+)["\']/i', $response->body(), $m)) {
                $image = html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }
        } catch (Throwable $e) {
            Log::info('Aggregator: image introuvable', ['url' => $pageUrl, 'msg' => $e->getMessage()]);
        }
        self::$budgetImages -= microtime(true) - $debut;

        self::cache()->put($key, $image ?? '', $image ? self::STORE_FOR : 86400);

        return $image;
    }

    /**
     * Retourne le JSON décodé, tableau vide en cas d'échec ou d'absence.
     *
     * @param  array<string, scalar|null>  $query
     * @return array<int, array<string, mixed>>
     */
    public function get(string $path, array $query = []): array
    {
        $cacheKey = 'agg:' . md5($this->baseUrl . '|' . $path . '|' . http_build_query($query));
        $stampKey = $cacheKey . ':fresh_until';

        $data       = self::cache()->get($cacheKey);
        $freshUntil = (int) self::cache()->get($stampKey, 0);
        $now        = time();

        // Cas nominal : on a de la donnée en cache.
        if (is_array($data)) {
            // Jeune → retour immédiat, rien à faire.
            if ($now < $freshUntil) {
                return $data;
            }

            // Stale : on retourne le vieux cache TOUT DE SUITE et on déclenche
            // le refresh en tâche de fond, après avoir clôturé la réponse HTTP.
            $this->scheduleBackgroundRefresh($cacheKey, $stampKey, $path, $query);

            return $data;
        }

        // Échec récent sans donnée en cache : on ne refait pas attendre chaque
        // visiteur (jusqu'à TIMEOUT secondes par bloc) ; nouvel essai après
        // FAILED_FOR secondes.
        if (self::cache()->has($cacheKey . ':failed')) {
            return [];
        }

        // Premier chargement : on paie l'appel synchrone une seule fois.
        return $this->fetchAndStore($cacheKey, $stampKey, $path, $query);
    }

    /**
     * Effectue l'appel HTTP et stocke le résultat en cache long.
     * En cas d'échec, on ne touche pas au cache existant : la version
     * précédente reste servie plutôt qu'un tableau vide.
     *
     * @param  array<string, scalar|null>  $query
     * @return array<int, array<string, mixed>>
     */
    private function fetchAndStore(string $cacheKey, string $stampKey, string $path, array $query): array
    {
        $url = rtrim($this->baseUrl, '/') . '/' . ltrim($path, '/');

        try {
            $request = Http::timeout(self::TIMEOUT)
                ->connectTimeout(self::CONNECT_TIMEOUT)
                ->acceptJson()
                ->withUserAgent('BonneArriveePortal/1.0 (+https://bonnearrivee.bj)')
                ->withOptions(['verify' => $this->verifySsl]);

            if ($this->consumerKey && $this->consumerSecret) {
                $request = $request->withBasicAuth($this->consumerKey, $this->consumerSecret);
            }

            $response = $request->get($url, $query);

            if (! $response->successful()) {
                Log::warning('Aggregator: réponse non-2xx', ['url' => $url, 'status' => $response->status()]);

                return $this->lastGoodOrMarkFailed($cacheKey); // conserve le dernier bon résultat
            }

            $json = $response->json();
            $data = is_array($json) ? $json : [];

            self::cache()->put($cacheKey, $data, self::STORE_FOR);
            self::cache()->put($stampKey, time() + self::FRESH_FOR, self::STORE_FOR);
            self::cache()->forget($cacheKey . ':failed');

            return $data;
        } catch (ConnectionException $e) {
            Log::info('Aggregator: source injoignable', ['url' => $url, 'msg' => $e->getMessage()]);

            return $this->lastGoodOrMarkFailed($cacheKey);
        } catch (Throwable $e) {
            Log::warning('Aggregator: erreur imprévue', ['url' => $url, 'msg' => $e->getMessage()]);

            return $this->lastGoodOrMarkFailed($cacheKey);
        }
    }

    /**
     * Après un échec : renvoie le dernier bon résultat s'il existe ; sinon
     * mémorise l'échec quelques minutes pour que les visites suivantes ne
     * subissent pas le même délai.
     *
     * @return array<int, array<string, mixed>>
     */
    private function lastGoodOrMarkFailed(string $cacheKey): array
    {
        $data = self::cache()->get($cacheKey);
        if (is_array($data)) {
            return $data;
        }

        self::cache()->put($cacheKey . ':failed', 1, self::FAILED_FOR);

        return [];
    }

    /**
     * Programme un refresh du cache après la clôture de la réponse HTTP.
     *
     * Ne fonctionne réellement qu'avec les SAPI qui supportent
     * `fastcgi_finish_request` (PHP-FPM). Sur Apache mod_php ou
     * `artisan serve` (built-in PHP server), cette fonction n'existe pas —
     * un refresh en `register_shutdown_function` s'exécuterait alors AVANT
     * l'envoi de la réponse, transformant chaque expiration stale en
     * blocage de 3-6 s pour le visiteur. Dans ces cas, on préfère servir
     * le stale indéfiniment et déléguer le refresh à `php artisan
     * aggregator:warm` (lancé manuellement ou par cron/scheduler).
     *
     * @param  array<string, scalar|null>  $query
     */
    private function scheduleBackgroundRefresh(string $cacheKey, string $stampKey, string $path, array $query): void
    {
        // Environnement sans finish_request : on ne tente rien pour ne pas
        // bloquer le visiteur. Le stale reste servi jusqu'au prochain warm.
        if (! function_exists('fastcgi_finish_request')) {
            return;
        }

        // Verrou anti-concurrence : un seul refresh à la fois, 30 s max.
        $lockKey = $cacheKey . ':refreshing';
        if (self::cache()->get($lockKey)) {
            return;
        }
        self::cache()->put($lockKey, 1, 30);

        register_shutdown_function(function () use ($cacheKey, $stampKey, $lockKey, $path, $query): void {
            fastcgi_finish_request();
            try {
                $this->fetchAndStore($cacheKey, $stampKey, $path, $query);
            } finally {
                self::cache()->forget($lockKey);
            }
        });
    }
}
