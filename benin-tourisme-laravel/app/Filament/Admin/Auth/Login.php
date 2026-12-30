<?php

declare(strict_types=1);

namespace App\Filament\Admin\Auth;

use App\Models\User;
use App\Support\Totp;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use Filament\Models\Contracts\FilamentUser;
use Filament\Notifications\Notification;
use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

/**
 * Page de connexion du back-office, aux couleurs du site.
 *
 * Même formulaire, même contrôle que la page Filament d'origine (limite de
 * cinq essais par minute, « Se souvenir de moi », redirection vers la page
 * demandée) : seule la présentation change — photo du Bénin d'un côté,
 * formulaire de l'autre, textes en français.
 *
 * Double authentification : si le compte l'a activée, le mot de passe ne
 * suffit pas. La session n'est ouverte qu'après la saisie du code à 6 chiffres
 * de l'application (Google Authenticator…) ou d'un code de secours. Entre les
 * deux étapes, seul l'identifiant du compte est gardé en session, 5 minutes.
 */
class Login extends BaseLogin
{
    private const EN_ATTENTE = 'ba_2fa_en_attente';

    private const DELAI = 300;

    protected static string $layout = 'filament.admin.auth.layout';

    protected static string $view = 'filament.admin.auth.login';

    public bool $etapeCode = false;

    public function authenticate(): ?LoginResponse
    {
        try {
            $this->rateLimit(5);
        } catch (TooManyRequestsException $exception) {
            $this->getRateLimitedNotification($exception)?->send();

            return null;
        }

        return $this->etapeCode ? $this->verifierCode() : $this->verifierMotDePasse();
    }

    private function verifierMotDePasse(): ?LoginResponse
    {
        $data = $this->form->getState();
        $identifiants = $this->getCredentialsFromFormData($data);
        $garde = Filament::auth();
        $fournisseur = $garde->getProvider();

        $user = $fournisseur->retrieveByCredentials($identifiants);
        if (! $user || ! $fournisseur->validateCredentials($user, $identifiants)) {
            $this->throwFailureValidationException();
        }
        if ($user instanceof FilamentUser && ! $user->canAccessPanel(Filament::getCurrentPanel())) {
            $this->throwFailureValidationException();
        }

        if ($user instanceof User && $user->isTwoFactorExempt()) {
            // Compte dispensé (développeur) : connexion avec le seul mot de passe, tracée dans le journal.
            Log::notice('Back-office : connexion sans double authentification (compte dispensé)', ['utilisateur' => $user->getKey(), 'ip' => request()->ip()]);
        } elseif ($user instanceof User && $user->hasTwoFactor()) {
            session()->put(self::EN_ATTENTE, [
                'id' => $user->getAuthIdentifier(),
                'remember' => (bool) ($data['remember'] ?? false),
                'at' => time(),
            ]);
            $this->etapeCode = true;
            $this->rebatir();

            return null;
        }

        $garde->login($user, (bool) ($data['remember'] ?? false));
        session()->regenerate();

        return app(LoginResponse::class);
    }

    private function verifierCode(): ?LoginResponse
    {
        $attente = session()->get(self::EN_ATTENTE);
        $user = is_array($attente) && (time() - (int) ($attente['at'] ?? 0)) <= self::DELAI
            ? User::query()->find($attente['id'] ?? null)
            : null;

        if (! $user instanceof User || ! $user->hasTwoFactor()) {
            $this->recommencer();
            Notification::make()->title('Délai dépassé')->body('Reprenez la connexion depuis le début.')->warning()->send();

            return null;
        }

        $saisi = trim((string) ($this->form->getState()['code'] ?? ''));
        $chiffres = preg_replace('/\D/', '', $saisi) ?? '';
        $valide = strlen($chiffres) === Totp::CHIFFRES && $chiffres === preg_replace('/\s/', '', $saisi)
            ? Totp::verifier((string) $user->two_factor_secret, $chiffres, 'u'.$user->getKey())
            : $user->useRecoveryCode($saisi);

        if (! $valide) {
            Log::notice('Back-office : code de double authentification refusé', ['utilisateur' => $user->getKey(), 'ip' => request()->ip()]);

            throw ValidationException::withMessages([
                'data.code' => 'Code incorrect ou expiré. Vérifiez l’heure de votre téléphone et réessayez.',
            ]);
        }

        session()->forget(self::EN_ATTENTE);
        Filament::auth()->login($user, (bool) ($attente['remember'] ?? false));
        session()->regenerate();

        return app(LoginResponse::class);
    }

    /** Revient au formulaire e-mail + mot de passe. */
    public function recommencer(): void
    {
        session()->forget(self::EN_ATTENTE);
        $this->etapeCode = false;
        $this->resetErrorBag();
        $this->rebatir();
    }

    /** Reconstruit le formulaire et ses boutons après un changement d'étape. */
    private function rebatir(): void
    {
        $this->cacheForms();
        $this->cachedFormActions = [];
        $this->cacheFormActions();
        $this->form->fill();
    }

    /** @return array<int | string, string | Form> */
    protected function getForms(): array
    {
        $champs = $this->etapeCode
            ? [$this->getCodeFormComponent()]
            : [$this->getEmailFormComponent(), $this->getPasswordFormComponent(), $this->getRememberFormComponent()];

        return [
            'form' => $this->form($this->makeForm()->schema($champs)->statePath('data')),
        ];
    }

    protected function getCodeFormComponent(): Component
    {
        return TextInput::make('code')
            ->label('Code de vérification')
            ->helperText('Code à 6 chiffres de votre application, ou un code de secours (XXXX-XXXX).')
            ->required()
            ->autofocus()
            ->autocomplete('one-time-code')
            ->extraInputAttributes(['inputmode' => 'text', 'tabindex' => 1, 'maxlength' => 12]);
    }

    protected function getFormActions(): array
    {
        if (! $this->etapeCode) {
            return [$this->getAuthenticateFormAction()];
        }

        return [
            Action::make('authenticate')->label('Vérifier et se connecter')->submit('authenticate'),
            Action::make('recommencer')->label('Utiliser un autre compte')->link()->color('gray')->action('recommencer'),
        ];
    }

    public function getTitle(): string | Htmlable
    {
        return 'Connexion';
    }

    public function getHeading(): string | Htmlable
    {
        return $this->etapeCode ? 'Vérification en deux étapes' : 'Espace d’administration';
    }

    public function getSubheading(): string | Htmlable | null
    {
        return $this->etapeCode
            ? 'Ouvrez votre application d’authentification et saisissez le code affiché pour Bonne Arrivée.'
            : null;
    }

    public function hasLogo(): bool
    {
        return false;
    }
}
