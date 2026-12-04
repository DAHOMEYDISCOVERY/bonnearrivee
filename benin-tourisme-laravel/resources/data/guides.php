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
<p>Autour de Natitingou et de Boukoumbé, les Betammaribé vivent dans des maisons de terre à étage, les tata somba. La chaîne de l’Atacora se parcourt à pied, entre villages, cascades de Kota et de Tanougou, et points de vue sur la plaine.</p>
<p><strong>Avant de partir dans le nord :</strong> les zones frontalières font l’objet de restrictions officielles. Consultez notre page Sécurité et les avis aux voyageurs de votre pays, et organisez cette partie du voyage avec un opérateur local.</p>',
                'cartes' => [
                    ['/explorez/naturellement-sauvage/le-parc-de-la-pendjari', '/assets/img/pendjari-lion-640x480.webp', 'Le parc de la Pendjari', 'Safari au nord du Bénin'],
                    ['/explorez/terre-de-traditions/le-pays-betammaribe', '/assets/img/tata-somba-640x480.webp', 'Les tata somba', 'Le pays betammaribe'],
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
];
