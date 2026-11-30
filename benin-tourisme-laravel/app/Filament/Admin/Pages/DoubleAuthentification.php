<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages;

use App\Models\User;
use App\Support\Totp;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Log;

/**
 * « Mon compte → Double authentification » : chaque utilisateur active ici
 * les codes de Google Authenticator (ou de toute application TOTP).
 *
 * Activation : un secret est tiré et gardé en session, affiché en QR code
 * (dessiné dans le navigateur, rien n'est envoyé à un service externe) ; il
 * n'est enregistré sur le compte qu'une fois un premier code validé. Dix codes
 * de secours à usage unique sont alors affichés une seule fois.
 */
class DoubleAuthentification extends Page
{
    private const SECRET_EN_COURS = 'ba_2fa_installation';

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $slug = 'double-authentification';

    // Visible dans la barre de gauche (et dans le menu du compte, en haut à droite).
    protected static ?string $navigationLabel = 'Double authentification';

    protected static ?string $navigationGroup = 'Mon compte';

    protected static ?int $navigationSort = 90;

    public static function getNavigationBadge(): ?string
    {
        $u = \Filament\Facades\Filament::auth()->user();

        return $u instanceof User && ! $u->hasTwoFactor() ? 'À activer' : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    protected static string $view = 'filament.admin.pages.double-authentification';

    protected static ?string $title = 'Double authentification';

    /** Code saisi dans le formulaire affiché. */
    public string $code = '';

    /** Codes de secours fraîchement générés (affichés une seule fois). */
    public array $codesAffiches = [];

    public bool $installation = false;

    private function utilisateur(): User
    {
        /** @var User $u */
        $u = Filament::auth()->user();

        return $u;
    }

    public function demarrer(): void
    {
        session()->put(self::SECRET_EN_COURS, Totp::nouveauSecret());
        $this->installation = true;
        $this->code = '';
        $this->codesAffiches = [];
    }

    public function annuler(): void
    {
        session()->forget(self::SECRET_EN_COURS);
        $this->installation = false;
        $this->code = '';
    }

    public function confirmer(): void
    {
        $secret = (string) session()->get(self::SECRET_EN_COURS, '');
        $u = $this->utilisateur();
        if ($secret === '' || ! Totp::verifier($secret, $this->code, 'u'.$u->getKey())) {
            $this->addError('code', 'Code incorrect. Vérifiez que l’heure de votre téléphone est automatique, puis saisissez le code affiché.');

            return;
        }

        $codes = Totp::codesDeSecours();
        $u->forceFill([
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => $codes,
            'two_factor_confirmed_at' => now(),
        ])->save();

        session()->forget(self::SECRET_EN_COURS);
        $this->installation = false;
        $this->code = '';
        $this->codesAffiches = $codes;
        Log::info('Back-office : double authentification activée', ['utilisateur' => $u->getKey()]);
        Notification::make()->title('Double authentification activée')->success()->send();
    }

    public function regenererCodes(): void
    {
        $u = $this->utilisateur();
        if (! $this->codeActuelValide($u)) {
            return;
        }
        $codes = Totp::codesDeSecours();
        $u->forceFill(['two_factor_recovery_codes' => $codes])->save();
        $this->code = '';
        $this->codesAffiches = $codes;
        Notification::make()->title('Nouveaux codes de secours générés')->body('Les anciens ne fonctionnent plus.')->success()->send();
    }

    public function desactiver(): void
    {
        if (config('admin.two_factor_required')) {
            Notification::make()->title('La double authentification est obligatoire sur ce site')->warning()->send();

            return;
        }
        $u = $this->utilisateur();
        if (! $this->codeActuelValide($u)) {
            return;
        }
        $u->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();
        $this->code = '';
        $this->codesAffiches = [];
        Log::warning('Back-office : double authentification désactivée', ['utilisateur' => $u->getKey()]);
        Notification::make()->title('Double authentification désactivée')->warning()->send();
    }

    private function codeActuelValide(User $u): bool
    {
        $ok = Totp::verifier((string) $u->two_factor_secret, $this->code, 'u'.$u->getKey());
        if (! $ok) {
            $this->addError('code', 'Saisissez le code actuel de votre application pour confirmer.');
        }

        return $ok;
    }

    /** @return array<string, mixed> */
    protected function getViewData(): array
    {
        $u = $this->utilisateur();
        $secret = $this->installation ? (string) session()->get(self::SECRET_EN_COURS, '') : '';

        return [
            'actif' => $u->hasTwoFactor(),
            'depuis' => $u->two_factor_confirmed_at,
            'restants' => count((array) ($u->two_factor_recovery_codes ?? [])),
            'secret' => $secret,
            'secretLisible' => trim(chunk_split($secret, 4, ' ')),
            'uri' => $secret !== '' ? Totp::uri($secret, (string) $u->email, 'Bonne Arrivée') : '',
            'obligatoire' => (bool) config('admin.two_factor_required'),
        ];
    }
}
