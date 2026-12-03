<?php

/*
 * Ambassades et représentations diplomatiques au Bénin (page /ambassades-au-benin).
 *
 * Toutes les chancelleries sont à Cotonou. Sources croisées en décembre 2026 :
 * ministère béninois des Affaires étrangères (diplomatie.gouv.bj), sites officiels
 * des ambassades et ministères concernés, annuaire EmbassyPages, presse béninoise.
 *
 * Téléphones : depuis fin 2024, tous les numéros béninois ont 10 chiffres et
 * commencent par 01 ; les anciens numéros à 8 chiffres sont donc écrits avec ce
 * préfixe. Écrire « 01 21 30 06 50 » : la vue construit le lien tel:+229….
 *
 * Champs d'une représentation :
 *   pays, drapeau (fichier /assets/img/drapeaux/{code}.webp), type, zone (continent),
 *   quartier (clé de $quartiers, facultatif), adresse, tel[], email, site, horaires,
 *   note (le petit plus), photo [src, legende] (facultatif), plan (recherche Google Maps).
 */

return [
    'zones' => [
        'afrique' => 'Afrique',
        'europe' => 'Europe',
        'ameriques' => 'Amériques',
        'asie' => 'Asie et Moyen-Orient',
        'missions' => 'Missions et organisations',
    ],

    'quartiers' => [
        'haie-vive' => [
            'nom' => 'Haie Vive et Les Cocotiers',
            'photo' => '/assets/img/ambassades/quartier-haie-vive.webp',
            'legende' => 'Rue du quartier Les Cocotiers, la nuit',
            'texte' => 'Rues calmes, murs blancs et jardins : le quartier résidentiel préféré des diplomates, entre l’aéroport et les terrasses de Haie Vive.',
        ],
        'marina' => [
            'nom' => 'Boulevard de la Marina',
            'photo' => '/assets/img/ambassades/quartier-marina.webp',
            'legende' => 'Le boulevard de la Marina vu du ciel',
            'texte' => 'L’artère du front de mer, bordée d’immeubles de verre, qui file du Palais de la Marina vers le port.',
        ],
        'jean-paul-ii' => [
            'nom' => 'Avenue Jean-Paul II',
            'photo' => '/assets/img/ambassades/quartier-jean-paul-ii.webp',
            'legende' => 'L’avenue Jean-Paul II pavoisée pour la fête de l’Indépendance',
            'texte' => 'La grande avenue pavoisée les jours de fête nationale : plusieurs chancelleries européennes s’y côtoient.',
        ],
        'djomehountin' => [
            'nom' => 'Djomèhountin et Cadjèhoun',
            'photo' => '/assets/img/ambassades/quartier-djomehountin.webp',
            'legende' => 'Vue sur le quartier de Cadjèhoun',
            'texte' => 'Autour du Novotel et de la « zone des ambassades », entre l’océan et l’aéroport Cardinal-Bernardin-Gantin.',
        ],
        'aeroport' => [
            'nom' => 'Route de l’Aéroport',
            'photo' => '/assets/img/ambassades/quartier-aeroport.webp',
            'legende' => 'L’aéroport international Cardinal-Bernardin-Gantin',
            'texte' => 'De la Patte d’Oie aux Résidences Laïco, l’axe qui relie le centre-ville à l’aéroport international.',
        ],
        'ganhi' => [
            'nom' => 'Ganhi et avenue Clozel',
            'photo' => '/assets/img/ambassades/quartier-ganhi.webp',
            'legende' => 'Le marché de Ganhi, avenue Clozel',
            'texte' => 'Le centre administratif et commerçant historique de Cotonou, entre banques, marché de Ganhi et ministères.',
        ],
        'zongo' => [
            'nom' => 'Zongo',
            'photo' => '/assets/img/ambassades/quartier-zongo.webp',
            'legende' => 'Vue sur le quartier de Zongo',
            'texte' => 'Quartier vivant du centre, autour de sa grande mosquée, à quelques minutes de Ganhi.',
        ],
    ],

    'representations' => [
        // ===== Afrique =====
        [
            'pays' => 'Afrique du Sud', 'drapeau' => 'za', 'type' => 'Ambassade', 'zone' => 'afrique', 'quartier' => 'haie-vive',
            'adresse' => 'Rue IMP 12.050, maison n° 5, Les Cocotiers — 01 BP 7796',
            'tel' => ['01 21 30 72 17', '01 21 30 68 65'],
            'email' => 'rsaembassybenin@dirco.gov.za',
            'horaires' => 'Lun.–jeu. 8 h–16 h 30 · ven. 8 h–14 h',
            'note' => 'Une chancellerie posée au cœur des Cocotiers, à deux pas des restaurants de Haie Vive.',
            'plan' => 'Ambassade d\'Afrique du Sud, Les Cocotiers, Cotonou',
        ],
        [
            'pays' => 'Algérie', 'drapeau' => 'dz', 'type' => 'Ambassade', 'zone' => 'afrique',
            'adresse' => 'Cotonou — rendez-vous et adresse communiqués par téléphone',
            'tel' => ['01 61 22 45 45'],
            'email' => 'ambalgcotonou@yahoo.fr',
            'note' => 'Bénin et Algérie ont ouvert en décembre 2026 leur 7e commission mixte de coopération.',
            'plan' => 'Ambassade d\'Algérie, Cotonou',
        ],
        [
            'pays' => 'Angola', 'drapeau' => 'ao', 'type' => 'Bureau de liaison', 'zone' => 'afrique', 'quartier' => 'haie-vive',
            'adresse' => 'Lot 661 G, quartier Les Cocotiers',
            'tel' => ['01 21 30 38 09', '01 21 30 21 47'],
            'email' => 'ambaangola_beninbureaudeliaison@yahoo.com',
            'horaires' => 'Lun.–ven. 9 h–16 h',
            'note' => 'L’ambassadeur est accrédité depuis Abuja ; le bureau de liaison de Cotonou assure le lien au quotidien.',
            'plan' => 'Bureau de liaison de l\'Angola, Les Cocotiers, Cotonou',
        ],
        [
            'pays' => 'Égypte', 'drapeau' => 'eg', 'type' => 'Ambassade', 'zone' => 'afrique', 'quartier' => 'aeroport',
            'adresse' => 'Route de l’Aéroport, lot G 26 — BP 1215',
            'tel' => ['01 21 30 08 42'],
            'email' => 'embassy.cotonou@mfa.gov.eg',
            'note' => 'Sur l’axe de l’aéroport, voisine de plusieurs autres chancelleries.',
            'plan' => 'Ambassade d\'Égypte, Route de l\'Aéroport, Cotonou',
        ],
        [
            'pays' => 'Ghana', 'drapeau' => 'gh', 'type' => 'Ambassade', 'zone' => 'afrique', 'quartier' => 'haie-vive',
            'adresse' => 'Lot TF 5657, Les Cocotiers — BP 488',
            'tel' => ['01 21 30 05 63'],
            'email' => 'cotonou@mfa.gov.gh',
            'note' => 'L’étape utile pour préparer un circuit Bénin–Togo–Ghana le long du golfe de Guinée.',
            'plan' => 'Ambassade du Ghana, Les Cocotiers, Cotonou',
        ],
        [
            'pays' => 'Libye', 'drapeau' => 'ly', 'type' => 'Ambassade', 'zone' => 'afrique', 'quartier' => 'aeroport',
            'adresse' => 'Route de l’Aéroport, boulevard CEN-SAD, lot 36, Patte d’Oie — BP 405',
            'tel' => ['01 21 30 04 52'],
            'email' => 'libya.emb.bj@gmail.com',
            'horaires' => 'Lun.–ven. 8 h 30–14 h 30',
            'plan' => 'Ambassade de Libye, Patte d\'Oie, Cotonou',
        ],
        [
            'pays' => 'Maroc', 'drapeau' => 'ma', 'type' => 'Ambassade', 'zone' => 'afrique', 'quartier' => 'marina',
            'adresse' => 'Avenue de la Marina, près du rond-point d’Erevan',
            'tel' => ['01 64 38 54 54'],
            'plan' => 'Ambassade du Maroc, Cotonou',
        ],
        [
            'pays' => 'Niger', 'drapeau' => 'ne', 'type' => 'Ambassade', 'zone' => 'afrique',
            'adresse' => 'Avenue Jean-Paul II, derrière l’Hôtel de la Plage — 01 BP 352',
            'tel' => ['01 21 31 56 65'],
            'email' => 'ambanigercotonou@yahoo.fr',
            'note' => 'Le grand voisin du nord : le fleuve Niger forme une partie de la frontière entre les deux pays.',
            'photo' => ['/assets/img/ambassades/chancellerie-niger.webp', 'La chancellerie du Niger à Cotonou'],
            'plan' => 'Ambassade du Niger, Cotonou',
        ],
        [
            'pays' => 'Nigeria', 'drapeau' => 'ng', 'type' => 'Ambassade', 'zone' => 'afrique', 'quartier' => 'marina',
            'adresse' => 'Avenue de France, Marina — BP 2019',
            'tel' => ['01 21 30 11 42', '01 21 30 18 79'],
            'note' => 'Lagos n’est qu’à environ 120 km de Cotonou, par la frontière de Sèmè-Kraké.',
            'photo' => ['/assets/img/ambassades/residence-nigeria.webp', '« Nigeria House », la résidence de l’ambassadeur'],
            'plan' => 'Ambassade du Nigeria, Avenue de France, Cotonou',
        ],
        [
            'pays' => 'République démocratique du Congo', 'drapeau' => 'cd', 'type' => 'Ambassade', 'zone' => 'afrique',
            'adresse' => 'Carré n° 221, Ayélawadjè',
            'tel' => ['01 21 30 91 78'],
            'email' => 'ambardc-cotonou@yahoo.fr',
            'plan' => 'Ambassade de la RDC, Ayélawadjè, Cotonou',
        ],
        [
            'pays' => 'Tchad', 'drapeau' => 'td', 'type' => 'Ambassade', 'zone' => 'afrique', 'quartier' => 'haie-vive',
            'adresse' => 'Haie Vive, dans les anciens locaux du consulat général',
            'note' => 'Ouverte le 2 janvier 2026, elle est aussi compétente pour le Togo, le Ghana et la Côte d’Ivoire.',
            'nouveau' => true,
            'plan' => 'Ambassade du Tchad, Haie Vive, Cotonou',
        ],

        // ===== Europe =====
        [
            'pays' => 'Allemagne', 'drapeau' => 'de', 'type' => 'Ambassade', 'zone' => 'europe', 'quartier' => 'jean-paul-ii',
            'adresse' => '1438, avenue Pape Jean-Paul II — 01 BP 504',
            'tel' => ['01 21 31 29 67', '01 21 31 29 68'],
            'email' => 'info@cotonou.diplo.de',
            'site' => 'https://cotonou.diplo.de',
            'horaires' => 'Accueil du public lun.–ven. 9 h–12 h',
            'plan' => 'Ambassade d\'Allemagne, 1438 avenue Jean-Paul II, Cotonou',
        ],
        [
            'pays' => 'Belgique', 'drapeau' => 'be', 'type' => 'Ambassade', 'zone' => 'europe', 'quartier' => 'haie-vive',
            'adresse' => 'Les Cocotiers, lot 12 N, Haie Vive — 01 BP 1881',
            'tel' => ['01 21 30 18 75', '01 21 30 38 70'],
            'email' => 'cotonou@diplobel.fed.be',
            'site' => 'https://benin.diplomatie.belgium.be',
            'horaires' => 'Lun.–jeu. 8 h–12 h 30 et 13 h 15–17 h 30 · ven. 8 h–13 h',
            'plan' => 'Ambassade de Belgique, Haie Vive, Cotonou',
        ],
        [
            'pays' => 'France', 'drapeau' => 'fr', 'type' => 'Ambassade', 'zone' => 'europe', 'quartier' => 'jean-paul-ii',
            'adresse' => '2235, avenue Jean-Paul II — section consulaire : rue 651A',
            'tel' => ['01 21 36 55 33'],
            'email' => 'consulat.cotonou-fslt@diplomatie.gouv.fr',
            'site' => 'https://bj.ambafrance.org',
            'horaires' => 'Lun.–jeu. 8 h 30–12 h 30 et 14 h–17 h 30 · ven. 8 h 30–12 h et 13 h–15 h 30',
            'note' => 'La France s’est engagée à financer le futur musée d’art contemporain de Cotonou.',
            'photo' => ['/assets/img/ambassades/chancellerie-france.webp', 'L’entrée de l’ambassade de France'],
            'plan' => 'Ambassade de France, Avenue Jean-Paul II, Cotonou',
        ],
        [
            'pays' => 'Luxembourg', 'drapeau' => 'lu', 'type' => 'Ambassade', 'zone' => 'europe', 'quartier' => 'zongo',
            'adresse' => 'Rue 5090, villa n° 160, quartier Zongo Ehuzu',
            'tel' => ['01 42 08 42 12'],
            'email' => 'cotonou.amb@mae.etat.lu',
            'site' => 'https://cotonou.mae.lu',
            'note' => 'Ouverte en septembre 2023, l’une des plus jeunes ambassades de Cotonou.',
            'plan' => 'Ambassade du Luxembourg, Zongo, Cotonou',
        ],
        [
            'pays' => 'Pays-Bas', 'drapeau' => 'nl', 'type' => 'Ambassade', 'zone' => 'europe', 'quartier' => 'jean-paul-ii',
            'adresse' => 'Avenue Pape Jean-Paul II, derrière le Tri postal — 08 BP 0783',
            'tel' => ['01 21 30 41 54'],
            'email' => 'cot@minbuza.nl',
            'site' => 'https://www.netherlandsandyou.nl/web/benin',
            'note' => 'L’ambassade ferme ses portes pendant les fêtes du vodun, début janvier : un joli clin d’œil au calendrier béninois.',
            'plan' => 'Ambassade des Pays-Bas, Avenue Jean-Paul II, Cotonou',
        ],
        [
            'pays' => 'Russie', 'drapeau' => 'ru', 'type' => 'Ambassade', 'zone' => 'europe', 'quartier' => 'marina',
            'adresse' => 'Avenue de la Marina, face à l’hôtel du Port, rue 241 — BP 2013',
            'tel' => ['01 21 31 28 34'],
            'email' => 'benin@mid.ru',
            'site' => 'https://benin.mid.ru',
            'plan' => 'Ambassade de Russie, Avenue de la Marina, Cotonou',
        ],
        [
            'pays' => 'Turquie', 'drapeau' => 'tr', 'type' => 'Ambassade', 'zone' => 'europe', 'quartier' => 'marina',
            'adresse' => 'Boulevard de la Marina n° 518 (boulevard CEN-SAD)',
            'tel' => ['01 97 51 71 58'],
            'email' => 'embassy.cotonou@mfa.gov.tr',
            'site' => 'https://kotonu-be.mfa.gov.tr',
            'plan' => 'Ambassade de Turquie, Boulevard de la Marina, Cotonou',
        ],

        // ===== Amériques =====
        [
            'pays' => 'Brésil', 'drapeau' => 'br', 'type' => 'Ambassade', 'zone' => 'ameriques', 'quartier' => 'aeroport',
            'adresse' => 'Résidence Laïco, villa B16, route de l’Aéroport — 01 BP 534',
            'tel' => ['01 21 30 55 27'],
            'email' => 'brasemb.cotonou@itamaraty.gov.br',
            'site' => 'https://www.gov.br/mre/pt-br/embaixada-cotonou',
            'horaires' => 'Lun.–ven. 9 h–13 h et 15 h–17 h',
            'note' => 'Les Agudas, descendants d’Afro-Brésiliens revenus au XIXe siècle, ont marqué l’architecture de Ouidah et de Porto-Novo.',
            'plan' => 'Ambassade du Brésil, Résidence Laico, Cotonou',
        ],
        [
            'pays' => 'Canada', 'drapeau' => 'ca', 'type' => 'Ambassade', 'zone' => 'ameriques', 'quartier' => 'djomehountin',
            'adresse' => 'Immeuble de la direction générale de MTN Bénin, près du Novotel',
            'note' => 'Première ambassade résidente du Canada au Bénin, inaugurée le 5 août 2026, 64 ans après l’ouverture des relations diplomatiques.',
            'nouveau' => true,
            'photo' => ['/assets/img/ambassades/immeuble-mtn-canada.webp', 'Le siège de MTN Bénin, qui accueille l’ambassade'],
            'plan' => 'Siège MTN Bénin, Cotonou',
        ],
        [
            'pays' => 'Cuba', 'drapeau' => 'cu', 'type' => 'Ambassade', 'zone' => 'ameriques', 'quartier' => 'zongo',
            'adresse' => 'Carré 4234, lot 572, quartier Zongo-Ehuzu — BP 948',
            'email' => 'consulado@bj.embacuba.cu',
            'site' => 'https://misiones.cubaminrex.cu/es/benin',
            'horaires' => 'Lun.–ven. 9 h–13 h et 15 h–18 h',
            'plan' => 'Ambassade de Cuba, Zongo, Cotonou',
        ],
        [
            'pays' => 'États-Unis', 'drapeau' => 'us', 'type' => 'Ambassade', 'zone' => 'ameriques', 'quartier' => 'marina',
            'adresse' => 'Boulevard de la Marina — 01 BP 2012',
            'tel' => ['01 21 30 75 00'],
            'email' => 'ConsularCotonou@state.gov',
            'site' => 'https://bj.usembassy.gov',
            'note' => 'Les États-Unis ont reconnu le Dahomey dès son indépendance, en 1960.',
            'plan' => 'Ambassade des États-Unis, Boulevard de la Marina, Cotonou',
        ],
        [
            'pays' => 'Haïti', 'drapeau' => 'ht', 'type' => 'Ambassade', 'zone' => 'ameriques', 'quartier' => 'haie-vive',
            'adresse' => 'Haie Vive, rue 376, n° 437',
            'tel' => ['01 97 56 40 02'],
            'email' => 'amb.benin@diplomatie.ht',
            'horaires' => 'Lun.–ven. 9 h–17 h',
            'note' => 'Haïti et le Bénin partagent une mémoire commune, dont le vodun est l’un des fils.',
            'plan' => 'Ambassade d\'Haïti, Haie Vive, Cotonou',
        ],
        [
            'pays' => 'Venezuela', 'drapeau' => 've', 'type' => 'Ambassade', 'zone' => 'ameriques', 'quartier' => 'haie-vive',
            'adresse' => 'Lot 646 D, Les Cocotiers — 08 BP 564',
            'tel' => ['01 21 30 23 88'],
            'email' => 'embve.bjctn@mppre.gob.ve',
            'plan' => 'Ambassade du Venezuela, Les Cocotiers, Cotonou',
        ],

        // ===== Asie et Moyen-Orient =====
        [
            'pays' => 'Chine', 'drapeau' => 'cn', 'type' => 'Ambassade', 'zone' => 'asie', 'quartier' => 'aeroport',
            'adresse' => 'N° 2, route de l’Aéroport — 01 BP 196',
            'tel' => ['01 21 30 07 65'],
            'email' => 'chinaemb_bj@mfa.gov.cn',
            'site' => 'https://bj.china-embassy.gov.cn',
            'horaires' => 'Service consulaire lun., mer. et ven. 9 h–11 h',
            'plan' => 'Ambassade de Chine, Route de l\'Aéroport, Cotonou',
        ],
        [
            'pays' => 'Émirats arabes unis', 'drapeau' => 'ae', 'type' => 'Ambassade', 'zone' => 'asie',
            'adresse' => 'Villa A2, Atlantic Heights Residence, route 12.017',
            'tel' => ['01 45 45 08 08'],
            'email' => 'beninembassy@mofa.gov.ae',
            'plan' => 'Ambassade des Émirats arabes unis, Cotonou',
        ],
        [
            'pays' => 'Japon', 'drapeau' => 'jp', 'type' => 'Ambassade', 'zone' => 'asie', 'quartier' => 'djomehountin',
            'adresse' => 'Zone résidentielle de Djomèhountin (12e arrondissement), à côté du Novotel — 08 BP 283',
            'tel' => ['01 21 30 59 86'],
            'email' => 'amb-japon@pv.mofa.go.jp',
            'site' => 'https://www.bj.emb-japan.go.jp',
            'note' => 'Elle organise la « Coupe de l’Ambassadeur du Japon » de karaté et finance l’échangeur du carrefour Vêdoko.',
            'plan' => 'Ambassade du Japon, Cotonou',
        ],
        [
            'pays' => 'Koweït', 'drapeau' => 'kw', 'type' => 'Ambassade', 'zone' => 'asie', 'quartier' => 'djomehountin',
            'adresse' => 'Derrière l’hôtel Novotel, villa Roc Fleuri n° 2',
            'tel' => ['01 61 18 99 99'],
            'email' => 'ambassade.koweit.benin@gmail.com',
            'horaires' => 'Lun.–ven. 9 h–16 h',
            'plan' => 'Ambassade du Koweït, Cotonou',
        ],
        [
            'pays' => 'Qatar', 'drapeau' => 'qa', 'type' => 'Ambassade', 'zone' => 'asie', 'quartier' => 'djomehountin',
            'adresse' => 'Derrière l’hôtel Novotel — 01 BP 3625',
            'tel' => ['01 21 31 72 00'],
            'email' => 'cotonou@mofa.gov.qa',
            'site' => 'https://cotonou.embassy.qa',
            'note' => 'Ouverte à Cotonou en novembre 2012, deux ans après celle du Bénin à Doha.',
            'plan' => 'Ambassade du Qatar, Cotonou',
        ],

        // ===== Missions et organisations =====
        [
            'pays' => 'Saint-Siège', 'drapeau' => 'va', 'type' => 'Nonciature apostolique', 'zone' => 'missions', 'quartier' => 'djomehountin',
            'adresse' => 'Boulevard de France, Awhouanléko / Djomèhountin, zone des ambassades — 08 BP 400',
            'tel' => ['01 21 30 03 57'],
            'note' => 'Le nonce y représente le pape auprès du Bénin et du Togo.',
            'plan' => 'Nonciature apostolique, Cotonou',
        ],
        [
            'pays' => 'Ordre souverain de Malte', 'drapeau' => 'smom', 'type' => 'Ambassade', 'zone' => 'missions', 'quartier' => 'aeroport',
            'adresse' => 'Résidences Laïco, villa B09 — 01 BP 3366',
            'tel' => ['01 51 10 11 11'],
            'email' => 'beninembassy@orderofmalta.int',
            'site' => 'https://beninembassy.orderofmalta.int',
            'note' => 'Présent depuis 1974 : l’Ordre de Malte France gère l’hôpital de Djougou, référence nationale pour la mère et l’enfant.',
            'plan' => 'Résidences Laico, Cotonou',
        ],
        [
            'pays' => 'Union européenne', 'drapeau' => 'eu', 'type' => 'Délégation', 'zone' => 'missions', 'quartier' => 'ganhi',
            'adresse' => 'Avenue Clozel, face à l’ancien siège d’Air Afrique — 01 BP 910',
            'tel' => ['01 21 31 26 17'],
            'email' => 'delegation-benin@eeas.europa.eu',
            'site' => 'https://www.eeas.europa.eu/delegations/benin_fr',
            'horaires' => 'Lun.–jeu. 8 h–12 h 30 · ven. 8 h–13 h 30',
            'note' => 'Présente au Bénin depuis plus de soixante ans, aux côtés des ambassades européennes.',
            'plan' => 'Délégation de l\'Union européenne, Avenue Clozel, Cotonou',
        ],
    ],

    // Consulats et bureaux (sans ambassade résidente à Cotonou).
    'consulats' => [
        ['pays' => 'Burkina Faso', 'drapeau' => 'bf', 'type' => 'Consulat général', 'lieu' => 'Patte d’Oie, Cadjèhoun'],
        ['pays' => 'Cameroun', 'drapeau' => 'cm', 'type' => 'Consulat général', 'lieu' => 'Cotonou'],
        ['pays' => 'Côte d’Ivoire', 'drapeau' => 'ci', 'type' => 'Consulat général honoraire', 'lieu' => 'Immeuble BOAD, Akpakpa'],
        ['pays' => 'Gabon', 'drapeau' => 'ga', 'type' => 'Consulat général', 'lieu' => 'Cotonou'],
        ['pays' => 'Guinée équatoriale', 'drapeau' => 'gq', 'type' => 'Consulat général', 'lieu' => 'Cotonou'],
        ['pays' => 'Inde', 'drapeau' => 'in', 'type' => 'Consulat général honoraire', 'lieu' => 'Lot 1430 R, Vêdoko'],
        ['pays' => 'Italie', 'drapeau' => 'it', 'type' => 'Consulat honoraire', 'lieu' => 'Haie Vive'],
    ],

    // Pays sans représentation sur place : où s'adresser.
    'ailleurs' => [
        ['pays' => 'Royaume-Uni', 'drapeau' => 'gb', 'texte' => 'L’ambassade britannique d’Abidjan (Côte d’Ivoire) assure l’assistance consulaire pour le Bénin et le Togo.'],
    ],
];
