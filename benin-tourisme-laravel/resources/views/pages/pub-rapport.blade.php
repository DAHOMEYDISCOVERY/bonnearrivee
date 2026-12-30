@php
    $TX = \App\Support\RapportTextes::class;
    $T = fn (string $cle, array $vars = []) => $TX::t($l, $cle, $vars);
    $fmt = fn ($n) => $TX::nombre($l, (int) $n);
    $taux = fn ($v, $c) => $TX::taux($l, (int) $v, (int) $c);
    $q = fn (string $periodeCle) => '?periode='.$periodeCle.($l !== 'fr' ? '&lang='.$l : '');
    $v = (int) ($total->v ?? 0);
    $c = (int) ($total->c ?? 0);
    $max = max(1, collect($jours)->max('v'));
    $nb = count($jours);
    $W = 920; $H = 180; $pas = $W / max(1, $nb); $bw = max(2, min(22, $pas * 0.62));
    $date = fn ($d) => $TX::date($l, $d);
    $etats = (array) $TX::brut($l, 'etats');
    $statut = function ($camp) {
        $auj = now()->startOfDay();
        if (! $camp->is_active) return ['off', 'off'];
        if ($camp->starts_at && $camp->starts_at->gt($auj)) return ['avenir', 'off'];
        if ($camp->ends_at && $camp->ends_at->lt($auj)) return ['fini', 'off'];
        return ['on', 'on'];
    };
