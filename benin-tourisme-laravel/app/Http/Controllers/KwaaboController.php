<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\KwaaboQuestion;
use App\Services\Kwaabo\Kwaabo;
use App\Support\Locales;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Point d'entrée du chat KWAABO (POST /kwaabo/question, appelé par /assets/kwaabo.js).
 *
 * Les pages du site sont mises en cache : le jeton CSRF d'une page en cache n'est
 * pas celui du visiteur. La route est donc exemptée de CSRF (bootstrap/app.php) et
 * protégée autrement : même origine, pot de miel, limites par visiteur et plafond
 * quotidien global.
 */
final class KwaaboController extends Controller
{
    public function question(Request $request, Kwaabo $kwaabo): JsonResponse
    {
        $locale = (string) $request->input('locale', Locales::SOURCE);
        $locale = Locales::supported($locale) ? $locale : Locales::SOURCE;
        $m = self::messages($locale);

        if (! config('kwaabo.actif') || ! config('kwaabo.cle')) {
            return response()->json(['reponse' => $m['indisponible'], 'erreur' => true], 503);
        }
        if (! $this->memeOrigine($request) || (string) $request->input('site', '') !== '') {
            return response()->json(['reponse' => $m['erreur'], 'erreur' => true], 403);
        }

        $donnees = $request->validate([
            'question' => ['required', 'string', 'max:600'],
            'historique' => ['nullable', 'array', 'max:10'],
            'historique.*.role' => ['required', 'in:user,assistant'],
            'historique.*.texte' => ['required', 'string', 'max:4000'],
        ]);
        $question = trim((string) preg_replace('/\s+/u', ' ', $donnees['question']));
        if (mb_strlen($question) < 2) {
            return response()->json(['reponse' => $m['vide'], 'erreur' => true], 422);
        }
        $historique = array_values((array) ($donnees['historique'] ?? []));

        // Limites : par visiteur (10 minutes, journée) et plafond global du jour.
        $ip = hash('sha256', (string) $request->ip().'|'.config('app.key'));
        $cles = [
            ['kwaabo:ip10:'.$ip, (int) config('kwaabo.limite_ip_10min'), 600],
            ['kwaabo:ipjour:'.$ip, (int) config('kwaabo.limite_ip_jour'), 86400],
            ['kwaabo:jour:'.now()->toDateString(), (int) config('kwaabo.plafond_jour'), 86400],
        ];
        foreach ($cles as [$cle, $max, $duree]) {
            if (RateLimiter::tooManyAttempts($cle, $max)) {
                return response()->json(['reponse' => $m['limite'], 'erreur' => true, 'limite' => true], 429);
            }
        }
        foreach ($cles as [$cle, , $duree]) {
            RateLimiter::hit($cle, $duree);
        }

        @set_time_limit(150);
        $debut = microtime(true);

        // Une première question identique (même langue) est resservie depuis le cache.
        // Même clé pour les questions qui disent la même chose (« programme des Vodoun Days ? » / « programme vodun days »).
        $cleCache = $historique === [] ? 'kwaabo:rep3:'.$locale.':'.\App\Services\Kwaabo\Kwaabo::cleQuestion($question) : null;
        try {
            $resultat = $cleCache ? Cache::get($cleCache) : null;
            if (! is_array($resultat)) {
                $resultat = $kwaabo->repondre($question, $locale, $historique);
                // Une réponse faite sans aucune information trouvée n'est pas gardée.
                if ($cleCache && ($resultat['origine'] ?? '') !== 'aucune') {
                    Cache::put($cleCache, $resultat, now()->addMinutes((int) config('kwaabo.cache_minutes')));
                }
            }
        } catch (\Throwable $e) {
            Log::error('Kwaabo : réponse impossible', ['erreur' => $e->getMessage()]);
            $this->journaliser($locale, $question, 'erreur', [], [], $debut, $ip);

            return response()->json(['reponse' => $m['erreur'], 'erreur' => true, 'contact' => Locales::path($locale, (string) config('kwaabo.contact'))]);
        }

        $this->journaliser($locale, $question, $resultat['origine'], $resultat['pages'], $resultat['sources'], $debut, $ip);

        return response()->json([
            'reponse' => $resultat['reponse'],
            'sources' => $resultat['sources'],
            'origine' => $resultat['origine'],
        ]);
    }

