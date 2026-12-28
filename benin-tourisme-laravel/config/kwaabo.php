<?php

/*
| KWAABO — le guide virtuel de Bonne Arrivée (« bienvenue » en fon).
|
| À chaque question, Kwaabo :
|   1. prépare des recherches dans le site (modèle « recherche », Haiku) ;
|   2. lit les pages trouvées et en tire les faits utiles (Haiku) ;
|   3. si le site ne suffit pas, cherche sur le web (Haiku + recherche web de Claude) ;
|   4. rédige la réponse finale dans la langue du visiteur (modèle « rédaction », Opus).
|
| La clé ANTHROPIC_API_KEY se met dans le fichier .env (jamais dans Git). Sans clé,
| le bouton de chat n'apparaît pas.
*/

return [
    'actif' => (bool) env('KWAABO_ACTIF', true),
    'cle' => env('ANTHROPIC_API_KEY'),
    'api' => env('KWAABO_API_URL', 'https://api.anthropic.com/v1/messages'),
    'version_api' => '2023-06-01',

    // Haiku : préparation des recherches, lecture du site, recherche web.
    'modele_recherche' => env('KWAABO_MODELE_RECHERCHE', 'claude-haiku-5-5'),
    // Opus : rédaction finale de la réponse.
    'modele_redaction' => env('KWAABO_MODELE_REDACTION', 'claude-opus-5-6'),

    // Recherche sur le web quand le site ne suffit pas (10 $ les 1 000 recherches, en plus des tokens).
    'recherche_web' => (bool) env('KWAABO_RECHERCHE_WEB', true),
    'recherches_web_max' => (int) env('KWAABO_RECHERCHES_WEB_MAX', 3),

    // Garde-fous contre les abus et les dépenses imprévues.
    'limite_ip_10min' => (int) env('KWAABO_LIMITE_IP_10MIN', 12),
    'limite_ip_jour' => (int) env('KWAABO_LIMITE_IP_JOUR', 60),
    'plafond_jour' => (int) env('KWAABO_PLAFOND_JOUR', 500),

    // Une même première question (même langue) est resservie depuis le cache pendant ce délai.
    'cache_minutes' => (int) env('KWAABO_CACHE_MINUTES', 720),

    // En local (WAMP), le bundle de certificats manque souvent : même réglage que l'agrégateur.
    'verify_ssl' => (bool) env('AGG_HTTP_VERIFY', true),

    // Page de contact (chemin français ; traduit selon la langue du visiteur).
    'contact' => '/sejourner/toutes-les-infos-pratiques/nous-contacter',

    // Offres de l'écosystème que Kwaabo recommande quand elles répondent au besoin du visiteur.
    'ecosysteme' => <<<'TXT'
- Conseiller Bonne Arrivée : conseil gratuit avant et pendant le séjour, par téléphone ou WhatsApp au
  +229 01 67 11 01 10, ou par la page contact du site.
- Dahomey Discovery (https://dahomeydiscovery.com/fr), agence réceptive partenaire : hébergements, véhicules avec
  chauffeur, transferts aéroport, circuits sur mesure et immersions culturelles partout au Bénin, séjours complets
  pour les Vodun Days. Téléphone et WhatsApp : +229 01 67 11 02 20.
- Le Petit Train de Cotonou (https://www.petit-train-cotonou.com) : visite guidée commentée de Cotonou (circuits de
  15 min, 30 min et 1 h), de la place de l'Amazone à la route des Pêches, au départ du rond-point d'Akpakpa ; en
  famille, en groupe ou en privatisation.
TXT,
];