@endphp
<!DOCTYPE html>
<html lang="{{ $l === 'zh' ? 'zh-Hans' : $l }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>{{ $T('doc') }} · {{ $annonceur }} · Bonne Arrivée</title>
<link rel="icon" href="/favicon.ico">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{--vert:#0b3d2c;--or:#fcd116;--papier:#f6f4ef;--encre:#0b3d2c;--doux:rgba(11,61,44,.66);--trait:rgba(11,61,44,.12)}
*{box-sizing:border-box}
body{margin:0;background:var(--papier);color:var(--encre);font:400 15px/1.55 Montserrat,system-ui,-apple-system,"Segoe UI","PingFang SC","Microsoft YaHei",sans-serif;-webkit-font-smoothing:antialiased}
.in{max-width:1040px;margin:0 auto;padding:0 22px}
header{background:var(--vert);color:#fff;padding:26px 0 84px}
.marque{display:flex;align-items:center;gap:12px;font-weight:600;font-size:13px;color:rgba(255,255,255,.8)}
.marque img{width:42px;height:42px;filter:brightness(0) invert(1)}
h1{font-size:clamp(1.6rem,3.4vw,2.3rem);font-weight:700;margin:22px 0 4px;letter-spacing:-.01em}
.sous{margin:0;color:rgba(255,255,255,.78)}
.direct{display:inline-flex;align-items:center;gap:7px;margin-left:6px;font-weight:600;color:#fff;white-space:nowrap}
.direct i{width:8px;height:8px;border-radius:50%;background:var(--or);animation:pouls 2s infinite}
@keyframes pouls{0%,100%{opacity:1}50%{opacity:.35}}
@media (prefers-reduced-motion:reduce){.direct i{animation:none}}
.periodes{display:flex;flex-wrap:wrap;gap:8px;margin-top:20px}
.periodes a{color:#fff;text-decoration:none;font-weight:600;font-size:13px;padding:8px 14px;border-radius:999px;background:rgba(255,255,255,.1)}
.periodes a[aria-current]{background:var(--or);color:var(--vert)}
.periodes a:focus-visible{outline:2px solid var(--or);outline-offset:2px}
main{padding:28px 0 56px}
.kpis{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:-52px}
.kpi{background:#fff;border-radius:16px;padding:20px 22px;box-shadow:0 10px 30px rgba(11,61,44,.08)}
.kpi b{display:block;font-size:clamp(1.7rem,3.6vw,2.4rem);font-weight:700;line-height:1.1;font-variant-numeric:tabular-nums}
.kpi span{display:block;font-weight:600;margin-top:2px}
.kpi small{display:block;color:var(--doux);font-size:12.5px;margin-top:4px}
section{background:#fff;border-radius:16px;padding:22px;margin-top:18px;box-shadow:0 10px 30px rgba(11,61,44,.06)}
h2{font-size:1.05rem;margin:0 0 14px;font-weight:700}
.legende{display:flex;gap:18px;font-size:12.5px;color:var(--doux);margin:-6px 0 12px}
.legende i{display:inline-block;width:10px;height:10px;border-radius:3px;margin-right:6px;vertical-align:-1px}
.graphe{overflow-x:auto;-webkit-overflow-scrolling:touch}svg{display:block;width:100%;min-width:620px;height:auto}
.axe{font-size:11px;fill:rgba(11,61,44,.55)}
.tab{width:100%;border-collapse:collapse;font-variant-numeric:tabular-nums}
.tab th{text-align:left;font-size:12px;font-weight:600;color:var(--doux);padding:0 10px 10px 0}
.tab td{padding:11px 10px 11px 0;border-top:1px solid var(--trait);vertical-align:top}
.tab .n{text-align:right;white-space:nowrap}
.etat{display:inline-block;font-size:11.5px;font-weight:600;padding:2px 9px;border-radius:999px;background:rgba(11,61,44,.08);margin-top:3px}
.etat.on{background:var(--or)}
.vide{color:var(--doux);margin:0}
.note{font-size:12.5px;color:var(--doux);margin:22px 4px 0;text-align:justify}
.pied{display:flex;flex-wrap:wrap;gap:10px;justify-content:space-between;align-items:center;margin-top:22px;font-size:13px}
.pied a,.pied button{color:var(--vert);font:inherit;font-weight:600}
.pied button{background:#fff;border:0;border-radius:999px;padding:9px 16px;cursor:pointer;box-shadow:0 4px 14px rgba(11,61,44,.08)}
.chemin{font-size:13px;word-break:break-all}
@media (max-width:640px){header{padding-bottom:70px}.kpis{grid-template-columns:1fr;margin-top:-46px}.tab .masque{display:none}section{padding:18px 16px}}
@media print{header{background:#fff;color:var(--vert)}.marque{color:var(--vert)}.marque img{filter:none}.sous{color:var(--doux)}.periodes,.pied button{display:none}header{padding-bottom:20px}.kpis{margin-top:10px}section,.kpi{box-shadow:none;border:1px solid var(--trait)}}
</style>
</head>
<body>
<header>
    <div class="in">
        <div class="marque"><img src="/assets/img/logo-bonne-arrivee-180.webp" alt="" width="42" height="42"> {{ $T('marque') }}</div>
        <h1>{{ $annonceur }}</h1>
        <p class="sous">{{ $T('sous', ['debut' => $date($debut), 'fin' => $date($fin)]) }} <span class="direct" aria-live="polite"><i aria-hidden="true"></i>{{ $T('direct') }} <time data-maj>{{ now()->format('H:i') }}</time></span></p>
        <nav class="periodes" aria-label="{{ $T('periode') }}">
            @foreach ($periodes as $k => $libelle)
                <a href="{{ $q((string) $k) }}" @if ((string) $k === $periode) aria-current="true" @endif>{{ $libelle }}</a>
            @endforeach
        </nav>
    </div>
</header>

<main class="in">
    <div class="kpis">
        <div class="kpi"><b>{{ $fmt($v) }}</b><span>{{ $T('k_aff') }}</span><small>{{ $T('k_aff_s') }}</small></div>
        <div class="kpi"><b>{{ $fmt($c) }}</b><span>{{ $T('k_clics') }}</span><small>{{ $T('k_clics_s') }}</small></div>
        <div class="kpi"><b>{{ $taux($v, $c) }}</b><span>{{ $T('k_taux') }}</span><small>{{ $T('k_taux_s') }}</small></div>
    </div>

    <section aria-labelledby="t-jours">
        <h2 id="t-jours">{{ $T('jours') }}</h2>
        <p class="legende"><span><i style="background:var(--vert)"></i>{{ $T('k_aff') }}</span><span><i style="background:var(--or)"></i>{{ $T('k_clics') }}</span></p>
        @if ($v + $c === 0)
            <p class="vide">{{ $T('vide') }}</p>
        @else
            @php $maxC = max(1, collect($jours)->max('c')); @endphp
            <div class="graphe"><svg viewBox="0 0 {{ $W }} {{ $H + 26 }}" role="img" aria-label="{{ $T('aria_graphe') }}">
                <line x1="0" y1="{{ $H }}" x2="{{ $W }}" y2="{{ $H }}" stroke="rgba(11,61,44,.15)"/>
                @foreach ($jours as $i => $j)
                    @php $x = $i * $pas + ($pas - $bw) / 2; $h = $j['v'] / $max * ($H - 14); $hc = $j['c'] / $max * ($H - 14); @endphp
                    <rect x="{{ round($x, 1) }}" y="{{ round($H - $h, 1) }}" width="{{ round($bw, 1) }}" height="{{ round($h, 1) }}" rx="2" fill="#0b3d2c"><title>{{ $T('bulle', ['date' => $date($j['date']), 'v' => $j['v'], 'c' => $j['c']]) }}</title></rect>
                    @if ($j['c'] > 0)<rect x="{{ round($x, 1) }}" y="{{ round($H - max(3, $hc), 1) }}" width="{{ round($bw, 1) }}" height="{{ round(max(3, $hc), 1) }}" rx="2" fill="#fcd116"><title>{{ $T('bulle_c', ['date' => $date($j['date']), 'c' => $j['c']]) }}</title></rect>@endif
                    @if ($nb <= 14 || $i % (int) ceil($nb / 10) === 0)
                        <text class="axe" x="{{ round($i * $pas + $pas / 2, 1) }}" y="{{ $H + 18 }}" text-anchor="middle">{{ $j['date']->format('d/m') }}</text>
                    @endif
                @endforeach
            </svg></div>
        @endif
    </section>

    <section aria-labelledby="t-empl">
        <h2 id="t-empl">{{ $T('empl') }}</h2>
        <table class="tab">
            <thead><tr><th>{{ $T('th_empl') }}</th><th class="n">{{ $T('k_aff') }}</th><th class="n">{{ $T('k_clics') }}</th><th class="n masque">{{ $T('th_taux') }}</th></tr></thead>
            <tbody>
            @foreach ($campagnes as $camp)
                @php $s = $parCampagne[$camp->id] ?? null; [$etat, $cls] = $statut($camp); @endphp
                <tr>
                    <td>{{ $TX::emplacement($l, $camp->placement) }}<br><span class="etat {{ $cls }}">{{ $etats[$etat] ?? $etat }}</span></td>
                    <td class="n">{{ $fmt($s->v ?? 0) }}</td>
                    <td class="n">{{ $fmt($s->c ?? 0) }}</td>
                    <td class="n masque">{{ $taux((int) ($s->v ?? 0), (int) ($s->c ?? 0)) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </section>

    @if ($parPage->count())
    <section aria-labelledby="t-pages">
        <h2 id="t-pages">{{ $T('top') }}</h2>
        <table class="tab">
            <thead><tr><th>{{ $T('th_page') }}</th><th class="n">{{ $T('k_aff') }}</th><th class="n">{{ $T('k_clics') }}</th></tr></thead>
            <tbody>
            @foreach ($parPage as $p)
                <tr><td class="chemin"><a href="{{ $p->page }}" style="color:inherit">bonnearrivee.bj{{ $p->page }}</a></td><td class="n">{{ $fmt($p->v) }}</td><td class="n">{{ $fmt($p->c) }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </section>
    @endif

    <p class="note">{{ $T('methode') }}</p>

    <div class="pied">
        <span>{{ $T('question') }} <a href="mailto:contact@bonnearrivee.bj">contact@bonnearrivee.bj</a></span>
        <button type="button" onclick="window.print()">{{ $T('imprimer') }}</button>
    </div>
</main>
<script>
/* Rapport en direct : les chiffres se rafraîchissent toutes les 60 secondes tant que la page est ouverte
   (pause quand l'onglet est en arrière-plan, reprise immédiate au retour). */
(function () {
    var DELAI = 60000, minuterie;
    function maj() {
        if (document.hidden) return;
        fetch(location.href, { cache: 'no-store', credentials: 'same-origin' })
            .then(function (r) { return r.ok ? r.text() : null; })
            .then(function (html) {
                if (!html) return;
                var doc = new DOMParser().parseFromString(html, 'text/html');
                var neuf = doc.querySelector('main'), ancien = document.querySelector('main');
                if (neuf && ancien) ancien.innerHTML = neuf.innerHTML;
                heure();
            })
            .catch(function () {});
    }
    function heure() {
        var t = document.querySelector('[data-maj]'), d = new Date();
        if (t) t.textContent = String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
    }
    heure();
    function planifier() { clearInterval(minuterie); minuterie = setInterval(maj, DELAI); }
    document.addEventListener('visibilitychange', function () { if (!document.hidden) { maj(); planifier(); } });
    planifier();
})();
</script>
</body>
</html>
