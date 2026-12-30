<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\AdCampaign;
use App\Models\Demande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;

/**
 * Langue et textes de « Mon espace » (resources/data/espace-textes.php : fr, en, es, pt, zh).
 *
 * Langue : celle de l'adresse (/en/espace…), sinon celle choisie sur le site (cookie de
 * langue), sinon le français. Les messages de validation de Laravel sont chargés dans la
 * même langue. Les demandes sont enregistrées en français (pour l'équipe) et affichées au
 * visiteur dans sa langue.
 */
final class EspaceTextes
{
    /** @var array<string, array<string, mixed>>|null */
    private static ?array $textes = null;

    /** @return array<string, array<string, mixed>> */
    private static function tout(): array
    {
        return self::$textes ??= require resource_path('data/espace-textes.php');
    }

    public static function valide(?string $l): string
    {
        $l = strtolower(substr(trim((string) $l), 0, 2));

        return array_key_exists($l, self::tout()) ? $l : 'fr';
    }

    /** Langue de la requête, appliquée à l'application et à la validation. */
    public static function depuisRequete(Request $request): string
    {
        $l = app()->getLocale();
        if ($l === 'fr' || ! array_key_exists($l, self::tout())) {
            $l = (string) $request->cookie('ba_locale', '');
        }
        $l = self::valide($l);
        self::appliquer($l);

        return $l;
    }

    /** Fixe la langue de l'application et charge les messages de validation traduits. */
    public static function appliquer(string $l): void
    {
        $l = self::valide($l);
        app()->setLocale($l);
        $v = (array) (self::tout()[$l]['validation'] ?? []);
        $lignes = [];
        foreach ($v as $cle => $texte) {
            if ($cle === 'attributes') {
                foreach ((array) $texte as $a => $nom) {
                    $lignes['validation.attributes.'.$a] = $nom;
                }
                continue;
            }
            $lignes['validation.'.$cle] = $texte;
        }
        Lang::addLines($lignes, $l);
    }

    public static function t(string $l, string $cle, array $vars = []): string
    {
        $t = self::tout()[self::valide($l)][$cle] ?? self::tout()['fr'][$cle] ?? $cle;
        if (! is_string($t)) {
            return $cle;
        }
        foreach ($vars as $k => $v) {
            $t = str_replace(':'.$k, (string) $v, $t);
        }

        return $t;
    }

    /** @return array<string, string> */
    public static function liste(string $l, string $nom): array
    {
        return (array) (self::tout()[self::valide($l)]['listes'][$nom] ?? self::tout()['fr']['listes'][$nom] ?? []);
    }

    public static function date(string $l, mixed $d, bool $heure = false): string
    {
        if (! $d) {
            return '';
        }
        $d = $d instanceof \DateTimeInterface ? \Illuminate\Support\Carbon::instance($d) : \Illuminate\Support\Carbon::parse((string) $d);

        return $d->format(self::t($l, $heure ? 'format_date_heure' : 'format_date'));
    }

    /** Sujet d'une demande dans la langue du visiteur (enregistré en français pour l'équipe). */
    public static function sujet(string $l, Demande $d): string
    {
        $s = (array) (($d->details ?? [])['_sujet'] ?? []);
        if (! isset($s['cle'])) {
            return (string) $d->sujet;
        }
        $vars = (array) ($s['vars'] ?? []);
        if (isset($vars['date'])) {
            $vars['date'] = self::date($l, $vars['date']);
        }

        return self::t($l, (string) $s['cle'], $vars);
    }

    /** Détails visibles (sans les clés techniques « _… »). */
    public static function details(Demande $d): array
    {
        return array_filter((array) ($d->details ?? []), fn ($v, $k) => ! str_starts_with((string) $k, '_') && filled($v), ARRAY_FILTER_USE_BOTH);
    }

    public static function libelleDetail(string $l, string $cleFr): string
    {
        return (string) (self::tout()[self::valide($l)]['det'][$cleFr] ?? $cleFr);
    }

    /** Valeur d'un détail traduite quand elle vient d'une liste (intérêts, besoins, budget…). */
    public static function valeurDetail(string $l, string $cleFr, string $val): string
    {
        // Dates au format de la langue, français compris (2027-02-14 -> 14/02/2027).
        if (in_array($cleFr, ['Arrivée', 'Départ', 'Début souhaité'], true) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $val)) {
            return self::date($l, $val);
        }
        if (self::valide($l) === 'fr') {
            return $val;
        }
        $liste = ['Centres d’intérêt' => 'interets', 'Besoins' => 'besoins', 'Budget' => 'budgets', 'Activité' => 'activites', 'Forme' => 'formes'][$cleFr] ?? null;
        if ($liste) {
            $fr = array_flip(self::liste('fr', $liste));
            $cible = self::liste($l, $liste);

            return implode(', ', array_map(fn ($x) => $cible[$fr[trim($x)] ?? ''] ?? trim($x), explode(',', $val)));
        }
        if ($cleFr === 'Emplacements') {
            $cles = array_flip(AdCampaign::emplacements());

            return implode("\n", array_map(fn ($x) => isset($cles[trim($x)]) ? RapportTextes::emplacement($l, $cles[trim($x)]) : trim($x), preg_split('/\R/', $val)));
        }
        if (in_array($cleFr, ['Arrivée', 'Départ', 'Début souhaité'], true) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $val)) {
            return self::date($l, $val);
        }
        if ($cleFr === 'Durée' && preg_match('/^(\d+) mois$/', $val, $m)) {
            return self::t($l, 'mois_unite', ['n' => $m[1]]);
        }

        return $val;
    }
}
