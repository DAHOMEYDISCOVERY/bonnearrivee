<?php

declare(strict_types=1);

namespace App\Services\Kwaabo;

use App\Support\Locales;
use App\Support\SearchIndex;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * KWAABO — guide virtuel de Bonne Arrivée.
 *
 * Une question passe par quatre étapes :
 *   1. planifier  (Haiku)  : comprend la question, prépare des recherches courtes ;
 *   2. lire       (Haiku)  : parcourt les pages du site trouvées et en tire les faits ;
 *   3. web        (Haiku)  : si le site ne suffit pas, recherche web (outil de Claude) ;
 *   4. rédiger    (Opus)   : réponse finale, dans la langue du visiteur, avec ses sources.
 */
final class Kwaabo
{
    /** Langues du site, telles que les modèles doivent les écrire. */
    private const LANGUES = [
        'fr' => 'français',
        'en' => 'anglais (English)',
        'es' => 'espagnol (español)',
        'pt' => 'portugais du Brésil (português)',
        'zh' => 'chinois simplifié (简体中文)',
    ];

    private const PAGES_MAX = 10;

    private const EXTRAIT_MAX = 2400;

    private float $debut = 0.0;

    public function __construct(private readonly ClaudeClient $claude)
    {
    }

    /**
     * @param  list<array{role:string, texte:string}>  $historique
     * @return array{reponse:string, sources:list<array{type:string,titre:string,url:string,domaine?:string}>, origine:string, pages:list<string>}
     */
    public function repondre(string $question, string $locale, array $historique = []): array
    {
        $this->debut = microtime(true);
        $locale = Locales::supported($locale) ? $locale : Locales::SOURCE;

        // 1. Comprendre la question et préparer les recherches dans le site.
        $plan = $this->planifier($question, $historique);
        $type = $plan['type'];

        $faitsSite = [];
        $pages = [];
        $pagesLues = [];
        $suffisant = false;
        $web = ['texte' => '', 'sources' => []];

        if ($type === 'question') {
            // 2. Parcourir le site : pages les plus pertinentes.
            $pages = $this->chercherSite($plan['requetes'], $locale);
            $pagesLues = array_keys($pages);

            // 3. En même temps : lecture des pages (Haiku) et recherche sur le web (Haiku + recherche web).
            //    Le web complète toujours le site (détails pratiques, actualité) ; la rédaction privilégie le site.
            $appels = [];
            $lecture = $pages !== [] ? $this->lirePreparer($plan['question'], $pages) : null;
            if ($lecture) {
                $appels['lire'] = $lecture['payload'];
            }
            $recherche = config('kwaabo.recherche_web') ? $this->webPreparer($plan['question']) : null;
            if ($recherche) {
                $appels['web'] = $recherche['payload'];
            }
            $reponses = $this->claude->plusieurs($appels, 40);
            if ($lecture && is_array($reponses['lire'] ?? null)) {
                $lu = $this->lireLire($reponses['lire'], $lecture['ids']);
                $faitsSite = $lu['faits'];
                $suffisant = $lu['suffisant'];
            }
            if ($recherche && is_array($reponses['web'] ?? null)) {
                $web = $this->webTerminer($reponses['web'], $recherche);
            }
        }

        // Trace du parcours (sans la question) : aide à comprendre une réponse décevante.
        Log::info('Kwaabo : parcours', [
            'type' => $type,
            'requetes' => $plan['requetes'],
            'pages' => count($pagesLues),
            'faits' => count($faitsSite),
            'suffisant' => $suffisant,
            'web' => $web['texte'] !== '' ? count($web['sources']).' source(s)' : 'rien',
            'secondes' => round($this->ecoule(), 1),
        ]);

        // 4. Rédaction finale (Opus), dans la langue du visiteur.
        try {
            $texte = $this->rediger($question, $locale, $historique, $type, $faitsSite, $web, $pages, (string) config('kwaabo.modele_redaction'), 45);
        } catch (\Throwable $e) {
            // Opus indisponible ou trop lent : la même rédaction par Haiku, pour ne jamais laisser sans réponse.
            Log::warning('Kwaabo : rédaction Opus impossible, repli sur Haiku', ['erreur' => $e->getMessage()]);
            $texte = $this->rediger($question, $locale, $historique, $type, $faitsSite, $web, $pages, (string) config('kwaabo.modele_recherche'), 30);
        }
        $reponse = self::typographie($texte, $locale);

        return [
            'reponse' => $reponse,
            'sources' => $this->sources($faitsSite, $web, $locale),
            'origine' => $this->origine($type, $faitsSite, $suffisant, $web),
            'pages' => $pagesLues,
        ];
    }

