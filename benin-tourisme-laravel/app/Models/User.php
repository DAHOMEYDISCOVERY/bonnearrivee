<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Role nominatifs stockes en base (colonne `role`). */
    public const ROLE_ADMIN  = 'admin';
    public const ROLE_EDITOR = 'editor';
    public const ROLE_VIEWER = 'viewer';

    public const ROLES = [
        self::ROLE_ADMIN  => 'Administrateur (acces total)',
        self::ROLE_EDITOR => 'Editeur (pages du site uniquement)',
        self::ROLE_VIEWER => 'Lecteur (lecture seule)',
    ];

    /**
     * Autorise tout compte ayant un role connu a acceder au panel.
     * Un compte sans role ou avec un role inconnu est refuse (403).
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return in_array($this->role, array_keys(self::ROLES), true);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isEditor(): bool
    {
        return $this->role === self::ROLE_EDITOR || $this->isAdmin();
    }

    public function isViewer(): bool
    {
        return $this->role === self::ROLE_VIEWER;
    }

    /**
     * Compte dispensé de double authentification (le développeur) : accordé uniquement
     * en ligne de commande sur le serveur, voir AdminTwoFactorDispense.
     */
    public function isTwoFactorExempt(): bool
    {
        return (bool) ($this->two_factor_exempt ?? false);
    }

    /** Double authentification activée et confirmée par un premier code. */
    public function hasTwoFactor(): bool
    {
        return $this->two_factor_confirmed_at !== null && filled($this->two_factor_secret);
    }

    /**
     * Consomme un code de secours (usage unique). Renvoie true s'il était valide.
     */
    public function useRecoveryCode(string $saisi): bool
    {
        $saisi = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $saisi) ?? '');
        if ($saisi === '') {
            return false;
        }
        $codes = (array) ($this->two_factor_recovery_codes ?? []);
        foreach ($codes as $i => $code) {
            if (hash_equals(str_replace('-', '', (string) $code), $saisi)) {
                unset($codes[$i]);
                $this->forceFill(['two_factor_recovery_codes' => array_values($codes)])->save();

                return true;
            }
        }

        return false;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
            'two_factor_confirmed_at' => 'datetime',
            'two_factor_exempt' => 'boolean',
        ];
    }
}
