<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cache des pages côté serveur.
 *
 * Le site est éditorial : une page vue par un visiteur est la même pour le
 * suivant. La page finale (référencement, textes du back-office et mise en forme
 * appliqués) est gardée quelques minutes et resservie telle quelle, sans
 * recalcul. Seule la réécriture des liens dans la langue (SetLocale, en amont)
 * est refaite.
 *
 * Ne sont jamais mis en cache : les requêtes autres que GET/HEAD, les adresses
 * avec paramètres (recherche, retour de la lettre…), les zones d'administration
 * et de commande, les réponses autres qu'une page HTML 200.
 *
 * Toute modification enregistrée au back-office vide le cache (nouvelle
 * « version », voir AppServiceProvider), et le déploiement le vide aussi
 * (php artisan optimize:clear).
 *
 * Réglage : BA_PAGE_CACHE (actif par défaut en production), BA_PAGE_CACHE_TTL
 * en secondes (600 par défaut), BA_PAGE_CACHE_STORE (magasin, « file » par défaut).
 */
final class PageCache
{
    private const VERSION = 'ba_page_cache:version';

    /** Débuts de chemins jamais mis en cache. */
    private const EXCLUS = [
        '/admin', '/livewire', '/filament', '/recherche', '/lettre', '/langue',
        '/restaurants', '/mes-restos', '/api', '/up', '/storage', '/build', '/pub', '/espace',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->eligible($request)) {
            return $next($request);
        }

        $cle = $this->cle($request);
        try {
            $page = self::store()->get($cle);
        } catch (\Throwable) {
            $page = null;
        }

        if (is_array($page) && isset($page['html'])) {
            return new Response((string) $page['html'], 200, [
                'Content-Type' => (string) ($page['type'] ?? 'text/html; charset=UTF-8'),
                'X-BA-Cache' => 'HIT',
            ]);
        }

        $response = $next($request);

        if ($this->stockable($response)) {
            try {
                self::store()->put($cle, [
                    'html' => (string) $response->getContent(),
                    'type' => (string) $response->headers->get('Content-Type', 'text/html; charset=UTF-8'),
                ], (int) config('page_cache.ttl', 600));
                $response->headers->set('X-BA-Cache', 'MISS');
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $response;
    }

    /** Vide le cache des pages (nouvelle version des clés). */
    public static function invalider(): void
    {
        try {
            self::store()->forever(self::VERSION, (int) self::store()->get(self::VERSION, 1) + 1);
        } catch (\Throwable) {
            // Cache indisponible : rien à vider.
        }
    }

    /** Magasin du cache des pages : fichiers par défaut (lecture rapide des pages entières). */
    private static function store(): Repository
    {
        return Cache::store((string) config('page_cache.store', 'file'));
    }

    private function eligible(Request $request): bool
    {
        if (! config('page_cache.actif', false)) {
            return false;
        }
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return false;
        }
        if ($request->getQueryString() !== null && $request->getQueryString() !== '') {
            return false;
        }
        $chemin = '/'.ltrim($request->getPathInfo(), '/');
        foreach (self::EXCLUS as $exclu) {
            if ($chemin === $exclu || str_starts_with($chemin, $exclu.'/')) {
                return false;
            }
        }
        if (preg_match('#\.[a-z0-9]{2,5}$#i', $chemin)) {
            return false; // fichier
        }
        // Administrateur connecté avec « se souvenir de moi » : pages fraîches.
        foreach (array_keys($request->cookies->all()) as $nom) {
            if (str_starts_with((string) $nom, 'remember_')) {
                return false;
            }
        }

        return true;
    }

    private function stockable(Response $response): bool
    {
        if ($response->getStatusCode() !== 200) {
            return false;
        }
        $type = (string) $response->headers->get('Content-Type', '');
        if ($type !== '' && ! str_contains($type, 'text/html')) {
            return false;
        }
        $cc = strtolower((string) $response->headers->get('Cache-Control', ''));
        if (str_contains($cc, 'no-store')) {
            return false;
        }
        $html = (string) $response->getContent();

        return $html !== '' && stripos($html, '</html>') !== false;
    }

    private function cle(Request $request): string
    {
        try {
            $version = (int) self::store()->get(self::VERSION, 1);
        } catch (\Throwable) {
            $version = 1;
        }

        // Chaque déploiement (php artisan optimize régénère la configuration en
        // cache) repart d'un cache vide.
        $config = base_path('bootstrap/cache/config.php');
        $deploiement = is_file($config) ? (int) filemtime($config) : 0;

        return 'ba_page:'.$version.'.'.$deploiement.':'.app()->getLocale().':'.sha1(strtolower($request->getHost()).'|'.$request->getPathInfo());
    }
}
