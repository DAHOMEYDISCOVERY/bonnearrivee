<?php

/**
 * Identification légale de l'éditeur, affichée dans les mentions légales.
 * Une ligne n'apparaît que si sa valeur est renseignée : complétez avec les
 * informations exactes de Tip Top Media (registre du commerce, IFU…).
 */
return [
    'editeur' => 'Tip Top Media',
    'site' => 'https://tip-top-media.com/',
    'forme_juridique' => env('EDITEUR_FORME_JURIDIQUE'),
    'capital' => env('EDITEUR_CAPITAL'),
    'rccm' => env('EDITEUR_RCCM'),
    'ifu' => env('EDITEUR_IFU'),
    'realisation' => 'Tip Top Media',
    'hebergeur' => [
        'nom' => 'OVH SAS',
        'adresse' => '2 rue Kellermann, 59100 Roubaix, France',
        'site' => 'https://www.ovhcloud.com',
    ],
];
