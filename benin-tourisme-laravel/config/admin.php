<?php

/*
 * Administration sur un sous-domaine à part (comme gestion.petit-train-cotonou.com).
 *
 * ADMIN_DOMAIN vide (par défaut) : l'administration reste sur /admin du site.
 * ADMIN_DOMAIN=gestion.bonnearrivee.bj : l'administration est à la racine de ce
 * sous-domaine, /admin du site public y redirige, et le sous-domaine ne sert pas
 * le site public (il redirige vers bonnearrivee.bj).
 */
return [
    'domain' => env('ADMIN_DOMAIN') ?: null,

    /*
     * Double authentification (Google Authenticator, Microsoft Authenticator…).
     * Chaque compte l'active depuis « Mon compte → Double authentification ».
     * ADMIN_2FA_OBLIGATOIRE=true : tout compte qui ne l'a pas encore activée est
     * envoyé sur cette page tant qu'il ne l'a pas fait.
     */
    'two_factor_required' => (bool) env('ADMIN_2FA_OBLIGATOIRE', false),
];
