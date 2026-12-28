{{-- Page affichée par le service worker (public/sw.js) quand le visiteur est hors connexion
     et que la page demandée n'a pas été gardée. Elle liste les pages consultables sans réseau. --}}
@extends('layouts.app')

@section('bodyClass', 'page menus-v2 prod gabarit-basic_page ba-hors-ligne-page')
@section('mainAttributes')role="main" class="content-type-page basic_page" id="main-content"@endsection
@section('styles')<meta name="robots" content="noindex, nofollow">@endsection

@section('content')
<section class="ba-hl">
    <div class="ba-hl__in">
        <p class="ba-hl__icone" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 8.8a15 15 0 0 1 20 0"/><path d="M5 12.5a10 10 0 0 1 14 0"/><path d="M8.5 16.1a5 5 0 0 1 7 0"/><circle cx="12" cy="19.5" r="1"/><path d="M3 3l18 18"/></svg>
        </p>
        <h1 class="ba-hl__titre">Vous êtes hors ligne</h1>
        <p class="ba-hl__txt">Pas de réseau pour le moment. Les pages ci-dessous restent consultables sur cet appareil ; le reste du site revient dès que la connexion est rétablie.</p>
        <div class="ba-hl__actions">
            <button type="button" class="ba-hl__btn" onclick="location.reload()">Réessayer</button>
        </div>

        <h2 class="ba-hl__sous">Utiles en voyage</h2>
        <ul class="ba-hl__liste">
            <li><a href="/sejourner/toutes-les-infos-pratiques">Infos pratiques</a></li>
            <li><a href="/checklist">Checklist de voyage</a></li>
            <li><a href="/convertisseur">Convertisseur FCFA</a></li>
            <li><a href="/guide-conversation">Guide de conversation fon et yoruba</a></li>
            <li><a href="/sejourner/toutes-les-infos-pratiques/nous-contacter">Nous contacter</a></li>
        </ul>

        <div class="ba-hl__recentes" hidden>
            <h2 class="ba-hl__sous">Vos pages récentes</h2>
            <ul class="ba-hl__liste" id="ba-hl-recentes"></ul>
        </div>
    </div>
</section>
<style>
.ba-hl{padding:clamp(3rem,8vw,6rem) 1.25rem;background:#f1f4f0}
.ba-hl__in{max-width:640px;margin:0 auto}
.ba-hl__icone{display:grid;place-items:center;width:64px;height:64px;margin:0 0 1.25rem;border-radius:50%;background:#0b3d2c;color:#e9b32a}
.ba-hl__icone svg{width:32px;height:32px}
.ba-hl__titre{margin:0 0 .75rem;font-size:clamp(1.8rem,5vw,2.6rem);line-height:1.15;color:#0b3d2c}
.ba-hl__txt{margin:0;font-size:1.05rem;line-height:1.6;color:#2f3d35}
.ba-hl__actions{margin:1.5rem 0 2.5rem}
.ba-hl__btn{min-height:46px;padding:.7rem 1.5rem;border:0;border-radius:999px;background:#0b3d2c;color:#fff;font:inherit;font-weight:700;cursor:pointer}
.ba-hl__btn:focus-visible{outline:3px solid #e9b32a;outline-offset:2px}
.ba-hl__sous{margin:0 0 .75rem;font-size:1.15rem;color:#0b3d2c}
.ba-hl__liste{list-style:none;margin:0 0 2rem;padding:0;display:grid;gap:.5rem}
.ba-hl__liste a{display:block;padding:.85rem 1rem;border-radius:12px;background:#fff;color:#17231d;font-weight:600;text-decoration:none;box-shadow:0 1px 0 #d9e1db}
.ba-hl__liste a:hover{color:#0b3d2c;box-shadow:0 0 0 2px #0b3d2c}
</style>
@endsection

@section('scripts')
<script>
(function () {
    /* Pages déjà consultées et gardées par le service worker. */
    if (!('caches' in window)) return;
    caches.keys().then(function (noms) {
        var nom = noms.filter(function (n) { return /-pages$/.test(n); }).pop();
        return nom ? caches.open(nom).then(function (c) { return c.keys(); }) : [];
    }).then(function (requetes) {
        var deja = {};
        document.querySelectorAll('.ba-hl__liste a').forEach(function (a) { deja[a.getAttribute('href')] = 1; });
        var liste = document.getElementById('ba-hl-recentes');
        var n = 0;
        requetes.slice().reverse().forEach(function (r) {
            var u = new URL(r.url);
            if (deja[u.pathname] || u.pathname === '/hors-ligne' || n >= 12) return;
            deja[u.pathname] = 1;
            var nomPage = decodeURIComponent(u.pathname.split('/').filter(Boolean).pop() || 'Accueil').replace(/-/g, ' ');
            var li = document.createElement('li'), a = document.createElement('a');
            a.href = u.pathname;
            a.textContent = nomPage.charAt(0).toUpperCase() + nomPage.slice(1);
            li.appendChild(a); liste.appendChild(li); n++;
        });
        if (n) liste.parentNode.hidden = false;
    }).catch(function () {});
})();
</script>
@endsection
