{{-- Application installable (PWA) : enregistrement du service worker (public/sw.js) et
     invitation discrète à installer Bonne Arrivée sur l'écran d'accueil.
     L'invitation n'apparaît qu'à partir de la 3e page vue, jamais en même temps que le
     bandeau des cookies, et plus pendant 60 jours une fois refusée. --}}
<div class="ba-pwa" id="ba-pwa" role="dialog" aria-labelledby="ba-pwa-titre" data-ba-just="non" hidden>
    <img class="ba-pwa__icone" src="/assets/favicon-carte-192.png" width="52" height="52" alt="">
    <div class="ba-pwa__corps">
        <p class="ba-pwa__titre" id="ba-pwa-titre">Installez Bonne Arrivée</p>
        <p class="ba-pwa__txt" data-pwa-android>Sur votre écran d'accueil, avec les infos pratiques consultables même sans réseau.</p>
        <p class="ba-pwa__txt" data-pwa-ios hidden>Touchez le bouton Partager de Safari, puis « Sur l'écran d'accueil ». Les infos pratiques restent consultables même sans réseau.</p>
        <div class="ba-pwa__actions">
            <button type="button" class="ba-pwa__btn ba-pwa__btn--plein" data-pwa-installer>Installer</button>
            <button type="button" class="ba-pwa__btn ba-pwa__btn--lien" data-pwa-plus-tard>Plus tard</button>
        </div>
    </div>
</div>
<style>
.ba-pwa{box-sizing:border-box;position:fixed;left:50%;bottom:calc(1.25rem + env(safe-area-inset-bottom,0px));z-index:1090;display:flex;gap:1rem;align-items:flex-start;width:min(480px,calc(100% - 2rem));translate:-50% 0;padding:1.1rem 1.2rem;border-radius:20px;background:#0b3d2c;color:#fff;box-shadow:0 28px 64px -18px rgba(11,61,44,.55);animation:ba-pwa-entree .4s cubic-bezier(.2,.8,.25,1)}
.ba-pwa[hidden]{display:none}
@keyframes ba-pwa-entree{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:none}}
.ba-pwa__icone{flex:0 0 auto;width:52px;height:52px;border-radius:14px;background:#fff}
.ba-pwa__corps{flex:1 1 auto;min-width:0}
.ba-pwa__titre{margin:0 0 .25rem;font-size:1.02rem;font-weight:800;line-height:1.25;color:#fff}
.ba-pwa__txt{margin:0;font-size:.88rem;line-height:1.5;text-align:left!important;color:rgba(255,255,255,.85)}
.ba-pwa__txt[hidden]{display:none}
.ba-pwa__actions{display:flex;align-items:center;gap:.75rem;margin-top:.85rem}
.ba-pwa__btn{min-height:42px;padding:.55rem 1.15rem;border-radius:999px;font:inherit;font-size:.88rem;font-weight:700;cursor:pointer}
.ba-pwa__btn[hidden]{display:none}
.ba-pwa__btn--plein{border:0;background:#e9b32a;color:#0b3d2c}
.ba-pwa__btn--lien{border:0;background:none;color:#fff;text-decoration:underline;text-underline-offset:3px;padding-left:.25rem;padding-right:.25rem}
.ba-pwa__btn:focus-visible{outline:3px solid #e9b32a;outline-offset:2px}
html.ba-pwa-ouvert .kw-fab,html.ba-pwa-ouvert .ba-eco{visibility:hidden}
@media (max-width:767.98px){.ba-pwa{bottom:0;width:100%;border-radius:20px 20px 0 0;padding-bottom:calc(1.1rem + env(safe-area-inset-bottom,0px))}}
@media (prefers-reduced-motion:reduce){.ba-pwa{animation:none}}
@media print{.ba-pwa{display:none}}
</style>
<script>
(function () {
    if (!('serviceWorker' in navigator)) return;
    window.addEventListener('load', function () {
        navigator.serviceWorker.register('/sw.js').catch(function () { /* le site fonctionne sans */ });
    });

    var carte = document.getElementById('ba-pwa');
    if (!carte) return;
    var installee = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
    if (installee || location.pathname === '/hors-ligne') return;

    var CLE = 'ba-pwa-v1', etat;
    try { etat = JSON.parse(localStorage.getItem(CLE) || '{}'); } catch (e) { etat = {}; }
    etat.vues = (etat.vues || 0) + 1;
    function garder() { try { localStorage.setItem(CLE, JSON.stringify(etat)); } catch (e) {} }
    garder();

    var ua = navigator.userAgent || '';
    var ios = /iphone|ipad|ipod/i.test(ua) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    var safari = ios && /safari/i.test(ua) && !/crios|fxios|edgios|opios/i.test(ua);
    var invite = null;

    function peutMontrer() {
        if (etat.vues < 3) return false;
        if (etat.refus && Date.now() - etat.refus < 60 * 864e5) return false;
        return !document.documentElement.classList.contains('ba-cookies-ouvert');
    }
    function montrer() {
        if (!peutMontrer()) return;
        carte.hidden = false;
        document.documentElement.classList.add('ba-pwa-ouvert');
    }
    function masquer() {
        carte.hidden = true;
        document.documentElement.classList.remove('ba-pwa-ouvert');
    }

    carte.querySelector('[data-pwa-plus-tard]').addEventListener('click', function () {
        etat.refus = Date.now();
        garder();
        masquer();
    });
    var bouton = carte.querySelector('[data-pwa-installer]');

    // Android, ordinateur (Chrome, Edge) : le navigateur propose l'installation.
    window.addEventListener('beforeinstallprompt', function (e) {
        e.preventDefault();
        invite = e;
        setTimeout(montrer, 2500);
    });
    bouton.addEventListener('click', function () {
        if (!invite) return;
        invite.prompt();
        invite.userChoice.then(function (choix) {
            if (choix && choix.outcome !== 'accepted') { etat.refus = Date.now(); garder(); }
            invite = null;
            masquer();
        });
    });
    window.addEventListener('appinstalled', masquer);

    // iPhone et iPad (Safari) : pas d'installation automatique, on explique le geste.
    if (safari) {
        carte.querySelector('[data-pwa-android]').hidden = true;
        carte.querySelector('[data-pwa-ios]').hidden = false;
        bouton.hidden = true;
        setTimeout(montrer, 2500);
    }
})();
</script>
