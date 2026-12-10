<?php

/*
 * Contenu par défaut de l'en-tête et du pied de page.
 *
 * - Le BALISAGE vit dans resources/views/partials/header.blade.php et
 *   footer.blade.php : le modifier change le rendu immédiatement.
 * - Le CONTENU (libellés, liens, images, coordonnées) est éditable dans le
 *   back-office, page « En-tête et pied de page ». Tant que personne n'y a
 *   enregistré de modification, ce sont les valeurs ci-dessous qui s'affichent.
 *   Dès qu'une version est enregistrée en base, elle est prioritaire ; le
 *   bouton « Revenir aux valeurs du code » efface cette version.
 *
 * Valeurs extraites le 4 novembre 2026 des partials d'origine.
 */

return [
    'header' => [
        'menu' => [
            [
                'label' => 'Découvrez',
                'url' => '/explorez',
                'post_id' => '682',
                'blocks' => [
                    [
                        'type' => 'cards',
                        'position' => 'grid-col-start-1 grid-col-end-13 grid-row-start-1 grid-row-end-13',
                        'items' => [
                            [
                                'url' => '/explorez/le-littoral-et-les-lacs',
                                'post_id' => '713',
                                'title' => 'Le littoral, un terrain de jeu unique',
                                'image' => '/assets/img/menu-littoral-640x320.webp',
                                'alt' => 'Balade en quad sur la plage',
                                'published' => '2026-11-04 17:00:00',
                                'description' => 'Balade en quad sur la plage',
                                'caption' => 'Balade en quad sur la plage',
                            ],
                            [
                                'url' => '/explorez/les-cinq-benin',
                                'post_id' => '706',
                                'title' => 'Les cinq Bénin',
                                'image' => '/assets/img/menu-cinq-benin-640x320.webp',
                                'alt' => 'Pirogue sur un bras d\'eau, entre les palmiers',
                                'published' => '2026-11-04 17:00:00',
                                'description' => 'Pirogue sur un bras d\'eau, entre les palmiers',
                                'caption' => 'Pirogue sur un bras d\'eau, entre les palmiers',
                            ],
                            [
                                'url' => '/explorez/naturellement-sauvage',
                                'post_id' => '683',
                                'title' => 'Naturellement sauvage',
                                'image' => '/assets/img/menu-naturel-640x320.webp',
                                'alt' => 'Lionnes dans la savane',
                                'published' => '2026-11-04 17:00:00',
                                'description' => 'Lionnes dans la savane',
                                'caption' => 'Lionnes dans la savane',
                            ],
                            [
                                'url' => '/explorez/terre-de-traditions',
                                'post_id' => '735',
                                'title' => 'Terre de traditions',
                                'image' => '/assets/img/menu-traditions-640x320.webp',
                                'alt' => 'Sortie de masques egungun',
                                'published' => '2026-11-04 17:00:00',
                                'description' => 'Sortie de masques egungun',
                                'caption' => 'Sortie de masques egungun',
                            ],
                        ],
                        'columns' => '2cols',
                    ],
                ],
            ],
            [
                'label' => 'Vivez',
                'url' => '/activites',
                'post_id' => '764',
                'blocks' => [
                    [
                        'type' => 'cards',
                        'position' => 'grid-col-start-1 grid-col-end-13 grid-row-start-1 grid-row-end-13',
                        'items' => [
                            [
                                'url' => '/activites/sur-les-traces-de-lhistoire',
                                'post_id' => '765',
                                'title' => 'Sur les traces de l’Histoire',
                                'image' => '/assets/img/menu-histoire-640x320.webp',
                                'alt' => 'Temple Iya Abi Mesan, première divinité de Porto-Novo',
                                'published' => '2026-11-05 15:00:00',
                                'description' => 'Temple Iya Abi Mesan, première divinité de Porto-Novo',
                                'caption' => 'Temple Iya Abi Mesan, première divinité de Porto-Novo',
                            ],
                            [
                                'url' => '/activites/safari-et-randonnee',
                                'post_id' => '769',
                                'title' => 'Sur terre',
                                'image' => '/assets/img/menu-terre-640x320.webp',
                                'alt' => 'Case traditionnelle au toit de paille',
                                'published' => '2026-11-05 15:00:00',
                                'description' => 'Case traditionnelle au toit de paille',
                                'caption' => 'Case traditionnelle au toit de paille',
                            ],
                            [
                                'url' => '/activites/sejour-sur-le-lac',
                                'post_id' => '770',
                                'title' => 'Séjour sur le lac',
                                'image' => '/assets/img/menu-lac-640x320.webp',
                                'alt' => 'Pirogues chargées de légumes sur le lac',
                                'published' => '2026-11-05 15:00:00',
                                'description' => 'Pirogues chargées de légumes sur le lac',
                                'caption' => 'Pirogues chargées de légumes sur le lac',
                            ],
                            [
                                'url' => '/explorez/terre-de-traditions/les-traditions-locales',
                                'post_id' => '742',
                                'title' => 'Les traditions locales',
                                'image' => '/assets/img/menu-traditions-locales-640x320.webp',
                                'alt' => 'Sortie de masque egungun',
                                'published' => '2026-11-05 15:00:00',
                                'description' => 'Sortie de masque egungun',
                                'caption' => 'Sortie de masque egungun',
                            ],
                        ],
                        'columns' => '2cols',
                    ],
                ],
            ],
            [
                'label' => 'Organisez',
                'url' => '/sejourner',
                'post_id' => '796',
                'blocks' => [
                    [
                        'type' => 'cards',
                        'position' => 'grid-col-start-1 grid-col-end-13 grid-row-start-1 grid-row-end-13',
                        'items' => [
                            [
                                'url' => '/sejourner/hebergements',
                                'post_id' => '797',
                                'title' => 'Où dormir ?',
                                'image' => '/assets/img/menu-ou-dormir-640x320.webp',
                                'alt' => 'Salon lumineux d’un appartement meublé',
                                'published' => '2026-11-17 11:00:00',
                                'description' => 'Salon lumineux d’un appartement meublé',
                                'caption' => 'Salon lumineux d’un appartement meublé',
                            ],
                            [
                                'url' => '/sejourner/restaurants',
                                'post_id' => '801',
                                'title' => 'Où manger ?',
                                'image' => '/assets/img/menu-ou-manger-640x320.webp',
                                'alt' => 'Salle de restaurant aux nappes jaunes',
                                'published' => '2026-11-30 11:00:00',
                                'description' => 'Salle de restaurant aux nappes jaunes',
                                'caption' => 'Salle de restaurant aux nappes jaunes',
                            ],
                            [
                                'url' => '/sejourner/ou-sortir',
                                'post_id' => '9101',
                                'title' => 'Où sortir ?',
                                'image' => '/assets/img/sunset-640x320.webp',
                                'alt' => 'Coucher de soleil sur la côte béninoise',
                                'published' => '2026-11-30 11:00:00',
                                'description' => 'Coucher de soleil sur la côte béninoise',
                                'caption' => 'Coucher de soleil sur la côte béninoise',
                            ],
                            [
                                'url' => '/sejourner/se-deplacer',
                                'post_id' => '9102',
                                'title' => 'Se déplacer',
                                'image' => '/assets/img/zemidjan-640x320.webp',
                                'alt' => 'Zémidjan, le taxi-moto du Bénin',
                                'published' => '2026-11-30 11:00:00',
                                'description' => 'Zémidjan, le taxi-moto du Bénin',
                                'caption' => 'Zémidjan, le taxi-moto du Bénin',
                            ],
                            [
                                'url' => '/sejourner/se-divertir',
                                'post_id' => '9103',
                                'title' => 'Se divertir',
                                'image' => '/assets/img/danse-640x320.webp',
                                'alt' => 'Danse traditionnelle béninoise',
                                'published' => '2026-11-30 11:00:00',
                                'description' => 'Danse traditionnelle béninoise',
                                'caption' => 'Danse traditionnelle béninoise',
                            ],
                            [
                                'url' => '/sejourner/se-depenser',
                                'post_id' => '9104',
                                'title' => 'Se dépenser',
                                'image' => '/assets/img/menu-se-depenser-stade-640x320.webp',
                                'alt' => 'Séance de sport collective au stade de Cotonou',
                                'published' => '2026-12-02 11:00:00',
                                'description' => 'Séance de sport collective au stade de Cotonou',
                                'caption' => 'Séance de sport collective au stade de Cotonou',
                            ],
                        ],
                        'columns' => '2cols',
                    ],
                ],
            ],
        ],
        // Entrée toujours présente dans le menu (ajoutée après celles de l'admin).
        'pinned' => [
            [
                'label' => 'Informez-vous',
                'url' => '/actualites',
                'post_id' => '9200',
                'blocks' => [
                    [
                        'type' => 'cards',
                        'position' => 'grid-col-start-1 grid-col-end-13 grid-row-start-1 grid-row-end-13',
                        'items' => [
                            [
                                'url' => '/actualites',
                                'post_id' => '9201',
                                'title' => 'Actualités',
                                'image' => '/assets/img/menu-actualites-640x320.webp',
                                'alt' => 'Boulevard animé au centre de Cotonou',
                                'published' => '2026-12-10 11:00:00',
                                'description' => 'Boulevard animé au centre de Cotonou',
                                'caption' => 'Boulevard animé au centre de Cotonou',
                            ],
                            [
                                'url' => '/conseils-voyage',
                                'post_id' => '9202',
                                'title' => 'Le Bénin en questions',
                                'image' => '/assets/img/menu-benin-en-questions-640x320.webp',
                                'alt' => 'Pirogue à voile sur le lac Nokoué',
                                'published' => '2026-12-10 11:00:00',
                                'description' => 'Pirogue à voile sur le lac Nokoué',
                                'caption' => 'Pirogue à voile sur le lac Nokoué',
                            ],
                            [
                                'url' => '/benin-en-fete',
                                'post_id' => '9203',
                                'title' => 'Bénin en Fête',
                                'image' => '/assets/img/menu-benin-en-fete-640x320.webp',
                                'alt' => 'Danseurs masqués en costumes rayés lors d’une fête',
                                'published' => '2026-12-10 11:00:00',
                                'description' => 'Danseurs masqués en costumes rayés lors d’une fête',
                                'caption' => 'Danseurs masqués en costumes rayés lors d’une fête',
                            ],
                            [
                                'url' => '/sejourner/toutes-les-infos-pratiques',
                                'post_id' => '9204',
                                'title' => 'Infos pratiques',
                                'image' => '/assets/img/menu-infos-pratiques-640x320.webp',
                                'alt' => 'Entrée de l’aéroport international de Cotonou',
                                'published' => '2026-12-10 11:00:00',
                                'description' => 'Entrée de l’aéroport international de Cotonou',
                                'caption' => 'Entrée de l’aéroport international de Cotonou',
                            ],
                        ],
                        'columns' => '2cols',
                    ],
                ],
            ],
        ],
    ],
    'footer' => [
        'tagline' => 'Portail du Tourisme et de l\'Attractivité au Bénin',
        'socials' => [
            [
                'icon' => 'wicon-000-facebook',
                'url' => 'https://www.facebook.com/bonnearrivee.bj',
                'label' => 'Bonne Arrivée sur Facebook (nouvel onglet)',
            ],
            [
                'icon' => 'wicon-011-instagram',
                'url' => 'https://www.instagram.com/bonnearrivee.bj/',
                'label' => 'Bonne Arrivée sur Instagram (nouvel onglet)',
            ],
            [
                'icon' => 'wicon-081-tiktok',
                'url' => 'https://www.tiktok.com/@bonnearrivee.bj',
                'label' => 'Bonne Arrivée sur TikTok (nouvel onglet)',
            ],
        ],
        'company' => 'Bonne Arrivée',
        'address' => 'Rond-point Akpakpa, Ciné Concorde
Cotonou — Bénin',
        'phone' => '+229 01 67 11 01 10',
        'email' => 'contact@bonnearrivee.bj',
        // Boutons toujours présents dans le pied de page (ajoutés après ceux de l'admin).
        'pinned' => [
            [
                'label' => 'Actualités',
                'url' => '/actualites',
                'title' => 'Les actualités du tourisme au Bénin',
            ],
            [
                'label' => 'Le Bénin en questions',
                'url' => '/conseils-voyage',
                'title' => 'Le Bénin en questions : 39 réponses pour préparer son voyage',
            ],
            [
                'label' => 'Ambassades au Bénin',
                'url' => '/ambassades-au-benin',
                'title' => 'Les ambassades et représentations diplomatiques au Bénin',
            ],
            [
                'label' => 'Régie publicitaire',
                'url' => '/regie-publicitaire',
                'title' => 'Annoncer sur Bonne Arrivée : emplacements et tarifs',
            ],
        ],
        'buttons' => [
            [
                'label' => 'Comment venir',
                'url' => '/sejourner/toutes-les-infos-pratiques/comment-venir',
                'title' => 'Comment venir',
            ],
            [
                'label' => 'Les liens utiles',
                'url' => '/sejourner/toutes-les-infos-pratiques/les-liens-utiles',
                'title' => 'Les liens utiles',
            ],
            [
                'label' => 'Bénin en Fête',
                'url' => '/benin-en-fete',
                'title' => 'Bénin en Fête',
            ],
            [
                'label' => 'À propos',
                'url' => '/a-propos',
                'title' => 'À propos de Bonne Arrivée',
            ],
            [
                'label' => 'Nous contacter',
                'url' => '/sejourner/toutes-les-infos-pratiques/nous-contacter',
                'title' => 'Nous contacter',
            ],
            [
                'label' => 'Mentions légales',
                'url' => '/mentions-legales',
                'title' => 'Mentions légales',
            ],
        ],
        // Barre du bas : liens légaux (retirés de la colonne de boutons s'ils y figurent)
        'legal' => [
            ['label' => 'Mentions légales', 'url' => '/mentions-legales'],
        ],
        'credit' => [
            'prefix' => 'Site web réalisé par',
            'label' => 'Wanilo Studio',
            'url' => 'https://www.wanilo.studio/',
        ],
    ],
];