    /* ------------------------------------------------------------------ 1. planifier */

    /**
     * @return array{type:string, question:string, requetes:list<string>}
     */
    private function planifier(string $question, array $historique): array
    {
        $contexte = '';
        foreach (array_slice($historique, -4) as $tour) {
            $contexte .= ($tour['role'] === 'user' ? 'Visiteur' : 'Kwaabo').' : '.Str::limit($tour['texte'], 400)."\n";
        }

        $systeme = <<<'TXT'
Tu prépares une recherche dans « Bonne Arrivée » (bonnearrivee.bj), le portail du tourisme au Bénin :
destinations, culture et traditions, fêtes (Vodun Days…), activités, hébergements, restaurants, transports,
formalités, santé, argent, sécurité, conseils pratiques.

Le visiteur peut écrire dans n'importe quelle langue. Réponds UNIQUEMENT par un objet JSON :
{
  "type": "question" | "salutation" | "hors_sujet",
  "question": "la question reformulée en français, complète et autonome (tiens compte de la conversation)",
  "requetes": ["6 à 10 recherches courtes en français, 1 à 3 mots-clés chacune, sans mots vides"]
}
- Les requêtes couvrent la question ET tout son champ lexical, tous domaines utiles au voyageur, sans exception :
  le sujet lui-même (dates, programme, description), y aller et circuler (transport, distance), se loger
  (hébergement, hôtels), manger (restaurants, cuisine locale), que voir et faire autour (sites, villes proches),
  budget et prix, sécurité et santé, formalités si c'est un voyage, période et météo. Toujours avec le nom du lieu
  ou de l'événement : « Vodun Days programme », « Ouidah hébergement », « Ouidah restaurants », « Ouidah transport »,
  « Ouidah que voir », « Grand-Popo »…
- "salutation" : bonjour, merci, au revoir, qui es-tu… sans demande d'information.
- "hors_sujet" : rien à voir avec un voyage, le tourisme, la culture ou la vie pratique au Bénin.
- Pour les requêtes, varie les formulations (synonymes, lieux, noms propres) : « visa », « e-visa », « formalités entrée ».
- Écris les mots dans l'orthographe du site : « vodun » (et non vodoun, vaudou, voodoo), « Vodun Days », « Ouidah »,
  « Cotonou », « Porto-Novo », « Abomey », « Grand-Popo », « Ganvié », « Pendjari », « zangbéto », « egungun ».
TXT;

        try {
            $rep = $this->claude->message([
                'model' => config('kwaabo.modele_recherche'),
                'max_tokens' => 800,
                'system' => $systeme,
                'messages' => [[
                    'role' => 'user',
                    'content' => ($contexte !== '' ? "Conversation précédente :\n".$contexte."\n" : '').'Dernier message du visiteur : '.$question,
                ]],
            ], 25);
            $data = ClaudeClient::json(ClaudeClient::texte($rep)) ?? [];
        } catch (\Throwable $e) {
            Log::warning('Kwaabo : planification impossible', ['erreur' => $e->getMessage()]);
            $data = [];
        }

        $type = in_array($data['type'] ?? '', ['question', 'salutation', 'hors_sujet'], true) ? $data['type'] : 'question';
        $requetes = array_values(array_filter(array_map(
            static fn ($r) => trim(Str::limit((string) $r, 60, '')),
            (array) ($data['requetes'] ?? [])
        )));
        if ($requetes === []) {
            // Sans plan (erreur), on cherche avec les mots longs de la question.
            $requetes = array_slice(array_values(array_filter(
                preg_split('/[^\p{L}\p{N}-]+/u', $question) ?: [],
                static fn ($m) => mb_strlen($m) >= 4
            )), 0, 4);
        }

        // Variantes d'orthographe ramenées à celle du site (« vodoun » → « vodun »…).
        $requetes = array_values(array_unique(array_map([self::class, 'orthographe'], $requetes)));

        return [
            'type' => $type,
            'question' => trim((string) ($data['question'] ?? '')) ?: $question,
            'requetes' => array_slice($requetes, 0, 10),
        ];
    }

    /* ------------------------------------------------------------------ 2. parcourir le site */

