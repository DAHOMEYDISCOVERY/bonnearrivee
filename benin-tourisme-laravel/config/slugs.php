<?php

/*
|--------------------------------------------------------------------------
| Adresses publiques : fiches /offres sans identifiant et adresses traduites
|--------------------------------------------------------------------------
|
| Le site garde en interne ses chemins français d'origine (contenus, textes
| du back-office, traductions et référencement y restent rattachés). Seule
| l'adresse affichée change :
|
|  - « alias » : adresse française publique => chemin interne. Les fiches
|    /offres perdent leur identifiant numérique ; l'ancienne adresse renvoie
|    (301) vers la nouvelle.
|  - « segments » : traduction de chaque segment d'adresse par langue
|    (en, es, pt ; le chinois reprend les adresses anglaises). Un segment
|    absent reste tel quel (noms propres : cotonou, ganvie, parakou…).
|    Les anciennes adresses /en/explorez/… renvoient (301) vers /en/explore/….
|
| Règle : dans une langue, deux segments français ne peuvent pas avoir la même
| traduction, et une traduction ne peut pas reprendre un autre segment
| français (sinon l'adresse ne se relirait pas de façon unique).
*/

return [

    'alias' => [
        '/offres/hotel-du-lac-nokoue-cotonou' => '/offres/hotel-du-lac-nokoue-cotonou-bj-3332266',
        '/offres/le-maquis-royal-abomey' => '/offres/le-maquis-royal-abomey-bj-3329842',
        '/offres/pendjari-safari-tours-natitingou' => '/offres/pendjari-safari-tours-natitingou-bj-3313618',
    ],

    // Langues qui reprennent les adresses d'une autre langue.
    'reprise' => [
        'zh' => 'en',
    ],

    // segment français => [en, es, pt]
    'segments' => [
        '10-plus-belles-plages-du-benin' => ['10-best-beaches-in-benin', '10-mejores-playas-de-benin', '10-melhores-praias-do-benin'],
        'a-faire-absolument' => ['must-do', 'que-hacer', 'o-que-fazer'],
        'a-propos' => ['about', 'acerca-de', 'sobre'],
        'activites' => ['activities', 'actividades', 'atividades'],
        'actualites' => ['news', 'noticias', 'noticias'],
        'conseils-voyage' => ['travel-tips', 'consejos-de-viaje', 'dicas-de-viagem'],
        'agenda' => ['calendar', 'agenda', 'agenda'],
        'ambassades-au-benin' => ['embassies-in-benin', 'embajadas-en-benin', 'embaixadas-no-benin'],
        'argent-et-paiements' => ['money-and-payments', 'dinero-y-pagos', 'dinheiro-e-pagamentos'],
        'avant-de-partir' => ['before-you-go', 'antes-de-viajar', 'antes-de-viajar'],
        'benin-en-7-jours' => ['benin-in-7-days', 'benin-en-7-dias', 'benin-em-7-dias'],
        'benin-en-10-jours' => ['benin-in-10-days', 'benin-en-10-dias', 'benin-em-10-dias'],
        'benin-en-14-jours' => ['benin-in-14-days', 'benin-en-14-dias', 'benin-em-14-dias'],
        'benin-en-fete' => ['festivals-in-benin', 'fiestas-en-benin', 'festas-no-benin'],
        'budget' => ['budget', 'presupuesto', 'orcamento'],
        'carte-du-benin' => ['map-of-benin', 'mapa-de-benin', 'mapa-do-benin'],
        'chambres-dhotes' => ['guesthouses', 'casas-de-huespedes', 'pousadas'],
        'checklist' => ['checklist', 'lista-de-viaje', 'checklist'],
        'comment-venir' => ['getting-there', 'como-llegar', 'como-chegar'],
        'convertisseur' => ['currency-converter', 'conversor-de-divisas', 'conversor-de-moedas'],
        'credits-photos' => ['photo-credits', 'creditos-fotograficos', 'creditos-das-fotos'],
        'explorez' => ['explore', 'explorar', 'explorar'],
        'festival-des-masques' => ['masks-festival', 'festival-de-mascaras', 'festival-de-mascaras'],
        'formalites-et-visa' => ['visa-and-entry', 'visado-y-tramites', 'visto-e-formalidades'],
        'gites-et-lodges' => ['lodges', 'alojamientos-rurales', 'pousadas-rurais'],
        'guide-conversation' => ['phrasebook', 'guia-de-conversacion', 'guia-de-conversacao'],
        'guides-et-brochures' => ['guides-and-brochures', 'guias-y-folletos', 'guias-e-folhetos'],
        'hebergements' => ['accommodation', 'alojamiento', 'hospedagem'],
        'hotels' => ['hotels', 'hoteles', 'hoteis'],
        'itineraires' => ['itineraries', 'itinerarios', 'roteiros'],
        'la-beaute-beninoise' => ['beninese-beauty', 'belleza-beninesa', 'beleza-beninense'],
        'la-bouche-du-roy' => ['bouche-du-roy', 'bouche-du-roy', 'bouche-du-roy'],
        'la-chaine-de-latacora' => ['atakora-mountains', 'cordillera-de-atacora', 'cadeia-do-atacora'],
        'la-cote-memorielle' => ['coast-of-memory', 'costa-de-la-memoria', 'costa-da-memoria'],
        'la-cuisine-beninoise-melange-de-saveurs' => ['beninese-cuisine', 'cocina-beninesa', 'culinaria-beninense'],
        'la-dot-et-le-mariage' => ['dowry-and-marriage', 'dote-y-matrimonio', 'dote-e-casamento'],
        'la-faune-emblematique' => ['iconic-wildlife', 'fauna-emblematica', 'fauna-emblematica'],
        'la-gaani' => ['gaani', 'gaani', 'gaani'],
        'la-mangrove' => ['mangroves', 'manglar', 'manguezal'],
        'la-route-de-lesclave' => ['slave-route', 'ruta-del-esclavo', 'rota-do-escravo'],
        'la-route-des-saveurs' => ['flavour-trail', 'ruta-de-los-sabores', 'rota-dos-sabores'],
        'la-vie-semerveille-au-benin' => ['life-in-benin', 'la-vida-en-benin', 'a-vida-no-benin'],
        'lac-aheme-possotome' => ['lake-aheme-possotome', 'lago-aheme-possotome', 'lago-aheme-possotome'],
        'lanacarde' => ['cashew', 'anacardo', 'caju'],
        'le-centre-mystique' => ['mystical-centre', 'centro-mistico', 'centro-mistico'],
        'le-gelede' => ['gelede', 'gelede', 'gelede'],
        'le-gingembre' => ['ginger', 'jengibre', 'gengibre'],
        'le-grand-nord' => ['far-north', 'gran-norte', 'grande-norte'],
        'le-karite' => ['shea', 'karite', 'karite'],
        'le-lac-nokoue' => ['lake-nokoue', 'lago-nokoue', 'lago-nokoue'],
        'le-littoral-atlantique' => ['atlantic-coast', 'costa-atlantica', 'litoral-atlantico'],
        'le-littoral-et-les-lacs' => ['coast-and-lakes', 'costa-y-lagos', 'litoral-e-lagos'],
        'le-marche-dantokpa' => ['dantokpa-market', 'mercado-dantokpa', 'mercado-dantokpa'],
        'le-pagne-et-le-tissage' => ['textiles-and-weaving', 'telas-y-tejidos', 'tecidos-e-tecelagem'],
        'le-parc-de-la-pendjari' => ['pendjari-national-park', 'parque-de-la-pendjari', 'parque-da-pendjari'],
        'le-parc-w' => ['w-national-park', 'parque-w', 'parque-w'],
        'le-pays-betammaribe' => ['betammaribe-country', 'pais-betammaribe', 'pais-betammaribe'],
        'le-piment' => ['chilli', 'chile', 'pimenta'],
        'le-plateau-royal' => ['royal-plateau', 'meseta-real', 'planalto-real'],
        'le-royaume-du-danxome' => ['kingdom-of-danxome', 'reino-de-danxome', 'reino-do-danxome'],
        'le-varan-du-nil' => ['nile-monitor', 'varano-del-nilo', 'varano-do-nilo'],
        'le-vodun' => ['vodun', 'vodun', 'vodun'],
        'le-zangbeto' => ['zangbeto', 'zangbeto', 'zangbeto'],
        'les-amazones-du-dahomey' => ['dahomey-amazons', 'amazonas-de-dahomey', 'amazonas-do-daome'],
        'les-chutes-de-tanougou' => ['tanougou-falls', 'cascadas-de-tanougou', 'cachoeiras-de-tanougou'],
        'les-cinq-benin' => ['five-benins', 'los-cinco-benin', 'os-cinco-benin'],
        'les-incontournables' => ['highlights', 'lo-esencial', 'destaques'],
        'les-liens-utiles' => ['useful-links', 'enlaces-utiles', 'links-uteis'],
        'les-operateurs-de-safari' => ['safari-operators', 'operadores-de-safari', 'operadores-de-safari'],
        'les-palais-royaux-dabomey' => ['royal-palaces-of-abomey', 'palacios-reales-de-abomey', 'palacios-reais-de-abomey'],
        'les-traditions-locales' => ['local-traditions', 'tradiciones-locales', 'tradicoes-locais'],
        'les-vodun-days' => ['vodun-days-ouidah', 'vodun-days-ouidah', 'vodun-days-ouidah'],
        'lhippopotame' => ['hippopotamus', 'hipopotamo', 'hipopotamo'],
        'mentions-legales' => ['legal-notice', 'aviso-legal', 'aviso-legal'],
        'naturellement-sauvage' => ['wild-nature', 'naturaleza-salvaje', 'natureza-selvagem'],
        'nous-contacter' => ['contact-us', 'contacto', 'contato'],
        'observer-les-elephants' => ['elephant-watching', 'observar-elefantes', 'observar-elefantes'],
        'observer-les-oiseaux' => ['birdwatching', 'observar-aves', 'observar-aves'],
        'offres' => ['offers', 'ofertas', 'ofertas'],
        'ou-dormir' => ['where-to-stay', 'donde-dormir', 'onde-ficar'],
        'ou-sortir' => ['going-out', 'salir', 'sair'],
        'ouidah-ville-du-vodun' => ['ouidah-city-of-vodun', 'ouidah-ciudad-del-vodun', 'ouidah-cidade-do-vodun'],
        'peche-et-pirogue' => ['fishing-and-canoes', 'pesca-y-piragua', 'pesca-e-piroga'],
        'plan-du-site' => ['site-map', 'mapa-del-sitio', 'mapa-do-site'],
        'profiter-du-littoral' => ['enjoy-the-coast', 'disfrutar-de-la-costa', 'aproveitar-o-litoral'],
        'quand-partir' => ['when-to-go', 'cuando-viajar', 'quando-viajar'],
        'que-voir-au-benin' => ['what-to-see-in-benin', 'que-ver-en-benin', 'o-que-ver-no-benin'],
        'recherche' => ['search', 'buscar', 'pesquisa'],
        'regie-publicitaire' => ['advertising', 'publicidad', 'publicidade'],
        'restaurants' => ['restaurants', 'restaurantes', 'restaurantes'],
        'restauration' => ['dining', 'gastronomia', 'gastronomia'],
        'retour-aux-racines' => ['roots-tourism', 'volver-a-las-raices', 'volta-as-raizes'],
        'safari-et-randonnee' => ['safari-and-hiking', 'safari-y-senderismo', 'safari-e-trilhas'],
        'sante-et-vaccins' => ['health-and-vaccinations', 'salud-y-vacunas', 'saude-e-vacinas'],
        'se-depenser' => ['sports', 'deporte', 'esportes'],
        'se-deplacer' => ['getting-around', 'desplazarse', 'como-se-locomover'],
        'se-divertir' => ['entertainment', 'ocio', 'lazer'],
        'securite' => ['safety', 'seguridad', 'seguranca'],
        'sejour-sur-le-lac' => ['lake-stays', 'estancia-en-el-lago', 'estadia-no-lago'],
        'sejourner' => ['plan-your-stay', 'tu-estancia', 'sua-estadia'],
        'services-en-pratique' => ['practical-services', 'servicios-practicos', 'servicos-praticos'],
        'sur-les-traces-de-lhistoire' => ['history-trails', 'tras-las-huellas-de-la-historia', 'nos-passos-da-historia'],
        'terre-de-traditions' => ['land-of-traditions', 'tierra-de-tradiciones', 'terra-de-tradicoes'],
        'timeline-benin' => ['benin-timeline', 'cronologia-de-benin', 'cronologia-do-benin'],
        'toutes-les-infos-pratiques' => ['practical-information', 'informacion-practica', 'informacoes-praticas'],
        'traiteurs' => ['caterers', 'catering', 'bufes'],
        'vie-pratique' => ['everyday-life', 'vida-practica', 'vida-pratica'],
    ],
];
