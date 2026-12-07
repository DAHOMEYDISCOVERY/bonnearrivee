<?php

/**
 * Identification légale de l'éditeur, affichée dans les mentions légales.
 * Une ligne n'apparaît que si sa valeur est renseignée : complétez avec les
 * informations exactes de Tip Top Média (registre du commerce, IFU…).
 */
return [
    'editeur' => 'Tip Top Média',
    'forme_juridique' => env('EDITEUR_FORME_JURIDIQUE'),
    'capital' => env('EDITEUR_CAPITAL'),
    'rccm' => env('EDITEUR_RCCM'),
    'ifu' => env('EDITEUR_IFU'),
    'realisation' => 'Wanilo Studio',
    'hebergeur' => [
        'nom' => 'OVH SAS',
        'adresse' => '2 rue Kellermann, 59100 Roubaix, France',
        'site' => 'https://www.ovhcloud.com',
    ],
];