    /** La requête vient bien d'une page du site (en-tête ajouté par kwaabo.js, même hôte). */
    private function memeOrigine(Request $request): bool
    {
        if ($request->header('X-Kwaabo') !== '1') {
            return false;
        }
        $source = (string) ($request->header('Origin') ?: $request->header('Referer'));
        $hote = (string) parse_url($source, PHP_URL_HOST);
        $sans = static fn (string $h) => (string) preg_replace('/^www\./', '', strtolower($h));

        return $hote !== '' && $sans($hote) === $sans($request->getHost());
    }

    private function journaliser(string $locale, string $question, string $origine, array $pages, array $sources, float $debut, string $ip): void
    {
        try {
            KwaaboQuestion::create([
                'locale' => $locale,
                'question' => mb_substr($question, 0, 600),
                'origine' => $origine,
                'pages' => array_slice($pages, 0, 8),
                'sources' => array_map(static fn ($s) => $s['url'], array_slice($sources, 0, 8)),
                'duree_ms' => (int) round((microtime(true) - $debut) * 1000),
                'ip_hash' => substr($ip, 0, 16),
            ]);
        } catch (\Throwable $e) {
            // Table absente (migration pas encore lancée) : le chat fonctionne quand même.
            Log::info('Kwaabo : journal indisponible', ['erreur' => $e->getMessage()]);
        }
    }

    /** @return array<string, string> */
    public static function messages(string $locale): array
    {
        $tous = [
            'fr' => [
                'erreur' => 'Je n’arrive pas à répondre pour le moment. Réessayez dans un instant, ou contactez un conseiller Bonne Arrivée : il vous répond gratuitement.',
                'limite' => 'Vous avez posé beaucoup de questions en peu de temps. Réessayez un peu plus tard, ou contactez un conseiller Bonne Arrivée.',
                'indisponible' => 'Kwaabo est momentanément indisponible. Un conseiller Bonne Arrivée vous répond gratuitement par téléphone ou WhatsApp.',
                'vide' => 'Posez-moi votre question sur le Bénin.',
            ],
            'en' => [
                'erreur' => 'I can’t answer right now. Please try again in a moment, or contact a Bonne Arrivée adviser: they’ll answer you free of charge.',
                'limite' => 'You’ve asked a lot of questions in a short time. Please try again a little later, or contact a Bonne Arrivée adviser.',
                'indisponible' => 'Kwaabo is temporarily unavailable. A Bonne Arrivée adviser will answer you free of charge by phone or WhatsApp.',
                'vide' => 'Ask me your question about Benin.',
            ],
            'es' => [
                'erreur' => 'No puedo responder en este momento. Inténtelo de nuevo en un instante o contacte con un asesor de Bonne Arrivée: le responderá gratuitamente.',
                'limite' => 'Ha hecho muchas preguntas en poco tiempo. Inténtelo un poco más tarde o contacte con un asesor de Bonne Arrivée.',
                'indisponible' => 'Kwaabo no está disponible en este momento. Un asesor de Bonne Arrivée le responde gratuitamente por teléfono o WhatsApp.',
                'vide' => 'Hágame su pregunta sobre Benín.',
            ],
            'pt' => [
                'erreur' => 'Não consigo responder agora. Tente novamente em instantes ou fale com um consultor da Bonne Arrivée: ele responde gratuitamente.',
                'limite' => 'Você fez muitas perguntas em pouco tempo. Tente novamente um pouco mais tarde ou fale com um consultor da Bonne Arrivée.',
                'indisponible' => 'O Kwaabo está indisponível no momento. Um consultor da Bonne Arrivée responde gratuitamente por telefone ou WhatsApp.',
                'vide' => 'Faça sua pergunta sobre o Benim.',
            ],
            'zh' => [
                'erreur' => '我暂时无法回答。请稍后再试，或联系 Bonne Arrivée 顾问，他们会免费为您解答。',
                'limite' => '您在短时间内提问较多。请稍后再试，或联系 Bonne Arrivée 顾问。',
                'indisponible' => 'Kwaabo 暂时无法使用。Bonne Arrivée 顾问可通过电话或 WhatsApp 免费为您解答。',
                'vide' => '请提出您关于贝宁的问题。',
            ],
        ];

        return $tous[$locale] ?? $tous['fr'];
    }
}
