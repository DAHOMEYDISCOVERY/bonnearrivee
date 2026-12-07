<?php

/*
| Cache des pages côté serveur (voir App\Http\Middleware\PageCache).
| Actif par défaut en production ; BA_PAGE_CACHE=false le coupe,
| BA_PAGE_CACHE=true l'active ailleurs. Durée en secondes.
*/

return [
    'actif' => (bool) env('BA_PAGE_CACHE', env('APP_ENV') === 'production'),
    'ttl' => (int) env('BA_PAGE_CACHE_TTL', 600),
    'store' => env('BA_PAGE_CACHE_STORE', 'file'),
];
