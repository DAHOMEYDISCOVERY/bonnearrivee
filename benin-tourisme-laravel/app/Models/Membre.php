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
        Mail::to($this->email)->send(new EspaceMail(
            'Réinitialisez votre mot de passe',
            'Mot de passe oublié',
            [
                'Bonjour '.$this->prenom().',',
                'Vous avez demandé à changer le mot de passe de votre espace Bonne Arrivée. Cliquez sur le bouton ci-dessous pour en choisir un nouveau. Ce lien est valable 60 minutes.',
                'Si vous n’êtes pas à l’origine de cette demande, ignorez simplement cet e-mail : votre mot de passe reste inchangé.',
            ],
            'Choisir un nouveau mot de passe',
            $lien,
        ));
    }
}
