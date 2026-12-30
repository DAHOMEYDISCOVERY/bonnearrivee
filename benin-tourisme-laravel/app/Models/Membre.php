<?php

declare(strict_types=1);

namespace App\Models;

use App\Mail\EspaceMail;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Mail;

/**
 * Compte d'un visiteur dans « Mon espace » (garde d'authentification « membre »).
 * Distinct des comptes du back-office : un membre n'a jamais accès à l'administration.
 */
class Membre extends Authenticatable
{
    protected $table = 'membres';

    protected $fillable = ['name', 'email', 'password', 'telephone', 'pays', 'langue', 'arrivee', 'depart', 'voyageurs', 'interets'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'arrivee' => 'date',
            'depart' => 'date',
            'voyageurs' => 'integer',
            'interets' => 'array',
            'derniere_connexion' => 'datetime',
        ];
    }

    public function demandes(): HasMany
    {
        return $this->hasMany(Demande::class)->latest();
    }

    public function prenom(): string
    {
        return (string) strtok(trim((string) $this->name), ' ');
    }

    /** E-mail « mot de passe oublié », aux couleurs du site. */
    public function sendPasswordResetNotification($token): void
    {
        $lien = route('espace.reinitialiser', ['token' => $token, 'email' => $this->email]);
        // Dans la langue du membre (celle de la page où il a demandé le lien).
        $l = \App\Support\EspaceTextes::valide($this->langue);
        $t = fn (string $c, array $v = []) => \App\Support\EspaceTextes::t($l, $c, $v);
        Mail::to($this->email)->send(new EspaceMail(
            $t('mail_mdp_sujet'),
            $t('mail_mdp_titre'),
            [
                $t('mail_bonjour', ['prenom' => $this->prenom()]),
                $t('mail_mdp_txt'),
                $t('mail_mdp_ignorer'),
            ],
            $t('mail_mdp_btn'),
            $lien,
            [],
            $l,
        ));
    }
}
