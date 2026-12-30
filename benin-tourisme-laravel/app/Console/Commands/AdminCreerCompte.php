<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Crée (ou met à jour) un compte du back-office depuis le serveur.
 * Le mot de passe est demandé à l'écran, sans s'afficher : il n'apparaît ni dans
 * l'historique du terminal ni dans les journaux.
 *
 *   php artisan admin:creer-compte dev@bonnearrivee.bj --nom="Développeur" --role=admin --dispense-2fa
 */
final class AdminCreerCompte extends Command
{
    protected $signature = 'admin:creer-compte {email : Adresse e-mail du compte}
        {--nom= : Nom affiché (par défaut : la partie avant @)}
        {--role=admin : admin, editor ou viewer}
        {--dispense-2fa : connexion avec le seul mot de passe, sans code de double authentification}';

    protected $description = 'Crée ou met à jour un compte du back-office (mot de passe saisi sans affichage).';

    public function handle(): int
    {
        $email = mb_strtolower(trim((string) $this->argument('email')));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Adresse e-mail invalide.');

            return self::FAILURE;
        }
        $role = (string) $this->option('role');
        if (! array_key_exists($role, User::ROLES)) {
            $this->error('Rôle inconnu. Choix possibles : '.implode(', ', array_keys(User::ROLES)).'.');

            return self::FAILURE;
        }

        $existant = User::query()->where('email', $email)->first();
        if ($existant && ! $this->confirm('Le compte '.$email.' existe déjà. Mettre à jour son mot de passe et son rôle ?', false)) {
            $this->line('Rien n’a été modifié.');

            return self::SUCCESS;
        }

        $mdp = (string) $this->secret('Mot de passe (il ne s’affiche pas pendant la saisie)');
        if (mb_strlen($mdp) < 10) {
            $this->error('Mot de passe trop court : 10 caractères au minimum.');

            return self::FAILURE;
        }
        if ($mdp !== (string) $this->secret('Confirmez le mot de passe')) {
            $this->error('Les deux saisies ne correspondent pas. Rien n’a été modifié.');

            return self::FAILURE;
        }

        $user = $existant ?? new User();
        $user->forceFill([
            'name' => (string) ($this->option('nom') ?: ($existant->name ?? strstr($email, '@', true))),
            'email' => $email,
            'password' => $mdp,
            'role' => $role,
            'two_factor_exempt' => (bool) $this->option('dispense-2fa'),
        ])->save();

        Log::warning('Back-office : compte '.($existant ? 'mis à jour' : 'créé').' en ligne de commande', [
            'utilisateur' => $user->getKey(), 'role' => $role, 'dispense_2fa' => (bool) $this->option('dispense-2fa'),
        ]);
        $this->info('Compte '.($existant ? 'mis à jour' : 'créé').' : '.$email.' ('.User::ROLES[$role].')'
            .($this->option('dispense-2fa') ? ', sans double authentification.' : '.'));

        return self::SUCCESS;
    }
}
