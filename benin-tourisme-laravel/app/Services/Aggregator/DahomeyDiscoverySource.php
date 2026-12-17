<?php

declare(strict_types=1);

namespace App\Services\Aggregator;

use App\Services\Aggregator\Contracts\Source;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Source : dahomeydiscovery.com.
 *
 * Depuis décembre 2026, le site n'est plus un WordPress : plus d'API /wp-json, plus de
 * fichiers /wp-content/uploads. Le portail lit désormais ce que le site publie pour tout
 * le monde (et que son robots.txt autorise) :
 *   1. le sitemap (sitemap.xml), qui liste les fiches françaises par rubrique :
 *      /fr/circuits/…, /fr/hebergements/…, /fr/attractions/…, /fr/vehicules/…,
 *      /fr/transferts/…, /fr/magazine/… ;
 *   2. pour chaque fiche, ses données structurées schema.org (JSON-LD : nom, description,
 *      images, ville, prix) et ses balises Open Graph en secours.
 * Tout est mis en cache (sitemap 12 h, fiches 3 jours, conservées 60 jours) et rafraîchi
 * sans faire attendre les visiteurs ; `php artisan aggregator:warm` remplit tout d'un coup.
 */
final class DahomeyDiscoverySource implements Source
{
    private const SOURCE = 'dahomey';
    private const SITE_URL = 'https://dahomeydiscovery.com';

    /** @var array<string, string> type demandé par le portail → rubrique du site */
    private const KIND_TO_SECTION = [
        'circuit'       => 'circuits',
        'accommodation' => 'hebergements',
        'attraction'    => 'attractions',
        'vehicle'       => 'vehicules',
        'transfer'      => 'transferts',
        'post'          => 'magazine',   // Dahomey Mag
    ];

    /** Mots qui rattachent une fiche à un filtre thématique (accents retirés, minuscules). */
    private const THEMES = [
        'tourism_type' => [
            'safari'    => ['safari', 'pendjari', 'parc w', 'parc national', 'faune', 'animaux', 'savane'],
            'immersion' => ['immersion', 'village', 'rencontre', 'tradition', 'vodun', 'reconnexion', 'racines', 'artisan', 'atelier', 'culture'],
        ],
        'accommodation_type' => [
            'hotel'       => ['hotel', 'suite', 'residence', 'resort', 'spa', 'chambre d hotel'],
            'villa'       => ['villa'],
            'guest-house' => ['guest', 'maison d hote', 'chambre d hote', 'guesthouse', 'chambre', 'studio', 'appartement'],
        ],
    ];

    public function __construct(private readonly WpRestClient $client)
    {
    }

    public function fetch(string $kind, array $filters = [], int $limit = 10): Collection
    {
        $section = self::KIND_TO_SECTION[$kind] ?? null;
        if ($section === null) {
            return collect();
        }

        $pages = $this->index()[$section] ?? [];
        $voulus = $this->criteres($filters);
        $trouves = collect();
        $secours = collect();

        foreach ($pages as $page) {
            if ($trouves->count() >= $limit) {
                break;
            }
            $item = $this->fiche($page['url'], $kind);
            if ($item === null || $item->image === null) {
                continue;
            }
            if ($voulus === [] || $this->correspond($item, $voulus)) {
                $trouves->push($item);
            } elseif ($secours->count() < $limit) {
                $secours->push($item);
            }
        }

        // Un filtre trop étroit ne doit pas vider un bloc de la page : on complète avec
        // d'autres fiches de la même rubrique.
        return $trouves->concat($secours)->take($limit)->values();
    }

    /** Remplit tout le cache (commande aggregator:warm). Retourne le nombre de fiches lues. */
    public function prechauffer(): int
    {
        WpRestClient::sansLimiteDeTemps();
        $n = 0;
        $index = $this->index(true);
        foreach (self::KIND_TO_SECTION as $kind => $section) {
            foreach ($index[$section] ?? [] as $page) {
                if ($this->fiche($page['url'], $kind, true) !== null) {
                    $n++;
                }
            }
        }

        return $n;
    }

    /**
     * Fiches françaises par rubrique, dans l'ordre du sitemap (magazine : plus récents d'abord).
     *
     * @return array<string, list<array{url: string, lastmod: ?string}>>
     */
    private function index(bool $forcer = false): array
    {
        return $this->client->memoire('dahomey:index', 12 * 3600, function (): ?array {
            $xml = $this->client->texte(self::SITE_URL . '/sitemap.xml');
            if ($xml === null || ! str_contains($xml, '<urlset')) {
                return null;
            }
            $sections = array_fill_keys(array_values(self::KIND_TO_SECTION), []);
            preg_match_all('~<url>(.*?)</url>~s', $xml, $blocs);
            foreach ($blocs[1] as $bloc) {
                if (! preg_match('~<loc>\s*(https://dahomeydiscovery\.com/fr/([a-z-]+)/[^<\s]+)\s*</loc>~', $bloc, $m)) {
                    continue;
                }
                if (! isset($sections[$m[2]])) {
                    continue;
                }
                $lastmod = preg_match('~<lastmod>([^<]+)</lastmod>~', $bloc, $d) ? trim($d[1]) : null;
                $sections[$m[2]][] = ['url' => trim($m[1]), 'lastmod' => $lastmod];
            }
            usort($sections['magazine'], fn ($a, $b) => strcmp((string) $b['lastmod'], (string) $a['lastmod']));

            return array_sum(array_map('count', $sections)) > 0 ? $sections : null;
        }, $forcer) ?? [];
    }