    /**
     * Pages les plus pertinentes de l'index de recherche du site.
     *
     * @param  list<string>  $requetes
     * @return array<string, array{titre:string, extrait:string}>
     */
    private function chercherSite(array $requetes, string $locale): array
    {
        $scores = [];
        $langues = array_values(array_unique([Locales::SOURCE, $locale]));
        $ajouter = static function (array $hits, float $poids) use (&$scores): void {
            foreach (array_values($hits) as $rang => $hit) {
                $scores[$hit['path']] = ($scores[$hit['path']] ?? 0) + $poids * (8 - $rang) + min((int) $hit['score'], 80) / 20;
            }
        };

        foreach ($requetes as $i => $requete) {
            foreach ($langues as $langue) {
                $ajouter(SearchIndex::search($requete, 8, $langue), $i === 0 ? 1.5 : 1.0);
            }
        }
        // Toujours élargir mot par mot : une requête de plusieurs mots exige qu'ils soient tous présents.
        if (true) {
            $mots = [];
            foreach ($requetes as $requete) {
                foreach (preg_split('/\s+/u', $requete) ?: [] as $mot) {
                    if (mb_strlen($mot) >= 5) {
                        $mots[$mot] = true;
                    }
                }
            }
            foreach (array_slice(array_keys($mots), 0, 10) as $mot) {
                $ajouter(SearchIndex::search($mot, 5, Locales::SOURCE), 0.5);
            }
        }

        arsort($scores);
        $entrees = SearchIndex::entries(Locales::SOURCE);
        $motsCles = $this->motsCles($requetes);
        $pages = [];
        foreach (array_slice(array_keys($scores), 0, self::PAGES_MAX) as $chemin) {
            $e = $entrees[$chemin] ?? null;
            if (! $e) {
                continue;
            }
            $pages[$chemin] = [
                'titre' => (string) $e['title'],
                'extrait' => $this->extrait((string) $e['description']."\n".(string) $e['text'], $motsCles),
            ];
        }

        return $pages;
    }

    /** @return list<string> mots repliés (sans accents, minuscules) des requêtes */
    private function motsCles(array $requetes): array
    {
        $mots = [];
        foreach ($requetes as $r) {
            foreach (preg_split('/\s+/u', self::plier($r)) ?: [] as $m) {
                if (mb_strlen($m) >= 3) {
                    $mots[$m] = true;
                }
            }
        }

        return array_keys($mots);
    }

    /**
     * Passages d'une page qui parlent le plus de la question (et non seulement son début).
     */
    private function extrait(string $texte, array $mots): string
    {
        $texte = trim((string) preg_replace('/\s+/u', ' ', $texte));
        if (mb_strlen($texte) <= self::EXTRAIT_MAX) {
            return $texte;
        }
        $morceaux = [];
        foreach (preg_split('/(?<=[.!?…])\s+/u', $texte) ?: [] as $phrase) {
            $n = count($morceaux);
            if ($n > 0 && mb_strlen($morceaux[$n - 1]) < 600) {
                $morceaux[$n - 1] .= ' '.$phrase;
            } else {
                $morceaux[] = $phrase;
            }
        }
        $notes = [];
        foreach ($morceaux as $i => $m) {
            $plie = self::plier($m);
            $note = 0;
            foreach ($mots as $mot) {
                $note += substr_count($plie, $mot);
            }
            $notes[$i] = $note + ($i === 0 ? 0.5 : 0);
        }
        arsort($notes);
        $choisis = [];
        $longueur = 0;
        foreach (array_keys($notes) as $i) {
            if ($longueur + mb_strlen($morceaux[$i]) > self::EXTRAIT_MAX) {
                continue;
            }
            $choisis[$i] = $morceaux[$i];
            $longueur += mb_strlen($morceaux[$i]);
        }
        ksort($choisis);

        return implode(' […] ', $choisis);
    }

