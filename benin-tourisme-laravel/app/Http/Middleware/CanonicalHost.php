<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Une seule adresse par page pour les moteurs de recherche (production uniquement) :
 *
 *  - http://bonnearrivee.bj/…      → 301 https://bonnearrivee.bj/…
 *  - http(s)://www.bonnearrivee.bj/… → 301 https://bonnearrivee.bj/…
 *  - gestion.bonnearrivee.bj : http → https, et en-tête « X-Robots-Tag: noindex »
 *    pour que l'administration n'apparaisse jamais dans les résultats.
 *
 * Le domaine officiel est celui de APP_URL. Seules les lectures (GET, HEAD) sont
 * redirigées ; un envoi de formulaire n'est jamais perdu.
 */
final class CanonicalHost
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! app()->environment('production')) {
            return $next($request);
        }

        $officiel = parse_url((string) config('app.url'));
        $apex = strtolower((string) ($officiel['host'] ?? ''));
        $https = ($officiel['scheme'] ?? '') === 'https';
        if ($apex === '' || $apex === 'localhost' || filter_var($apex, FILTER_VALIDATE_IP)) {
            return $next($request);
        }

        $host = strtolower($request->getHost());
        $lecture = $request->isMethod('GET') || $request->isMethod('HEAD');
        $admin = strtolower((string) config('admin.domain'));

        if ($admin !== '' && $host === $admin) {
            if ($lecture && $https && ! $request->isSecure()) {
                return redirect()->away('https://'.$admin.$request->getRequestUri(), 301);
            }
            $response = $next($request);
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

            return $response;
        }

        $surWww = $host === 'www.'.$apex;
        $enClair = $host === $apex && $https && ! $request->isSecure();
        if ($lecture && ($surWww || $enClair)) {
            return redirect()->away(($https ? 'https' : 'http').'://'.$apex.$request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
