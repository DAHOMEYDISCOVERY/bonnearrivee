<?php

/*
 * Référencement : title, meta description et H1 visés par page
 * (audit SEO du 3 décembre 2026).
 *
 * - title : sans « | Bonne Arrivée » ; le suffixe est ajouté par App\Support\Seo
 *   seulement si le total tient en 60 caractères.
 * - description : 155 caractères au plus (au-delà, Google coupe).
 * - Un title ou une description modifiés au back-office (table `pages`) restent
 *   prioritaires : ces valeurs ne remplacent que les textes d'origine.
 * - Les H1 sont écrits directement dans les vues.
 */

return [
    // Les textes ci-dessous passent devant ceux de l'écran « Pages » du back-office.
    'imposer' => true,
    'suffixe' => ' | Bonne Arrivée',
    'max_title' => 60,
    'max_description' => 155,

    'pages' => [
        // Itinéraires et destinations ajoutés (audit SEO du 5 décembre 2026)
        '/explorez/itineraires/benin-en-7-jours' => [
            'title' => 'Le Bénin en 7 jours : itinéraire jour par jour',
            'description' => 'Cotonou, Ganvié, Porto-Novo, Ouidah, Grand-Popo, le lac Ahémé et Abomey : un itinéraire d’une semaine dans le sud du Bénin, étape par étape.',
        ],
        '/explorez/itineraires/benin-en-10-jours' => [
            'title' => 'Le Bénin en 10 jours : de la côte à l’Atacora',
            'description' => 'Dix jours du sud au nord : Ganvié, Ouidah, Abomey, Dassa-Zoumè, Djougou, Natitingou et les tata somba. Itinéraire détaillé et conseils pratiques.',
        ],
        '/explorez/itineraires/benin-en-14-jours' => [
            'title' => 'Le Bénin en 14 jours : le grand tour du pays',
            'description' => 'Deux semaines au Bénin : côte, lacs, royaumes, collines, Parakou, villages taneka et Atacora. L’itinéraire complet jour par jour.',
        ],
        '/explorez/les-cinq-benin/le-centre-mystique/dassa-zoume' => [
            'title' => 'Dassa-Zoumè : collines, grotte d’Arigbo, que voir',
            'description' => 'Les collines de granit, la grotte Notre-Dame d’Arigbo, le royaume idaasha : que voir à Dassa-Zoumè, comment y aller et où dormir.',
        ],
        '/explorez/les-cinq-benin/le-grand-nord/natitingou' => [
            'title' => 'Natitingou : que voir, chutes de Kota, tata somba',
            'description' => 'Musée régional, chutes de Kota, Koussoukoingou et pays tata somba : que voir à Natitingou et autour, la porte de l’Atacora.',
        ],
        '/explorez/les-cinq-benin/le-grand-nord/tata-somba' => [
            'title' => 'Tata somba : visiter les maisons de l’Atacora',
            'description' => 'Tata somba (takienta) du Koutammakou, classé à l’Unesco : architecture, autels, où les voir entre Natitingou et Boukoumbé, nuit chez l’habitant.',
        ],
        '/explorez/les-cinq-benin/le-grand-nord/parakou' => [
            'title' => 'Parakou : palais royal, marchés, que faire',
            'description' => 'Palais royal de Kobourou, marché Arzèkè, quartier Zongo, cuisine du Borgou : que voir et que faire à Parakou, la grande ville du nord du Bénin.',
        ],
        '/explorez/les-cinq-benin/le-grand-nord/djougou' => [
            'title' => 'Djougou et les villages taneka : que voir',
            'description' => 'Marchés, palais de Kilir et villages taneka accrochés à la montagne : que voir à Djougou, carrefour commerçant du nord du Bénin.',
        ],
        '/explorez/le-littoral-et-les-lacs/lac-aheme-possotome' => [
            'title' => 'Lac Ahémé et Possotomè : pirogue, source, villages',
            'description' => 'Sortie en pirogue, source thermale, marché du mercredi et villages de pêcheurs : que faire au lac Ahémé et à Possotomè, à 1 h 30 de Cotonou.',
        ],
        '/' => [
            'title' => 'Tourisme au Bénin : que voir, que faire',
            'description' => 'Le guide du Bénin écrit sur place : Ouidah, Ganvié, Abomey, Cotonou, Grand-Popo. Lieux à visiter, où dormir, quand partir.',
        ],

        // Découvrez
        '/explorez' => [
            'title' => 'Découvrir le Bénin : régions, nature, traditions',
            'description' => 'Littoral et lacs, parcs du Nord, vodun et royaumes, cinq grandes régions : ce qu’il y a à découvrir au Bénin, du golfe de Guinée à l’Atacora.',
        ],
        '/explorez/que-voir-au-benin' => [
            'title' => 'Que voir au Bénin : les incontournables',
            'description' => 'Ouidah, Ganvié, les palais d’Abomey, Porto-Novo, Grand-Popo, les tata somba : les lieux à visiter au Bénin, par ceux qui y vivent.',
        ],
        '/explorez/cotonou' => [
            'title' => 'Que faire à Cotonou ? Visites, marchés, sorties',
            'description' => 'Marché Dantokpa, place de l’Amazone, plages, Petit Train, restaurants et sorties : que faire à Cotonou en un jour ou un week-end.',
        ],
        '/explorez/le-littoral-et-les-lacs' => [
            'title' => 'Plages et lacs du Bénin : Grand-Popo, Ganvié, Nokoué',
            'description' => 'De Grand-Popo à Sèmè-Kpodji : les plages, la Bouche du Roy, la mangrove, Ganvié et le lac Nokoué. Que voir sur le littoral du Bénin.',
        ],
        '/explorez/le-littoral-et-les-lacs/ganvie' => [
            'title' => 'Ganvié : visiter la cité lacustre du lac Nokoué',
            'description' => 'Comment aller à Ganvié, combien de temps prévoir, quand venir : la visite en pirogue du grand village lacustre du lac Nokoué, au nord de Cotonou.',
        ],
        '/explorez/le-littoral-et-les-lacs/grand-popo' => [
            'title' => 'Grand-Popo : plages et Bouche du Roy',
            'description' => 'Grand-Popo, ses plages, la Bouche du Roy et les villages de pêcheurs : que faire et où dormir sur la côte ouest du Bénin.',
        ],
        '/explorez/le-littoral-et-les-lacs/la-bouche-du-roy' => [
            'title' => 'La Bouche du Roy, embouchure du Mono au Bénin',
            'description' => 'Là où le Mono rejoint l’Atlantique, près de Grand-Popo : îles, mangrove, villages de pêcheurs et balade en pirogue jusqu’à la Bouche du Roy.',
        ],
        '/explorez/le-littoral-et-les-lacs/la-mangrove' => [
            'title' => 'La mangrove du sud du Bénin : lagunes et pirogue',
            'description' => 'Les palétuviers tiennent les berges des lagunes du sud du Bénin et abritent poissons et oiseaux. Où voir la mangrove et comment on la replante.',
        ],
        '/explorez/le-littoral-et-les-lacs/le-lac-nokoue' => [
            'title' => 'Le lac Nokoué, plus grand lac du Bénin',
            'description' => 'Le plus grand plan d’eau du Bénin passe chaque année de l’eau douce à l’eau salée. Pêche, villages sur pilotis, Ganvié : ce qu’on voit en pirogue.',
        ],
        '/explorez/le-littoral-et-les-lacs/peche-et-pirogue' => [
            'title' => 'Pêche et pirogue au Bénin : techniques et lieux',
            'description' => 'Senne tirée sur la plage, acadjas plantés dans le lac, nasses dans les chenaux : les techniques de pêche du Bénin, où les voir et à quelle heure.',
        ],
        '/explorez/le-littoral-et-les-lacs/profiter-du-littoral' => [
            'title' => 'Que faire sur le littoral du Bénin',
            'description' => 'Baignade, farniente, sports nautiques, balades en pirogue et couchers de soleil : les activités du littoral béninois, de Cotonou à Grand-Popo.',
        ],
        '/explorez/le-littoral-et-les-lacs/profiter-du-littoral/10-plus-belles-plages-du-benin' => [
            'title' => 'Les 10 plus belles plages du Bénin',
            'description' => 'Notre sélection des dix plus belles plages du Bénin, de Sèmè-Kpodji à Grand-Popo : ambiance, baignade, accès et conseils pour en profiter.',
        ],
        '/explorez/les-cinq-benin' => [
            'title' => 'Les régions du Bénin, du golfe à l’Atacora',
            'description' => 'Littoral, plateau, pays fon, collines, Atacora : les grandes régions du Bénin et ce qu’on vient y voir.',
        ],
        '/explorez/les-cinq-benin/la-cote-memorielle' => [
            'title' => 'La côte mémorielle du Bénin : Ouidah et le sud',
            'description' => 'Ouidah, la Route de l’Esclave, la Porte du Non-Retour, plages et lagunes : la région la plus visitée du Bénin et ce qu’on vient y voir.',
        ],
        '/explorez/les-cinq-benin/le-centre-mystique' => [
            'title' => 'Les Collines du Bénin : Dassa, Savalou',
            'description' => 'Dassa-Zoumè et ses collines, Savalou, les lieux de pèlerinage et les paysages du centre du Bénin : ce qu’il faut voir dans les Collines.',
        ],
        '/explorez/les-cinq-benin/le-grand-nord' => [
            'title' => 'Le nord du Bénin : Pendjari, Atacora, cascades',
            'description' => 'Savane, montagnes de l’Atacora, parc de la Pendjari, cascades et tata somba : la nature et les paysages du Grand Nord béninois.',
        ],
        '/explorez/les-cinq-benin/le-littoral-atlantique' => [
            'title' => 'Cotonou et le littoral atlantique du Bénin',
            'description' => 'Cotonou, Porto-Novo et leurs plages : le Grand Cotonou se vit de jour comme de nuit, entre histoire, marchés, sorties et bord de mer.',
        ],
        '/explorez/les-cinq-benin/le-plateau-royal' => [
            'title' => 'Le plateau royal du Bénin : Abomey, pays fon',
            'description' => 'Abomey, ses palais royaux et le pays fon : artisanat, mets traditionnels et histoire du royaume du Danxomè, au centre-ouest du Bénin.',
        ],
        '/explorez/les-cinq-benin/porto-novo' => [
            'title' => 'Visiter Porto-Novo, capitale du Bénin',
            'description' => 'Musée Honmè, Grande Mosquée, Jardin des Plantes et de la Nature, maisons afro-brésiliennes : que voir à Porto-Novo.',
        ],
        '/explorez/naturellement-sauvage' => [
            'title' => 'Parcs et nature au Bénin : Pendjari, W, chutes',
            'description' => 'Parc de la Pendjari, parc du W, chutes de Kota et de Tanougou, forêts sacrées : la nature du Bénin et comment la visiter.',
        ],
        '/explorez/naturellement-sauvage/la-chaine-de-latacora' => [
            'title' => 'La chaîne de l’Atacora : randonnée au nord du Bénin',
            'description' => 'Collines de quartzite, cascades, villages betammaribé et point culminant du Bénin : randonner dans la chaîne de l’Atacora.',
        ],
        '/explorez/naturellement-sauvage/la-faune-emblematique' => [
            'title' => 'Faune du Bénin : lions, éléphants, hippopotames',
            'description' => 'Lions, éléphants, hippopotames, oiseaux et varans : la faune emblématique du Bénin et où l’observer, de la Pendjari aux lagunes du sud.',
        ],
        '/explorez/naturellement-sauvage/la-faune-emblematique/le-varan-du-nil' => [
            'title' => 'Le varan du Nil au Bénin : où l’observer',
            'description' => 'C’est le plus grand lézard d’Afrique, et le plus facile à voir au Bénin : lagunes, mangroves, berges de rivière. Il file dans l’eau dès qu’on approche.',
        ],
        '/explorez/naturellement-sauvage/la-faune-emblematique/lhippopotame' => [
            'title' => 'L’hippopotame au Bénin : la Pendjari',
            'description' => 'Dans les mares et le lit de la Pendjari, des groupes d’hippopotames passent la journée dans l’eau. Où et quand les observer au Bénin.',
        ],
        '/explorez/naturellement-sauvage/la-faune-emblematique/observer-les-elephants' => [
            'title' => 'Observer les éléphants au Bénin',
            'description' => 'Les éléphants de savane du nord du Bénin se concentrent dans la Pendjari. Saison, points d’eau et conseils pour les observer en safari.',
        ],
        '/explorez/naturellement-sauvage/la-faune-emblematique/observer-les-oiseaux' => [
            'title' => 'Observer les oiseaux au Bénin',
            'description' => 'Lagunes et lac Nokoué au sud, savane soudanienne au nord : où observer les oiseaux au Bénin, et les espèces qu’on ne voit pas en Europe.',
        ],
        '/explorez/naturellement-sauvage/le-parc-de-la-pendjari' => [
            'title' => 'Parc de la Pendjari : safari au nord du Bénin',
            'description' => 'Une savane où vivent les derniers lions d’Afrique de l’Ouest : faune, saison, accès et organisation d’un safari dans le parc de la Pendjari.',
        ],
        '/explorez/naturellement-sauvage/le-parc-w' => [
            'title' => 'Le parc national du W au Bénin',
            'description' => 'Savane, éléphants et méandres du Niger : le plus grand espace sauvage du Bénin, aujourd’hui situé en zone déconseillée par les autorités.',
        ],
        '/explorez/naturellement-sauvage/les-chutes-de-tanougou' => [
            'title' => 'Chutes de Tanougou : baignade dans l’Atacora',
            'description' => 'À l’est de Tanguiéta, des cascades et des vasques où l’on se baigne en respectant les règles locales : accès, saison et conseils de visite.',
        ],
        '/explorez/naturellement-sauvage/les-incontournables' => [
            'title' => 'Les sites naturels incontournables du Bénin',
            'description' => 'Bouche du Roy, parcs du Nord, chutes, lacs et forêts : les sites naturels à ne pas manquer au Bénin, et comment les visiter.',
        ],
        '/explorez/terre-de-traditions' => [
            'title' => 'Vaudou et traditions au Bénin : Ouidah, Abomey',
            'description' => 'Cérémonies vaudou, Zangbeto, Egungun, palais d’Abomey, fêtes de janvier : les traditions du Bénin et où les vivre.',
        ],
        '/explorez/terre-de-traditions/a-faire-absolument' => [
            'title' => 'À faire absolument au Bénin',
            'description' => 'Traversée en pirogue vers Ganvié, marché local, cérémonie, cuisine de rue : les expériences à vivre absolument pendant un séjour au Bénin.',
        ],
        '/explorez/terre-de-traditions/la-beaute-beninoise' => [
            'title' => 'La beauté au Bénin : coiffures, pagnes, codes',
            'description' => 'Coiffure, tenue, pagne assorti : au Bénin, se préparer est un acte public. Ce que disent la beauté et l’apparence dans la société béninoise.',
        ],
        '/explorez/terre-de-traditions/la-cuisine-beninoise-melange-de-saveurs' => [
            'title' => 'Cuisine béninoise : plats typiques à goûter',
            'description' => 'Amiwo, pâte rouge, akassa, gari, poisson braisé : les plats typiques du Bénin, leurs saveurs et où les goûter.',
        ],
        '/explorez/terre-de-traditions/la-dot-et-le-mariage' => [
            'title' => 'La dot et le mariage coutumier au Bénin',
            'description' => 'Au Bénin, on se marie trois fois : à la coutume, à la mairie et au culte. Comment se déroulent la dot et le mariage coutumier.',
        ],
        '/explorez/terre-de-traditions/la-route-des-saveurs' => [
            'title' => 'Produits du terroir du Bénin : la route des saveurs',
            'description' => 'Anacarde, gingembre, karité, piment : les produits du terroir béninois, d’où ils viennent et où les goûter ou les acheter.',
        ],
        '/explorez/terre-de-traditions/la-route-des-saveurs/lanacarde' => [
            'title' => 'L’anacarde au Bénin : noix de cajou et pomme',
            'description' => 'Derrière la noix de cajou, un fruit charnu méconnu et une grande filière d’exportation. Le centre du Bénin s’en couvre en saison sèche.',
        ],
        '/explorez/terre-de-traditions/la-route-des-saveurs/le-gingembre' => [
            'title' => 'Le gingembre au Bénin : jus et cuisine',
            'description' => 'Râpé dans les sauces, vendu en jus glacé au bord de la route : le gingembre est l’un des goûts les plus immédiats du Bénin. Où le boire.',
        ],
        '/explorez/terre-de-traditions/la-route-des-saveurs/le-karite' => [
            'title' => 'Le karité au Bénin : arbre, beurre et savoir-faire',
            'description' => 'Un arbre qu’on ne plante presque jamais, des amandes ramassées à l’aube, un beurre baratté à la main : au nord du Bénin, le karité est l’affaire des femmes.',
        ],
        '/explorez/terre-de-traditions/la-route-des-saveurs/le-piment' => [
            'title' => 'Le piment dans la cuisine béninoise',
            'description' => 'Au Bénin, le piment ne relève pas le plat : il le construit. Sauces, pâte rouge, bols posés à côté de l’aloko : comment le lire, et où l’acheter.',
        ],
        '/explorez/terre-de-traditions/le-gelede' => [
            'title' => 'Le Gèlèdè, masques des mères au Bénin',
            'description' => 'Dans le sud-est du Bénin, une société de masques yoruba-nago rend hommage aux mères : chants satiriques, tambours et masques sculptés.',
        ],
        '/explorez/terre-de-traditions/le-marche-dantokpa' => [
            'title' => 'Marché Dantokpa à Cotonou : ce qu’il faut savoir',
            'description' => 'Le plus grand marché du Bénin, à Cotonou, transfère ses commerçants vers de nouveaux sites depuis 2026. Ce qu’il faut savoir avant d’y aller.',
        ],
        '/explorez/terre-de-traditions/le-pagne-et-le-tissage' => [
            'title' => 'Pagne et tissage au Bénin : wax, tentures d’Abomey',
            'description' => 'Le wax, devenu une langue en Afrique de l’Ouest, et les tentures appliquées d’Abomey : comment le pagne se nomme, s’achète et se porte au Bénin.',
        ],
        '/explorez/terre-de-traditions/le-pays-betammaribe' => [
            'title' => 'Le pays betammaribe : peuple, rites et culture',
            'description' => 'Qui sont les Betammaribe de l’Atacora ? Leur nom, leurs rites de passage, leurs scarifications et leur habitat, et comment les rencontrer avec respect.',
        ],
        '/explorez/terre-de-traditions/le-royaume-du-danxome' => [
            'title' => 'Le royaume du Dahomey (Danxomè) et Abomey',
            'description' => 'Pendant deux siècles et demi, une dynastie fon a fait d’Abomey une puissance tournée vers l’Atlantique. L’histoire du royaume du Dahomey.',
        ],
        '/explorez/terre-de-traditions/le-vodun' => [
            'title' => 'Le vodun (vaudou) au Bénin, une religion vivante',
            'description' => 'Ni magie noire ni décor : le vodun est une religion structurée, pratiquée chaque jour au sud du Bénin. Divinités, cultes et respect des lieux.',
        ],
        '/explorez/terre-de-traditions/le-zangbeto' => [
            'title' => 'Le Zangbéto, gardien de la nuit au Bénin',
            'description' => 'Une meule de raphia qui tourne sur la place, des tambours, un quartier qui se tait : le Zangbéto, gardien vodun (vaudou) de la nuit.',
        ],
        '/explorez/terre-de-traditions/les-amazones-du-dahomey' => [
            'title' => 'Les Amazones du Dahomey (agojie) : leur histoire',
            'description' => 'Pendant près de deux siècles, le royaume d’Abomey a aligné des régiments de femmes soldats, les agojie, que l’Europe appelait « Amazones ».',
        ],
        '/explorez/terre-de-traditions/les-palais-royaux-dabomey' => [
            'title' => 'Abomey : palais royaux et royaume du Dahomey',
            'description' => 'Les palais royaux d’Abomey classés à l’UNESCO, le musée historique, les temples : l’histoire du royaume du Dahomey sur place.',
        ],
        '/explorez/terre-de-traditions/les-traditions-locales' => [
            'title' => 'Traditions du Bénin : mariage, beauté, masques',
            'description' => 'Mariage coutumier, beauté, masques, cultes et fêtes : partez à la rencontre des traditions du Bénin et des façons de les vivre avec respect.',
        ],
        '/explorez/terre-de-traditions/les-vodun-days' => [
            'title' => 'Vodun Days : la fête du vaudou de Ouidah',
            'description' => 'Chaque janvier, Ouidah accueille la fête du vodun (vaudou), devenue festival international en 2024 : origine, rites, masques et sens de la fête.',
        ],
        '/explorez/terre-de-traditions/ouidah-ville-du-vodun' => [
            'title' => 'Que voir à Ouidah, ville du vodun (vaudou)',
            'description' => 'La Route de l’Esclave, la Porte du Non-Retour, le temple des Pythons, la forêt sacrée de Kpassè : que voir à Ouidah.',
        ],

        // Vivez
        '/activites' => [
            'title' => 'Que faire au Bénin : circuits, safaris, lacs',
            'description' => 'Circuits historiques à Ouidah et Abomey, safari dans la Pendjari, randonnée dans l’Atacora, pirogue sur le lac Nokoué : les activités au Bénin.',
        ],
        '/activites/les-operateurs-de-safari' => [
            'title' => 'Safari au Bénin : les opérateurs de la Pendjari',
            'description' => 'Les opérateurs de safari au Bénin pour visiter le parc de la Pendjari : agences, guides et conseils pour organiser votre sortie dans le nord.',
        ],
        '/activites/safari-et-randonnee' => [
            'title' => 'Safari et randonnée au Bénin : Pendjari, Atacora',
            'description' => 'Safari dans la Pendjari, randonnée dans l’Atacora, chutes et villages tata somba : les activités nature du nord du Bénin.',
        ],
        '/activites/sejour-sur-le-lac' => [
            'title' => 'Ganvié et le lac Nokoué : balade en pirogue',
            'description' => 'Balade en pirogue à Ganvié, nuit sur le lac Nokoué, marché flottant : organiser un séjour sur le lac au Bénin.',
        ],
        '/activites/sur-les-traces-de-lhistoire' => [
            'title' => 'Circuits historiques au Bénin : Ouidah, Abomey',
            'description' => 'Route de l’Esclave, Porte du Non-Retour, palais royaux d’Abomey, Porto-Novo : les circuits pour découvrir l’histoire du Bénin.',
        ],
        '/activites/sur-les-traces-de-lhistoire/la-route-de-lesclave' => [
            'title' => 'La Route de l’Esclave à Ouidah : la visite',
            'description' => 'De la place Chacha à la Porte du Non-Retour, la Route de l’Esclave de Ouidah se parcourt à pied : six stations, l’histoire de la traite et sa mémoire.',
        ],
        '/activites/sur-les-traces-de-lhistoire/retour-aux-racines' => [
            'title' => 'Retour aux racines : tourisme de mémoire au Bénin',
            'description' => 'Route de l’Esclave, Porte du Non-Retour, Arbre de l’Oubli, Abomey : un voyage de mémoire pour la diaspora afrodescendante.',
        ],
        '/actualites' => [
            'title' => 'Actualités du tourisme au Bénin',
            'description' => 'Événements, appels à projets et nouveautés du tourisme au Bénin : les dernières actualités publiées par la rédaction de Bonne Arrivée.',
        ],

        // Organisez
        '/sejourner' => [
            'title' => 'Organiser un voyage au Bénin',
            'description' => 'Où dormir, où manger, comment se déplacer, que faire le soir : tout pour organiser votre séjour au Bénin, avec des adresses repérées sur place.',
        ],
        '/sejourner/hebergements' => [
            'title' => 'Où dormir au Bénin : hôtels Cotonou, Ouidah, Grand-Popo',
            'description' => 'Hôtels, chambres d’hôtes et lodges à Cotonou, Ouidah, Grand-Popo et dans le nord. Trouvez où dormir au Bénin et réservez.',
        ],
        '/sejourner/hebergements/chambres-dhotes' => [
            'title' => 'Chambres d’hôtes au Bénin : dormir chez l’habitant',
            'description' => 'Une chambre chez l’habitant, une cour partagée, un petit déjeuner sur la terrasse : la formule souvent la plus juste pour dormir au Bénin.',
        ],
        '/sejourner/hebergements/gites-et-lodges' => [
            'title' => 'Gîtes et lodges au Bénin : parcs et lacs',
            'description' => 'Campements, gîtes villageois, lodges de brousse : dormir au plus près des parcs du Nord et des lacs du Sud, au cœur du site qu’on est venu voir.',
        ],
        '/sejourner/hebergements/hotels' => [
            'title' => 'Hôtels au Bénin : Cotonou, Ouidah, Grand-Popo',
            'description' => 'Hôtels d’affaires à Cotonou, hôtels de plage à Ouidah et Grand-Popo, adresses du nord : trouver et réserver un hôtel au Bénin.',
        ],
        '/sejourner/hebergements/ou-dormir' => [
            'title' => 'Dormir au Bénin, région par région',
            'description' => 'Du grand hôtel de Cotonou à la chambre dans une tata de l’Atacora : l’offre d’hébergement du Bénin, ville par ville et région par région.',
        ],
        '/sejourner/restauration' => [
            'title' => 'Manger au Bénin : maquis, restaurants, traiteurs',
            'description' => 'Maquis de quartier, restaurants de Cotonou, cuisine de rue et traiteurs : comment et où bien manger au Bénin, à tous les budgets.',
        ],
        '/sejourner/restauration/restaurants' => [
            'title' => 'Restaurants et maquis au Bénin : mode d’emploi',
            'description' => 'Le maquis de quartier, la table de rue, le restaurant climatisé de Cotonou : trois façons de manger béninois, et trois budgets.',
        ],
        '/sejourner/restauration/traiteurs' => [
            'title' => 'Traiteurs au Bénin : repas livrés et réceptions',
            'description' => 'Pour un événement, une réception ou un repas livré, la restauration béninoise se commande aussi. Voici comment ça marche.',
        ],
        '/sejourner/toutes-les-infos-pratiques' => [
            'title' => 'Infos pratiques pour voyager au Bénin',
            'description' => 'Visa, vaccins, argent, sécurité, transports, climat : les informations pratiques pour préparer un voyage au Bénin, vérifiées aux sources officielles.',
        ],
        '/sejourner/toutes-les-infos-pratiques/argent-et-paiements' => [
            'title' => 'Argent au Bénin : franc CFA, retraits, paiements',
            'description' => 'Le Bénin utilise le franc CFA, à parité fixe avec l’euro : convertir sans calculette, où retirer de l’argent et quand la carte bancaire ne sert pas.',
        ],
        '/sejourner/toutes-les-infos-pratiques/avant-de-partir' => [
            'title' => 'Préparer son voyage au Bénin : la checklist',
            'description' => 'Six semaines avant, deux semaines avant, la veille : ce qu’il faut avoir réglé, dans l’ordre, avant de partir au Bénin.',
        ],
        '/sejourner/toutes-les-infos-pratiques/budget' => [
            'title' => 'Budget voyage au Bénin : combien prévoir ?',
            'description' => 'Prix d’un hôtel, d’un repas, d’un zem, d’un guide, d’une entrée de musée : combien coûte une semaine ou deux au Bénin.',
        ],
        '/sejourner/toutes-les-infos-pratiques/comment-venir' => [
            'title' => 'Comment venir au Bénin : avion, route, frontières',
            'description' => 'Un aéroport international à Cotonou, des frontières terrestres et un port : les portes d’entrée du Bénin et ce qu’elles impliquent.',
        ],
        '/sejourner/toutes-les-infos-pratiques/formalites-et-visa' => [
            'title' => 'Visa Bénin, vaccins et formalités d’entrée',
            'description' => 'E-visa, passeport, vaccin contre la fièvre jaune, monnaie, sécurité : ce qu’il faut régler avant de partir au Bénin.',
        ],
        '/sejourner/toutes-les-infos-pratiques/guides-et-brochures' => [
            'title' => 'Guides et brochures sur le Bénin',
            'description' => 'Ce que ce site met à disposition, ce qui existe ailleurs, et ce qu’il vaut mieux demander sur place plutôt que de télécharger.',
        ],
        '/sejourner/toutes-les-infos-pratiques/les-liens-utiles' => [
            'title' => 'Liens utiles pour voyager au Bénin',
            'description' => 'Les adresses officielles à consulter vous-même avant un voyage au Bénin : formalités, santé, sécurité, transports.',
        ],
        '/sejourner/toutes-les-infos-pratiques/quand-partir' => [
            'title' => 'Quand partir au Bénin ? Climat et meilleure période',
            'description' => 'Saison sèche, saison des pluies, harmattan : le climat du Bénin du sud au nord, et la meilleure période pour partir selon votre itinéraire.',
        ],
        '/sejourner/toutes-les-infos-pratiques/sante-et-vaccins' => [
            'title' => 'Santé au Bénin : fièvre jaune, paludisme',
            'description' => 'Vaccin contre la fièvre jaune obligatoire, prévention du paludisme, eau et alimentation : préparer sa santé 4 à 6 semaines avant le départ.',
        ],
        '/sejourner/toutes-les-infos-pratiques/se-deplacer' => [
            'title' => 'Transports au Bénin : zémidjan, bus, taxi-brousse',
            'description' => 'Zémidjan en ville, bus climatisés vers le nord, taxis-brousse ailleurs : les codes et les durées réelles pour traverser le Bénin.',
        ],
        '/sejourner/toutes-les-infos-pratiques/securite' => [
            'title' => 'Sécurité au Bénin : conseils aux voyageurs',
            'description' => 'Le sud du Bénin se visite normalement, le nord frontalier fait l’objet de restrictions officielles. Ce que disent les avis aux voyageurs.',
        ],
        '/sejourner/toutes-les-infos-pratiques/services-en-pratique' => [
            'title' => 'Électricité, internet, téléphone au Bénin',
            'description' => 'Électricité, téléphone, internet, langues, décalage horaire, jours fériés : les détails pratiques qui règlent une journée au Bénin.',
        ],
        '/sejourner/toutes-les-infos-pratiques/vie-pratique' => [
            'title' => 'Vie pratique au Bénin : horaires, réseau, usages',
            'description' => 'Décalage horaire, réseau mobile, internet, transports : les informations de la vie quotidienne à connaître pendant un séjour au Bénin.',
        ],
        '/sejourner/toutes-les-infos-pratiques/nous-contacter' => [
            'title' => 'Nous contacter',
            'description' => 'Contactez l’équipe Bonne Arrivée : formulaire, téléphone, WhatsApp, e-mail, adresse à Cotonou et horaires. Réponse sous 48 h ouvrées.',
        ],

        // Pages hors registre (titres définis dans routes/web.php)
        '/sejourner/restaurants' => [
            'title' => 'Où manger au Bénin : restaurants et cuisine locale',
            'description' => 'Restaurants à Cotonou et ailleurs, plats typiques à goûter (amiwo, akassa, poisson braisé) : où bien manger au Bénin.',
        ],
        '/sejourner/ou-sortir' => [
            'title' => 'Où sortir à Cotonou : bars, concerts, soirées',
            'description' => 'Bars, maquis, concerts et soirées à Cotonou et dans les grandes villes du Bénin : les adresses pour sortir le soir.',
        ],
        '/sejourner/se-deplacer' => [
            'title' => 'Se déplacer au Bénin : zem, taxi, voiture, bus',
            'description' => 'Zémidjan, taxi, location de voiture avec chauffeur, bus entre les villes : comment se déplacer au Bénin.',
        ],
        '/sejourner/se-divertir' => [
            'title' => 'Se divertir au Bénin : musées, art, cinéma',
            'description' => 'Musées et palais royaux, art contemporain, cinéma, nature et sorties en famille : les meilleures idées pour se divertir au Bénin.',
        ],
        '/sejourner/se-depenser' => [
            'title' => 'Sport au Bénin : marathon, vélo, surf, randonnée',
            'description' => 'Marathons, Tour cycliste du Bénin, golf, padel, surf, pagaie sur le lac Ahémé, randonnée dans l’Atacora : où faire du sport au Bénin.',
        ],
        '/benin-en-fete' => [
            'title' => 'Fêtes et festivals au Bénin : l’agenda',
            'description' => 'Vodun Days à Ouidah, Festival des Masques, La Gaani, JISTNA, Weloveya : l’agenda des grandes fêtes et des festivals du Bénin.',
        ],
        '/benin-en-fete/vodun-days' => [
            'title' => 'Vodun Days 2027 : la fête du vaudou à Ouidah',
            'description' => 'Les Vodun Days, fête du vodun (vaudou), du 2 au 9 janvier 2027 à Ouidah : programme, Zangbeto, cérémonies, où dormir et comment s’organiser.',
        ],
        '/benin-en-fete/weloveya' => [
            'title' => 'WeLovEya 2026 à Cotonou : dates et programme',
            'description' => 'WeLovEya, le festival afro-urbain de Cotonou, les 26 et 27 décembre 2026 place de l’Amazone : programme, artistes, accès et conseils.',
        ],
        '/benin-en-fete/jistna' => [
            'title' => 'JISTNA 2027 à Ouidah : date et programme',
            'description' => 'Le 23 août 2027 à Ouidah, Journée internationale du souvenir de la traite négrière et de son abolition : commémorations et lieux de mémoire.',
        ],
        '/benin-en-fete/la-gaani' => [
            'title' => 'La Gaani de Nikki 2027 : dates et programme',
            'description' => 'La Gaani, fête traditionnelle des Baatombu célébrée à Nikki, dans le nord du Bénin : cavaliers, tambours royaux et cérémonies.',
        ],
        '/benin-en-fete/festival-des-masques' => [
            'title' => 'Festival des Masques de Porto-Novo 2027',
            'description' => 'Deux journées qui rassemblent à Porto-Novo les grandes traditions masquées du Bénin et de la sous-région : programme et conseils de visite.',
        ],
        '/a-propos' => [
            'title' => 'À propos : le portail du tourisme au Bénin',
            'description' => 'Bonne Arrivée, portail du tourisme et de l’attractivité au Bénin : sa mission, son équipe éditoriale et les partenaires de son écosystème.',
        ],
        '/credits-photos' => [
            'title' => 'Crédits photos et cartographie',
            'description' => 'Crédits photos et cartographie du portail Bonne Arrivée : auteurs, licences et sources (Wikimedia Commons, OpenStreetMap, Natural Earth).',
        ],
        '/plan-du-site' => [
            'title' => 'Plan du site',
            'description' => 'Toutes les pages du portail Bonne Arrivée : destinations, activités, fêtes, infos pratiques et guides pour préparer un voyage au Bénin.',
        ],
        '/mentions-legales' => [
            'title' => 'Mentions légales',
            'description' => 'Mentions légales du portail Bonne Arrivée : éditeur, réalisation, hébergement, données personnelles, cookies et droits d’auteur.',
        ],
        '/offres/hotel-du-lac-nokoue-cotonou-bj-3332266' => [
            'title' => 'Hôtel du Lac Nokoué, Abomey-Calavi',
            'description' => 'Hôtel du Lac Nokoué à Abomey-Calavi : situation, accès, contact et idées de visites autour du lac Nokoué et de Ganvié.',
        ],
        '/offres/le-maquis-royal-abomey-bj-3329842' => [
            'title' => 'Le Maquis Royal, restaurant à Abomey',
            'description' => 'Le Maquis Royal, restaurant à Abomey : situation, contact et idées de visites autour des palais royaux.',
        ],
        '/offres/pendjari-safari-tours-natitingou-bj-3313618' => [
            'title' => 'Pendjari Safari Tours, safaris depuis Natitingou',
            'description' => 'Pendjari Safari Tours, opérateur de safaris basé à Natitingou : sorties dans le parc de la Pendjari, contact et conseils pratiques.',
        ],
        '/quand-partir' => [
            'title' => 'Climat du Bénin mois par mois',
            'description' => 'Températures, pluies et saisons, mois par mois, au sud et au nord du Bénin : le calendrier du climat pour choisir les dates de votre voyage.',
        ],
        '/agenda' => [
            'title' => 'Agenda du Bénin : fêtes et événements par mois',
            'description' => 'Fêtes traditionnelles, festivals, événements sportifs et culturels : l’agenda du Bénin, mois par mois, pour caler votre voyage.',
        ],
        '/ambassades-au-benin' => [
            'title' => 'Ambassades au Bénin : adresses à Cotonou',
            'description' => 'Les ambassades et représentations diplomatiques au Bénin : adresses à Cotonou, téléphones, e-mails, horaires et conseils pour vos démarches.',
        ],
        '/regie-publicitaire' => [
            'title' => 'Régie publicitaire : bannières et tarifs',
            'description' => 'Annoncez sur bonnearrivee.bj : emplacements de bannières, tarifs mensuels et réservation pour toucher les voyageurs qui préparent leur séjour au Bénin.',
        ],
        '/carte-du-benin' => [
            'title' => 'Carte interactive du Bénin : régions et villes',
            'description' => 'Explorez le Bénin en quatre niveaux : vols directs depuis Cotonou, Afrique de l’Ouest, golfe de Guinée et les 12 départements du pays.',
        ],
        '/guide-conversation' => [
            'title' => 'Parler fon et yoruba : guide de conversation',
            'description' => 'Saluer, remercier, demander son chemin, négocier : les expressions utiles en fon et en yoruba pour un voyage au Bénin.',
        ],
        '/timeline-benin' => [
            'title' => 'Histoire du Bénin : la chronologie',
            'description' => 'Du royaume du Danxomè à aujourd’hui : les grandes dates de l’histoire du Bénin, sur une frise chronologique.',
        ],
        '/convertisseur' => [
            'title' => 'Convertisseur franc CFA (XOF) en euro et dollar',
            'description' => 'Convertissez les francs CFA (XOF) en euros et en dollars, et inversement : le taux fixe avec l’euro et des repères de prix au Bénin.',
        ],
        '/checklist' => [
            'title' => 'Checklist de voyage au Bénin',
            'description' => 'Documents, santé, argent, bagages : la liste à cocher pour ne rien oublier avant un voyage au Bénin.',
        ],
    ],

    /*
     * Pages de lieux : données structurées TouristDestination / TouristAttraction
     * (App\Http\Middleware\SeoMarkup).
     */
    // Prochaine édition des fêtes (balisage Event). Dates exactes uniquement :
    // ajoutez La Gaani et le Festival des Masques dès l'annonce officielle.
    'evenements' => [
        'vodun-days' => ['nom' => 'Vodun Days 2027', 'debut' => '2027-01-02', 'fin' => '2027-01-09', 'lieu' => 'Ouidah', 'ville' => 'Ouidah', 'region' => 'Atlantique', 'organisateur' => 'Agence Bénin Tourisme', 'organisateur_url' => 'https://vodundays.bj/'],
        'weloveya' => ['nom' => 'WeLovEya 2026', 'debut' => '2026-12-26', 'fin' => '2026-12-27', 'lieu' => 'Place de l’Amazone', 'ville' => 'Cotonou', 'region' => 'Littoral', 'organisateur' => 'Fondation Eya'],
        'jistna' => ['nom' => 'JISTNA 2027', 'debut' => '2027-08-23', 'fin' => '2027-08-23', 'lieu' => 'Plage de Ouidah, Porte du Non-Retour', 'ville' => 'Ouidah', 'region' => 'Atlantique', 'organisateur' => 'Ministère du Tourisme, de la Culture et des Arts du Bénin', 'gratuit' => true],
    ],

    'lieux' => [
        '/explorez/les-cinq-benin/le-centre-mystique/dassa-zoume' => ['type' => 'TouristDestination', 'name' => 'Dassa-Zoumè', 'locality' => 'Dassa-Zoumè', 'region' => 'Collines'],
        '/explorez/les-cinq-benin/le-grand-nord/natitingou' => ['type' => 'TouristDestination', 'name' => 'Natitingou', 'locality' => 'Natitingou', 'region' => 'Atacora'],
        '/explorez/les-cinq-benin/le-grand-nord/tata-somba' => ['type' => 'TouristDestination', 'name' => 'Tata somba du Koutammakou', 'locality' => 'Boukoumbé', 'region' => 'Atacora'],
        '/explorez/les-cinq-benin/le-grand-nord/parakou' => ['type' => 'TouristDestination', 'name' => 'Parakou', 'locality' => 'Parakou', 'region' => 'Borgou'],
        '/explorez/les-cinq-benin/le-grand-nord/djougou' => ['type' => 'TouristDestination', 'name' => 'Djougou', 'locality' => 'Djougou', 'region' => 'Donga'],
        '/explorez/le-littoral-et-les-lacs/lac-aheme-possotome' => ['type' => 'TouristDestination', 'name' => 'Lac Ahémé et Possotomè', 'locality' => 'Bopa', 'region' => 'Mono'],
        // Fiches /offres : établissements (données structurées Hotel, Restaurant, TravelAgency).
        '/offres/hotel-du-lac-nokoue-cotonou-bj-3332266' => ['type' => 'Hotel', 'name' => 'Hôtel du Lac Nokoué', 'locality' => 'Abomey-Calavi', 'region' => 'Atlantique'],
        '/offres/le-maquis-royal-abomey-bj-3329842' => ['type' => 'Restaurant', 'name' => 'Le Maquis Royal', 'locality' => 'Abomey', 'region' => 'Zou'],
        '/offres/pendjari-safari-tours-natitingou-bj-3313618' => ['type' => 'TravelAgency', 'name' => 'Pendjari Safari Tours', 'locality' => 'Natitingou', 'region' => 'Atacora'],
        '/explorez/le-littoral-et-les-lacs/ganvie' => ['type' => 'TouristDestination', 'name' => 'Ganvié', 'locality' => 'Sô-Ava', 'region' => 'Atlantique', 'geo' => [6.4667, 2.4167]],
        '/explorez/le-littoral-et-les-lacs/grand-popo' => ['type' => 'TouristDestination', 'name' => 'Grand-Popo', 'locality' => 'Grand-Popo', 'region' => 'Mono'],
        '/explorez/le-littoral-et-les-lacs/la-bouche-du-roy' => ['type' => 'TouristAttraction', 'name' => 'Bouche du Roy', 'locality' => 'Grand-Popo', 'region' => 'Mono'],
        '/explorez/le-littoral-et-les-lacs/le-lac-nokoue' => ['type' => 'TouristDestination', 'name' => 'Lac Nokoué', 'region' => 'Atlantique'],
        '/explorez/le-littoral-et-les-lacs/la-mangrove' => ['type' => 'TouristAttraction', 'name' => 'Mangrove du sud du Bénin', 'region' => 'Mono'],
        '/explorez/les-cinq-benin/porto-novo' => ['type' => 'TouristDestination', 'name' => 'Porto-Novo', 'locality' => 'Porto-Novo', 'region' => 'Ouémé'],
        '/explorez/cotonou' => ['type' => 'TouristDestination', 'name' => 'Cotonou', 'locality' => 'Cotonou', 'region' => 'Littoral'],
        '/explorez/terre-de-traditions/ouidah-ville-du-vodun' => ['type' => 'TouristDestination', 'name' => 'Ouidah', 'locality' => 'Ouidah', 'region' => 'Atlantique'],
        '/activites/sur-les-traces-de-lhistoire/la-route-de-lesclave' => ['type' => 'TouristAttraction', 'name' => 'Route de l’Esclave', 'locality' => 'Ouidah', 'region' => 'Atlantique'],
        '/explorez/terre-de-traditions/les-palais-royaux-dabomey' => ['type' => 'TouristAttraction', 'name' => 'Palais royaux d’Abomey', 'locality' => 'Abomey', 'region' => 'Zou'],
        '/explorez/terre-de-traditions/le-marche-dantokpa' => ['type' => 'TouristAttraction', 'name' => 'Marché Dantokpa', 'locality' => 'Cotonou', 'region' => 'Littoral'],
        '/explorez/terre-de-traditions/le-pays-betammaribe' => ['type' => 'TouristDestination', 'name' => 'Pays betammaribe (tata somba)', 'region' => 'Atacora'],
        '/explorez/naturellement-sauvage/le-parc-de-la-pendjari' => ['type' => 'TouristAttraction', 'name' => 'Parc national de la Pendjari', 'region' => 'Atacora', 'touristType' => 'Safari'],
        '/explorez/naturellement-sauvage/le-parc-w' => ['type' => 'TouristAttraction', 'name' => 'Parc national du W', 'region' => 'Alibori'],
        '/explorez/naturellement-sauvage/les-chutes-de-tanougou' => ['type' => 'TouristAttraction', 'name' => 'Chutes de Tanougou', 'locality' => 'Tanguiéta', 'region' => 'Atacora'],
        '/explorez/naturellement-sauvage/la-chaine-de-latacora' => ['type' => 'TouristDestination', 'name' => 'Chaîne de l’Atacora', 'region' => 'Atacora'],
        '/explorez/les-cinq-benin/la-cote-memorielle' => ['type' => 'TouristDestination', 'name' => 'Côte mémorielle du Bénin'],
        '/explorez/les-cinq-benin/le-littoral-atlantique' => ['type' => 'TouristDestination', 'name' => 'Littoral atlantique du Bénin'],
        '/explorez/les-cinq-benin/le-plateau-royal' => ['type' => 'TouristDestination', 'name' => 'Plateau royal (Abomey)', 'region' => 'Zou'],
        '/explorez/les-cinq-benin/le-centre-mystique' => ['type' => 'TouristDestination', 'name' => 'Les Collines', 'region' => 'Collines'],
        '/explorez/les-cinq-benin/le-grand-nord' => ['type' => 'TouristDestination', 'name' => 'Grand Nord du Bénin'],
    ],


    /*
     * Habillage des sections ajoutées (questions pratiques, « À voir aussi »,
     * guides) : chaque page reçoit une palette et un motif béninois qui lui
     * sont propres (aplats unis, motifs SVG de resources/views/partials/motif).
     */
    'themes' => [
        // Palettes propres aux pages de l'audit du 5 décembre 2026
        'carnet-sud' => ['fonce' => '#103a5c', 'accent' => '#f08a5d', 'doux' => '#fdf3ea', 'motif' => 'soleil', 'nom' => 'Le Bénin en 7 jours'],
        'sud-nord' => ['fonce' => '#173f3a', 'accent' => '#e9a23b', 'doux' => '#f4f1e6', 'motif' => 'rose', 'nom' => 'Le Bénin en 10 jours'],
        'grand-tour' => ['fonce' => '#1d1b3a', 'accent' => '#e6b93f', 'doux' => '#f3f1f8', 'motif' => 'cercles', 'nom' => 'Le Bénin en 14 jours'],
        'granit' => ['fonce' => '#2e3a46', 'accent' => '#7fa7d6', 'doux' => '#eef1f4', 'motif' => 'cercles', 'nom' => 'Dassa-Zoumè'],
        'atacora' => ['fonce' => '#6b2a12', 'accent' => '#e7b75a', 'doux' => '#f7ece2', 'motif' => 'tata', 'nom' => 'Natitingou'],
        'takienta' => ['fonce' => '#2e1f16', 'accent' => '#c8643b', 'doux' => '#f3ebe0', 'motif' => 'tata', 'nom' => 'Tata somba'],
        'kobourou' => ['fonce' => '#1f2a5c', 'accent' => '#d7392f', 'doux' => '#f4f1ea', 'motif' => 'applique', 'nom' => 'Parakou'],
        'taneka' => ['fonce' => '#3e2a1a', 'accent' => '#d9b44a', 'doux' => '#f6f0e1', 'motif' => 'tata', 'nom' => 'Djougou'],
        'aheme' => ['fonce' => '#0c4a52', 'accent' => '#f4a259', 'doux' => '#ecf6f5', 'motif' => 'vagues', 'nom' => 'Lac Ahémé'],
        'eau' => ['fonce' => '#0f3b4a', 'accent' => '#6fd0c3', 'doux' => '#eef6f5', 'motif' => 'vagues', 'nom' => 'Au fil de l’eau'],
        'ocean' => ['fonce' => '#0d3355', 'accent' => '#f2c14e', 'doux' => '#edf3f8', 'motif' => 'soleil', 'nom' => 'Côté océan'],
        'memoire' => ['fonce' => '#5a2414', 'accent' => '#e0a43a', 'doux' => '#f8efe4', 'motif' => 'applique', 'nom' => 'Sur les traces de l’Histoire'],
        'hospitalite' => ['fonce' => '#3d2a14', 'accent' => '#e6b450', 'doux' => '#f7f0e3', 'motif' => 'tata', 'nom' => 'L’art de recevoir'],
        'nature' => ['fonce' => '#1f3a1c', 'accent' => '#c8d94a', 'doux' => '#f1f4e8', 'motif' => 'rose', 'nom' => 'Nature sauvage'],
        'nord' => ['fonce' => '#5c3311', 'accent' => '#f0b84a', 'doux' => '#f8f0e4', 'motif' => 'tata', 'nom' => 'Le Grand Nord'],
        'vodun' => ['fonce' => '#4a1636', 'accent' => '#f0a73a', 'doux' => '#f8eef3', 'motif' => 'cauris', 'nom' => 'Terre de vodun'],
        'royaume' => ['fonce' => '#3b1f0e', 'accent' => '#d9a441', 'doux' => '#f6efe5', 'motif' => 'applique', 'nom' => 'Le royaume du Danxomè'],
        'ville' => ['fonce' => '#7a2e1d', 'accent' => '#f2b134', 'doux' => '#fbf1e6', 'motif' => 'soleil', 'nom' => 'Cotonou'],
        'cauris' => ['fonce' => '#1f3b57', 'accent' => '#e8b23a', 'doux' => '#f2f5f8', 'motif' => 'cauris', 'nom' => 'Budget'],
        'racines' => ['fonce' => '#2a1f3d', 'accent' => '#c9a227', 'doux' => '#f5f1ea', 'motif' => 'cercles', 'nom' => 'Mémoire'],
        'decouvrir' => ['fonce' => '#0b3d2c', 'accent' => '#fcd116', 'doux' => '#f6f3ec', 'motif' => 'rose', 'nom' => 'Découvrir le Bénin'],
    ],
    // Thème par page (préfixe le plus long qui correspond), sinon « decouvrir ».
    'theme_pages' => [
        '/explorez/itineraires/benin-en-7-jours' => 'carnet-sud',
        '/explorez/itineraires/benin-en-10-jours' => 'sud-nord',
        '/explorez/itineraires/benin-en-14-jours' => 'grand-tour',
        '/explorez/les-cinq-benin/le-centre-mystique/dassa-zoume' => 'granit',
        '/explorez/les-cinq-benin/le-grand-nord/natitingou' => 'atacora',
        '/explorez/les-cinq-benin/le-grand-nord/tata-somba' => 'takienta',
        '/explorez/les-cinq-benin/le-grand-nord/parakou' => 'kobourou',
        '/explorez/les-cinq-benin/le-grand-nord/djougou' => 'taneka',
        '/explorez/le-littoral-et-les-lacs/lac-aheme-possotome' => 'aheme',
        '/activites/sejour-sur-le-lac' => 'eau',
        '/explorez/le-littoral-et-les-lacs/ganvie' => 'eau',
        '/explorez/le-littoral-et-les-lacs/le-lac-nokoue' => 'eau',
        '/explorez/le-littoral-et-les-lacs/peche-et-pirogue' => 'eau',
        '/explorez/le-littoral-et-les-lacs/la-mangrove' => 'nature',
        '/explorez/le-littoral-et-les-lacs' => 'ocean',
        '/explorez/les-cinq-benin/le-littoral-atlantique' => 'ocean',
        '/explorez/les-cinq-benin/la-cote-memorielle' => 'memoire',
        '/activites/sur-les-traces-de-lhistoire/retour-aux-racines' => 'racines',
        '/activites/sur-les-traces-de-lhistoire' => 'memoire',
        '/sejourner/hebergements' => 'hospitalite',
        '/explorez/naturellement-sauvage/la-chaine-de-latacora' => 'nord',
        '/explorez/naturellement-sauvage' => 'nature',
        '/explorez/les-cinq-benin/le-grand-nord' => 'nord',
        '/explorez/terre-de-traditions/le-pays-betammaribe' => 'nord',
        '/explorez/terre-de-traditions/les-palais-royaux-dabomey' => 'royaume',
        '/explorez/terre-de-traditions/le-royaume-du-danxome' => 'royaume',
        '/explorez/les-cinq-benin/le-plateau-royal' => 'royaume',
        '/explorez/les-cinq-benin/le-centre-mystique' => 'royaume',
        '/explorez/terre-de-traditions' => 'vodun',
        '/explorez/les-cinq-benin/porto-novo' => 'memoire',
        '/explorez/cotonou' => 'ville',
        '/sejourner/toutes-les-infos-pratiques/budget' => 'cauris',
        '/explorez/que-voir-au-benin' => 'decouvrir',
    ],

    /*
     * Maillage : chaque page de lieu renvoie vers « Que voir au Bénin », « Quand
     * partir » et deux lieux voisins (bloc « À voir aussi », partials.seo-plus).
     */
    'liens_communs' => [
        '/explorez/que-voir-au-benin' => 'Que voir au Bénin',
        '/sejourner/toutes-les-infos-pratiques/quand-partir' => 'Quand partir au Bénin',
    ],
    // Vignette de chaque destination du bloc « À voir aussi » (image 640x480).
    'vignettes' => [
        '/explorez/itineraires/benin-en-7-jours' => 'ganvie-640x480.webp',
        '/explorez/itineraires/benin-en-10-jours' => 'tata-somba-640x480.webp',
        '/explorez/itineraires/benin-en-14-jours' => 'atacora-640x480.webp',
        '/explorez/les-cinq-benin/le-centre-mystique/dassa-zoume' => 'guide-dassa-640x480.webp',
        '/explorez/les-cinq-benin/le-grand-nord/natitingou' => 'guide-natitingou-640x480.webp',
        '/explorez/les-cinq-benin/le-grand-nord/tata-somba' => 'guide-tata-somba-640x480.webp',
        '/explorez/les-cinq-benin/le-grand-nord/parakou' => 'guide-parakou-640x480.webp',
        '/explorez/les-cinq-benin/le-grand-nord/djougou' => 'guide-djougou-640x480.webp',
        '/explorez/le-littoral-et-les-lacs/lac-aheme-possotome' => 'guide-aheme-640x480.webp',
        '/explorez/que-voir-au-benin' => 'ganvie-640x480.webp',
        '/sejourner/toutes-les-infos-pratiques/quand-partir' => 'sunset-640x480.webp',
        '/explorez/cotonou' => 'cotonou-640x480.webp',
        '/explorez/le-littoral-et-les-lacs/le-lac-nokoue' => 'explorez-lac-nokoue-640x480.webp',
        '/explorez/le-littoral-et-les-lacs/la-bouche-du-roy' => 'bouche-du-roy-640x480.webp',
        '/explorez/le-littoral-et-les-lacs/grand-popo' => 'plage-grand-popo-640x480.webp',
        '/explorez/le-littoral-et-les-lacs/la-mangrove' => 'mangrove-640x480.webp',
        '/explorez/le-littoral-et-les-lacs/ganvie' => 'explorez-ganvie-640x480.webp',
        '/explorez/les-cinq-benin/porto-novo' => 'porto-novo-640x480.webp',
        '/explorez/terre-de-traditions/ouidah-ville-du-vodun' => 'ouidah-pythons-640x480.webp',
        '/activites/sur-les-traces-de-lhistoire/la-route-de-lesclave' => 'ouidah-route-640x480.webp',
        '/activites/sur-les-traces-de-lhistoire/retour-aux-racines' => 'ouidah-porte-640x480.webp',
        '/explorez/terre-de-traditions/le-royaume-du-danxome' => 'abomey-basrelief-640x480.webp',
        '/explorez/terre-de-traditions/les-palais-royaux-dabomey' => 'abomey-palais-640x480.webp',
        '/explorez/terre-de-traditions/les-amazones-du-dahomey' => 'amazone-640x480.webp',
        '/explorez/les-cinq-benin/le-plateau-royal' => 'plateau-royal-sub-640x480.webp',
        '/explorez/les-cinq-benin/le-grand-nord' => 'grand-nord-sub-640x480.webp',
        '/explorez/naturellement-sauvage/la-chaine-de-latacora' => 'atacora-640x480.webp',
        '/explorez/naturellement-sauvage/les-chutes-de-tanougou' => 'chutes-tanougou-640x480.webp',
        '/explorez/naturellement-sauvage/le-parc-de-la-pendjari' => 'pendjari-lion-640x480.webp',
        '/explorez/terre-de-traditions/le-pays-betammaribe' => 'tata-somba-640x480.webp',
        '/explorez/terre-de-traditions/les-vodun-days' => 'vodun-days-640x480.webp',
        '/benin-en-fete/vodun-days' => 'fete-vodun-days-640x480.webp',
        '/sejourner/toutes-les-infos-pratiques/budget' => 'franc-cfa-640x480.webp',
        '/sejourner/toutes-les-infos-pratiques/formalites-et-visa' => 'aeroport-640x480.webp',
        '/sejourner/hebergements' => 'hebergement-640x480.webp',
    ],
    'voisins' => [
        '/explorez/itineraires/benin-en-7-jours' => ['/explorez/itineraires/benin-en-10-jours' => 'Le Bénin en 10 jours', '/explorez/que-voir-au-benin' => 'Que voir au Bénin'],
        '/explorez/itineraires/benin-en-10-jours' => ['/explorez/itineraires/benin-en-14-jours' => 'Le Bénin en 14 jours', '/explorez/les-cinq-benin/le-grand-nord/natitingou' => 'Natitingou'],
        '/explorez/itineraires/benin-en-14-jours' => ['/explorez/itineraires/benin-en-10-jours' => 'Le Bénin en 10 jours', '/explorez/les-cinq-benin/le-grand-nord/parakou' => 'Parakou'],
        '/explorez/les-cinq-benin/le-centre-mystique/dassa-zoume' => ['/explorez/les-cinq-benin/le-centre-mystique' => 'Les Collines', '/explorez/terre-de-traditions/les-palais-royaux-dabomey' => 'Les palais royaux d’Abomey'],
        '/explorez/les-cinq-benin/le-grand-nord/natitingou' => ['/explorez/les-cinq-benin/le-grand-nord/tata-somba' => 'Les tata somba', '/explorez/les-cinq-benin/le-grand-nord/djougou' => 'Djougou'],
        '/explorez/les-cinq-benin/le-grand-nord/parakou' => ['/explorez/les-cinq-benin/le-grand-nord/djougou' => 'Djougou', '/benin-en-fete/la-gaani' => 'La Gaani à Nikki'],
        '/explorez/les-cinq-benin/le-grand-nord/djougou' => ['/explorez/les-cinq-benin/le-grand-nord/natitingou' => 'Natitingou', '/explorez/les-cinq-benin/le-grand-nord/parakou' => 'Parakou'],
        '/explorez/les-cinq-benin/le-grand-nord/tata-somba' => ['/explorez/les-cinq-benin/le-grand-nord/natitingou' => 'Natitingou', '/explorez/terre-de-traditions/le-pays-betammaribe' => 'Le pays betammaribe'],
        '/explorez/le-littoral-et-les-lacs/lac-aheme-possotome' => ['/explorez/le-littoral-et-les-lacs/grand-popo' => 'Grand-Popo', '/explorez/terre-de-traditions/ouidah-ville-du-vodun' => 'Visiter Ouidah'],
        '/explorez/le-littoral-et-les-lacs/ganvie' => ['/explorez/le-littoral-et-les-lacs/le-lac-nokoue' => 'Le lac Nokoué', '/explorez/cotonou' => 'Que faire à Cotonou'],
        '/explorez/le-littoral-et-les-lacs/grand-popo' => ['/explorez/le-littoral-et-les-lacs/la-bouche-du-roy' => 'La Bouche du Roy', '/explorez/le-littoral-et-les-lacs/lac-aheme-possotome' => 'Lac Ahémé et Possotomè'],
        '/explorez/le-littoral-et-les-lacs/la-bouche-du-roy' => ['/explorez/le-littoral-et-les-lacs/grand-popo' => 'Grand-Popo', '/explorez/le-littoral-et-les-lacs/la-mangrove' => 'La mangrove du sud'],
        '/explorez/le-littoral-et-les-lacs/le-lac-nokoue' => ['/explorez/le-littoral-et-les-lacs/ganvie' => 'Ganvié', '/explorez/les-cinq-benin/porto-novo' => 'Visiter Porto-Novo'],
        '/explorez/le-littoral-et-les-lacs/la-mangrove' => ['/explorez/le-littoral-et-les-lacs/la-bouche-du-roy' => 'La Bouche du Roy', '/explorez/le-littoral-et-les-lacs/grand-popo' => 'Grand-Popo'],
        '/explorez/le-littoral-et-les-lacs/peche-et-pirogue' => ['/explorez/le-littoral-et-les-lacs/le-lac-nokoue' => 'Le lac Nokoué', '/explorez/le-littoral-et-les-lacs/ganvie' => 'Ganvié'],
        '/explorez/le-littoral-et-les-lacs' => ['/explorez/le-littoral-et-les-lacs/ganvie' => 'Ganvié', '/explorez/le-littoral-et-les-lacs/grand-popo' => 'Grand-Popo', '/explorez/le-littoral-et-les-lacs/lac-aheme-possotome' => 'Lac Ahémé et Possotomè'],
        '/explorez/les-cinq-benin/porto-novo' => ['/explorez/cotonou' => 'Que faire à Cotonou', '/explorez/le-littoral-et-les-lacs/le-lac-nokoue' => 'Le lac Nokoué'],
        '/explorez/cotonou' => ['/explorez/le-littoral-et-les-lacs/ganvie' => 'Ganvié', '/explorez/les-cinq-benin/porto-novo' => 'Visiter Porto-Novo'],
        '/explorez/terre-de-traditions/ouidah-ville-du-vodun' => ['/activites/sur-les-traces-de-lhistoire/la-route-de-lesclave' => 'La Route de l’Esclave', '/explorez/le-littoral-et-les-lacs/grand-popo' => 'Grand-Popo'],
        '/activites/sur-les-traces-de-lhistoire/la-route-de-lesclave' => ['/explorez/terre-de-traditions/ouidah-ville-du-vodun' => 'Visiter Ouidah', '/activites/sur-les-traces-de-lhistoire/retour-aux-racines' => 'Retour aux racines'],
        '/explorez/terre-de-traditions/les-palais-royaux-dabomey' => ['/explorez/terre-de-traditions/le-royaume-du-danxome' => 'Le royaume du Dahomey', '/explorez/les-cinq-benin/le-plateau-royal' => 'Le plateau royal'],
        '/explorez/terre-de-traditions/le-royaume-du-danxome' => ['/explorez/terre-de-traditions/les-palais-royaux-dabomey' => 'Les palais royaux d’Abomey', '/explorez/terre-de-traditions/les-amazones-du-dahomey' => 'Les Amazones du Dahomey'],
        '/explorez/terre-de-traditions/le-marche-dantokpa' => ['/explorez/cotonou' => 'Que faire à Cotonou', '/explorez/le-littoral-et-les-lacs/ganvie' => 'Ganvié'],
        '/explorez/terre-de-traditions/le-pays-betammaribe' => ['/explorez/les-cinq-benin/le-grand-nord/tata-somba' => 'Les tata somba', '/explorez/naturellement-sauvage/la-chaine-de-latacora' => 'La chaîne de l’Atacora'],
        '/explorez/naturellement-sauvage/le-parc-de-la-pendjari' => ['/explorez/naturellement-sauvage/les-chutes-de-tanougou' => 'Les chutes de Tanougou', '/explorez/les-cinq-benin/le-grand-nord/tata-somba' => 'Les tata somba'],
        '/explorez/naturellement-sauvage/les-chutes-de-tanougou' => ['/explorez/naturellement-sauvage/le-parc-de-la-pendjari' => 'Le parc de la Pendjari', '/explorez/naturellement-sauvage/la-chaine-de-latacora' => 'La chaîne de l’Atacora'],
        '/explorez/naturellement-sauvage/la-chaine-de-latacora' => ['/explorez/les-cinq-benin/le-grand-nord/tata-somba' => 'Les tata somba', '/explorez/naturellement-sauvage/les-chutes-de-tanougou' => 'Les chutes de Tanougou'],
        '/explorez/naturellement-sauvage/le-parc-w' => ['/explorez/naturellement-sauvage/le-parc-de-la-pendjari' => 'Le parc de la Pendjari', '/explorez/les-cinq-benin/le-grand-nord' => 'Le Grand Nord'],
        '/explorez/les-cinq-benin/la-cote-memorielle' => ['/explorez/terre-de-traditions/ouidah-ville-du-vodun' => 'Visiter Ouidah', '/explorez/le-littoral-et-les-lacs/grand-popo' => 'Grand-Popo'],
        '/explorez/les-cinq-benin/le-littoral-atlantique' => ['/explorez/cotonou' => 'Que faire à Cotonou', '/explorez/les-cinq-benin/porto-novo' => 'Visiter Porto-Novo'],
        '/explorez/les-cinq-benin/le-plateau-royal' => ['/explorez/terre-de-traditions/les-palais-royaux-dabomey' => 'Les palais royaux d’Abomey', '/explorez/terre-de-traditions/le-royaume-du-danxome' => 'Le royaume du Dahomey'],
        '/explorez/les-cinq-benin/le-centre-mystique' => ['/explorez/les-cinq-benin/le-centre-mystique/dassa-zoume' => 'Dassa-Zoumè', '/explorez/les-cinq-benin/le-plateau-royal' => 'Le plateau royal'],
        '/explorez/les-cinq-benin/le-grand-nord' => ['/explorez/les-cinq-benin/le-grand-nord/natitingou' => 'Natitingou', '/explorez/les-cinq-benin/le-grand-nord/parakou' => 'Parakou', '/explorez/les-cinq-benin/le-grand-nord/tata-somba' => 'Les tata somba'],
        '/explorez/terre-de-traditions/le-vodun' => ['/explorez/terre-de-traditions/ouidah-ville-du-vodun' => 'Visiter Ouidah', '/explorez/terre-de-traditions/les-vodun-days' => 'Les Vodun Days'],
        '/explorez/terre-de-traditions/les-vodun-days' => ['/explorez/terre-de-traditions/ouidah-ville-du-vodun' => 'Visiter Ouidah', '/benin-en-fete/vodun-days' => 'Vodun Days : dates et programme'],
        '/activites/sejour-sur-le-lac' => ['/explorez/le-littoral-et-les-lacs/ganvie' => 'Ganvié', '/explorez/le-littoral-et-les-lacs/le-lac-nokoue' => 'Le lac Nokoué'],
        '/activites/sur-les-traces-de-lhistoire' => ['/activites/sur-les-traces-de-lhistoire/retour-aux-racines' => 'Retour aux racines', '/explorez/terre-de-traditions/ouidah-ville-du-vodun' => 'Visiter Ouidah', '/explorez/terre-de-traditions/les-palais-royaux-dabomey' => 'Les palais royaux d’Abomey'],
        '/explorez' => ['/explorez/cotonou' => 'Que faire à Cotonou', '/explorez/itineraires/benin-en-7-jours' => 'Le Bénin en 7 jours', '/explorez/itineraires/benin-en-10-jours' => 'Le Bénin en 10 jours'],
        '/sejourner/toutes-les-infos-pratiques' => ['/sejourner/toutes-les-infos-pratiques/budget' => 'Budget voyage au Bénin', '/sejourner/toutes-les-infos-pratiques/formalites-et-visa' => 'Visa et formalités'],
        '/sejourner' => ['/sejourner/toutes-les-infos-pratiques/budget' => 'Budget voyage au Bénin', '/sejourner/hebergements' => 'Où dormir au Bénin'],
        '/activites/sur-les-traces-de-lhistoire/retour-aux-racines' => ['/activites/sur-les-traces-de-lhistoire/la-route-de-lesclave' => 'La Route de l’Esclave', '/explorez/terre-de-traditions/les-palais-royaux-dabomey' => 'Les palais royaux d’Abomey'],
    ],

    /*
     * Questions pratiques ajoutées aux pages trop courtes (audit : 600 mots au
     * moins). Rendu en H2 + H3 par partials.seo-plus, avec le balisage FAQPage.
     */
    'faq' => [
        '/activites/sejour-sur-le-lac' => [
            'titre' => 'Organiser un séjour sur le lac : vos questions',
            'mise_en_page' => 'volet',
            'chapo' => 'Embarcadère, horaires, saison, photos : ce qu’il faut savoir avant de monter dans la pirogue.',
            'questions' => [
                ['Comment aller à Ganvié depuis Cotonou ?', 'Les pirogues partent de l’embarcadère d’Abomey-Calavi, à une vingtaine de kilomètres au nord de Cotonou : comptez 30 à 45 minutes de route selon la circulation, en taxi, en voiture avec chauffeur ou en zémidjan. Sur place, la traversée vers Ganvié se fait en pirogue à moteur ou à rame, avec un piroguier de l’embarcadère. Achetez votre billet au guichet officiel de la station touristique : c’est le tarif affiché qui fait foi, pas celui proposé sur le quai.'],
                ['Combien de temps prévoir pour la visite ?', 'Une demi-journée suffit pour la traversée, la découverte des quartiers sur pilotis et le marché. Pour vivre le lac autrement, restez une nuit sur place : quelques hébergements sur pilotis accueillent les visiteurs à Ganvié, et l’on assiste alors au départ des pêcheurs au lever du jour.'],
                ['Quel est le meilleur moment de la journée ?', 'Le matin. La lumière est douce, la chaleur supportable, et c’est l’heure où les marchés flottants s’installent et où les pêcheurs relèvent leurs filets. Sur le lac Ahémé, le marché flottant de Possotomè se tient le mercredi.'],
                ['À quelle saison partir ?', 'La saison sèche, de novembre à mars, offre un ciel dégagé et une navigation tranquille. Pendant les pluies, les sorties restent possibles mais les averses peuvent écourter la balade : gardez une marge dans votre programme.'],
                ['Peut-on photographier les habitants ?', 'Ganvié est un lieu de vie, pas un décor. Demandez toujours avant de photographier une personne, en particulier sur le marché, et suivez les indications de votre piroguier sur les lieux de culte. Un sourire et quelques mots de fon ou de français ouvrent bien des portes.'],
                ['Que prévoir dans son sac ?', 'Chapeau, crème solaire, eau, un vêtement léger à manches longues et un sac étanche pour le téléphone. Prévoyez de la petite monnaie en francs CFA : sur le lac, la carte bancaire ne sert à rien.'],
            ],
        ],
        '/activites/sur-les-traces-de-lhistoire' => [
            'titre' => 'Préparer un circuit historique : vos questions',
            'mise_en_page' => 'frise',
            'chapo' => 'Durée, guide, trajets, attitude sur les lieux de mémoire : les réponses avant de prendre la route.',
            'questions' => [
                ['Combien de jours pour le triangle historique ?', 'Trois jours permettent de voir l’essentiel au départ de Cotonou : Porto-Novo, à une trentaine de kilomètres, Ouidah, à 42 km, et Abomey, à environ 140 km. Avec une journée de plus, on ajoute Ganvié et le lac Nokoué, ou une nuit au bord de la mer à Grand-Popo.'],
                ['Faut-il un guide ?', 'Sur la Route de l’Esclave à Ouidah, aux palais royaux d’Abomey ou au musée Honmè de Porto-Novo, un guide fait toute la différence : il donne le sens des lieux, des bas-reliefs et des rites. Les musées proposent des visites guidées, et un guide local peut vous accompagner sur l’ensemble du circuit.'],
                ['Comment se déplacer entre les villes ?', 'Le plus confortable est la voiture avec chauffeur, qui permet d’enchaîner les visites sans perdre de temps. Les taxis collectifs et les bus relient aussi Cotonou, Ouidah, Porto-Novo et Abomey, mais demandent plus de souplesse.'],
                ['Comment se comporter sur les lieux de mémoire ?', 'La Porte du Non-Retour, la place Chacha ou le mémorial de Zoungbodji sont des lieux de recueillement. Tenue correcte, voix basse, et respect des consignes des guides et des gardiens des sites sacrés : certains lieux vodun ne se photographient pas.'],
                ['Quelle est la meilleure période ?', 'La saison sèche, de novembre à mars, est la plus agréable pour circuler. Janvier est un temps fort : les Vodun Days de Ouidah attirent visiteurs et diaspora, il faut alors réserver son hébergement tôt.'],
                ['Un voyage de mémoire pour la diaspora ?', 'Le Bénin accueille de nombreux voyageurs afrodescendants en quête de leurs racines. Notre page Retour aux racines détaille les lieux, les étapes et les démarches liées à ce voyage.'],
            ],
        ],
        '/sejourner/hebergements' => [
            'titre' => 'Choisir son hébergement au Bénin : vos questions',
            'mise_en_page' => 'mosaique',
            'chapo' => 'Budget, quartiers, réservation, paiement : de quoi choisir l’adresse qui vous ressemble.',
            'questions' => [
                ['Quel budget prévoir pour dormir au Bénin ?', 'Les écarts sont importants. Comptez autour de 40 000 F CFA la nuit en chambre d’hôtes, et de 70 000 à 180 000 F CFA dans un hôtel d’affaires de Cotonou. Les gîtes et lodges proches des parcs fonctionnent souvent sur devis, avec des formules qui incluent les repas.'],
                ['Où dormir à Cotonou ?', 'Les quartiers de Cadjèhoun et de la Marina, proches de l’aéroport, concentrent les grands hôtels. Haie Vive et Fidjrossè offrent des adresses plus intimes, à proximité des restaurants et de la plage.'],
                ['Faut-il réserver à l’avance ?', 'Oui dans le nord, où l’offre est réduite, et partout en janvier pendant les Vodun Days de Ouidah ou en décembre, pendant les vacances. Sur la côte, en dehors de ces périodes, on trouve plus facilement une chambre à quelques jours près.'],
                ['Peut-on payer par carte ?', 'Les grands hôtels de Cotonou acceptent généralement la carte bancaire. Ailleurs, prévoyez des espèces en francs CFA : maisons d’hôtes, campements et gîtes demandent souvent un paiement sur place en liquide ou par mobile money.'],
                ['Quel hébergement pour quel voyage ?', 'En famille, un hôtel avec piscine à Cotonou puis un lodge au bord du lac. En amoureux, une maison d’hôtes à Ouidah puis la plage à Grand-Popo. Pour l’aventure, une nuit en tata somba dans l’Atacora et un campement aux portes de la Pendjari.'],
                ['Que vérifier avant de réserver ?', 'La climatisation ou la ventilation, l’eau chaude, la moustiquaire, le groupe électrogène en cas de coupure, le wifi si vous travaillez, et l’accès en saison des pluies pour les adresses hors des villes.'],
            ],
        ],
        '/explorez/le-littoral-et-les-lacs' => [
            'titre' => 'Le littoral du Bénin en pratique',
            'mise_en_page' => 'bandeau',
            'chapo' => 'Baignade, plages, Bouche du Roy, pêche, saison : l’essentiel pour profiter de la côte.',
            'questions' => [
                ['Peut-on se baigner sur les plages du Bénin ?', 'L’océan est puissant sur tout le littoral : vagues fortes, courants et rouleaux. Baignez-vous seulement là où les habitants se baignent, près des zones surveillées quand elles existent, jamais seul ni après avoir bu. Les lagunes et le lac Ahémé offrent des eaux plus calmes pour la pirogue.'],
                ['Quelles plages choisir ?', 'À Cotonou, Fidjrossè s’anime le week-end avec ses buvettes. Ouidah et la route des pêches offrent de longues plages bordées de cocotiers. Plus à l’ouest, Grand-Popo est la station balnéaire la plus prisée, avec ses hôtels au bord de l’eau et ses villages de pêcheurs.'],
                ['Comment voir la Bouche du Roy ?', 'L’embouchure du Mono se découvre en pirogue au départ de Grand-Popo : on traverse la lagune et la mangrove jusqu’aux bancs de sable où le fleuve rejoint l’Atlantique. Prévoyez une demi-journée avec un piroguier local.'],
                ['Où voir la pêche traditionnelle ?', 'Le matin, sur les plages, les équipes tirent la senne depuis le sable. Sur le lac Nokoué, les acadja, enclos de branchages, dessinent un damier autour de Ganvié. Notre page Pêche et pirogue détaille où et quand regarder.'],
                ['Quand partir sur la côte ?', 'De novembre à mars, la saison sèche offre un ciel dégagé, avec l’harmattan en décembre et janvier qui voile parfois l’horizon. Le littoral se visite toute l’année, en tenant compte des pluies d’avril à juillet et de septembre à novembre.'],
                ['Combien de jours prévoir ?', 'Deux à trois jours permettent de relier Ganvié, Cotonou, Ouidah et Grand-Popo. Ajoutez une journée pour la Bouche du Roy et le lac Ahémé, avec une nuit à Possotomè.'],
            ],
        ],
    ],
];
