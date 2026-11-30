<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sépare le site public et l'administration quand celle-ci a son sous-domaine
 * (config admin.domain, voir config/admin.php). Sans sous-domaine, ne fait rien.
 *
 *  - sur le site public, /admin et /admin/... renvoient vers le sous-domaine ;
 *  - sur le sous-domaine, les pages du site public renvoient vers le site.
 *
 * Les pages de l'administration (Filament) n'utilisent pas ce groupe de
 * middlewares ; seules les routes « web » passent ici (site public, envoi de
 * médias de l'éditeur, Livewire).
 */
final class AdminHost
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = config('admin.domain');
        if (! is_string($admin) || $admin === '') {
            return $next($request);
        }

        $host = strtolower($request->getHost());
        $path = trim($request->getPathInfo(), '/');

        if ($host === strtolower($admin)) {
            $nom = (string) optional($request->route())->getName();
            // Livewire nomme sa route d'envoi « default.livewire.update » (ou « livewire.update »
            // si elle est personnalisée) : on la reconnaît à « livewire. » n'importe où dans le nom,
            // et à l'en-tête X-Livewire. Sans cela, les formulaires (connexion…) partaient vers le site public.
            if (str_starts_with($nom, 'admin.media.')
                || str_contains($nom, 'livewire.')
                || str_starts_with($nom, 'filament.')
                || $request->hasHeader('X-Livewire')) {
                return $next($request);
            }
            $site = rtrim((string) config('app.url'), '/');

            return redirect()->away($site.'/'.$path.($request->getQueryString() ? '?'.$request->getQueryString() : ''), 302);
        }

        if (($path === 'admin' || str_starts_with($path, 'admin/')) && ! str_starts_with($path, 'admin/media')) {
            $reste = ltrim(substr($path, 5), '/');

            return redirect()->away($request->getScheme().'://'.$admin.'/'.$reste, 301);
        }

        return $next($request);
    }
}
