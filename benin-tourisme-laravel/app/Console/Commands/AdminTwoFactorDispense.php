<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Dispense un compte précis (le développeur) de la double authentification :
 * il se connecte au back-office avec son seul mot de passe, même si la double
 * authentification est obligatoire pour les autres comptes.
 *
 * Volontairement réservé à la ligne de commande sur le serveur (accès SSH) :
 * personne ne peut s'accorder cette dispense depuis l'administration.
 *
 *   php artisan admin:2fa-dispense dev@exemple.com            accorde la dispense
 *   php artisan admin:2fa-dispense dev@exemple.com --retirer  la retire
 *   php artisan admin:2fa-dispense --liste                    comptes dispensés
 */
final class AdminTwoFactorDispense extends Command
{
    protected $signature = 'admin:2fa-dispense {email? : Adresse e-mail du compte} {--retirer : retire la dispense} {--liste : affiche les comptes dispensés}';

    protected $description = 'Dispense un compte du back-office de la double authentification (ou retire la dispense).';

    public function handle(): int
    {
        if ($this->option('liste')) {
            $comptes = User::query()->where('two_factor_exempt', true)->pluck('email');
            $this->line($comptes->isEmpty() ? 'Aucun compte dispensé.' : 'Comptes dispensés : '.$comptes->implode(', '));

            return self::SUCCESS;
        }

        $user = User::query()->where('email', (string) $this->argument('email'))->first();
        if (! $user) {
            $this->error('Aucun compte avec cette adresse.');

            return self::FAILURE;
        }

        $retirer = (bool) $this->option('retirer');
        $question = $retirer
            ? 'Rétablir la double authentification pour '.$user->email.' ?'
            : 'Dispenser '.$user->email.' de la double authentification ? Ce compte se connectera avec son seul mot de passe.';
        if (! $this->confirm($question, false)) {
            $this->line('Rien n’a été modifié.');

            return self::SUCCESS;
        }

        $user->forceFill(['two_factor_exempt' => ! $retirer])->save();
        Log::warning('Back-office : dispense de double authentification '.($retirer ? 'retirée' : 'accordée').' en ligne de commande', ['utilisateur' => $user->getKey()]);
        $this->info($retirer
            ? 'Dispense retirée : '.$user->email.' devra de nouveau saisir son code.'
            : 'Dispense accordée : '.$user->email.' se connecte désormais sans code. Pensez à lui donner un mot de passe long et unique.');

        return self::SUCCESS;
    }
}
