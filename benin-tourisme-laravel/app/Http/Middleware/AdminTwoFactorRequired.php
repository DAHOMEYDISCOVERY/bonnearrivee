<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Filament\Admin\Pages\DoubleAuthentification;
use App\Models\User;
use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Double authentification obligatoire (ADMIN_2FA_OBLIGATOIRE=true) : un compte
 * connecté qui ne l'a pas encore activée ne peut ouvrir que la page
 * « Double authentification » (et se déconnecter) tant qu'il ne l'a pas fait.
 */
final class AdminTwoFactorRequired
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('admin.two_factor_required')) {
            return $next($request);
        }

        $user = Filament::auth()->user();
        if (! $user instanceof User || $user->hasTwoFactor() || $user->isTwoFactorExempt()) {
            return $next($request);
        }

        $route = (string) $request->route()?->getName();
        if (str_ends_with($route, '.pages.double-authentification') || str_ends_with($route, '.auth.logout')) {
            return $next($request);
        }

        return redirect()->to(DoubleAuthentification::getUrl())
            ->with('ba_admin_notice', 'Activez la double authentification pour continuer.');
    }
}
