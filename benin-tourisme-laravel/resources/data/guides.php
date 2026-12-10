<?php

/*
 * Guides pratiques créés à la suite de l'audit SEO de décembre 2026 :
 * Que voir au Bénin, Que faire à Cotonou, Budget voyage, Retour aux racines.
 * Rendu : resources/views/pages/guides/guide.blade.php (+ public/assets/ba-guides.css).
 * Title et meta description : config/seo.php.
 *
 * Chaque section : 'id', 'h2' (écrit comme la question que l'on tape), 'html'
 * (paragraphes, listes, H3), et facultativement 'cartes' (liens vers les pages
 * du site, image 640x480) ou 'photo' : [src, alt, auteur, licence, page source]
 * pour accompagner les textes longs (photos Wikimedia Commons, stockées en local).
 */

return [

    'que-voir-au-benin' => [
        'signature' => ['12 départements', 'Cinq régions', 'Du golfe à l’Atacora'],
        'h1' => 'Que voir au Bénin : les incontournables',
        'surtitre' => 'Découvrez',
        'hero' => '/assets/img/ganvie-1920x960.webp',
        'hero_alt' => 'Pirogues et maisons sur pilotis à Ganvié, sur le lac Nokoué',
        'fil' => [['Accueil', '/'], ['Découvrez', '/explorez'], ['Que voir au Bénin', null]],
        'chapo' => 'Du golfe de Guinée aux montagnes de l’Atacora, le Bénin tient en un seul voyage : une côte de lagunes et de villages sur l’eau, des royaumes dont les palais sont encore debout, une religion vivante, et au nord des parcs parmi les derniers refuges des grands mammifères d’Afrique de l’Ouest. Voici les lieux à voir, choisis par une rédaction qui vit au Bénin, et la façon de les enchaîner.',
        'sections' => [
            [
                'id' => 'sud',
                'h2' => 'Quels sont les incontournables du sud du Bénin ?',
                'html' => '<p>Le sud concentre l’essentiel des sites et se visite depuis Cotonou, où arrivent les vols internationaux. En quelques heures de route, on passe de la ville aux lagunes, d’un port de la traite à une capitale royale.</p>
<h3>Ouidah, la ville de la mémoire et du vodun</h3>
<p>À une quarantaine de kilomètres de Cotonou, Ouidah se visite à pied. La Route de l’Esclave mène de la place Chacha à la Porte du Non-Retour, sur la plage. Dans le centre, le temple des Pythons fait face à la basilique, et la forêt sacrée de Kpassè abrite des sculptures dédiées aux divinités vodun. Chaque janvier, la ville accueille les Vodun Days.</p>
<h3>Ganvié, la cité sur pilotis</h3>
<p>Au départ de l’embarcadère d’Abomey-Calavi, une pirogue rejoint Ganvié, grand village lacustre du lac Nokoué : maisons, écoles, lieux de culte et marché, tous montés sur l’eau. Comptez une demi-journée, idéalement le matin.</p>
<h3>Porto-Novo, la capitale aux maisons afro-brésiliennes</h3>
<p>Capitale officielle du pays, à une trentaine de kilomètres de Cotonou, Porto-Novo garde le palais du roi Toffa, devenu musée Honmè, une Grande Mosquée bâtie dans le style des églises de Bahia, et le Jardin des Plantes et de la Nature.</p>
<h3>Grand-Popo, la Bouche du Roy et le lac Ahémé</h3>
<p>À l’ouest, Grand-Popo aligne plages et villages de pêcheurs. En pirogue, on rejoint la Bouche du Roy, où le Mono se jette dans l’Atlantique. Plus au nord, le lac Ahémé et Possotomè offrent des berges calmes, des sources d’eau minérale et des balades en pirogue.</p>',
                'cartes' => [
                    ['/explorez/terre-de-traditions/ouidah-ville-du-vodun', '/assets/img/ouidah-porte-640x480.webp', 'Visiter Ouidah', 'Route de l’Esclave, temple des Pythons, forêt sacrée'],
                    ['/explorez/le-littoral-et-les-lacs/ganvie', '/assets/img/ganvie-640x480.webp', 'Ganvié', 'La cité lacustre du lac Nokoué'],
                    ['/explorez/les-cinq-benin/porto-novo', '/assets/img/porto-novo-640x480.webp', 'Porto-Novo', 'Musée Honmè, Grande Mosquée, jardin'],
                    ['/explorez/le-littoral-et-les-lacs/grand-popo', '/assets/img/plage-grand-popo-640x480.webp', 'Grand-Popo', 'Plages et Bouche du Roy'],
                    ['/explorez/cotonou', '/assets/img/cotonou-640x480.webp', 'Cotonou', 'Marchés, plages et sorties'],
                    ['/explorez/le-littoral-et-les-lacs/le-lac-nokoue', '/assets/img/littoral-lac-nokoue-640x480.webp', 'Le lac Nokoué', 'Pêche, acadja et villages sur l’eau'],
                ],
            ],
            [
                'id' => 'centre',
                'h2' => 'Que voir au centre du Bénin ?',
                'html' => '<h3>Abomey et les palais royaux du Danxomè</h3>
<p>À environ 140 km au nord de Cotonou, Abomey fut la capitale du royaume du Danxomè. Les palais royaux, inscrits au patrimoine mondial de l’UNESCO en 1985, racontent son histoire en bas-reliefs. Prévoyez une journée, avec un guide pour lire les symboles de chaque roi.</p>
<h3>Les Collines : Dassa-Zoumè et Savalou</h3>
<p>Plus au nord, le paysage se soulève en collines de granit. Dassa-Zoumè accueille chaque année un grand pèlerinage marial, et Savalou fête l’igname en août. C’est aussi l’étape naturelle sur la route du nord.</p>',
                'cartes' => [
                    ['/explorez/terre-de-traditions/les-palais-royaux-dabomey', '/assets/img/abomey-palais-640x480.webp', 'Les palais royaux d’Abomey', 'Classés à l’UNESCO'],
                    ['/explorez/les-cinq-benin/le-centre-mystique', '/assets/img/dassa-collines-640x480.webp', 'Les Collines', 'Dassa-Zoumè, Savalou'],
                    ['/explorez/terre-de-traditions/le-royaume-du-danxome', '/assets/img/abomey-basrelief-640x480.webp', 'Le royaume du Dahomey', 'L’histoire d’Abomey'],
                ],
            ],
            [
                'id' => 'nord',
                'h2' => 'Que voir dans le nord du Bénin ?',
                'html' => '<h3>Le parc national de la Pendjari</h3>
<p>À l’extrême nord-ouest, la Pendjari est l’un des derniers bastions des lions, éléphants et hippopotames d’Afrique de l’Ouest. Le safari se fait en véhicule avec un guide, de préférence en saison sèche, quand les animaux se regroupent autour des points d’eau.</p>
<h3>L’Atacora et les tata somba</h3>
<p>Autour de Natitingou et de Boukoumbé, les Betammaribe vivent dans des maisons de terre à étage, les tata somba. La chaîne de l’Atacora se parcourt à pied, entre villages, cascades de Kota et de Tanougou, et points de vue sur la plaine.</p>
<p><strong>Avant de partir dans le nord :</strong> les zones frontalières font l’objet de restrictions officielles. Consultez notre page Sécurité et les avis aux voyageurs de votre pays, et organisez cette partie du voyage avec un opérateur local.</p>',
                'cartes' => [
                    ['/explorez/naturellement-sauvage/le-parc-de-la-pendjari', '/assets/img/pendjari-lion-640x480.webp', 'Le parc de la Pendjari', 'Safari au nord du Bénin'],
                    ['/explorez/les-cinq-benin/le-grand-nord/tata-somba', '/assets/img/guide-tata-somba-640x480.webp', 'Les tata somba', 'Maisons-forteresses de l’Atacora'],
                    ['/explorez/naturellement-sauvage/les-chutes-de-tanougou', '/assets/img/chutes-tanougou-640x480.webp', 'Les chutes de Tanougou', 'Baignade dans l’Atacora'],
                ],
            ],
            [
                'id' => 'itineraire',
                'photo' => ['/assets/img/guide-que-voir-itineraire-960x720.webp', 'Début de la route des pêches, entre Cotonou et Ouidah', 'Aurelefreddy', 'CC0', 'https://commons.wikimedia.org/wiki/File:Début_de_la_route_des_pêches.jpg'],
                'h2' => 'Combien de jours pour visiter le Bénin ?',
                'html' => '<p><strong>Une semaine</strong> suffit pour le sud et le centre : Cotonou et Ganvié, Porto-Novo, Ouidah, Grand-Popo ou le lac Ahémé, puis Abomey avant de revenir à Cotonou.</p>
<p><strong>Deux semaines</strong> permettent d’ajouter le nord : la route par Dassa-Zoumè et Parakou ou par Abomey et Djougou, deux à trois nuits dans l’Atacora, puis un safari dans la Pendjari.</p>
<ul>
<li>Jour 1 : arrivée à Cotonou, plage de Fidjrossè au coucher du soleil.</li>
<li>Jour 2 : Ganvié le matin, Porto-Novo l’après-midi.</li>
<li>Jours 3 et 4 : Ouidah, Route de l’Esclave, temple des Pythons, forêt de Kpassè.</li>
<li>Jour 5 : Grand-Popo et la Bouche du Roy.</li>
<li>Jour 6 : Abomey et ses palais royaux.</li>
<li>Jour 7 : retour à Cotonou, marchés et artisanat.</li>
</ul>',
                'cartes' => [
                    ['/explorez/itineraires/benin-en-7-jours', '/assets/img/ganvie-640x480.webp', 'Le Bénin en 7 jours', 'L’itinéraire du sud, jour par jour'],
                    ['/explorez/itineraires/benin-en-10-jours', '/assets/img/tata-somba-640x480.webp', 'Le Bénin en 10 jours', 'De la côte à l’Atacora'],
                    ['/explorez/itineraires/benin-en-14-jours', '/assets/img/atacora-640x480.webp', 'Le Bénin en 14 jours', 'Le grand tour du pays'],
                ],
            ],
            [
                'id' => 'quand',
                'photo' => ['/assets/img/guide-que-voir-quand-960x720.webp', 'Antilopes et oiseaux autour d’un point d’eau du parc de la Pendjari en saison sèche', 'Gregor Rom', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Pendjari_kuhantilopen.JPG'],
                'h2' => 'Quelle est la meilleure période pour visiter le Bénin ?',
                'html' => '<p>La saison sèche, de novembre à mars, est la plus confortable sur l’ensemble du pays et la meilleure pour les safaris. Janvier est le temps fort culturel avec les Vodun Days de Ouidah : réservez tôt. D’avril à octobre, les pluies rendent certaines pistes du nord difficiles, mais le sud reste visitable, plus vert et moins fréquenté.</p>',
            ],
        ],
        'liens' => [
            '/sejourner/toutes-les-infos-pratiques/quand-partir' => 'Quand partir au Bénin',
            '/sejourner/toutes-les-infos-pratiques/formalites-et-visa' => 'Visa et formalités',
            '/sejourner/toutes-les-infos-pratiques/budget' => 'Budget voyage au Bénin',
            '/sejourner/hebergements' => 'Où dormir au Bénin',
        ],
    ],

    'cotonou' => [
        'signature' => ['Littoral', '6°22′ N · 2°26′ E', 'Capitale économique'],
        'h1' => 'Que faire à Cotonou ?',
        'surtitre' => 'Découvrez',
        'hero' => '/assets/img/amazone-1920x960.webp',
        'hero_alt' => 'La statue de l’Amazone sur l’esplanade, à Cotonou',
        'fil' => [['Accueil', '/'], ['Découvrez', '/explorez'], ['Que faire à Cotonou', null]],
        'chapo' => 'Capitale économique et plus grande ville du Bénin, Cotonou est la porte d’entrée du pays : l’aéroport, le port, les ministères et les grands marchés s’y trouvent. On la traverse souvent trop vite. Elle mérite pourtant une journée ou un week-end, entre monuments, marchés, plages et soirées.',
        'sections' => [
            [
                'id' => 'voir',
                'h2' => 'Que voir à Cotonou ?',
                'html' => '<h3>L’esplanade de l’Amazone</h3>
<p>Près du boulevard de la Marina, une statue monumentale rend hommage aux agojie, les femmes soldats du royaume du Danxomè. L’esplanade est l’un des lieux de promenade de la ville, notamment en fin de journée.</p>
<h3>Le boulevard de la Marina et la côte</h3>
<p>Le boulevard longe l’océan entre le port et les quartiers résidentiels. Il mène vers les plages de Fidjrossè et, au-delà, vers la route des pêches qui file vers Ouidah entre cocotiers et villages de pêcheurs.</p>
<h3>Les marchés</h3>
<p>Dantokpa, au bord de la lagune, fut pendant des décennies l’un des plus grands marchés d’Afrique de l’Ouest. Depuis 2026, ses commerçants sont transférés vers de nouveaux sites : avant d’y aller, lisez notre page consacrée au marché. Les marchés de quartier restent le meilleur endroit pour goûter aux fruits, épices et pagnes du pays.</p>
<h3>Le Petit Train de Cotonou</h3>
<p>Pour une première découverte en famille, le Petit Train propose des circuits commentés de 15 minutes, 30 minutes ou une heure à travers la ville.</p>
<h3>L’artisanat et l’art contemporain</h3>
<p>Pagnes, bronzes, sculptures sur bois et tentures appliquées se trouvent dans les marchés et chez les artisans de la ville. Cotonou est aussi une scène d’art contemporain active, avec des galeries et des lieux d’exposition qui présentent les artistes béninois : renseignez-vous sur les expositions du moment pendant votre séjour.</p>',
                'cartes' => [
                    ['/explorez/terre-de-traditions/le-marche-dantokpa', '/assets/img/dantokpa-640x480.webp', 'Le marché Dantokpa', 'Ce qu’il faut savoir avant d’y aller'],
                    ['/explorez/terre-de-traditions/les-amazones-du-dahomey', '/assets/img/amazone-640x480.webp', 'Les Amazones du Dahomey', 'L’histoire des agojie'],
                    ['/explorez/les-cinq-benin/le-littoral-atlantique', '/assets/img/plage-fidjrosse-640x480.webp', 'Le littoral atlantique', 'Cotonou et ses plages'],
                ],
            ],
            [
                'id' => 'journee',
                'photo' => ['/assets/img/guide-cotonou-journee-960x720.webp', 'Lever de soleil sur l’esplanade de l’Amazone à Cotonou', 'Fawaz.tairou', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Lever_de_soleil_sur_l\'Esplanade_de_l\'amazone_à_Cotonou.jpg'],
                'h2' => 'Que faire à Cotonou en une journée ?',
                'html' => '<ul>
<li><strong>Matin :</strong> un tour de ville, l’esplanade de l’Amazone et un marché, avant la grosse chaleur.</li>
<li><strong>Midi :</strong> un maquis pour goûter l’amiwo, l’akassa ou le poisson braisé.</li>
<li><strong>Après-midi :</strong> artisanat et galeries d’art, puis la côte.</li>
<li><strong>Soir :</strong> coucher de soleil sur la plage de Fidjrossè, dîner à Haie Vive.</li>
</ul>',
            ],
            [
                'id' => 'weekend',
                'h2' => 'Que faire à Cotonou le temps d’un week-end ?',
                'html' => '<p>Ajoutez une journée hors de la ville. Trois excursions faciles partent de Cotonou :</p>
<ul>
<li><strong>Ganvié</strong>, la cité sur pilotis du lac Nokoué, à une demi-heure de route jusqu’à l’embarcadère d’Abomey-Calavi, puis en pirogue.</li>
<li><strong>Porto-Novo</strong>, la capitale, à une trentaine de kilomètres : musée Honmè, Grande Mosquée, Jardin des Plantes et de la Nature.</li>
<li><strong>Ouidah</strong>, par la route des pêches : Route de l’Esclave, temple des Pythons et plage.</li>
</ul>',
                'cartes' => [
                    ['/explorez/le-littoral-et-les-lacs/ganvie', '/assets/img/explorez-ganvie-640x480.webp', 'Ganvié', 'Une demi-journée en pirogue'],
                    ['/explorez/les-cinq-benin/porto-novo', '/assets/img/porto-novo-640x480.webp', 'Porto-Novo', 'La capitale, à 30 km'],
                    ['/explorez/terre-de-traditions/ouidah-ville-du-vodun', '/assets/img/ouidah-route-640x480.webp', 'Ouidah', 'Par la route des pêches'],
                ],
            ],
            [
                'id' => 'sortir',
                'photo' => ['/assets/img/guide-cotonou-sortir-960x720.webp', 'Le quartier de Haie Vive à Cotonou, la nuit', 'Tohinde', 'CC BY 4.0', 'https://commons.wikimedia.org/wiki/File:Quartier_haie_vive_Cotonou_la_nuit_35.jpg'],
                'h2' => 'Où manger et sortir à Cotonou ?',
                'html' => '<p>Haie Vive, Cadjèhoun et Fidjrossè concentrent restaurants, bars et terrasses. Les maquis servent la cuisine du pays à petit prix, de 500 à 6 000 F CFA environ ; les restaurants de gamme moyenne se situent plutôt entre 3 000 et 8 500 F CFA le plat. Le soir, la ville vit autour des bars à musique live et des buvettes de plage.</p>',
            ],
            [
                'id' => 'pratique',
                'photo' => ['/assets/img/guide-cotonou-pratique-960x720.webp', 'Zémidjans et passagers sur le boulevard Saint-Michel à Cotonou', 'Saliousoft', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Taxi_moto_et_clients_sur_le_boulevard_Saint-Michel_à_Cotonou_au_Bénin.jpg'],
                'h2' => 'Comment se déplacer à Cotonou ?',
                'html' => '<p>Le zémidjan, taxi-moto reconnaissable à la chemise jaune de son conducteur, est le moyen le plus rapide pour les courts trajets : négociez le prix avant de monter et demandez un casque. Pour une journée de visites ou pour rejoindre l’aéroport, une voiture avec chauffeur est plus confortable. Gardez de la petite monnaie en francs CFA.</p>',
            ],
            [
                'id' => 'capitale',
                'photo' => ['/assets/img/guide-cotonou-capitale-960x720.webp', 'L’Assemblée nationale du Bénin à Porto-Novo', 'Ksperentos', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Assemblée_Nationale_du_Bénin.jpg'],
                'h2' => 'Cotonou est-elle la capitale du Bénin ?',
                'html' => '<p>Non : la capitale officielle est Porto-Novo, où siège l’Assemblée nationale. Cotonou est la capitale économique et le siège du gouvernement. C’est la ville la plus peuplée du pays, et celle où se trouvent l’aéroport international Cardinal Bernardin Gantin et le port autonome.</p>',
            ],
            [
                'id' => 'dormir',
                'photo' => ['/assets/img/guide-cotonou-dormir-960x720.webp', 'Un grand hôtel du quartier de la Marina à Cotonou', 'Freed Armel', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Sofitel_Cotonou_Marina_Hôtel_&_Spa.jpg'],
                'h2' => 'Dans quel quartier dormir à Cotonou ?',
                'html' => '<p><strong>Cadjèhoun et la Marina</strong>, près de l’aéroport, rassemblent les grands hôtels et conviennent aux séjours courts ou professionnels. <strong>Haie Vive</strong> est le quartier des restaurants et des bars, pratique pour sortir le soir à pied. <strong>Fidjrossè</strong>, en bord de mer, offre des adresses plus calmes et le coucher de soleil sur la plage. Réservez tôt en décembre et en janvier.</p>',
            ],
            [
                'id' => 'quand',
                'photo' => ['/assets/img/guide-cotonou-quand-960x720.webp', 'Promeneurs sur la plage de Fidjrossè à Cotonou', 'Adoscam', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Petites_foulées_à_la_plage_de_Fidjrossè_Cotonou_Bénin.jpg'],
                'h2' => 'Quand visiter Cotonou ?',
                'html' => '<p>De novembre à mars, la saison sèche rend les journées plus agréables, avec l’harmattan qui voile parfois le ciel en décembre et janvier. Les grandes pluies tombent d’avril à juillet, les petites en septembre et octobre : les averses sont fortes mais courtes, et la ville reste visitable. Partez tôt le matin pour les marchés et gardez l’après-midi pour la côte.</p>',
            ],
            [
                'id' => 'securite',
                'photo' => ['/assets/img/guide-cotonou-securite-960x720.webp', 'Une avenue du centre de Cotonou', 'Grind24', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Rue_de_cotonou_3.JPG'],
                'h2' => 'Quelles précautions prendre à Cotonou ?',
                'html' => '<p>Cotonou se visite normalement en prenant les précautions d’une grande ville : téléphone et sac discrets dans les marchés, taxi ou chauffeur connu pour rentrer tard, prix négocié avant de monter sur un zémidjan. Sur les plages, l’océan est puissant : ne vous baignez pas seul, ni après la tombée du jour. Notre page Sécurité rassemble les conseils officiels.</p>',
            ],
        ],
        'liens' => [
            '/sejourner/restaurants' => 'Où manger au Bénin',
            '/sejourner/ou-sortir' => 'Où sortir à Cotonou',
            '/sejourner/se-deplacer' => 'Se déplacer au Bénin',
            '/explorez/que-voir-au-benin' => 'Que voir au Bénin',
        ],
    ],

    'budget' => [
        'signature' => ['Franc CFA (XOF)', '1 € = 655,957 F CFA', 'Repères 2026'],
        'h1' => 'Budget voyage au Bénin : combien prévoir ?',
        'surtitre' => 'Infos pratiques',
        'hero' => '/assets/img/marche-1920x960.webp',
        'hero_alt' => 'Étals d’un marché au Bénin',
        'fil' => [['Accueil', '/'], ['Organisez', '/sejourner'], ['Infos pratiques', '/sejourner/toutes-les-infos-pratiques'], ['Budget', null]],
        'chapo' => 'Le Bénin reste une destination abordable, mais les écarts sont grands entre un maquis et un restaurant de bord de mer, entre une maison d’hôtes et un hôtel d’affaires. Voici des ordres de grandeur relevés sur place pour bâtir votre budget, poste par poste. Les prix sont indiqués en francs CFA (1 € = 655,957 F CFA) et évoluent : vérifiez-les au moment de réserver.',
        'sections' => [
            [
                'id' => 'tableau',
                'photo' => ['/assets/img/guide-budget-tableau-960x720.webp', 'Vue sur le marché Dantokpa à Cotonou', 'Adoscam', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Vue_panoramique_marché_Dantokpa_au_Bénin.jpg'],
                'h2' => 'Combien coûtent les dépenses courantes au Bénin ?',
                'html' => '<div class="bg-tableau" role="region" aria-label="Prix indicatifs" tabindex="0"><table>
<thead><tr><th scope="col">Dépense</th><th scope="col">Ordre de grandeur</th></tr></thead>
<tbody>
<tr><td>Trajet court en zémidjan (taxi-moto)</td><td>200 à 1 000 F CFA</td></tr>
<tr><td>Repas dans un maquis</td><td>500 à 6 000 F CFA</td></tr>
<tr><td>Plat dans un restaurant de gamme moyenne</td><td>3 000 à 8 500 F CFA</td></tr>
<tr><td>Repas dans une table de bord de mer</td><td>10 000 à 25 000 F CFA</td></tr>
<tr><td>Nuit en chambre ou maison d’hôtes</td><td>environ 40 000 F CFA</td></tr>
<tr><td>Nuit dans un hôtel d’affaires à Cotonou</td><td>70 000 à 180 000 F CFA</td></tr>
<tr><td>Voiture, chauffeur et guide, par jour</td><td>à partir d’environ 65 000 F CFA (100 €)</td></tr>
<tr><td>Entrée d’un musée ou d’un site</td><td>quelques milliers de F CFA, tarif affiché à l’entrée</td></tr>
</tbody></table></div>
<p>Ces repères viennent de nos relevés et de nos pages pratiques. Ils servent à estimer un budget, pas à remplacer un devis. Les prix varient selon la ville, la saison et votre façon de voyager : un même plat coûte moins cher dans un maquis de quartier que sur une terrasse en bord de mer, et une chambre se négocie plus facilement hors des périodes d’affluence. Demandez toujours le prix avant de commander ou de monter à bord, et gardez de la monnaie pour éviter d’attendre le rendu.</p>',
            ],
            [
                'id' => 'jour',
                'photo' => ['/assets/img/guide-budget-jour-960x720.webp', 'Un plat de la cuisine béninoise', 'Saliousoft', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Arts_culinaire_du_Bénin_-_Les_plats_de_la_cuisine_béninoise_16.jpg'],
                'h2' => 'Quel budget par jour au Bénin ?',
                'html' => '<h3>Petit budget : 35 à 60 € par jour et par personne</h3>
<p>Chambre simple ou maison d’hôtes partagée à deux, repas dans les maquis, trajets en zémidjan et en transports collectifs, visites à l’entrée payante sans guide privé.</p>
<h3>Budget moyen : 70 à 130 € par jour et par personne</h3>
<p>Hôtel confortable ou maison d’hôtes de charme, un repas sur deux au restaurant, quelques journées avec voiture et chauffeur, visites guidées sur les grands sites.</p>
<h3>Confort : 160 € et plus par jour et par personne</h3>
<p>Hôtels de standing, voiture avec chauffeur et guide privé tout au long du séjour, lodge en bordure de parc et safari privatisé dans le nord.</p>',
            ],
            [
                'id' => 'semaine',
                'photo' => ['/assets/img/guide-budget-semaine-960x720.webp', 'Façade de l’aéroport international Cardinal Bernardin Gantin à Cotonou', 'Fawaz.tairou', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Façade_principale_de_l\'aéroport_international_de_Cotonou.jpg'],
                'h2' => 'Combien coûte une semaine ou deux au Bénin ?',
                'html' => '<p>Au budget sur place s’ajoute le vol. Depuis Paris, un aller-retour pour Cotonou se situe le plus souvent entre 600 et 900 €, davantage pendant les vacances scolaires et en janvier.</p>
<ul>
<li><strong>Une semaine dans le sud</strong>, budget moyen : environ 500 à 900 € par personne sur place, hors vol.</li>
<li><strong>Deux semaines avec le nord</strong> : comptez davantage pour la voiture avec chauffeur sur les longues distances, l’hébergement près des parcs et les droits d’entrée de la Pendjari, de l’ordre de 10 000 F CFA par adulte selon les grilles publiées ces dernières saisons, auxquels s’ajoutent le véhicule et le guide.</li>
</ul>',
            ],
            [
                'id' => 'economiser',
                'photo' => ['/assets/img/guide-budget-economiser-960x720.webp', 'Préparation du gari, une base de la cuisine du quotidien au Bénin', 'Abby Wendle', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Benin_-_Gari_photo_3.jpg'],
                'h2' => 'Comment voyager au Bénin sans se ruiner ?',
                'html' => '<ul>
<li>Mangez local : un plat dans un maquis coûte une fraction du prix d’un restaurant international, pour une cuisine souvent meilleure.</li>
<li>Partagez la voiture avec chauffeur : le prix est à la journée, pas par passager.</li>
<li>Voyagez hors de janvier et des vacances de décembre, quand l’hébergement est le plus demandé.</li>
<li>Utilisez les bus climatisés pour les longues distances vers le nord.</li>
<li>Payez en francs CFA, en petites coupures : la carte bancaire n’est acceptée que dans les grands établissements.</li>
</ul>',
            ],
            [
                'id' => 'payer',
                'photo' => ['/assets/img/guide-budget-payer-960x720.webp', 'Le marché Zobé à Ouidah', 'Ji-Elle', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Ouidah-Marché_Zobé.jpg'],
                'h2' => 'Comment payer sur place ?',
                'html' => '<p>Le franc CFA d’Afrique de l’Ouest (XOF) est à parité fixe avec l’euro. Les distributeurs sont nombreux à Cotonou et dans les grandes villes, rares ailleurs : retirez avant de partir vers les villages ou le nord. Le paiement mobile est très répandu au Bénin. Notre page Argent et paiements détaille les retraits, les frais et les bons réflexes.</p>',
            ],
            [
                'id' => 'transport',
                'photo' => ['/assets/img/guide-budget-transport-960x720.webp', 'Taxi-brousse sur une piste du nord du Bénin', 'Fawaz.tairou', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Taxi_brousse_sur_une_piste_au_nord_du_Bénin.jpg'],
                'h2' => 'Combien coûte le transport au Bénin ?',
                'html' => '<p>En ville, le zémidjan reste le moins cher pour les courts trajets, à condition de négocier le prix avant de monter. Entre les villes, les taxis collectifs et les bus climatisés coûtent bien moins qu’une voiture privée, mais demandent de la souplesse sur les horaires. La voiture avec chauffeur, facturée à la journée, devient intéressante dès que l’on voyage à deux ou plus et que l’on enchaîne plusieurs visites dans la journée. Le carburant et les repas du chauffeur sont parfois facturés en plus : faites-le préciser dans le devis.</p>',
            ],
            [
                'id' => 'avant',
                'photo' => ['/assets/img/guide-budget-avant-960x720.webp', 'Le parvis de l’aéroport international de Cotonou', 'Fawaz.tairou', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Aéroport_international_cardinal_Bernardin_Gantin_de_Cotonou.jpg'],
                'h2' => 'Quels frais prévoir avant le départ ?',
                'html' => '<ul>
<li><strong>L’e-visa</strong>, à demander sur la plateforme officielle, où le tarif en vigueur est affiché.</li>
<li><strong>Le vaccin contre la fièvre jaune</strong>, obligatoire pour entrer au Bénin, et le traitement antipaludique prescrit par votre médecin.</li>
<li><strong>Une assurance voyage</strong> couvrant les frais médicaux et le rapatriement.</li>
<li><strong>Le vol</strong>, souvent le premier poste du budget : réservez tôt pour janvier.</li>
</ul>',
            ],
            [
                'id' => 'pourboire',
                'photo' => ['/assets/img/guide-budget-pourboire-960x720.webp', 'Une piroguière à Ganvié, sur le lac Nokoué', 'Adoscam', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Femme_conduisant_pirogue_à_Ganvié_au_Bénin.jpg'],
                'h2' => 'Faut-il laisser des pourboires au Bénin ?',
                'html' => '<p>Le pourboire n’est pas obligatoire, mais un geste est apprécié pour un guide, un chauffeur ou un piroguier qui vous a bien accompagné, ainsi que dans les restaurants où le service n’est pas compris. Prévoyez quelques petites coupures pour cela.</p>',
            ],
        ],
        'liens' => [
            '/sejourner/toutes-les-infos-pratiques/argent-et-paiements' => 'Argent et paiements',
            '/convertisseur' => 'Convertisseur franc CFA',
            '/sejourner/hebergements' => 'Où dormir au Bénin',
            '/sejourner/restaurants' => 'Où manger au Bénin',
        ],
    ],

    'retour-aux-racines' => [
        'signature' => ['Ouidah', '6°22′ N · 2°05′ E', 'Route de l’Esclave'],
        'h1' => 'Retour aux racines : tourisme de mémoire au Bénin',
        'surtitre' => 'Vivez',
        'hero' => '/assets/img/ouidah-porte-1920x960.webp',
        'hero_alt' => 'La Porte du Non-Retour sur la plage de Ouidah',
        'fil' => [['Accueil', '/'], ['Vivez', '/activites'], ['Sur les traces de l’Histoire', '/activites/sur-les-traces-de-lhistoire'], ['Retour aux racines', null]],
        'chapo' => 'Des ports de la « Côte des Esclaves », dont Ouidah, des centaines de milliers d’Africains ont été déportés vers les Amériques et les Caraïbes. Aujourd’hui, le Bénin accueille leurs descendants venus du Brésil, des Antilles, de la Guyane, des États-Unis ou d’Europe. Ce voyage se prépare : voici les lieux, les étapes et les démarches.',
        'sections' => [
            [
                'id' => 'pourquoi',
                'photo' => ['/assets/img/guide-racines-pourquoi-960x720.webp', 'La Porte du Non-Retour à Ouidah', 'Geraud93', 'CC0', 'https://commons.wikimedia.org/wiki/File:Porte_du_non_retour.jpg'],
                'h2' => 'Pourquoi le Bénin pour un voyage de mémoire ?',
                'html' => '<p>Pendant la traite atlantique, le golfe du Bénin fut l’une des principales régions de départ. Le royaume du Danxomè contrôlait le commerce avec les Européens à Ouidah, où Portugais, Français, Anglais et Hollandais tenaient leurs forts. Les déportés emportèrent leurs langues et leurs divinités : le vodun a donné naissance au vaudou haïtien et irrigue le candomblé brésilien. À l’inverse, des affranchis revenus du Brésil, les Agudas, ont laissé à Ouidah et à Porto-Novo des maisons de style afro-brésilien.</p>
<p>Pour les descendants de déportés, marcher sur ces lieux donne une réalité physique à une histoire souvent transmise par fragments. Beaucoup décrivent un choc, puis un apaisement, au contact d’une société où les ancêtres occupent une place centrale et où l’accueil du « frère revenu » est sincère.</p>
<p>Le pays a fait de cette histoire un lieu de mémoire : la Route de l’Esclave, la Porte du Non-Retour inaugurée en 1995, les palais d’Abomey, et une loi qui reconnaît aujourd’hui la nationalité béninoise aux Afro-descendants.</p>',
            ],
            [
                'id' => 'route',
                'h2' => 'Que voir sur la Route de l’Esclave à Ouidah ?',
                'html' => '<p>Le parcours d’environ quatre kilomètres relie le centre de Ouidah à la plage. Il se fait à pied, avec un guide, en une demi-journée.</p>
<ul>
<li><strong>La place Chacha</strong>, où se tenaient les ventes.</li>
<li><strong>L’Arbre de l’Oubli</strong>, autour duquel les captifs devaient tourner pour oublier leur origine.</li>
<li><strong>Les cases Zomaï</strong>, où ils étaient enfermés dans l’obscurité avant l’embarquement.</li>
<li><strong>Le mémorial de Zoungbodji</strong>, sur le lieu d’une fosse commune.</li>
<li><strong>L’Arbre du Retour</strong>, autour duquel on tournait pour que l’âme revienne un jour.</li>
<li><strong>La Porte du Non-Retour</strong>, face à l’océan.</li>
</ul>',
                'cartes' => [
                    ['/activites/sur-les-traces-de-lhistoire/la-route-de-lesclave', '/assets/img/ouidah-route-640x480.webp', 'La Route de l’Esclave', 'Le parcours station par station'],
                    ['/explorez/terre-de-traditions/ouidah-ville-du-vodun', '/assets/img/ouidah-pythons-640x480.webp', 'Visiter Ouidah', 'Temple des Pythons, forêt de Kpassè'],
                    ['/explorez/terre-de-traditions/les-palais-royaux-dabomey', '/assets/img/abomey-palais-640x480.webp', 'Les palais d’Abomey', 'L’histoire du Danxomè'],
                ],
            ],
            [
                'id' => 'etapes',
                'photo' => ['/assets/img/guide-racines-etapes-960x720.webp', 'Un bâtiment des palais royaux d’Abomey', 'Karalyn Monteil', 'CC BY-SA 3.0 IGO', 'https://commons.wikimedia.org/wiki/File:Royal_Palaces_of_Abomey-133470.jpg'],
                'h2' => 'Quelles autres étapes pour un voyage aux racines ?',
                'html' => '<h3>Abomey</h3>
<p>Les palais royaux racontent l’histoire du royaume du Danxomè, au cœur du commerce de la traite. Les 26 trésors royaux restitués par la France en 2021 sont revenus au Bénin.</p>
<h3>Porto-Novo</h3>
<p>Les maisons afro-brésiliennes et la Grande Mosquée témoignent du retour des Agudas et de leurs savoir-faire.</p>
<h3>Les Vodun Days, en janvier</h3>
<p>Chaque début d’année, Ouidah accueille la fête des religions traditionnelles. La diaspora y vient nombreuse : c’est un moment fort pour comprendre le vodun, mais aussi la période où il faut réserver le plus tôt.</p>',
            ],
            [
                'id' => 'nationalite',
                'photo' => ['/assets/img/guide-racines-nationalite-960x720.webp', 'Le mémorial du Grand Jubilé de l’an 2000 sur la plage de Ouidah', 'Ji-Elle', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Ouidah-Mémorial_du_Grand_Jubilé_de_l\'an_2000_(2).jpg'],
                'h2' => 'Comment demander la nationalité béninoise quand on est afro-descendant ?',
                'html' => '<p>La loi n° 2024-31 du 2 septembre 2024 reconnaît la nationalité béninoise aux Afro-descendants. Depuis le 4 juillet 2025, les demandes se déposent en ligne sur la plateforme officielle <a href="https://myafroorigins.bj" target="_blank" rel="noopener">myafroorigins.bj</a>, disponible en français, anglais, espagnol et portugais. Les premières attestations ont été remises à Cotonou le 26 juillet 2025.</p>
<p>Les conditions, les pièces à fournir et les frais sont fixés par les textes officiels : consultez la plateforme avant d’engager une démarche, et méfiez-vous des intermédiaires qui proposent de s’en charger contre paiement.</p>',
            ],
            [
                'id' => 'preparer',
                'photo' => ['/assets/img/guide-racines-preparer-960x720.webp', 'La place Chacha à Ouidah, départ de la Route de l’Esclave', 'Gbehlon', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Marché_des_esclaves.jpg'],
                'h2' => 'Comment préparer ce voyage ?',
                'html' => '<ul>
<li><strong>Entrée au Bénin :</strong> e-visa, passeport valide et certificat de vaccination contre la fièvre jaune. Voir notre page Visa et formalités.</li>
<li><strong>Durée :</strong> trois à cinq jours suffisent pour Ouidah, Abomey et Porto-Novo au départ de Cotonou.</li>
<li><strong>Accompagnement :</strong> un guide formé à l’histoire de la traite donne sens aux lieux et aux rites. Des circuits de reconnexion sont proposés au départ des Antilles, de la Guyane et de Paris par notre partenaire Dahomey Discovery.</li>
<li><strong>Respect des lieux :</strong> ce sont des lieux de recueillement ; certains sites sacrés ne se photographient pas.</li>
<li><strong>Budget :</strong> un circuit de mémoire de quelques jours avec voiture, chauffeur et guide se prépare comme un voyage culturel classique ; notre page Budget voyage donne les ordres de grandeur, poste par poste.</li>
</ul>',
            ],
            [
                'id' => 'origines',
                'photo' => ['/assets/img/guide-racines-origines-960x720.webp', 'Le mémorial de Zoungbodji, sur la Route de l’Esclave', 'Dan Sloan', 'CC BY-SA 2.0', 'https://commons.wikimedia.org/wiki/File:20170319-2017_A630521_(32908036463).jpg'],
                'h2' => 'Peut-on retrouver ses origines précises au Bénin ?',
                'html' => '<p>Rarement jusqu’au village. Les registres de la traite donnent des ports de départ et des navires, plus rarement des lieux d’origine ; les tests ADN fournissent des indications régionales, à l’échelle du golfe de Guinée. Pour beaucoup de voyageurs, ce séjour est d’abord une reconnexion à une histoire collective, aux langues, aux rythmes et aux cultes qui ont traversé l’Atlantique. Historiens et guides locaux aident à replacer une histoire familiale dans ce contexte.</p>',
            ],
            [
                'id' => 'quand',
                'photo' => ['/assets/img/guide-racines-quand-960x720.webp', 'Revenants egungun dans l’arène des Vodun Days à Ouidah', 'Eureka9090', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Vodun_Days_-_Arène_de_Ouidah.jpg'],
                'h2' => 'Quand partir pour un voyage de mémoire ?',
                'html' => '<p>La saison sèche, de novembre à mars, est la plus confortable pour circuler entre Ouidah, Abomey et Porto-Novo. Janvier est le mois des Vodun Days de Ouidah, temps fort pour la diaspora : l’ambiance y est unique, mais les hébergements se remplissent vite. Pour un séjour plus recueilli, préférez novembre, février ou mars.</p>',
            ],
        ],
        'liens' => [
            '/sejourner/toutes-les-infos-pratiques/formalites-et-visa' => 'Visa et formalités',
            '/benin-en-fete/vodun-days' => 'Vodun Days à Ouidah',
            '/explorez/terre-de-traditions/le-vodun' => 'Le vodun, une religion vivante',
            '/explorez/que-voir-au-benin' => 'Que voir au Bénin',
        ],
    ],
    /*
     * Nouvelles pages de l'audit SEO du 5 décembre 2026 : trois itinéraires
     * (7, 10 et 14 jours) et cinq destinations (Dassa-Zoumè, Natitingou,
     * Djougou, Parakou, lac Ahémé et Possotomè). Les pages du nord portent une
     * note invitant à vérifier les conseils aux voyageurs avant le départ.
     */

    'itineraire-7-jours' => [
        'signature' => ['7 jours', '6 étapes', 'Cotonou → Abomey'],
        'h1' => 'Le Bénin en 7 jours : l’itinéraire du sud',
        'surtitre' => 'Itinéraire',
        'hero' => '/assets/img/ganvie-1920x960.webp',
        'hero_alt' => 'Pirogues et maisons sur pilotis à Ganvié, sur le lac Nokoué',
        'fil' => [['Accueil', '/'], ['Découvrez', '/explorez'], ['Que voir au Bénin', '/explorez/que-voir-au-benin'], ['Le Bénin en 7 jours', null]],
        'chapo' => 'Une semaine suffit pour comprendre le Bénin du sud : une capitale économique bouillonnante, une cité lacustre, la ville du vodun et de la mémoire, des plages de cocotiers, un lac tranquille et les palais d’un royaume. Les distances sont courtes, les routes bonnes : voici un itinéraire jour par jour, testé par la rédaction, avec des étapes de deux à trois heures de route au plus.',
        'sections' => [
            [
                'id' => 'jour-1',
                'photo' => ['/assets/img/guide-cotonou-journee-960x720.webp', 'Lever de soleil sur l’esplanade de l’Amazone à Cotonou', 'Fawaz.tairou', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Lever_de_soleil_sur_l\'Esplanade_de_l\'amazone_à_Cotonou.jpg'],
                'h2' => 'Jour 1 : que faire à Cotonou en arrivant ?',
                'html' => '<p>Les vols internationaux arrivent à l’aéroport Cardinal Bernardin Gantin, en pleine ville. Gardez cette première journée légère : on récupère du sommeil, on change un peu d’argent, on achète une carte SIM locale pour la suite du voyage.</p>
<p>En fin d’après-midi, rejoignez l’esplanade de l’Amazone, la grande statue qui rend hommage aux guerrières du Danxomè, puis longez la côte jusqu’aux plages de Fidjrossè pour le coucher du soleil. Le soir, le quartier de Haie Vive concentre restaurants et terrasses. Si vous arrivez tôt, le marché Dantokpa, l’un des plus grands d’Afrique de l’Ouest, donne en une heure le pouls de la ville.</p>
<p><strong>Nuit :</strong> Cotonou.</p>',
            ],
            [
                'id' => 'jour-2',
                'photo' => ['/assets/img/guide-budget-pourboire-960x720.webp', 'Une piroguière à Ganvié, sur le lac Nokoué', 'Adoscam', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Femme_conduisant_pirogue_à_Ganvié_au_Bénin.jpg'],
                'h2' => 'Jour 2 : comment enchaîner Ganvié et Porto-Novo ?',
                'html' => '<p>Partez tôt pour l’embarcadère d’Abomey-Calavi, à une demi-heure du centre. En pirogue à moteur, comptez environ quarante minutes jusqu’à Ganvié, la grande cité sur pilotis du lac Nokoué : maisons, écoles, marché flottant et lieux de culte, tous bâtis sur l’eau. Le matin, la lumière est douce et le lac s’anime avec les pêcheurs qui relèvent leurs filets.</p>
<p>L’après-midi, filez vers Porto-Novo, la capitale officielle, à une trentaine de kilomètres. On y visite le musée Honmè, installé dans l’ancien palais du roi Toffa, la Grande Mosquée de style afro-brésilien et le Jardin des Plantes et de la Nature, où vivent des singes mona. Retour à Cotonou en fin de journée.</p>
<p><strong>Nuit :</strong> Cotonou ou Porto-Novo.</p>',
            ],
            [
                'id' => 'jour-3',
                'photo' => ['/assets/img/guide-racines-pourquoi-960x720.webp', 'La Porte du Non-Retour à Ouidah', 'Geraud93', 'CC0', 'https://commons.wikimedia.org/wiki/File:Porte_du_non_retour.jpg'],
                'h2' => 'Jour 3 : que voir à Ouidah en une journée ?',
                'html' => '<p>Ouidah est à une heure de route à l’ouest de Cotonou. Commencez par le centre : le temple des Pythons fait face à la basilique de l’Immaculée-Conception, et le musée d’histoire, installé dans l’ancien fort portugais, retrace l’histoire de la traite et des liens avec le Brésil.</p>
<p>Après le déjeuner, la forêt sacrée de Kpassè abrite des sculptures consacrées aux divinités vodun. Puis parcourez la Route de l’Esclave, environ quatre kilomètres jalonnés de monuments, de la place Chacha jusqu’à la Porte du Non-Retour, face à l’Atlantique. Prenez un guide : chaque étape a une histoire.</p>
<p><strong>Nuit :</strong> Ouidah.</p>',
            ],
            [
                'id' => 'jours-4-5',
                'photo' => ['/assets/img/guide-iti-popo-960x720.webp', 'Paillotes sur la plage de Grand-Popo', 'Ji-Elle', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Plage_de_Grand-Popo_(4).jpg'],
                'h2' => 'Jours 4 et 5 : Grand-Popo, la Bouche du Roy et le lac Ahémé',
                'html' => '<p>Continuez sur la route des pêches jusqu’à Grand-Popo, à une heure de Ouidah. Le jour 4 est celui de la mer : plages bordées de cocotiers, villages de pêcheurs, et en fin d’après-midi une sortie en pirogue sur le Mono jusqu’à la Bouche du Roy, où le fleuve rejoint l’Atlantique au milieu des mangroves.</p>
<p>Le jour 5, remontez vers le lac Ahémé et Possotomè, à moins d’une heure. Baignade dans une eau calme, balade en pirogue vers les villages de pêcheurs, visite de la source thermale qui donne l’eau minérale de Possotomè : c’est l’étape repos de la semaine. Le mercredi, le marché de Possotomè ajoute de l’animation.</p>
<p><strong>Nuits :</strong> Grand-Popo, puis Possotomè.</p>',
            ],
            [
                'id' => 'jour-6',
                'photo' => ['/assets/img/guide-racines-etapes-960x720.webp', 'Un bâtiment des palais royaux d’Abomey', 'Karalyn Monteil', 'CC BY-SA 3.0 IGO', 'https://commons.wikimedia.org/wiki/File:Royal_Palaces_of_Abomey-133470.jpg'],
                'h2' => 'Jour 6 : comment visiter Abomey et ses palais royaux ?',
                'html' => '<p>De Possotomè, comptez deux heures et demie à trois heures jusqu’à Abomey par Lokossa et Bohicon. L’ancienne capitale du royaume du Danxomè garde ses palais royaux, inscrits au patrimoine mondial de l’UNESCO en 1985. Les bas-reliefs colorés y racontent les règnes, les guerres et les symboles de chaque roi.</p>
<p>Une visite guidée de deux heures suffit pour l’essentiel. Ajoutez le quartier des artisans, où l’on fabrique les tentures appliquées aux motifs royaux, et, si vous avez le temps, un temple vodun du centre-ville. Le soir, les maquis d’Abomey et de Bohicon servent une cuisine simple et généreuse.</p>
<p><strong>Nuit :</strong> Abomey ou Bohicon.</p>',
            ],
            [
                'id' => 'jour-7',
                'photo' => ['/assets/img/guide-budget-tableau-960x720.webp', 'Vue sur le marché Dantokpa à Cotonou', 'Adoscam', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Vue_panoramique_marché_Dantokpa_au_Bénin.jpg'],
                'h2' => 'Jour 7 : retour à Cotonou et derniers achats',
                'html' => '<p>Abomey est à environ 140 kilomètres de Cotonou, soit deux heures et demie de route. Partez le matin pour profiter d’un dernier après-midi en ville : pagnes, tissus wax, sculptures et paniers au Centre de promotion de l’artisanat, épices et beurre de karité à Dantokpa.</p>
<p>Gardez une marge avant un vol du soir : la circulation se densifie en fin de journée sur les grands axes de Cotonou.</p>',
            ],
            [
                'id' => 'pratique',
                'photo' => ['/assets/img/guide-budget-transport-960x720.webp', 'Taxi-brousse sur une piste du nord du Bénin', 'Fawaz.tairou', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Taxi_brousse_sur_une_piste_au_nord_du_Bénin.jpg'],
                'h2' => 'Comment organiser ce circuit de 7 jours ?',
                'html' => '<ul>
<li><strong>Transport :</strong> la voiture avec chauffeur est la formule la plus confortable ; elle permet de s’arrêter où l’on veut. Les taxis-brousse relient aussi toutes les étapes, pour un budget serré.</li>
<li><strong>Saison :</strong> de novembre à mars, la saison sèche est idéale. En janvier, les Vodun Days de Ouidah ajoutent un temps fort, mais les hébergements se réservent tôt.</li>
<li><strong>Rythme :</strong> si vous préférez ralentir, supprimez Porto-Novo et passez deux nuits au bord du lac Ahémé.</li>
<li><strong>Allonger le voyage :</strong> avec trois jours de plus, montez vers Dassa-Zoumè et l’Atacora : c’est l’itinéraire de 10 jours.</li>
</ul>',
                'cartes' => [
                    ['/explorez/cotonou', '/assets/img/cotonou-640x480.webp', 'Que faire à Cotonou', 'Marchés, plages et sorties'],
                    ['/explorez/le-littoral-et-les-lacs/ganvie', '/assets/img/ganvie-640x480.webp', 'Ganvié', 'La cité lacustre du lac Nokoué'],
                    ['/explorez/terre-de-traditions/ouidah-ville-du-vodun', '/assets/img/ouidah-porte-640x480.webp', 'Visiter Ouidah', 'Mémoire, vodun et plages'],
                    ['/explorez/le-littoral-et-les-lacs/grand-popo', '/assets/img/plage-grand-popo-640x480.webp', 'Grand-Popo', 'Plages et Bouche du Roy'],
                    ['/explorez/le-littoral-et-les-lacs/lac-aheme-possotome', '/assets/img/guide-aheme-640x480.webp', 'Lac Ahémé et Possotomè', 'Pirogue, source thermale, villages'],
                    ['/explorez/terre-de-traditions/les-palais-royaux-dabomey', '/assets/img/abomey-palais-640x480.webp', 'Les palais d’Abomey', 'Le royaume du Danxomè'],
                ],
            ],
            [
                'id' => 'variantes',
                'h2' => 'Quelles variantes pour une semaine au Bénin ?',
                'html' => '<p><strong>Avec des enfants :</strong> privilégiez les étapes courtes. Ganvié en pirogue, les singes du Jardin des Plantes de Porto-Novo, la plage de Grand-Popo et la baignade dans le lac Ahémé plaisent à tous les âges ; Abomey se visite le matin, avant la chaleur.</p>
<p><strong>Pour un voyage de mémoire :</strong> passez deux jours à Ouidah, ajoutez le musée da Silva à Porto-Novo et terminez par Abomey, où l’histoire du royaume éclaire celle de la traite. Notre guide Retour aux racines détaille ces étapes.</p>
<p><strong>Pour un voyage nature :</strong> remplacez Abomey par une journée dans la mangrove et sur le Mono, et une nuit en écolodge au bord du lac Ahémé.</p>',
            ],
        ],
        'liens' => [
            '/explorez/itineraires/benin-en-10-jours' => 'Le Bénin en 10 jours',
            '/explorez/itineraires/benin-en-14-jours' => 'Le Bénin en 14 jours',
            '/sejourner/toutes-les-infos-pratiques/budget' => 'Budget voyage au Bénin',
            '/sejourner/toutes-les-infos-pratiques/formalites-et-visa' => 'Visa et formalités',
        ],
    ],

    'itineraire-10-jours' => [
        'signature' => ['10 jours', 'Du golfe de Guinée', 'à l’Atacora'],
        'h1' => 'Le Bénin en 10 jours : de la côte à l’Atacora',
        'surtitre' => 'Itinéraire',
        'hero' => '/assets/img/tata-somba-1920x960.webp',
        'hero_alt' => 'Tata somba, maisons-forteresses du pays betammaribe dans l’Atacora',
        'fil' => [['Accueil', '/'], ['Découvrez', '/explorez'], ['Que voir au Bénin', '/explorez/que-voir-au-benin'], ['Le Bénin en 10 jours', null]],
        'chapo' => 'Dix jours permettent de traverser le Bénin du sud au nord : les lagunes et la mémoire de la côte, les royaumes du plateau, les collines sacrées du centre, puis les montagnes de l’Atacora et les maisons-forteresses du pays betammaribe. Cet itinéraire garde des étapes raisonnables et prévoit le retour par la route, la seule liaison régulière entre le nord et Cotonou.',
        'sections' => [
            [
                'id' => 'jours-1-3',
                'photo' => ['/assets/img/guide-budget-pourboire-960x720.webp', 'Une piroguière à Ganvié, sur le lac Nokoué', 'Adoscam', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Femme_conduisant_pirogue_à_Ganvié_au_Bénin.jpg'],
                'h2' => 'Jours 1 à 3 : Cotonou, Ganvié et Ouidah',
                'html' => '<p><strong>Jour 1, Cotonou.</strong> Arrivée, installation, puis promenade sur l’esplanade de l’Amazone et coucher de soleil sur les plages de Fidjrossè.</p>
<p><strong>Jour 2, Ganvié et Porto-Novo.</strong> Pirogue au départ d’Abomey-Calavi vers la cité lacustre de Ganvié le matin, puis après-midi à Porto-Novo : musée Honmè, Grande Mosquée afro-brésilienne, Jardin des Plantes et de la Nature.</p>
<p><strong>Jour 3, Ouidah.</strong> Temple des Pythons, basilique, musée d’histoire dans l’ancien fort portugais, forêt sacrée de Kpassè, puis la Route de l’Esclave jusqu’à la Porte du Non-Retour.</p>',
            ],
            [
                'id' => 'jours-4-5',
                'photo' => ['/assets/img/guide-aheme-pirogues-960x720.webp', 'Pirogues sur la rive du lac Ahémé', 'Magnificat.229', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Pirogues_garées_en_bordure_du_Lac_Ahémé..jpg'],
                'h2' => 'Jours 4 et 5 : la mer à Grand-Popo, puis Abomey',
                'html' => '<p><strong>Jour 4, Grand-Popo et le lac Ahémé.</strong> Matinée sur les plages de Grand-Popo et sortie en pirogue vers la Bouche du Roy, puis route vers Possotomè pour la nuit, au bord du lac Ahémé. Le lieu est calme, idéal pour souffler avant la remontée vers le nord.</p>
<p><strong>Jour 5, Abomey.</strong> Comptez près de trois heures de route par Lokossa et Bohicon. L’après-midi est consacré aux palais royaux du Danxomè, inscrits au patrimoine mondial, et au quartier des artisans de la tenture appliquée.</p>',
            ],
            [
                'id' => 'jour-6',
                'photo' => ['/assets/img/guide-dassa-collines-960x720.webp', 'Les collines de granit de Dassa-Zoumè', 'Rachad sanoussi', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Collines_de_Dassa.jpg'],
                'h2' => 'Jour 6 : pourquoi faire étape à Dassa-Zoumè ?',
                'html' => '<p>Dassa-Zoumè, à environ une heure et demie d’Abomey, est la porte du nord. La ville est blottie au pied de collines de granit, une quarantaine selon la tradition locale, dont certaines se gravissent en une demi-heure pour une vue sur toute la région. On y visite la grotte Notre-Dame d’Arigbo, l’un des grands lieux de pèlerinage d’Afrique de l’Ouest, et la cour du roi des Idaasha.</p>
<p>Arrêter la journée à Dassa évite d’enchaîner Abomey et l’Atacora d’une traite : la route du nord est longue, mieux vaut l’aborder reposé.</p>
<p><strong>Nuit :</strong> Dassa-Zoumè.</p>',
            ],
            [
                'id' => 'jours-7-9',
                'photo' => ['/assets/img/guide-iti-tata-960x720.webp', 'Une tata somba, la maison traditionnelle à étage du pays betammaribe', 'Justin ABADJAYE', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Tata_somba,_la_maison_traditionnelle_à_étage.jpg'],
                'h2' => 'Jours 7 à 9 : Djougou, Natitingou et le pays tata somba',
                'html' => '<p class="bg-guide__note">Le nord du Bénin se découvre avec un guide local agréé. Quelques jours avant de partir, consultez les conseils aux voyageurs de votre pays (pour la France, la fiche Bénin de France Diplomatie) : ils indiquent, zone par zone, où circuler librement et où voyager accompagné.</p>
<p><strong>Jour 7, vers Djougou.</strong> Remontez par Savè ou Bassila jusqu’à Djougou, grande ville commerçante du nord. En fin de journée, les villages taneka, accrochés à la montagne à une vingtaine de kilomètres, offrent une première rencontre avec les architectures de terre et de paille.</p>
<p><strong>Jour 8, Natitingou.</strong> Une heure et demie de route mène au chef-lieu de l’Atacora. Le musée régional présente les maquettes des habitats traditionnels du nord, puis les chutes de Kota, à une quinzaine de kilomètres, offrent une baignade bienvenue.</p>
<p><strong>Jour 9, le pays betammaribe.</strong> Sur la route de Boukoumbé, Koussoukoingou ouvre la vue sur les vallées de l’Atacora, et les tata somba se visitent en compagnie de leurs habitants : greniers sur le toit, autels devant l’entrée, pièces à l’étage pour dormir au frais.</p>',
            ],
            [
                'id' => 'jour-10',
                'photo' => ['/assets/img/guide-budget-transport-960x720.webp', 'Taxi-brousse sur une piste du nord du Bénin', 'Fawaz.tairou', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Taxi_brousse_sur_une_piste_au_nord_du_Bénin.jpg'],
                'h2' => 'Jour 10 : comment rentrer de Natitingou à Cotonou ?',
                'html' => '<p>Natitingou est à un peu plus de 500 kilomètres de Cotonou : comptez une grosse journée de route, de huit à dix heures avec les pauses. Partez à l’aube et prévoyez de ne pas prendre l’avion le soir même : le plus serein est de dormir à Cotonou et de voler le lendemain, ou de couper le trajet par une nuit à Dassa-Zoumè ou à Abomey, ce qui donne un circuit de onze jours.</p>',
            ],
            [
                'id' => 'pratique',
                'h2' => 'Quels conseils pour réussir ce voyage de 10 jours ?',
                'html' => '<ul>
<li><strong>Voiture avec chauffeur :</strong> presque indispensable pour la partie nord, où les distances s’allongent ; votre chauffeur connaît les routes et les étapes.</li>
<li><strong>Saison :</strong> de novembre à février, la saison sèche rend les pistes de l’Atacora praticables. Les chutes sont plus belles en fin de saison des pluies, en octobre.</li>
<li><strong>Respect des lieux :</strong> dans les villages, demandez toujours avant de photographier une personne ou un autel.</li>
<li><strong>Aller plus loin :</strong> quatre jours de plus permettent d’ajouter Parakou, les chutes de Tanougou et une immersion plus longue dans le nord : c’est l’itinéraire de 14 jours.</li>
</ul>',
                'cartes' => [
                    ['/explorez/les-cinq-benin/le-centre-mystique/dassa-zoume', '/assets/img/guide-dassa-640x480.webp', 'Dassa-Zoumè', 'Collines sacrées et pèlerinage'],
                    ['/explorez/les-cinq-benin/le-grand-nord/djougou', '/assets/img/guide-djougou-640x480.webp', 'Djougou', 'Marchés et villages taneka'],
                    ['/explorez/les-cinq-benin/le-grand-nord/natitingou', '/assets/img/guide-natitingou-640x480.webp', 'Natitingou', 'La capitale de l’Atacora'],
                    ['/explorez/les-cinq-benin/le-grand-nord/tata-somba', '/assets/img/guide-tata-somba-640x480.webp', 'Les tata somba', 'Maisons-forteresses de l’Atacora'],
                    ['/explorez/le-littoral-et-les-lacs/lac-aheme-possotome', '/assets/img/guide-aheme-640x480.webp', 'Lac Ahémé et Possotomè', 'L’étape repos du sud'],
                    ['/explorez/terre-de-traditions/les-palais-royaux-dabomey', '/assets/img/abomey-palais-640x480.webp', 'Les palais d’Abomey', 'Le royaume du Danxomè'],
                ],
            ],
            [
                'id' => 'budget',
                'h2' => 'Quel budget prévoir pour 10 jours au Bénin ?',
                'html' => '<p>Le principal poste est le transport : la voiture avec chauffeur se loue à la journée, carburant souvent en sus, et elle représente une part importante du budget sur un circuit qui monte jusqu’à l’Atacora. Viennent ensuite les nuits, du simple hôtel de ville au lodge de charme, puis les visites : entrées de musées et de sites, guides locaux, pirogues et contributions aux villages.</p>
<p>Partager la voiture à trois ou quatre voyageurs divise nettement la facture. Notre page Budget voyage donne des ordres de grandeur actualisés, poste par poste, pour bâtir votre estimation.</p>',
            ],
        ],
        'liens' => [
            '/explorez/itineraires/benin-en-7-jours' => 'Le Bénin en 7 jours',
            '/explorez/itineraires/benin-en-14-jours' => 'Le Bénin en 14 jours',
            '/sejourner/toutes-les-infos-pratiques/quand-partir' => 'Quand partir au Bénin',
            '/sejourner/toutes-les-infos-pratiques/budget' => 'Budget voyage au Bénin',
        ],
    ],

    'itineraire-14-jours' => [
        'signature' => ['14 jours', '12 étapes', 'Le grand tour'],
        'h1' => 'Le Bénin en 14 jours : le grand tour du pays',
        'surtitre' => 'Itinéraire',
        'hero' => '/assets/img/atacora-1920x960.webp',
        'hero_alt' => 'Les reliefs de la chaîne de l’Atacora, dans le nord-ouest du Bénin',
        'fil' => [['Accueil', '/'], ['Découvrez', '/explorez'], ['Que voir au Bénin', '/explorez/que-voir-au-benin'], ['Le Bénin en 14 jours', null]],
        'chapo' => 'Deux semaines, c’est le temps idéal pour un premier grand voyage au Bénin : on prend le temps de la côte et des lacs, on s’attarde dans les royaumes du plateau, on traverse les collines du centre et l’on découvre le nord, ses villes de carrefour, ses villages de montagne et ses cascades. Voici une boucle complète, avec un retour par une autre route que l’aller.',
        'sections' => [
            [
                'id' => 'jours-1-3',
                'photo' => ['/assets/img/guide-cotonou-capitale-960x720.webp', 'L’Assemblée nationale du Bénin à Porto-Novo', 'Ksperentos', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Assemblée_Nationale_du_Bénin.jpg'],
                'h2' => 'Jours 1 à 3 : Cotonou, Porto-Novo et le lac Nokoué',
                'html' => '<p><strong>Jour 1, Cotonou.</strong> Arrivée et première soirée sur l’esplanade de l’Amazone et la plage de Fidjrossè.</p>
<p><strong>Jour 2, Porto-Novo.</strong> Une journée entière dans la capitale : musée Honmè, Grande Mosquée de style brésilien, musée da Silva consacré aux familles afro-brésiliennes, Jardin des Plantes et de la Nature, et les maisons à étage du vieux centre.</p>
<p><strong>Jour 3, Ganvié et le lac Nokoué.</strong> Départ matinal en pirogue pour Ganvié. Avec une journée complète, on pousse jusqu’aux autres villages du lac et l’on observe les acadja, ces enclos de branchages où se reproduisent les poissons. Après-midi libre à Cotonou, au marché Dantokpa.</p>',
            ],
            [
                'id' => 'jours-4-6',
                'photo' => ['/assets/img/guide-aheme-hero-960x720.webp', 'Un pêcheur en pirogue sur le lac Ahémé, près de Guézin', 'Rachad sanoussi', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Lac_aheme_à_Guezin.jpg'],
                'h2' => 'Jours 4 à 6 : Ouidah, Grand-Popo et le lac Ahémé',
                'html' => '<p><strong>Jour 4, Ouidah.</strong> Temple des Pythons, basilique, musée d’histoire, forêt sacrée de Kpassè et Route de l’Esclave jusqu’à la Porte du Non-Retour.</p>
<p><strong>Jour 5, Grand-Popo.</strong> Plages, villages de pêcheurs et sortie en pirogue sur le Mono jusqu’à la Bouche du Roy, entre mangrove et océan.</p>
<p><strong>Jour 6, le lac Ahémé.</strong> Journée lente à Possotomè : baignade, pirogue vers les villages de pêcheurs, source thermale, et pour les sportifs une sortie à la pagaie sur le lac.</p>',
            ],
            [
                'id' => 'jours-7-8',
                'photo' => ['/assets/img/guide-dassa-calvaire-960x720.webp', 'Fidèles devant le calvaire de Dassa-Zoumè, au pied des collines', 'Ji-Elle', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Cérémonie_au_calvaire_de_Dassa-Zoumé_(1).jpg'],
                'h2' => 'Jours 7 et 8 : Abomey, puis les collines de Dassa-Zoumè',
                'html' => '<p><strong>Jour 7, Abomey.</strong> Route vers le plateau, puis visite guidée des palais royaux du Danxomè et des ateliers de tentures appliquées. En fin de journée, la ville voisine de Bohicon et son grand marché complètent l’étape.</p>
<p><strong>Jour 8, Dassa-Zoumè.</strong> Ascension matinale d’une colline pour le panorama, visite de la grotte Notre-Dame d’Arigbo et du palais du roi des Idaasha. Les amateurs de fêtes traditionnelles peuvent prolonger vers Savalou, à une cinquantaine de kilomètres, réputée pour sa fête de l’igname.</p>',
            ],
            [
                'id' => 'jours-9-10',
                'photo' => ['/assets/img/guide-parakou-palais-960x720.webp', 'Le palais royal de Kobourou à Parakou', 'Africasounvi', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Palais_Royal_de_Kobourou_à_Parakou.jpg'],
                'h2' => 'Jours 9 et 10 : Parakou, puis Djougou et les villages taneka',
                'html' => '<p class="bg-guide__note">Le nord du Bénin se découvre avec un guide local agréé. Quelques jours avant de partir, consultez les conseils aux voyageurs de votre pays (pour la France, la fiche Bénin de France Diplomatie) : ils indiquent, zone par zone, où circuler librement et où voyager accompagné.</p>
<p><strong>Jour 9, Parakou.</strong> Par la route nationale qui traverse le pays du sud au nord, rejoignez Parakou, grande ville du Borgou. Visite du palais royal de Kobourou, du marché Arzèkè et du quartier Zongo, puis dîner d’igname pilée et de fromage peul, le wagassi.</p>
<p><strong>Jour 10, Djougou.</strong> Cap à l’ouest vers Djougou, carrefour commerçant du nord, puis visite des villages taneka, au flanc de la montagne du même nom, où les cases rondes coiffées de paille s’étagent entre les rochers.</p>',
            ],
            [
                'id' => 'jours-11-12',
                'photo' => ['/assets/img/guide-iti-kota-960x720.webp', 'Le bassin des chutes de Kota, près de Natitingou', 'Ji-Elle', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Chutes_de_Kota_(1).jpg'],
                'h2' => 'Jours 11 et 12 : Natitingou, Kota et le pays tata somba',
                'html' => '<p><strong>Jour 11, Natitingou et Kota.</strong> Matinée au musée régional, installé dans un bâtiment colonial, avec ses maquettes de tata somba et ses objets du quotidien. L’après-midi, baignade au pied des chutes de Kota, à une quinzaine de kilomètres.</p>
<p><strong>Jour 12, le pays betammaribe.</strong> Sur la route de Boukoumbé, le belvédère de Koussoukoingou domine les vallées de l’Atacora. Les tata somba, maisons-forteresses à étage, se visitent avec leurs habitants et un guide de la région. Selon les conditions d’accès du moment, votre guide peut aussi proposer les chutes de Tanougou, plus au nord.</p>',
            ],
            [
                'id' => 'jours-13-14',
                'photo' => ['/assets/img/guide-budget-avant-960x720.webp', 'Le parvis de l’aéroport international de Cotonou', 'Fawaz.tairou', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Aéroport_international_cardinal_Bernardin_Gantin_de_Cotonou.jpg'],
                'h2' => 'Jours 13 et 14 : la descente vers la côte',
                'html' => '<p><strong>Jour 13, de Natitingou au centre.</strong> Plus de 500 kilomètres séparent Natitingou de Cotonou. Coupez le trajet par une nuit à Dassa-Zoumè ou à Abomey : la route se fait alors en deux étapes de cinq heures environ.</p>
<p><strong>Jour 14, Cotonou.</strong> Arrivée en début d’après-midi, derniers achats d’artisanat et de pagnes, puis transfert vers l’aéroport. Pour un vol tôt le matin, prévoyez une dernière nuit à Cotonou.</p>',
            ],
            [
                'id' => 'pratique',
                'h2' => 'Comment préparer un circuit de deux semaines au Bénin ?',
                'html' => '<ul>
<li><strong>Visa :</strong> le Bénin délivre des e-visas en ligne ; faites la demande quelques semaines avant le départ et vérifiez le certificat de vaccination contre la fièvre jaune.</li>
<li><strong>Transport :</strong> une voiture avec chauffeur sur toute la durée simplifie la logistique et permet d’adapter le programme en route.</li>
<li><strong>Saison :</strong> de novembre à février pour l’ensemble du pays ; évitez le cœur de la saison des pluies dans le nord, de juillet à septembre.</li>
<li><strong>Budget :</strong> notre page Budget voyage détaille, poste par poste, ce qu’il faut prévoir pour l’hébergement, la voiture et les visites.</li>
</ul>',
                'cartes' => [
                    ['/explorez/les-cinq-benin/porto-novo', '/assets/img/porto-novo-640x480.webp', 'Porto-Novo', 'La capitale afro-brésilienne'],
                    ['/explorez/le-littoral-et-les-lacs/lac-aheme-possotome', '/assets/img/guide-aheme-640x480.webp', 'Lac Ahémé et Possotomè', 'Pirogue et source thermale'],
                    ['/explorez/les-cinq-benin/le-centre-mystique/dassa-zoume', '/assets/img/guide-dassa-640x480.webp', 'Dassa-Zoumè', 'Collines et pèlerinage'],
                    ['/explorez/les-cinq-benin/le-grand-nord/parakou', '/assets/img/guide-parakou-640x480.webp', 'Parakou', 'Palais royal et marchés'],
                    ['/explorez/les-cinq-benin/le-grand-nord/djougou', '/assets/img/guide-djougou-640x480.webp', 'Djougou', 'Carrefour du nord, villages taneka'],
                    ['/explorez/les-cinq-benin/le-grand-nord/natitingou', '/assets/img/guide-natitingou-640x480.webp', 'Natitingou', 'Musée, chutes de Kota, Atacora'],
                ],
            ],
            [
                'id' => 'rythme',
                'h2' => 'Faut-il prévoir des jours de repos ?',
                'html' => '<p>Oui. Deux semaines sur les routes, même bonnes, fatiguent : la chaleur et les longues étapes du nord demandent de l’énergie. Le lac Ahémé, au sixième jour, et Natitingou, plus fraîche, sont de bons endroits pour lever le pied. Si vous préférez un rythme plus lent, retirez Porto-Novo ou Parakou et gardez une journée libre au milieu du séjour.</p>',
            ],
        ],
        'liens' => [
            '/explorez/itineraires/benin-en-7-jours' => 'Le Bénin en 7 jours',
            '/explorez/itineraires/benin-en-10-jours' => 'Le Bénin en 10 jours',
            '/sejourner/toutes-les-infos-pratiques/formalites-et-visa' => 'Visa et formalités',
            '/sejourner/toutes-les-infos-pratiques/budget' => 'Budget voyage au Bénin',
        ],
    ],

    'dassa-zoume' => [
        'signature' => ['Collines', '7°45′ N · 2°11′ E', 'Royaume idaasha'],
        'h1' => 'Dassa-Zoumè, la ville aux collines sacrées',
        'surtitre' => 'Les Collines',
        'hero' => '/assets/img/guide-dassa-1920x960.webp',
        'hero_alt' => 'Vue sur Dassa-Zoumè et la plaine depuis la colline de Kamaté',
        'fil' => [['Accueil', '/'], ['Découvrez', '/explorez'], ['Les Collines', '/explorez/les-cinq-benin/le-centre-mystique'], ['Dassa-Zoumè', null]],
        'chapo' => 'Au centre du Bénin, à environ 200 kilomètres au nord de Cotonou, Dassa-Zoumè est posée au pied d’un chaos de collines de granit. Capitale du département des Collines, siège d’un royaume idaasha et grand lieu de pèlerinage marial, la ville est aussi l’étape naturelle entre le sud et le nord. On y vient pour une nuit ; on repart souvent avec l’envie de revenir.',
        'sections' => [
            [
                'id' => 'pourquoi',
                'photo' => ['/assets/img/guide-dassa-collines-960x720.webp', 'Blocs de granit et végétation sur les collines de Dassa', 'Rachad sanoussi', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Collines_de_Dassa.jpg'],
                'h2' => 'Pourquoi visiter Dassa-Zoumè ?',
                'html' => '<p>Le paysage, d’abord. Autour de la ville, des dômes de granit gris émergent de la savane, couverts par endroits de forêts et de rochers en équilibre. La tradition locale compte quarante et une collines, chacune avec son nom, son histoire et parfois ses divinités. Certaines se gravissent en une demi-heure par des sentiers de pierre, pour un panorama sur toute la plaine.</p>
<p>La ville a aussi une histoire. Dassa est la capitale du royaume idaasha, un peuple de langue yoruba installé dans ces collines qui offraient un refuge naturel. Le roi, qui porte le titre d’Igbo Idaasha, réside toujours au palais du centre-ville, et sa cour reste un repère pour les habitants.</p>
<p>Enfin, Dassa-Zoumè est connue dans toute l’Afrique de l’Ouest pour sa grotte mariale, qui attire chaque année des dizaines de milliers de pèlerins.</p>',
            ],
            [
                'id' => 'arigbo',
                'photo' => ['/assets/img/guide-dassa-calvaire-960x720.webp', 'Fidèles devant le calvaire de Dassa-Zoumè, au pied des collines', 'Ji-Elle', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Cérémonie_au_calvaire_de_Dassa-Zoumé_(1).jpg'],
                'h2' => 'Qu’est-ce que la grotte Notre-Dame d’Arigbo ?',
                'html' => '<p>Nichée au pied d’une colline, la grotte Notre-Dame d’Arigbo est un sanctuaire marial fréquenté depuis le milieu des années 1950. Une statue de la Vierge y est installée dans un abri de rochers, et un vaste espace de célébration, un calvaire et une basilique ont été aménagés au fil des années pour accueillir les fidèles.</p>
<p>Le temps fort est le pèlerinage national, chaque année à la fin du mois d’août, autour de la fête de l’Assomption : des fidèles venus de tout le Bénin et des pays voisins marchent vers Dassa, prient et chantent pendant plusieurs jours. Le reste de l’année, le site est calme et se visite librement, dans le respect des personnes qui s’y recueillent.</p>',
            ],
            [
                'id' => 'voir',
                'photo' => ['/assets/img/guide-dassa-hero-960x720.webp', 'La plaine des Collines vue depuis les hauteurs de Dassa-Zoumè', 'Padonou Dotou', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Vue_de_Dassa_depuis_la_colline_de_Kamaté.jpg'],
                'h2' => 'Que voir et que faire à Dassa-Zoumè ?',
                'html' => '<h3>Gravir une colline au lever du jour</h3>
<p>La meilleure heure est le matin, avant la chaleur. Plusieurs collines proches du centre, comme celle de Kamaté, se montent avec un guide du quartier. Prévoyez de bonnes chaussures : le granit est glissant après la pluie.</p>
<h3>Le palais royal et les lieux sacrés</h3>
<p>Le palais du roi des Idaasha se visite sur rendez-vous, avec un intermédiaire local. Certaines collines et certains bosquets sont sacrés : le guide vous indiquera où l’on peut aller et ce que l’on peut photographier.</p>
<h3>Le marché et la vie de la ville</h3>
<p>Le marché de Dassa réunit les productions des Collines : igname, maïs, karité, pagnes. C’est aussi l’endroit pour goûter l’igname pilée, plat roi de la région, avec une sauce d’arachide ou de légumes.</p>',
            ],
            [
                'id' => 'alentours',
                'h2' => 'Que voir autour de Dassa-Zoumè ?',
                'html' => '<p>Dassa est un point de départ idéal pour découvrir le département des Collines. À une cinquantaine de kilomètres au nord-ouest, <strong>Savalou</strong> est le siège d’un royaume mahi et accueille chaque année en août une grande fête de l’igname. <strong>Glazoué</strong> et <strong>Savè</strong>, plus au nord et à l’est, offrent d’autres paysages de collines et de villages.</p>
<p>Vers le sud, <strong>Abomey</strong> et ses palais royaux ne sont qu’à une heure et demie de route : beaucoup de voyageurs combinent les deux dans la même journée, avant de poursuivre vers le nord ou de redescendre vers la côte.</p>',
                'cartes' => [
                    ['/explorez/les-cinq-benin/le-centre-mystique', '/assets/img/dassa-collines-640x480.webp', 'Les Collines', 'Dassa, Savalou et le centre du Bénin'],
                    ['/explorez/terre-de-traditions/les-palais-royaux-dabomey', '/assets/img/abomey-palais-640x480.webp', 'Les palais d’Abomey', 'À 1 h 30 au sud'],
                    ['/explorez/les-cinq-benin/le-grand-nord/parakou', '/assets/img/guide-parakou-640x480.webp', 'Parakou', 'La grande ville du nord'],
                ],
            ],
            [
                'id' => 'pratique',
                'photo' => ['/assets/img/guide-budget-transport-960x720.webp', 'Taxi-brousse sur une piste du nord du Bénin', 'Fawaz.tairou', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Taxi_brousse_sur_une_piste_au_nord_du_Bénin.jpg'],
                'h2' => 'Comment aller à Dassa-Zoumè et où dormir ?',
                'html' => '<ul>
<li><strong>Accès :</strong> la ville est sur la route nationale inter-États n° 2, qui relie Cotonou au nord du pays. Comptez trois heures et demie à quatre heures de route depuis Cotonou, en voiture ou en taxi-brousse.</li>
<li><strong>Durée :</strong> une nuit suffit pour les collines et la grotte ; deux nuits permettent d’ajouter Savalou ou une randonnée plus longue.</li>
<li><strong>Hébergement :</strong> la ville compte des hôtels simples et confortables, très demandés pendant le pèlerinage de fin août : réservez tôt à cette période.</li>
<li><strong>Saison :</strong> de novembre à février pour la randonnée ; les collines verdissent pendant la saison des pluies, de mai à octobre.</li>
</ul>',
            ],
            [
                'id' => 'savoir',
                'h2' => 'Que faut-il savoir avant de visiter Dassa-Zoumè ?',
                'html' => '<ul>
<li><strong>Le respect des lieux sacrés :</strong> collines, bosquets et sanctuaires ont chacun leurs règles. Demandez avant d’entrer et avant de photographier, et suivez les indications de votre guide.</li>
<li><strong>La tenue :</strong> au sanctuaire d’Arigbo, une tenue couvrant épaules et genoux est appréciée.</li>
<li><strong>Le pèlerinage :</strong> si vous venez fin août, attendez-vous à une foule immense et chaleureuse, à des routes chargées et à des hébergements complets plusieurs semaines à l’avance.</li>
<li><strong>Les langues :</strong> on parle l’idaasha, une langue de la famille yoruba, ainsi que le fon et le français, compris partout en ville.</li>
</ul>',
            ],
        ],
        'liens' => [
            '/explorez/itineraires/benin-en-10-jours' => 'Le Bénin en 10 jours',
            '/explorez/les-cinq-benin/le-centre-mystique' => 'Les Collines du Bénin',
            '/sejourner/hebergements' => 'Où dormir au Bénin',
            '/sejourner/toutes-les-infos-pratiques/quand-partir' => 'Quand partir au Bénin',
        ],
    ],

    'natitingou' => [
        'signature' => ['Atacora', '10°19′ N · 1°23′ E', 'Pays betammaribe'],
        'h1' => 'Natitingou, la porte de l’Atacora',
        'surtitre' => 'Le Grand Nord',
        'hero' => '/assets/img/guide-natitingou-1920x960.webp',
        'hero_alt' => 'Natitingou et les collines de l’Atacora',
        'fil' => [['Accueil', '/'], ['Découvrez', '/explorez'], ['Le Grand Nord', '/explorez/les-cinq-benin/le-grand-nord'], ['Natitingou', null]],
        'chapo' => 'Chef-lieu du département de l’Atacora, Natitingou s’étire au pied des montagnes du nord-ouest du Bénin. La ville est le point de départ pour le pays betammaribe et ses tata somba, pour les cascades de la région et, plus au nord, pour la Pendjari. Elle mérite aussi qu’on s’y arrête pour elle-même : un musée remarquable, des marchés animés et une fraîcheur bienvenue en soirée.',
        'sections' => [
            [
                'id' => 'securite',
                'h2' => 'Comment préparer un séjour à Natitingou ?',
                'html' => '<p class="bg-guide__note">Le nord du Bénin se découvre avec un guide local agréé. Quelques jours avant de partir, consultez les conseils aux voyageurs de votre pays (pour la France, la fiche Bénin de France Diplomatie) : ils indiquent, zone par zone, où circuler librement et où voyager accompagné.</p>
<p>Natitingou se trouve à un peu plus de 500 kilomètres de Cotonou. Par la route, comptez une journée entière, ou mieux deux étapes avec une nuit à Dassa-Zoumè ou à Djougou. La voiture avec chauffeur est la formule la plus confortable ; des compagnies d’autocars relient aussi Cotonou à Natitingou.</p>
<p>La ville offre des hôtels pour tous les budgets et des agences locales qui organisent les sorties dans l’Atacora, avec des guides qui connaissent les villages et les familles.</p>',
            ],
            [
                'id' => 'musee',
                'photo' => ['/assets/img/guide-natitingou-musee-960x720.webp', 'L’entrée du musée régional de Natitingou', 'Farid AMADOU BAHLEMAN', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Musée_Régional_Natitingou.jpg'],
                'h2' => 'Que voir au musée régional de Natitingou ?',
                'html' => '<p>Ouvert en 1991 dans un ancien bâtiment colonial, le musée régional est la meilleure introduction aux cultures du nord-ouest du Bénin. On y découvre l’habitat traditionnel des différents peuples de l’Atacora, avec une salle de maquettes de tata somba qui permet de comprendre leur organisation intérieure avant d’en visiter une vraie.</p>
<p>Les collections présentent aussi les objets du quotidien, les instruments de musique, les parures et les tenues des cérémonies d’initiation. Comptez une heure de visite, idéalement avec le guide du musée, qui replace chaque objet dans son usage.</p>',
            ],
            [
                'id' => 'kaba',
                'photo' => ['/assets/img/guide-natitingou-kaba-960x720.webp', 'La statue de Kaba, figure de la résistance de l’Atacora, à Natitingou', 'Barke11', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Vue_de_face_de_la_statue_de_KABA_de_Natitingou_01.jpg'],
                'h2' => 'Qui est Kaba, dont la statue domine la ville ?',
                'html' => '<p>À l’entrée de Natitingou, une grande statue représente Kaba, arc à la main. Ce chef de la région a mené, au début du XXe siècle, la résistance des peuples de l’Atacora contre l’administration coloniale. Il est aujourd’hui une figure de fierté locale, et un musée qui lui est consacré a ouvert ses portes à Natitingou.</p>
<p>C’est un bon point de départ pour comprendre l’histoire du nord-ouest du Bénin, que votre guide pourra compléter au fil des villages.</p>',
            ],
            [
                'id' => 'alentours',
                'photo' => ['/assets/img/guide-iti-kota-960x720.webp', 'Le bassin des chutes de Kota, près de Natitingou', 'Ji-Elle', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Chutes_de_Kota_(1).jpg'],
                'h2' => 'Que voir autour de Natitingou ?',
                'html' => '<h3>Les chutes de Kota</h3>
<p>À une quinzaine de kilomètres de la ville, la rivière tombe d’une falaise de roche sombre dans un bassin entouré de végétation. On s’y baigne, on y pique-nique, et une passerelle permet de rejoindre l’autre rive. Le débit est le plus spectaculaire en fin de saison des pluies, en septembre et octobre.</p>
<h3>Koussoukoingou et la route de Boukoumbé</h3>
<p>La piste qui monte vers Boukoumbé traverse les plus beaux paysages de l’Atacora. Au village de Koussoukoingou, un belvédère domine les vallées, et les tata somba se dispersent dans les champs, chacune à distance de sa voisine.</p>
<h3>Les tata somba</h3>
<p>Ces maisons-forteresses de terre, à étage, avec leurs tourelles coiffées de paille et leurs greniers sur le toit, sont l’emblème du pays betammaribe. Elles se visitent avec leurs habitants, accompagné d’un guide qui fait les présentations : une rencontre plus qu’une visite.</p>',
                'cartes' => [
                    ['/explorez/les-cinq-benin/le-grand-nord/tata-somba', '/assets/img/guide-tata-somba-640x480.webp', 'Les tata somba', 'Maisons-forteresses de l’Atacora'],
                    ['/explorez/naturellement-sauvage/la-chaine-de-latacora', '/assets/img/atacora-640x480.webp', 'La chaîne de l’Atacora', 'Montagnes et randonnées'],
                    ['/explorez/naturellement-sauvage/les-chutes-de-tanougou', '/assets/img/chutes-tanougou-640x480.webp', 'Les chutes de Tanougou', 'Cascades du nord'],
                ],
            ],
            [
                'id' => 'ville',
                'photo' => ['/assets/img/guide-natitingou-hero-960x720.webp', 'Les quartiers de Natitingou au pied des collines', 'Baliola', 'CC BY-SA 3.0', 'https://commons.wikimedia.org/wiki/File:Benin_Natitingou.JPG'],
                'h2' => 'Que faire à Natitingou en soirée et que manger ?',
                'html' => '<p>Le marché central est le cœur de la ville : on y trouve beurre de karité, miel, poteries, chapeaux de paille et tissus du nord. Le soir, les maquis servent l’igname pilée, la pâte de mil ou de maïs avec des sauces de légumes, des brochettes de viande grillée et, pour les curieux, la bière de mil traditionnelle, le tchoukoutou.</p>
<p>La ville est plus fraîche que la côte, surtout de décembre à février, quand l’harmattan rend les nuits fraîches : emportez un pull.</p>',
            ],
            [
                'id' => 'quand',
                'h2' => 'Quand partir à Natitingou ?',
                'html' => '<p>La saison sèche, de novembre à février, est la plus agréable pour circuler sur les pistes et randonner. Mars et avril sont très chauds. La saison des pluies, de juin à septembre, rend le paysage vert et les cascades puissantes, mais certaines pistes deviennent difficiles. Octobre est un bon compromis : chutes encore pleines, routes de nouveau praticables.</p>',
            ],
            [
                'id' => 'duree',
                'h2' => 'Combien de jours passer à Natitingou ?',
                'html' => '<p>Deux nuits sont un minimum : une journée pour le musée régional et les chutes de Kota, une autre pour la route de Boukoumbé, Koussoukoingou et les tata somba. Avec trois nuits, on ajoute une randonnée dans l’Atacora ou une journée au marché d’un village voisin. Natitingou est aussi la base logique pour les sorties plus au nord, selon les conditions d’accès que votre guide vérifie avant chaque départ.</p>',
            ],
        ],
        'liens' => [
            '/explorez/itineraires/benin-en-10-jours' => 'Le Bénin en 10 jours',
            '/explorez/les-cinq-benin/le-grand-nord/djougou' => 'Djougou et les villages taneka',
            '/explorez/les-cinq-benin/le-grand-nord' => 'Le Grand Nord',
            '/sejourner/toutes-les-infos-pratiques/quand-partir' => 'Quand partir au Bénin',
        ],
    ],

    'parakou' => [
        'signature' => ['Borgou', '9°21′ N · 2°37′ E', 'Royaume de Kobourou'],
        'h1' => 'Parakou, la grande ville du nord',
        'surtitre' => 'Le Grand Nord',
        'hero' => '/assets/img/guide-parakou-1920x960.webp',
        'hero_alt' => 'L’entrée du palais royal de Kobourou à Parakou',
        'fil' => [['Accueil', '/'], ['Découvrez', '/explorez'], ['Le Grand Nord', '/explorez/les-cinq-benin/le-grand-nord'], ['Parakou', null]],
        'chapo' => 'À environ 415 kilomètres au nord de Cotonou, Parakou est la capitale du département du Borgou et l’une des plus grandes villes du Bénin. Carrefour entre le sud et le nord, entre le Nigeria et le Niger, elle vit au rythme de ses marchés, de son palais royal et de ses communautés baatonu, dendi, peule et yoruba. Une étape vivante et accueillante sur la route du nord.',
        'sections' => [
            [
                'id' => 'pourquoi',
                'photo' => ['/assets/img/guide-parakou-hero-960x720.webp', 'Le carrefour du centre de Parakou et son monument', 'UXrocks', 'CC BY 3.0', 'https://commons.wikimedia.org/wiki/File:Parakou2.jpg'],
                'h2' => 'Pourquoi faire étape à Parakou ?',
                'html' => '<p>Parakou est la ville du nord où tout converge : la route nationale qui traverse le pays, les camions qui montent vers le Niger, les commerçants venus du Nigeria voisin, les étudiants de l’université. Elle a l’animation d’une grande ville, avec ses avenues, ses taxis-motos et ses maquis, sans perdre ses traditions.</p>
<p>Pour le voyageur, c’est une étape confortable : bons hôtels, restaurants variés, banques et services. C’est aussi la base idéale pour découvrir le Borgou et, en janvier, rejoindre Nikki pour la Gaani, la grande fête du peuple baatonu.</p>',
            ],
            [
                'id' => 'palais',
                'photo' => ['/assets/img/guide-parakou-palais-960x720.webp', 'Le palais royal de Kobourou à Parakou', 'Africasounvi', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Palais_Royal_de_Kobourou_à_Parakou.jpg'],
                'h2' => 'Que voir au palais royal de Kobourou ?',
                'html' => '<p>Le palais du roi de Parakou, le Kobourou, est le cœur historique de la ville. Sa façade est ornée de peintures qui évoquent l’histoire du royaume et ses symboles. La royauté y reste vivante : le roi reçoit, arbitre et préside les grandes cérémonies, notamment pendant la Gaani.</p>
<p>La visite se fait avec un guide ou un notable de la cour, qui raconte la fondation du royaume, l’organisation de la chefferie et les liens avec les autres royaumes baatonu du Borgou, dont celui de Nikki. Une tenue correcte et une petite contribution sont d’usage.</p>',
            ],
            [
                'id' => 'marches',
                'photo' => ['/assets/img/guide-parakou-zongo-960x720.webp', 'Le marché et la mosquée du quartier Zongo à Parakou', 'Aboudouraman', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Marché_Zongo_et_Mosquée_Zongo_de_Parakou.jpg'],
                'h2' => 'Quels marchés visiter à Parakou ?',
                'html' => '<h3>Le marché Arzèkè</h3>
<p>Grand marché central de Parakou, Arzèkè est l’un des plus importants du nord du Bénin. On y trouve tout : céréales, ignames, épices, tissus, ustensiles, et les produits du Borgou comme le karité et le fromage peul. Allez-y le matin, quand l’activité bat son plein.</p>
<h3>Le quartier Zongo</h3>
<p>Autour de sa mosquée, le quartier Zongo rassemble commerçants et artisans venus de toute la sous-région. Ses ruelles et son marché donnent une idée du rôle de carrefour que joue Parakou depuis des générations.</p>',
            ],
            [
                'id' => 'faire',
                'h2' => 'Que faire d’autre à Parakou ?',
                'html' => '<ul>
<li><strong>Le musée de plein air :</strong> il présente l’architecture traditionnelle et les savoir-faire des peuples du Borgou, dans un cadre paisible.</li>
<li><strong>Le monastère de l’Étoile Notre-Dame :</strong> en périphérie, une communauté de moines y fabrique des produits réputés dans tout le pays, que l’on peut acheter sur place.</li>
<li><strong>Les berges de l’Okpara :</strong> à la sortie de la ville, la rivière offre un cadre de promenade et de pique-nique, surtout après la saison des pluies.</li>
<li><strong>Le sport :</strong> Parakou accueille un marathon qui attire coureurs du Bénin et de la sous-région.</li>
</ul>',
                'cartes' => [
                    ['/explorez/les-cinq-benin/le-grand-nord', '/assets/img/grand-nord-sub-640x480.webp', 'Le Grand Nord', 'Parcs, montagnes et royaumes'],
                    ['/benin-en-fete/la-gaani', '/assets/img/nikki-640x480.webp', 'La Gaani', 'La grande fête de Nikki'],
                    ['/explorez/les-cinq-benin/le-grand-nord/djougou', '/assets/img/guide-djougou-640x480.webp', 'Djougou', 'Carrefour de l’ouest'],
                ],
            ],
            [
                'id' => 'manger',
                'photo' => ['/assets/img/guide-budget-jour-960x720.webp', 'Un plat de la cuisine béninoise', 'Saliousoft', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Arts_culinaire_du_Bénin_-_Les_plats_de_la_cuisine_béninoise_16.jpg'],
                'h2' => 'Que manger à Parakou ?',
                'html' => '<p>Le Borgou est le pays de l’igname. À Parakou, on la mange pilée, le sokuru en langue baatonu, avec une sauce de légumes, d’arachide ou de gombo. L’autre spécialité est le wagassi, fromage frais des éleveurs peuls, servi frit ou en sauce. Les maquis de la ville proposent aussi brochettes, poulet bicyclette grillé et jus de bissap ou de gingembre.</p>',
            ],
            [
                'id' => 'pratique',
                'h2' => 'Comment aller à Parakou ?',
                'html' => '<p class="bg-guide__note">Le nord du Bénin se découvre avec un guide local agréé. Quelques jours avant de partir, consultez les conseils aux voyageurs de votre pays (pour la France, la fiche Bénin de France Diplomatie) : ils indiquent, zone par zone, où circuler librement et où voyager accompagné.</p>
<p>Parakou est sur la route nationale inter-États n° 2. Depuis Cotonou, comptez six à sept heures de route en voiture, en passant par Bohicon et Dassa-Zoumè ; de nombreuses compagnies d’autocars assurent la liaison chaque jour. La ville se combine facilement avec Djougou et Natitingou à l’ouest, ou avec Nikki à l’est.</p>',
            ],
            [
                'id' => 'alentours',
                'photo' => ['/assets/img/guide-budget-transport-960x720.webp', 'Taxi-brousse sur une piste du nord du Bénin', 'Fawaz.tairou', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Taxi_brousse_sur_une_piste_au_nord_du_Bénin.jpg'],
                'h2' => 'Que voir autour de Parakou ?',
                'html' => '<h3>Nikki et la Gaani</h3>
<p>À l’est de Parakou, Nikki est le berceau du royaume baatonu. Chaque année, la Gaani y réunit des milliers de cavaliers, de musiciens et de spectateurs autour du roi : une fête de la cavalerie et de la royauté parmi les plus spectaculaires du pays. Les dates suivent le calendrier lunaire ; consultez notre page dédiée.</p>
<h3>Les villages peuls</h3>
<p>Autour de Parakou, les éleveurs peuls conduisent leurs troupeaux de zébus. Avec un guide, il est possible de visiter un campement et de voir la fabrication du wagassi.</p>
<h3>La route de l’ouest</h3>
<p>Djougou, à deux heures et demie de route, ouvre la porte des villages taneka et de l’Atacora.</p>',
            ],
            [
                'id' => 'dormir',
                'h2' => 'Où dormir à Parakou ?',
                'html' => '<p>Parakou offre le plus large choix d’hôtels du nord du Bénin : établissements de bon standing avec piscine, hôtels de milieu de gamme et auberges simples. Les quartiers proches du centre et de la route nationale sont les plus pratiques pour repartir tôt. Pendant la Gaani et les grandes manifestations, réservez à l’avance.</p>',
            ],
        ],
        'liens' => [
            '/explorez/itineraires/benin-en-14-jours' => 'Le Bénin en 14 jours',
            '/benin-en-fete/la-gaani' => 'La Gaani à Nikki',
            '/explorez/les-cinq-benin/le-grand-nord' => 'Le Grand Nord',
            '/sejourner/hebergements' => 'Où dormir au Bénin',
        ],
    ],

    'djougou' => [
        'signature' => ['Donga', '9°42′ N · 1°40′ E', 'Villages taneka'],
        'h1' => 'Djougou et les villages taneka',
        'surtitre' => 'Le Grand Nord',
        'hero' => '/assets/img/guide-djougou-1920x960.webp',
        'hero_alt' => 'Cases rondes coiffées de paille au village taneka de Béri',
        'fil' => [['Accueil', '/'], ['Découvrez', '/explorez'], ['Le Grand Nord', '/explorez/les-cinq-benin/le-grand-nord'], ['Djougou', null]],
        'chapo' => 'Chef-lieu du département de la Donga, Djougou est l’une des villes les plus peuplées du nord du Bénin et un carrefour commercial depuis des siècles, sur les anciennes routes caravanières entre la côte et le Sahel. On y vient pour ses marchés, pour sa culture dendi et yom, et surtout pour les villages taneka, accrochés aux flancs d’une montagne à quelques kilomètres de là.',
        'sections' => [
            [
                'id' => 'pourquoi',
                'photo' => ['/assets/img/guide-djougou-rue-960x720.webp', 'Une avenue de Djougou et le minaret d’une mosquée', 'Gregor Rom', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Straßenbild_djougou.JPG'],
                'h2' => 'Pourquoi s’arrêter à Djougou ?',
                'html' => '<p>Djougou est la ville de passage par excellence : à mi-chemin entre Parakou et Natitingou, sur la route qui mène aussi au Togo voisin, elle accueille depuis longtemps marchands, voyageurs et caravanes. Cette histoire se lit dans sa population, où se côtoient Dendi, Yom, Lokpa, Peuls et bien d’autres, et dans ses nombreuses mosquées.</p>
<p>Pour le voyageur qui monte vers l’Atacora, c’est une étape agréable, avec des hébergements simples, un grand marché et la possibilité de découvrir les villages taneka en fin de journée, quand la lumière est la plus belle.</p>',
            ],
            [
                'id' => 'taneka',
                'photo' => ['/assets/img/guide-djougou-hero-960x720.webp', 'Cases rondes au village taneka de Béri', 'Aimeabibis', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Village_Tanéka_Béri_03.jpg'],
                'h2' => 'Que voir dans les villages taneka ?',
                'html' => '<p>À une vingtaine de kilomètres à l’est de Djougou, dans la commune de Copargo, les villages taneka s’étagent sur les pentes du mont Taneka. Les plus visités sont Taneka-Koko et Taneka-Béri. Les cases rondes en terre, coiffées de toits de paille coniques, s’y serrent entre les rochers, reliées par des sentiers de pierre.</p>
<p>Les Taneka ont trouvé refuge dans cette montagne au fil des siècles, et leurs villages ont gardé une organisation traditionnelle remarquable : quartiers des différents clans, autels, lieux d’initiation. On y croise parfois les prêtres traditionnels, vêtus de peaux de chèvre et fumant de longues pipes.</p>
<p>La visite se fait toujours avec un guide du village, qui demande l’accord des anciens et indique les lieux où l’on peut aller. Une contribution est remise à la communauté.</p>',
            ],
            [
                'id' => 'ville',
                'photo' => ['/assets/img/guide-djougou-marche-960x720.webp', 'Étals du marché de Partago, dans la région de Djougou', 'Aimeabibis', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Marché_de_Partago_au_bénin.jpg'],
                'h2' => 'Que faire à Djougou ?',
                'html' => '<h3>Le grand marché</h3>
<p>Le marché de Djougou est l’un des plus actifs du nord : céréales, ignames, karité, néré, tissus et bétail s’y échangent. Les marchés de villages des alentours, comme celui de Partago, valent aussi le détour, surtout le jour de leur foire hebdomadaire.</p>
<h3>Le palais royal de Kilir et la Grande Mosquée</h3>
<p>Djougou est le siège de plusieurs chefferies traditionnelles. Le palais de Kilir peut se visiter avec un intermédiaire local, et la Grande Mosquée témoigne de l’ancienneté de l’islam dans la ville, arrivé avec les commerçants.</p>
<h3>L’artisanat</h3>
<p>Tissage, poterie, travail du cuir : les artisans de Djougou perpétuent des savoir-faire du nord, que l’on découvre dans les ateliers du centre-ville.</p>',
            ],
            [
                'id' => 'pratique',
                'h2' => 'Comment aller à Djougou et combien de temps rester ?',
                'html' => '<p class="bg-guide__note">Le nord du Bénin se découvre avec un guide local agréé. Quelques jours avant de partir, consultez les conseils aux voyageurs de votre pays (pour la France, la fiche Bénin de France Diplomatie) : ils indiquent, zone par zone, où circuler librement et où voyager accompagné.</p>
<ul>
<li><strong>Accès :</strong> Djougou est à environ 460 kilomètres de Cotonou, par Dassa-Zoumè et Savè ou Bassila. Comptez une longue journée de route. Parakou est à deux heures et demie, Natitingou à une heure et demie environ.</li>
<li><strong>Durée :</strong> une nuit suffit pour la ville et un village taneka ; deux nuits permettent de visiter les deux villages et un marché des alentours.</li>
<li><strong>Saison :</strong> de novembre à février, pour des pistes sèches et des températures supportables.</li>
</ul>',
                'cartes' => [
                    ['/explorez/les-cinq-benin/le-grand-nord/natitingou', '/assets/img/guide-natitingou-640x480.webp', 'Natitingou', 'La porte de l’Atacora'],
                    ['/explorez/les-cinq-benin/le-grand-nord/parakou', '/assets/img/guide-parakou-640x480.webp', 'Parakou', 'La grande ville du nord'],
                    ['/explorez/les-cinq-benin/le-grand-nord/tata-somba', '/assets/img/guide-tata-somba-640x480.webp', 'Les tata somba', 'Maisons-forteresses de l’Atacora'],
                ],
            ],
            [
                'id' => 'histoire',
                'h2' => 'Quelle est l’histoire de Djougou ?',
                'html' => '<p>Djougou s’est développée comme une ville de commerce. Pendant des siècles, les caravanes qui reliaient les pays haoussa et les royaumes de l’actuel Ghana y faisaient étape, échangeant noix de cola, sel, tissus et bétail. Des marchands musulmans, souvent appelés Wangara, s’y sont installés et ont fondé des quartiers et des mosquées, tandis que les chefferies locales gardaient l’autorité sur les terres.</p>
<p>Cet héritage explique la diversité de la ville et l’importance de ses marchés, toujours parmi les plus fréquentés du nord.</p>',
            ],
            [
                'id' => 'manger',
                'photo' => ['/assets/img/guide-budget-jour-960x720.webp', 'Un plat de la cuisine béninoise', 'Saliousoft', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Arts_culinaire_du_Bénin_-_Les_plats_de_la_cuisine_béninoise_16.jpg'],
                'h2' => 'Que manger à Djougou ?',
                'html' => '<p>La cuisine de la Donga ressemble à celle de tout le nord : igname pilée, pâte de maïs ou de sorgho, sauces de feuilles et de gombo relevées au soumbala, ce condiment fermenté tiré des graines de néré. Les grillades de viande, les brochettes et le fromage peul complètent les menus des maquis. Pour les boissons, essayez le bissap, le jus de gingembre et, au marché, le lait caillé.</p>',
            ],
        ],
        'liens' => [
            '/explorez/itineraires/benin-en-10-jours' => 'Le Bénin en 10 jours',
            '/explorez/itineraires/benin-en-14-jours' => 'Le Bénin en 14 jours',
            '/explorez/les-cinq-benin/le-grand-nord' => 'Le Grand Nord',
            '/sejourner/toutes-les-infos-pratiques/quand-partir' => 'Quand partir au Bénin',
        ],
    ],

    'lac-aheme-possotome' => [
        'signature' => ['Mono', '6°30′ N · 1°59′ E', 'Lac Ahémé'],
        'h1' => 'Le lac Ahémé et Possotomè',
        'surtitre' => 'Le littoral et les lacs',
        'hero' => '/assets/img/guide-aheme-1920x960.webp',
        'hero_alt' => 'Un pêcheur en pirogue sur le lac Ahémé, près de Guézin',
        'fil' => [['Accueil', '/'], ['Découvrez', '/explorez'], ['Le littoral et les lacs', '/explorez/le-littoral-et-les-lacs'], ['Lac Ahémé et Possotomè', null]],
        'chapo' => 'À une heure et demie de Cotonou, le lac Ahémé déroule ses eaux calmes entre les départements du Mono et de l’Atlantique. Sur sa rive ouest, le village de Possotomè, célèbre pour sa source d’eau minérale, est devenu l’étape détente du sud du Bénin : pirogue, baignade, villages de pêcheurs et couchers de soleil sur l’eau.',
        'sections' => [
            [
                'id' => 'lac',
                'photo' => ['/assets/img/guide-aheme-pecheurs-960x720.webp', 'Pêcheurs en pirogue sur le lac Ahémé, à Gbakpodji', 'Mah3110', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Pêcheurs_à_Gbakpodji_au_Bénin.jpg'],
                'h2' => 'Qu’est-ce que le lac Ahémé ?',
                'html' => '<p>Le lac Ahémé est l’un des plus grands plans d’eau du Bénin, avec le lac Nokoué. Il s’étire sur environ 24 kilomètres du nord au sud, pour une largeur qui atteint cinq kilomètres et demi. Il est alimenté au nord par le Couffo et se déverse au sud, par le chenal de l’Aho, dans les lagunes côtières qui rejoignent l’océan près de la Bouche du Roy.</p>
<p>Ses rives sont habitées par des communautés de pêcheurs qui vivent du lac depuis des générations. Le lac est aussi un lieu sacré : des divinités y résident, et certains interdits encadrent la pêche et la navigation. Votre piroguier vous les expliquera.</p>',
            ],
            [
                'id' => 'possotome',
                'photo' => ['/assets/img/guide-aheme-source-960x720.webp', 'Le panneau d’accueil de la source thermale de Possotomè', 'Rachad sanoussi', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Source_thermale_de_Possotomè.jpg'],
                'h2' => 'Que voir à Possotomè ?',
                'html' => '<h3>La source thermale</h3>
<p>Possotomè, dans la commune de Bopa, doit sa réputation à sa source d’eau chaude et minéralisée, exploitée et mise en bouteille sous le nom d’eau de Possotomè, que l’on trouve sur toutes les tables du Bénin. Le site de la source se visite : on y découvre son histoire et les usages traditionnels de cette eau.</p>
<h3>Le village et son marché</h3>
<p>Le village s’ouvre sur le lac par une plage où accostent les pirogues. Le mercredi, jour de marché, les pêcheurs et les commerçants des villages voisins viennent y vendre poissons, crevettes, légumes et pagnes : c’est le meilleur jour pour sentir la vie du lac.</p>
<h3>L’artisanat</h3>
<p>Autour du lac, des artisans travaillent la poterie, le tissage et la vannerie. Certains ateliers accueillent les visiteurs et proposent des initiations.</p>',
            ],
            [
                'id' => 'faire',
                'photo' => ['/assets/img/guide-aheme-pirogues-960x720.webp', 'Pirogues sur la rive du lac Ahémé', 'Magnificat.229', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Pirogues_garées_en_bordure_du_Lac_Ahémé..jpg'],
                'h2' => 'Que faire sur le lac Ahémé ?',
                'html' => '<ul>
<li><strong>La sortie en pirogue :</strong> à la voile, à la perche ou à moteur, elle mène vers les villages de pêcheurs de la rive opposée et vers les acadja, ces parcs à poissons faits de branchages plantés dans l’eau.</li>
<li><strong>La baignade :</strong> l’eau du lac est calme, sans les vagues de l’océan. Baignez-vous aux endroits indiqués par les habitants.</li>
<li><strong>La pagaie :</strong> kayak et paddle se pratiquent sur le lac, au lever ou au coucher du soleil, quand le vent tombe.</li>
<li><strong>La randonnée et le vélo :</strong> les pistes qui longent la rive traversent palmeraies et villages, jusqu’à Bopa et son point de vue sur le lac.</li>
<li><strong>Les cérémonies :</strong> la région est un foyer du vodun ; avec un guide, il est parfois possible d’assister à une cérémonie, toujours avec l’accord des familles.</li>
</ul>',
            ],
            [
                'id' => 'acces',
                'photo' => ['/assets/img/guide-aheme-hero-960x720.webp', 'Un pêcheur en pirogue sur le lac Ahémé, près de Guézin', 'Rachad sanoussi', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Lac_aheme_à_Guezin.jpg'],
                'h2' => 'Comment aller à Possotomè et au lac Ahémé ?',
                'html' => '<p>Depuis Cotonou, prenez la route des pêches ou la route de Ouidah vers l’ouest, puis bifurquez vers le nord à Comè. Possotomè est à environ 90 kilomètres de l’aéroport, soit une heure et demie de route. La rive est du lac, avec des villages comme Guézin, se rejoint par la route de Ouidah.</p>
<p>Le lac se combine très bien avec Ouidah et Grand-Popo dans un même séjour : une boucle de trois jours permet de voir la ville de la mémoire, l’océan et le lac. Plusieurs hôtels et écolodges se trouvent au bord de l’eau à Possotomè, avec restaurants et sorties organisées.</p>',
                'cartes' => [
                    ['/explorez/le-littoral-et-les-lacs/grand-popo', '/assets/img/plage-grand-popo-640x480.webp', 'Grand-Popo', 'Plages et villages de pêcheurs'],
                    ['/explorez/le-littoral-et-les-lacs/la-bouche-du-roy', '/assets/img/bouche-du-roy-640x480.webp', 'La Bouche du Roy', 'Où le Mono rejoint l’océan'],
                    ['/explorez/terre-de-traditions/ouidah-ville-du-vodun', '/assets/img/ouidah-pythons-640x480.webp', 'Visiter Ouidah', 'Mémoire et vodun'],
                ],
            ],
            [
                'id' => 'quand',
                'h2' => 'Quand partir au lac Ahémé ?',
                'html' => '<p>Le lac se visite toute l’année. La saison sèche, de novembre à mars, offre un ciel dégagé et des routes faciles. Pendant les pluies, d’avril à juillet puis en octobre, le paysage verdit et le niveau du lac monte. Pour le calme, préférez la semaine ; pour l’ambiance, venez le mercredi, jour de marché à Possotomè.</p>',
            ],
            [
                'id' => 'dormir',
                'h2' => 'Où dormir au bord du lac Ahémé ?',
                'html' => '<p>Possotomè concentre l’essentiel des hébergements : hôtels au bord de l’eau, écolodges en bois et en paille, chambres chez l’habitant. La plupart organisent les sorties en pirogue, les balades à vélo et les rencontres avec les artisans. Une ou deux nuits suffisent pour profiter du lac sans se presser ; les week-ends et les vacances scolaires, les Cotonois viennent nombreux, pensez à réserver.</p>',
            ],
            [
                'id' => 'duree',
                'h2' => 'Combien de temps rester au lac Ahémé ?',
                'html' => '<p>Une journée depuis Cotonou permet une sortie en pirogue et un déjeuner au bord de l’eau. Une nuit ajoute le coucher et le lever du soleil, les plus beaux moments sur le lac. Deux nuits laissent le temps d’une balade à vélo, d’une visite d’artisans et d’une vraie pause dans un circuit chargé. C’est l’étape que les voyageurs regrettent le plus souvent d’avoir écourtée.</p>',
            ],
        ],
        'liens' => [
            '/explorez/itineraires/benin-en-7-jours' => 'Le Bénin en 7 jours',
            '/explorez/le-littoral-et-les-lacs' => 'Plages et lacs du Bénin',
            '/activites/sejour-sur-le-lac' => 'Séjour sur le lac',
            '/sejourner/hebergements' => 'Où dormir au Bénin',
        ],
    ],
];
