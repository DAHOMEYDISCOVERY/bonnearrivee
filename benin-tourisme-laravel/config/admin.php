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
];
