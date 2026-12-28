<?php

declare(strict_types=1);

namespace App\Services\Kwaabo;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Appel minimal à l'API Messages de Claude (Anthropic), sans dépendance externe.
 */
final class ClaudeClient
{
    /**
     * @param  array<string, mixed>  $payload  corps de la requête /v1/messages
     * @return array<string, mixed> réponse décodée
     */
    public function message(array $payload, int $delai = 45): array
    {
        $reponse = Http::withHeaders([
            'x-api-key' => (string) config('kwaabo.cle'),
            'anthropic-version' => (string) config('kwaabo.version_api'),
        ])
            ->acceptJson()
            ->asJson()
            ->withOptions(['verify' => (bool) config('kwaabo.verify_ssl')])
            ->connectTimeout(10)
            ->timeout($delai)
            ->retry(2, 900, static function ($e): bool {
                if ($e instanceof ConnectionException) {
                    return true;
                }

                return $e instanceof RequestException && in_array($e->response->status(), [429, 500, 502, 503, 529], true);
            }, throw: false)
            ->post((string) config('kwaabo.api'), $payload);

        if (! $reponse->successful()) {
            throw new \RuntimeException('API Claude '.$reponse->status().' : '.mb_substr((string) $reponse->body(), 0, 400));
        }

        return (array) $reponse->json();
    }

    /**
     * Plusieurs appels en même temps (lecture du site et recherche web en parallèle).
     *
     * @param  array<string, array<string, mixed>>  $payloads
     * @return array<string, array<string, mixed>|null> réponse décodée, ou null en cas d'échec
     */
    public function plusieurs(array $payloads, int $delai = 45): array
    {
        if ($payloads === []) {
            return [];
        }
        $reponses = Http::pool(function (Pool $pool) use ($payloads, $delai) {
            $requetes = [];
            foreach ($payloads as $cle => $payload) {
                $requetes[] = $pool->as((string) $cle)
                    ->withHeaders([
                        'x-api-key' => (string) config('kwaabo.cle'),
                        'anthropic-version' => (string) config('kwaabo.version_api'),
                    ])
                    ->acceptJson()
                    ->asJson()
                    ->withOptions(['verify' => (bool) config('kwaabo.verify_ssl')])
                    ->connectTimeout(10)
                    ->timeout($delai)
                    ->post((string) config('kwaabo.api'), $payload);
            }

            return $requetes;
        });

        $sortie = [];
        foreach (array_keys($payloads) as $cle) {
            $r = $reponses[(string) $cle] ?? null;
            if ($r instanceof Response && $r->successful()) {
                $sortie[$cle] = (array) $r->json();
            } else {
                $sortie[$cle] = null;
                Log::warning('Kwaabo : appel « '.$cle.' » impossible', [
                    'erreur' => $r instanceof Response ? $r->status().' '.mb_substr((string) $r->body(), 0, 300) : ($r instanceof \Throwable ? $r->getMessage() : 'sans réponse'),
                ]);
            }
        }

        return $sortie;
    }

    /** Texte d'une réponse (blocs « text » mis bout à bout). */
    public static function texte(array $reponse): string
    {
        $t = '';
        foreach ((array) ($reponse['content'] ?? []) as $bloc) {
            if (($bloc['type'] ?? '') === 'text') {
                $t .= (string) ($bloc['text'] ?? '');
            }
        }

        return trim($t);
    }

    /**
     * Premier objet JSON trouvé dans un texte (le modèle peut l'entourer de ```json).
     *
     * @return array<string, mixed>|null
     */
    public static function json(string $texte): ?array
    {
        $debut = strpos($texte, '{');
        $fin = strrpos($texte, '}');
        if ($debut === false || $fin === false || $fin <= $debut) {
            return null;
        }
        $data = json_decode(substr($texte, $debut, $fin - $debut + 1), true);

        return is_array($data) ? $data : null;
    }
}
