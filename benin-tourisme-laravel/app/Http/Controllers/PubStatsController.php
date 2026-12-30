<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\AdCampaign;
use App\Models\AdStat;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Mesure d'audience des campagnes publicitaires.
 *
 *  - POST /pub/mesure : le navigateur signale les annonces réellement vues
 *    (au moins à moitié visibles pendant une seconde) et les clics sur leurs liens.
 *    Robots exclus ; un même visiteur n'est compté qu'une fois par annonce et par
 *    page sur 30 minutes (vues) et sur 10 minutes (clics). Rien de personnel n'est
 *    enregistré : l'empreinte anti-doublon ne vit qu'en cache, quelques minutes.
 *
 *  - GET /pub/rapport/{jeton} : rapport privé d'un annonceur (lien secret, non indexé).
 */
final class PubStatsController extends Controller
{
    private const ROBOTS = '/bot|crawl|spider|slurp|preview|headless|lighthouse|pagespeed|facebookexternalhit|embedly|curl|wget|python|java\/|httpclient|monitor/i';

    public function mesure(Request $request): Response
    {
        $vide = response('', 204);
        $ua = (string) $request->userAgent();
        if ($ua === '' || preg_match(self::ROBOTS, $ua) || ! Schema::hasTable('ad_stats')) {
            return $vide;
        }
        $origine = (string) ($request->headers->get('origin') ?: $request->headers->get('referer'));
        if ($origine !== '' && parse_url($origine, PHP_URL_HOST) !== $request->getHost()) {
            return $vide;
        }

        $data = json_decode((string) $request->getContent(), true);
        if (! is_array($data)) {
            return $vide;
        }
        $page = '/'.ltrim(mb_substr(strtok((string) ($data['p'] ?? '/'), '?#') ?: '/', 0, 150), '/');
        $actives = Cache::remember('pub:ids-actives', 300, fn () => AdCampaign::query()->visible()->pluck('id')->map(fn ($i) => (int) $i)->all());
        $empreinte = substr(hash('sha256', $request->ip().'|'.$ua.'|'.config('app.key')), 0, 16);

        $vues = array_slice(array_unique(array_map('intval', (array) ($data['v'] ?? []))), 0, 20);
        foreach ($vues as $id) {
            if (in_array($id, $actives, true) && Cache::add('pub:v:'.$id.':'.$empreinte.':'.md5($page), 1, 1800)) {
                AdStat::compter($id, $page, 'vues');
            }
        }
        $clic = (int) ($data['c'] ?? 0);
        if ($clic && in_array($clic, $actives, true) && Cache::add('pub:c:'.$clic.':'.$empreinte, 1, 600)) {
            AdStat::compter($clic, $page, 'clics');
        }

        return $vide;
    }

    public function rapport(Request $request, string $jeton)
    {
        $annonceur = AdCampaign::annonceurDuJeton($jeton);
        abort_if($annonceur === null, 404);

        // Langue : ?lang= dans le lien, sinon celle enregistrée pour l'annonceur, sinon français.
        $l = \App\Support\RapportTextes::valide($request->filled('lang') ? (string) $request->query('lang') : AdCampaign::langueAnnonceur($annonceur));
        $periodes = (array) \App\Support\RapportTextes::brut($l, 'periodes');
        $periode = array_key_exists((string) $request->query('periode'), $periodes) ? (string) $request->query('periode') : '30';

        $campagnes = AdCampaign::query()->where('advertiser', $annonceur)->orderBy('placement')->get();
        $ids = $campagnes->pluck('id')->all();
        $q = fn () => DB::table('ad_stats')->whereIn('ad_campaign_id', $ids ?: [0]);

        $premier = $q()->min('jour');
        $fin = Carbon::today();
        $debut = $periode === 'tout'
            ? ($premier ? Carbon::parse($premier) : $fin->copy())
            : $fin->copy()->subDays((int) $periode - 1);
        $dans = fn () => $q()->whereBetween('jour', [$debut->toDateString(), $fin->toDateString()]);

        $total = $dans()->selectRaw('COALESCE(SUM(vues),0) v, COALESCE(SUM(clics),0) c')->first();
        $parJour = $dans()->selectRaw('jour, SUM(vues) v, SUM(clics) c')->groupBy('jour')->get()->keyBy(fn ($r) => substr((string) $r->jour, 0, 10));
        $jours = [];
        for ($d = $debut->copy(); $d->lte($fin); $d->addDay()) {
            $k = $d->toDateString();
            $jours[] = ['date' => $d->copy(), 'v' => (int) ($parJour[$k]->v ?? 0), 'c' => (int) ($parJour[$k]->c ?? 0)];
        }
        $parCampagne = $dans()->selectRaw('ad_campaign_id id, SUM(vues) v, SUM(clics) c')->groupBy('ad_campaign_id')->get()->keyBy('id');
        $parPage = $dans()->selectRaw('page, SUM(vues) v, SUM(clics) c')->groupBy('page')->orderByDesc(DB::raw('SUM(clics)'))->orderByDesc(DB::raw('SUM(vues)'))->limit(15)->get();

        return response()
            ->view('pages.pub-rapport', compact('l', 'annonceur', 'periodes', 'periode', 'campagnes', 'total', 'jours', 'parCampagne', 'parPage', 'debut', 'fin', 'jeton'))
            ->header('X-Robots-Tag', 'noindex, nofollow')
            ->header('Cache-Control', 'private, no-store');
    }
}
