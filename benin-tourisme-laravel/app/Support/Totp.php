<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * Codes à usage unique basés sur le temps (TOTP, RFC 6238), compatibles avec
 * Google Authenticator, Microsoft Authenticator, 2FAS, Authy, etc. :
 * HMAC-SHA1, 6 chiffres, période de 30 secondes. Aucune dépendance externe.
 */
final class Totp
{
    private const ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    public const CHIFFRES = 6;

    public const PERIODE = 30;

    /** Secret aléatoire de 160 bits, encodé en base 32 (32 caractères). */
    public static function nouveauSecret(): string
    {
        return self::base32Encode(random_bytes(20));
    }

    /** Lien otpauth:// lu par les applications (via le QR code). */
    public static function uri(string $secret, string $compte, string $emetteur): string
    {
        $label = rawurlencode($emetteur).':'.rawurlencode($compte);

        return 'otpauth://totp/'.$label.'?'.http_build_query([
            'secret' => $secret,
            'issuer' => $emetteur,
            'algorithm' => 'SHA1',
            'digits' => self::CHIFFRES,
            'period' => self::PERIODE,
        ], '', '&', PHP_QUERY_RFC3986);
    }

    /** Code attendu pour un pas de temps donné. */
    public static function code(string $secret, int $pas): string
    {
        $cle = self::base32Decode($secret);
        $hash = hash_hmac('sha1', pack('J', $pas), $cle, true);
        $offset = ord($hash[19]) & 0x0F;
        $valeur = ((ord($hash[$offset]) & 0x7F) << 24)
            | ((ord($hash[$offset + 1]) & 0xFF) << 16)
            | ((ord($hash[$offset + 2]) & 0xFF) << 8)
            | (ord($hash[$offset + 3]) & 0xFF);

        return str_pad((string) ($valeur % (10 ** self::CHIFFRES)), self::CHIFFRES, '0', STR_PAD_LEFT);
    }

    /**
     * Vérifie un code saisi, avec une tolérance d'un pas (±30 s) pour le
     * décalage d'horloge du téléphone. Un code déjà accepté pour ce compte
     * est refusé (pas de rejeu) quand $cleRejeu est fournie.
     */
    public static function verifier(string $secret, string $saisi, ?string $cleRejeu = null, ?int $maintenant = null): bool
    {
        $saisi = preg_replace('/\D/', '', $saisi) ?? '';
        if (strlen($saisi) !== self::CHIFFRES || $secret === '') {
            return false;
        }

        $pasActuel = intdiv($maintenant ?? time(), self::PERIODE);
        $dernier = $cleRejeu !== null ? (int) Cache::get('totp:dernier:'.$cleRejeu, -1) : -1;

        for ($d = -1; $d <= 1; $d++) {
            $pas = $pasActuel + $d;
            if (hash_equals(self::code($secret, $pas), $saisi)) {
                if ($pas <= $dernier) {
                    return false;
                }
                if ($cleRejeu !== null) {
                    Cache::put('totp:dernier:'.$cleRejeu, $pas, now()->addMinutes(5));
                }

                return true;
            }
        }

        return false;
    }

    /** @return list<string> Dix codes de secours au format XXXX-XXXX. */
    public static function codesDeSecours(int $nombre = 10): array
    {
        $codes = [];
        for ($i = 0; $i < $nombre; $i++) {
            $brut = self::base32Encode(random_bytes(5));
            $codes[] = substr($brut, 0, 4).'-'.substr($brut, 4, 4);
        }

        return $codes;
    }

    public static function base32Encode(string $octets): string
    {
        $bits = '';
        foreach (str_split($octets) as $c) {
            $bits .= str_pad(decbin(ord($c)), 8, '0', STR_PAD_LEFT);
        }
        $sortie = '';
        foreach (str_split($bits, 5) as $bloc) {
            $sortie .= self::ALPHABET[bindec(str_pad($bloc, 5, '0'))];
        }

        return $sortie;
    }

    public static function base32Decode(string $texte): string
    {
        $texte = strtoupper(preg_replace('/[^A-Za-z2-7]/', '', $texte) ?? '');
        $bits = '';
        foreach (str_split($texte) as $c) {
            $pos = strpos(self::ALPHABET, $c);
            if ($pos === false) {
                continue;
            }
            $bits .= str_pad(decbin($pos), 5, '0', STR_PAD_LEFT);
        }
        $sortie = '';
        foreach (str_split($bits, 8) as $octet) {
            if (strlen($octet) === 8) {
                $sortie .= chr(bindec($octet));
            }
        }

        return $sortie;
    }
}