    private function fiche(string $url, string $kind, bool $forcer = false): ?ExternalItem
    {
        $data = $this->client->memoire('dahomey:fiche:' . md5($url), 3 * 86400, function () use ($url): ?array {
            $html = $this->client->texte($url);

            return $html === null ? null : $this->lireFiche($html, $url);
        }, $forcer);

        if (! is_array($data) || empty($data['title'])) {
            return null;
        }

        return new ExternalItem(
            source:      self::SOURCE,
            id:          basename(parse_url($url, PHP_URL_PATH) ?: $url),
            title:       $data['title'],
            url:         $url,
            excerpt:     $data['excerpt'] ?? null,
            image:       $data['image'] ?? null,
            city:        $data['city'] ?? null,
            type:        $kind,
            price:       $data['price'] ?? null,
            publishedAt: $data['date'] ?? null,
        );
    }

    /**
     * Données utiles d'une fiche : JSON-LD schema.org d'abord, balises meta en secours.
     *
     * @return array<string, string|null>|null
     */
    private function lireFiche(string $html, string $url): ?array
    {
        $principal = null;
        preg_match_all('~<script[^>]+application/ld\+json[^>]*>(.*?)</script>~s', $html, $scripts);
        foreach ($scripts[1] as $json) {
            $doc = json_decode(html_entity_decode($json, ENT_QUOTES | ENT_HTML5, 'UTF-8'), true);
            if (! is_array($doc)) {
                continue;
            }
            foreach ($doc['@graph'] ?? [$doc] as $noeud) {
                $type = (array) ($noeud['@type'] ?? []);
                if (array_intersect($type, ['WebSite', 'TravelAgency', 'Organization', 'BreadcrumbList', 'WebPage'])) {
                    continue;
                }
                if (! empty($noeud['name']) || ! empty($noeud['headline'])) {
                    $principal = $noeud;
                    break 2;
                }
            }
        }

        $meta = function (string $attr, string $nom) use ($html): ?string {
            if (preg_match('~<meta[^>]+' . $attr . '=["\']' . preg_quote($nom, '~') . '["\'][^>]*content=["\']([^"\']*)["\']~i', $html, $m)
                || preg_match('~<meta[^>]+content=["\']([^"\']*)["\'][^>]*' . $attr . '=["\']' . preg_quote($nom, '~') . '["\']~i', $html, $m)) {
                return $this->propre($m[1]);
            }

            return null;
        };

        $titre = $this->propre((string) ($principal['name'] ?? $principal['headline'] ?? ''))
            ?: preg_replace('~\s*[|—-]\s*Dahomey Discovery\s*$~u', '', (string) $meta('property', 'og:title'));
        if ($titre === '' || $titre === null) {
            return null;
        }

        $images = $principal['image'] ?? null;
        $image = is_array($images) ? ($images[0]['url'] ?? $images[0] ?? null) : $images;
        $image = is_string($image) && $image !== '' ? $image : $meta('property', 'og:image');

        $description = $this->propre((string) ($principal['description'] ?? '')) ?: $meta('name', 'description');

        $ville = $principal['address']['addressLocality']
            ?? $principal['itinerary']['itemListElement'][0]['item']['name']
            ?? null;

        return [
            'title'   => $titre,
            'excerpt' => $description ? mb_substr($description, 0, 240) : null,
            'image'   => $image ?: null,
            'city'    => is_string($ville) ? $this->propre($ville) : null,
            'price'   => $this->prix($principal['offers'] ?? null, (string) $meta('name', 'description')),
            'date'    => $principal['datePublished'] ?? null,
            'slug'    => basename(parse_url($url, PHP_URL_PATH) ?: ''),
        ];
    }

    private function prix(mixed $offre, string $description): ?string
    {
        if (is_array($offre)) {
            $montant = $offre['price'] ?? $offre['lowPrice'] ?? null;
            if (is_numeric($montant) && (float) $montant > 0) {
                $texte = number_format((float) $montant, 0, ',', ' ') . ' FCFA';
                $unite = $offre['priceSpecification']['unitCode'] ?? null;

                return isset($offre['lowPrice']) ? 'À partir de ' . $texte : ($unite === 'DAY' ? $texte . ' / jour' : $texte);
            }
        }
        if (preg_match('/[\d][\d\s\.\x{202F}\x{00A0}]{1,}\s*F\s*CFA(?:\s+la\s+nuit)?/iu', $description, $m)) {
            return trim(preg_replace('/\s+/u', ' ', $m[0]));
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return list<string> mots recherchés (chaque groupe : au moins un mot doit apparaître)
     */
    private function criteres(array $filters): array
    {
        $groupes = [];
        if (! empty($filters['city'])) {
            foreach ((array) $filters['city'] as $ville) {
                $groupes[] = [Str::slug((string) $ville, ' ')];
            }
        }
        foreach (self::THEMES as $taxo => $valeurs) {
            if (! empty($filters[$taxo])) {
                $mots = [];
                foreach ((array) $filters[$taxo] as $v) {
                    $mots = array_merge($mots, $valeurs[(string) $v] ?? [Str::slug((string) $v, ' ')]);
                }
                $groupes[] = $mots;
            }
        }

        return $groupes;
    }

    /** @param list<list<string>> $groupes */
    private function correspond(ExternalItem $item, array $groupes): bool
    {
        $texte = ' ' . Str::slug($item->title . ' ' . $item->city . ' ' . $item->id . ' ' . $item->excerpt, ' ') . ' ';
        foreach ($groupes as $mots) {
            $ok = false;
            foreach ($mots as $mot) {
                if ($mot !== '' && str_contains($texte, ' ' . $mot)) {
                    $ok = true;
                    break;
                }
            }
            if (! $ok) {
                return false;
            }
        }

        return true;
    }

    private function propre(string $texte): string
    {
        $texte = html_entity_decode(strip_tags($texte), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim((string) preg_replace('/\s+/u', ' ', $texte));
    }
}
