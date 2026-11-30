<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Dépannage : retire la double authentification d'un compte (téléphone perdu
 * et plus de codes de secours). L'utilisateur se reconnecte avec son seul mot
 * de passe puis la réactive depuis « Double authentification ».
 */
final class AdminTwoFactorReset extends Command
{
    protected $signature = 'admin:2fa-reset {email : Adresse e-mail du compte}';

    protected $description = 'Désactive la double authentification d\'un compte du back-office (téléphone perdu).';

    public function handle(): int
    {
        $user = User::query()->where('email', (string) $this->argument('email'))->first();
        if (! $user) {
            $this->error('Aucun compte avec cette adresse.');

            return self::FAILURE;
        }
        if (! $this->confirm('Désactiver la double authentification de '.$user->email.' ?', false)) {
            $this->line('Rien n\'a été modifié.');

            return self::SUCCESS;
        }
        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();
        Log::warning('Back-office : double authentification réinitialisée en ligne de commande', ['utilisateur' => $user->getKey()]);
        $this->info('Double authentification désactivée pour '.$user->email.'.');

        return self::SUCCESS;
    }
}