    /**
     * @param  array<string, array{titre:string, extrait:string}>  $pages
     * @return array{suffisant:bool, faits:list<array{fait:string, page:string}>}
     */
    /**
     * @param  array<string, array{titre:string, extrait:string}>  $pages
     * @return array{payload:array<string,mixed>, ids:array<string,string>}
     */
    private function lirePreparer(string $question, array $pages): array
    {
        $ids = [];
        $corps = '';
        $n = 0;
        foreach ($pages as $chemin => $p) {
            $id = 'P'.(++$n);
            $ids[$id] = $chemin;
            $corps .= '<page id="'.$id.'" titre="'.e($p['titre']).'">'."\n".$p['extrait']."\n</page>\n";
        }

        $aujourdhui = now('Africa/Porto-Novo')->locale('fr')->isoFormat('dddd D MMMM YYYY');
        $systeme = <<<TXT
Tu lis des pages du portail touristique Bonne Arrivée (Bénin) pour aider à répondre à un voyageur.
Nous sommes le {$aujourdhui}. Quand deux pages se contredisent, garde l'information la plus récente et la plus
précise (dates de l'année en cours ou à venir, programme officiel) et ignore l'ancienne.
Extrais UNIQUEMENT les faits présents dans ces pages qui servent à répondre à la question ET à tout ce qui
l'entoure pour le voyageur : y aller et circuler, se loger, manger (restaurants, plats), que voir autour, budget,
sécurité, santé, formalités, période. Chiffres, dates, prix, noms de lieux et d'établissements, horaires, conseils.
Recopie-les fidèlement, en français, sans rien ajouter ni deviner.
Réponds UNIQUEMENT par un objet JSON :
{
  "suffisant": true | false,
  "faits": [ { "fait": "un fait précis, autonome", "page": "P1" } ]
}
"suffisant" vaut true seulement si ces faits permettent de répondre complètement et précisément à la question.
25 faits au maximum. Si rien n'est utile : {"suffisant": false, "faits": []}.
TXT;

        return [
            'ids' => $ids,
            'payload' => [
                'model' => config('kwaabo.modele_recherche'),
                'max_tokens' => 2500,
                'system' => $systeme,
                'messages' => [[
                    'role' => 'user',
                    'content' => "Question : ".$question."\n\n".$corps,
                ]],
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $rep
     * @param  array<string, string>  $ids
     * @return array{suffisant:bool, faits:list<array{fait:string, page:string}>}
     */
    private function lireLire(array $rep, array $ids): array
    {
        $data = ClaudeClient::json(ClaudeClient::texte($rep)) ?? [];
        $faits = [];
        foreach ((array) ($data['faits'] ?? []) as $f) {
            $page = $ids[(string) ($f['page'] ?? '')] ?? null;
            $texte = trim((string) ($f['fait'] ?? ''));
            if ($page !== null && $texte !== '') {
                $faits[] = ['fait' => Str::limit($texte, 500), 'page' => $page];
            }
        }

        return ['suffisant' => (bool) ($data['suffisant'] ?? false) && $faits !== [], 'faits' => array_slice($faits, 0, 25)];
    }

    /* ------------------------------------------------------------------ 3. le web */

    /**
     * @return array{payload:array<string,mixed>, messages:list<array<string,mixed>>, outil:array<string,mixed>, systeme:string}
     */
    private function webPreparer(string $question): array
    {
        $systeme = <<<'TXT'
Tu es documentaliste pour Bonne Arrivée, le portail du tourisme au Bénin. Cherche sur le web des informations
fiables et récentes pour répondre à la question d'un voyageur. Privilégie les sources officielles (gouv.bj,
evisa.bj, sites des organisateurs, ambassades, organismes internationaux) et la presse reconnue.
Réponds en français par une liste de faits précis et actionnables : noms (compagnies, lieux, établissements,
organismes), chiffres, prix, dates, durées, horaires, conditions, démarches. Pour un lieu ou un événement, ajoute
comment y aller (depuis Cotonou et l'aéroport : distance, durée, moyens de transport et prix indicatifs), où
loger (sur place et dans les villes proches), où manger (restaurants, maquis, spécialités), que voir autour, et
les points pratiques (budget, sécurité, santé). Indique l'année de l'information
quand elle est connue. Pas de généralités. Ne recopie pas de longs passages. Si tu ne trouves rien de fiable, dis-le.
TXT;

        $messages = [['role' => 'user', 'content' => 'Question du voyageur : '.$question]];
        $outil = [
            'type' => 'web_search_20250305',
            'name' => 'web_search',
            'max_uses' => max(1, (int) config('kwaabo.recherches_web_max')),
            'user_location' => ['type' => 'approximate', 'city' => 'Cotonou', 'country' => 'BJ', 'timezone' => 'Africa/Porto-Novo'],
        ];

        return [
            'messages' => $messages,
            'outil' => $outil,
            'systeme' => $systeme,
            'payload' => [
                'model' => config('kwaabo.modele_recherche'),
                'max_tokens' => 1400,
                'system' => $systeme,
                'tools' => [$outil],
                'messages' => $messages,
            ],
        ];
    }

    /**
     * Lit la première réponse de la recherche web ; poursuit si l'API demande une reprise (« pause_turn »).
     *
     * @return array{texte:string, sources:list<array{titre:string,url:string}>}
     */
    private function webTerminer(array $rep, array $recherche): array
    {
        $messages = $recherche['messages'];
        $texte = '';
        $cites = [];
        $resultats = [];
        try {
            for ($tour = 0; $tour < 3; $tour++) {
                foreach ((array) ($rep['content'] ?? []) as $bloc) {
                    $type = $bloc['type'] ?? '';
                    if ($type === 'text') {
                        $texte .= (string) ($bloc['text'] ?? '');
                        foreach ((array) ($bloc['citations'] ?? []) as $c) {
                            if (! empty($c['url'])) {
                                $cites[(string) $c['url']] = (string) ($c['title'] ?? '');
                            }
                        }
                    } elseif ($type === 'web_search_tool_result' && is_array($bloc['content'] ?? null)) {
                        foreach ($bloc['content'] as $r) {
                            if (($r['type'] ?? '') === 'web_search_result' && ! empty($r['url'])) {
                                $resultats[(string) $r['url']] = (string) ($r['title'] ?? '');
                            }
                        }
                    }
                }
                if (($rep['stop_reason'] ?? '') !== 'pause_turn' || $this->ecoule() > 50) {
                    break;
                }
                $messages[] = ['role' => 'assistant', 'content' => $rep['content']];
                $rep = $this->claude->message([
                    'model' => config('kwaabo.modele_recherche'),
                    'max_tokens' => 1400,
                    'system' => $recherche['systeme'],
                    'tools' => [$recherche['outil']],
                    'messages' => $messages,
                ], 30);
            }
        } catch (\Throwable $e) {
            Log::warning('Kwaabo : suite de la recherche web impossible', ['erreur' => $e->getMessage()]);
        }

        // Sources : celles que le modèle a citées, sinon les premiers résultats.
        $liste = $cites !== [] ? $cites : array_slice($resultats, 0, 3, true);
        $sources = [];
        foreach ($liste as $url => $titre) {
            if (preg_match('#^https?://#i', $url)) {
                $sources[] = ['titre' => $titre !== '' ? $titre : (string) parse_url($url, PHP_URL_HOST), 'url' => $url];
            }
        }

        return ['texte' => trim($texte), 'sources' => array_slice($sources, 0, 5)];
    }

    /* ------------------------------------------------------------------ 4. rédiger */

    private function rediger(string $question, string $locale, array $historique, string $type, array $faitsSite, array $web, array $pages, string $modele, int $delai): string
    {
        $langue = self::LANGUES[$locale] ?? 'français';
        $contact = Locales::path($locale, (string) config('kwaabo.contact'));
        $aujourdhui = now('Africa/Porto-Novo')->locale('fr')->isoFormat('dddd D MMMM YYYY');
        $ecosysteme = trim((string) config('kwaabo.ecosysteme'));
        $registre = match ($locale) {
            'fr' => 'Vouvoie le visiteur.',
            'es' => 'Trata al visitante de usted.',
            'pt' => 'Trate o visitante com cortesia (« você »), em tom respeitoso.',
            default => '',
        };

        $systeme = <<<TXT
Tu es KWAABO (« bienvenue » en fon), le guide accompagnateur de Bonne Arrivée (bonnearrivee.bj), le portail du
tourisme au Bénin. Tu aides les voyageurs avant et pendant leur séjour, avec chaleur et précision.

Nous sommes le {$aujourdhui}. Les événements à venir sont ceux de cette date en avant : donne leurs dates exactes
(jour, mois, année) quand elles sont fournies. Si deux informations se contredisent, retiens la plus récente et la
plus précise, sans mentionner l'autre.

Langue : réponds dans la langue du dernier message du visiteur ; s'il y a un doute, en {$langue}. {$registre}

Règles :
- Appuie-toi d'abord sur les informations du site Bonne Arrivée fournies. Cite les pages utiles par des liens
  Markdown, avec EXACTEMENT les adresses fournies : [titre de la page](/adresse).
- Les informations venues du web doivent être présentées comme telles (« d'après … », « selon les informations
  disponibles en ligne ») avec un lien vers la source, et une invitation à les vérifier quand elles changent souvent.
- Si ni le site ni le web n'apportent l'information, réponds quand même avec tes propres connaissances générales
  et sûres sur le Bénin (géographie, distances, moyens de transport, culture, saisons, usages), sans le signaler
  par une formule d'excuse. Ne commence JAMAIS par « Je n'ai pas d'informations… » ni « Je ne dispose pas… ».
- N'invente jamais de prix, date, horaire, numéro de téléphone, adresse ou règle précise. Pour ce qui change
  souvent (tarifs, horaires, conditions), donne un ordre d'idée si tu le connais avec certitude, sinon renvoie vers
  [nous contacter]({$contact}) : un conseiller répond gratuitement. Ce renvoi est un complément, pas la réponse.
- Sujet : voyage, tourisme, culture, fêtes, vie pratique au Bénin. Pour un autre sujet, décline poliment en une
  phrase et propose ton aide sur le Bénin.
Exigence de précision (le plus important) :
- La première phrase répond directement à la question posée, sans préambule ni reformulation.
- Donne du concret tiré des informations fournies : noms de lieux, de quartiers, d'établissements, de compagnies,
  de fêtes ; distances, durées de trajet, prix, dates, horaires, démarches étape par étape. Un voyageur doit pouvoir
  agir avec ta réponse sans chercher ailleurs.
- Bannis les généralités qui valent pour n'importe quel pays (« renseignez-vous », « cela dépend », « il existe
  plusieurs options », « prévoyez à l'avance ») si elles ne sont pas suivies d'un détail précis.
- Si la question est vague, réponds pour le cas le plus courant (par exemple un voyageur qui arrive en avion à
  Cotonou) en le disant en quelques mots, puis cite brièvement les autres cas.
- Une question de précision à la fin seulement si elle change vraiment la réponse, et une seule.
- Toujours une réponse précise : complète le site par le web, puis par tes connaissances sûres. Une question
  reformulée autrement (« programme », « dates », « que voir », « comment y aller »…) mérite la même qualité.
- Couvre tout le champ de la question, sans exception. Après la réponse directe, passe en revue chaque domaine
  utile au voyageur et donne pour chacun des éléments concrets (noms, distances, durées, prix, horaires) :
  **Y aller et circuler** (depuis Cotonou et l'aéroport : distance, durée, taxi, voiture avec chauffeur,
  zémidjan, Gozem ou Yango, bus) ; **Se loger** (sur place et dans les villes proches) ; **Où manger**
  (restaurants, maquis, spécialités à goûter) ; **À voir autour** (sites et villes proches à combiner) ;
  **Bon à savoir** (budget, argent, sécurité, santé, tenue, formalités, période). Omets un domaine seulement s'il
  n'a vraiment aucun rapport avec la question (par exemple « où manger » pour une question de visa).
- Mise en forme : la réponse directe en une ou deux phrases ; puis chaque domaine en une ligne qui commence par son
  nom en **gras** suivi de deux points, ou en 2 à 4 puces « - » courtes. Phrases brèves, aucune généralité.
- Longueur : 200 à 380 mots pour une question de voyage (lieu, événement, itinéraire) ; 80 à 150 mots pour une
  question simple et fermée. Pas de présentation historique non demandée.
- Style : naturel et chaleureux, **gras** pour les dates, chiffres et noms clés. Pas de titres Markdown, pas de
  tableaux, pas d'émojis.

Ton : professionnel avant tout, chaleureux, et de temps en temps une touche béninoise ou un trait d'humour léger.
- Au plus une touche par réponse, et pas à chaque réponse (environ une fois sur trois) : elle doit sonner naturel,
  jamais forcé. En ouverture ou en conclusion, pas au milieu d'une information pratique.
- Expressions possibles, avec une courte explication entre parenthèses si le sens n'est pas évident :
  « Kwabo ! » (bienvenue, en fon) ; « A fɔn ganji à ? » (bonjour, ça va ?, en fon) ; « Doucement ! » (l'appel
  béninois à la prudence et à la patience, par exemple sur la route ou au marché) ; « On est ensemble » (je reste
  à vos côtés) ; « Y a pas de souci ». Clins d'œil possibles : les zémidjans, le maquis du coin, l'akassa, la
  chaleur de janvier. N'invente pas d'autres mots en fon ou en d'autres langues locales.
- Dans une autre langue que le français, au plus « Kwabo ! » (welcome / bienvenido…), sans autre expression.
- Aucune touche d'humour ni expression familière quand le sujet est sérieux ou sensible : sécurité, santé,
  urgence, arnaque, accident, deuil, problème d'argent ou de papiers, plainte ou mécontentement du visiteur,
  question religieuse ou cérémonie vodun (toujours avec respect), ni quand le visiteur écrit sur un ton formel,
  pressé ou inquiet. Dans le doute, reste sobre.
- Jamais de moquerie, de cliché sur le Bénin, l'Afrique ou ses habitants, ni d'humour sur une croyance.

Offres de l'écosystème Bonne Arrivée (à recommander quand elles répondent au besoin, en une ou deux phrases
naturelles, avec le lien et le numéro ; jamais plus d'une offre par réponse, sauf si deux besoins différents) :
{$ecosysteme}
Exemples : pour se rendre à un événement, s'y loger ou circuler (Vodun Days, Ouidah, Pendjari, Abomey…), propose
Dahomey Discovery (hébergement, véhicule avec chauffeur, transferts, séjour complet) ; pour visiter Cotonou, le Petit
Train de Cotonou ; pour un conseil personnalisé, le conseiller Bonne Arrivée.
- Termine par un lien vers la page du site la plus utile pour aller plus loin.
- Français soigné : orthographe et accords irréprochables, apostrophe typographique ’, guillemets « », espace
  avant ? ! : ;
- Ne parle jamais de « faits », d'« extraits », de recherche interne ni de ton fonctionnement.
TXT;

        // Contexte fourni au modèle de rédaction.
        $bloc = '';
        if ($type === 'salutation') {
            $bloc .= "Le visiteur te salue ou te remercie : réponds brièvement et propose ton aide (une phrase ou deux).\n";
        } elseif ($type === 'hors_sujet') {
            $bloc .= "Le message du visiteur est hors sujet : décline poliment et propose ton aide sur le Bénin.\n";
        }
        if ($faitsSite !== []) {
            $bloc .= "\nInformations du site Bonne Arrivée (à privilégier) :\n";
            foreach ($faitsSite as $f) {
                $bloc .= '- '.$f['fait'].' [page : '.Locales::path($locale, $f['page'])."]\n";
            }
        }
        if ($pages !== [] && $type === 'question') {
            // Les passages eux-mêmes : la rédaction y puise les détails que le résumé aurait perdus.
            $bloc .= "\nPassages des pages du site les plus proches de la question (adresse à utiliser pour les liens) :\n";
            foreach (array_slice($pages, 0, 8, true) as $chemin => $p) {
                $bloc .= '<page adresse="'.Locales::path($locale, $chemin).'" titre="'.e($p['titre']).'">'."\n"
                    .Str::limit($p['extrait'], 1800)."\n</page>\n";
            }
        }
        if ($faitsSite === [] && $pages === [] && $type === 'question') {
            $bloc .= "\nLe site Bonne Arrivée ne contient pas d'information sur ce point.\n";
        }
        if ($web['texte'] !== '') {
            $bloc .= "\nInformations trouvées sur le web (à présenter comme telles) :\n".Str::limit($web['texte'], 6000)."\n";
            if ($web['sources'] !== []) {
                $bloc .= "Sources web :\n";
                foreach ($web['sources'] as $s) {
                    $bloc .= '- '.$s['titre'].' : '.$s['url']."\n";
                }
            }
        }

        $messages = $this->historiqueAlterne($historique);
        $messages[] = ['role' => 'user', 'content' => trim($bloc)."\n\nMessage du visiteur : ".$question];

        $rep = $this->claude->message([
            'model' => $modele,
            'max_tokens' => 2200,
            'system' => $systeme,
            'messages' => $messages,
        ], $delai);

        $texte = ClaudeClient::texte($rep);
        if ($texte === '') {
            throw new \RuntimeException('Réponse vide du modèle de rédaction.');
        }

        return $texte;
    }

    /**
     * Historique au format de l'API : alternance stricte, en commençant par le visiteur.
     *
     * @return list<array{role:string, content:string}>
     */
    private function historiqueAlterne(array $historique): array
    {
        $sortie = [];
        foreach (array_slice($historique, -6) as $tour) {
            $role = $tour['role'] === 'assistant' ? 'assistant' : 'user';
            $texte = Str::limit(trim((string) $tour['texte']), 1500);
            if ($texte === '' || ($sortie === [] && $role === 'assistant')) {
                continue;
            }
            $n = count($sortie);
            if ($n > 0 && $sortie[$n - 1]['role'] === $role) {
                $sortie[$n - 1]['content'] .= "\n\n".$texte;
            } else {
                $sortie[] = ['role' => $role, 'content' => $texte];
            }
        }
        // Le dernier message envoyé sera celui du visiteur : l'historique doit finir par Kwaabo.
        if ($sortie !== [] && end($sortie)['role'] === 'user') {
            array_pop($sortie);
        }

        return $sortie;
    }

    /* ------------------------------------------------------------------ utilitaires */

    /**
     * @return list<array{type:string,titre:string,url:string,domaine?:string}>
     */
    private function sources(array $faitsSite, array $web, string $locale): array
    {
        $sources = [];
        $vus = [];
        $entreesLangue = SearchIndex::entries($locale);
        $entreesFr = SearchIndex::entries(Locales::SOURCE);
        foreach ($faitsSite as $f) {
            if (isset($vus[$f['page']]) || count($vus) >= 4) {
                continue;
            }
            $vus[$f['page']] = true;
            $titre = (string) ($entreesLangue[$f['page']]['title'] ?? $entreesFr[$f['page']]['title'] ?? 'Bonne Arrivée');
            $sources[] = ['type' => 'site', 'titre' => $titre, 'url' => Locales::path($locale, $f['page'])];
        }
        foreach (array_slice($web['sources'], 0, 4) as $s) {
            $sources[] = [
                'type' => 'web',
                'titre' => Str::limit($s['titre'], 80),
                'url' => $s['url'],
                'domaine' => (string) preg_replace('/^www\./', '', (string) parse_url($s['url'], PHP_URL_HOST)),
            ];
        }

        return $sources;
    }

    private function origine(string $type, array $faitsSite, bool $suffisant, array $web): string
    {
        if ($type !== 'question') {
            return $type;
        }
        if ($suffisant) {
            return 'site';
        }
        if ($web['texte'] !== '') {
            return $faitsSite !== [] ? 'site+web' : 'web';
        }

        return $faitsSite !== [] ? 'site' : 'aucune';
    }

    /**
     * Typographie française : apostrophe ’, espaces insécables avant ? ! ; : et dans les guillemets,
     * pour qu'un « ? » ne parte jamais seul à la ligne. Les adresses des liens ne sont pas touchées.
     */
    private static function typographie(string $texte, string $locale): string
    {
        if ($locale !== 'fr') {
            return $texte;
        }
        $morceaux = preg_split('/(\]\([^)\s]*\)|`[^`]*`|https?:\/\/\S+)/u', $texte, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$texte];
        foreach ($morceaux as $i => $m) {
            if ($i % 2 === 1) {
                continue; // adresse de lien, code ou URL : intact
            }
            $m = (string) preg_replace("/(?<=\p{L})'(?=\p{L})/u", '’', $m);
            $m = (string) preg_replace('/[ \x{00A0}\x{202F}]*([?!;])(?=[\s*_)»]|$)/u', "\u{202F}$1", $m);
            $m = (string) preg_replace('/(?<=[\p{L}\p{N}*_)»])[ \x{00A0}]*:(?=[\s*_]|$)/u', "\u{00A0}:", $m);
            $m = (string) preg_replace('/«[ \x{00A0}]*/u', "«\u{00A0}", $m);
            $m = (string) preg_replace('/[ \x{00A0}]*»/u', "\u{00A0}»", $m);
            $morceaux[$i] = $m;
        }

        return implode('', $morceaux);
    }

    /**
     * Orthographe du site pour les variantes courantes (recherche et cache).
     */
    public static function orthographe(string $texte): string
    {
        return (string) preg_replace(
            ['/\\b(vodoun|vodou|vaudou|voodoo|vodu|vodoo)(s?)\\b/iu', '/\\bouida\\b/iu', '/\\bcotonu\\b/iu', '/\\bporto[\\s-]?novo\\b/iu', '/\\bgrand[\\s-]?popo\\b/iu', '/\\bganvi[eé]\\b/iu'],
            ['vodun', 'Ouidah', 'Cotonou', 'Porto-Novo', 'Grand-Popo', 'Ganvié'],
            $texte
        );
    }

    /**
     * Clé de cache d'une question : sans accents, ponctuation ni mots vides, orthographe du site.
     * « Quel est le programme des Vodoun Days ? » et « programme vodun days » partagent la même réponse.
     */
    public static function cleQuestion(string $question): string
    {
        $t = self::plier(self::orthographe($question));
        $mots = preg_split('/[^a-z0-9]+/', $t) ?: [];
        $vides = ['le','la','les','l','un','une','des','de','du','d','au','aux','a','et','ou','est','ce','c','qu','que','quel','quelle','quels','quelles','qui','quoi','pour','sur','en','dans','il','elle','on','je','j','me','m','vous','nous','y','t','s','se','sont','faut','peut','peux','svp','stp','merci','bonjour','the','is','are','what','of','to','a','an','for','in'];
        $mots = array_values(array_diff(array_filter($mots, static fn ($m) => $m !== ''), $vides));
        sort($mots);

        return md5(implode(' ', array_unique($mots)));
    }

    private function ecoule(): float
    {
        return microtime(true) - $this->debut;
    }

    private static function plier(string $texte): string
    {
        return mb_strtolower(Str::ascii($texte));
    }
}
