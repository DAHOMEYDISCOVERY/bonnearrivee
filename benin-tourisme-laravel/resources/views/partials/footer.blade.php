{{--
    Pied de page du site.

    - Le BALISAGE est ici : toute modification de ce fichier change le rendu.
    - Le CONTENU (accroche, réseaux sociaux, coordonnées, boutons) vient de
      \App\Support\SiteLayout::footer() : la version enregistrée dans le
      back-office (page « En-tête et pied de page ») si elle existe, sinon les
      valeurs par défaut de config/site_layout.php.
--}}
@php
    $__footer = \App\Support\SiteLayout::footer();
    $__legal = $__footer['legal'] ?? (array) config('site_layout.footer.legal', []);
    $__credit = $__footer['credit'] ?? (array) config('site_layout.footer.credit', []);
    // Une seule graphie de la marque : « Bonne Arrivée » (pas « BONNE ARRIVEE »).
    if (! empty($__footer['company']) && strtoupper(\Illuminate\Support\Str::ascii(trim((string) $__footer['company']))) === 'BONNE ARRIVEE') {
        $__footer['company'] = 'Bonne Arrivée';
    }
    // WhatsApp : même numéro que le téléphone du portail.
    $__whatsapp = ! empty($__footer['phone']) ? ltrim(\App\Support\SiteLayout::telHref((string) $__footer['phone']), '+') : null;
    $__legalUrls = array_map(fn ($l) => rtrim((string) ($l['url'] ?? ''), '/'), $__legal);
    // Les liens légaux passent dans la barre du bas : on les retire de la colonne de boutons.
    $__buttons = array_values(array_filter($__footer['buttons'] ?? [], fn ($b) => ! in_array(rtrim((string) ($b['url'] ?? ''), '/'), $__legalUrls, true)));
    // Boutons ajoutés par le code (config site_layout.footer.pinned) : affichés même quand
    // le pied de page a été enregistré dans l'admin, sans doublon si l'admin les a déjà.
    $__btnUrls = array_map(fn ($b) => rtrim((string) ($b['url'] ?? ''), '/'), $__buttons);
    foreach ((array) config('site_layout.footer.pinned', []) as $__p) {
        if (! empty($__p['url']) && ! in_array(rtrim((string) $__p['url'], '/'), $__btnUrls, true)) {
            $__buttons[] = $__p;
        }
    }
    // « À propos » puis « Nous contacter » toujours en bas de la colonne de boutons.
    $__enBas = ['/a-propos', '/sejourner/toutes-les-infos-pratiques/nous-contacter'];
    $__rang = fn ($b) => array_search(rtrim((string) ($b['url'] ?? ''), '/'), $__enBas, true);
    $__buttons = array_merge(
        array_values(array_filter($__buttons, fn ($b) => $__rang($b) === false)),
        collect($__buttons)->filter(fn ($b) => $__rang($b) !== false)->sortBy($__rang)->values()->all()
    );
@endphp
<footer role="contentinfo" class="site-footer">
        <div class="woody_footer grid-x">
    <div class="brand-block align-middle align-center grid-y small-12 medium-6 large-3 padd-all-md">
        <div class="brand-wrapper flex-container align-center">
            <a class="brand-logo isRel" href="/" aria-label="Bonne Arrivée — retour à l'accueil">
                <img src="/assets/img/logo-bonne-arrivee-180.webp" width="180" height="189" loading="lazy" decoding="async" alt="Bonne Arrivée — Portail du Tourisme et de l’Attractivité au Bénin">
            </a>
        </div>
@if (! empty($__footer['tagline']))
        <p class="brand-tagline">{{ $__footer['tagline'] }}</p>
@endif

@if (! empty($__footer['socials']))
        <div class="social-networks">
                            <ul class="list-unstyled flex-container align-middle align-center">
@foreach ($__footer['socials'] as $__social)
                                            <li>
                            <a class="no-ext" href="{{ $__social['url'] }}" target="_blank" aria-label="{{ $__social['label'] ?? '' }}" rel="noopener noreferrer">
                                <span class="wicon {{ $__social['icon'] ?? '' }}" aria-hidden="true"></span>
                            </a>
                        </li>
@endforeach
                                    </ul>
                    </div>
@endif
        {{-- Google « Sources préférées » : le lecteur ajoute Bonne Arrivée à ses
             sources favorites (mises en avant dans Google Actualités, À la une et
             les réponses IA de Google). Notre propre bouton, au style de celui de Google
             (dont le texte « Ajouter aux favoris » ne se règle pas) : il ouvre la même page
             de préférences Google, avec Bonne Arrivée déjà cherché. --}}
        <div class="ba-source-preferee">
            <a class="ba-source-preferee__btn no-ext" href="https://google.com/preferences/source?q=bonnearrivee.bj" target="_blank" rel="noopener noreferrer">
                <svg viewBox="0 0 48 48" width="20" height="20" aria-hidden="true" focusable="false"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
                <span>Ajouter Bonne Arrivée aux favoris</span>
            </a>
        </div>
    </div>

    <div class="infos-block bg-primary small-12 medium-6 large-3 padd-all-lg flex-container flex-dir-column align-center text-center">
@if (! empty($__footer['company']))
        <p><strong>{{ $__footer['company'] }}</strong></p>
@endif
@if (! empty($__footer['address']))
        <p>{!! nl2br(e(trim($__footer['address'])), false) !!}</p>
@endif
@if (! empty($__footer['phone']) || ! empty($__footer['email']))
        <p>@if (! empty($__footer['phone']))Tél. <a href="tel:{{ \App\Support\SiteLayout::telHref($__footer['phone']) }}" style="color:inherit;text-decoration:underline">{{ $__footer['phone'] }}</a>@endif @if (! empty($__footer['phone']) && ! empty($__footer['email']))<br>
@endif
@if (! empty($__footer['email']))           <a href="mailto:{{ $__footer['email'] }}" style="color:inherit;text-decoration:underline">{{ $__footer['email'] }}</a>@endif</p>
@endif
@if ($__whatsapp)
        <p><a class="ba-whatsapp" href="https://wa.me/{{ $__whatsapp }}" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:.45rem;padding:.55rem 1.1rem;border-radius:999px;background:#ffffff;color:#0b3d2c;font-weight:700;text-decoration:none"><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" fill="#1f9e57"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.3-.4.8-1.3.1-.2 0-.3 0-.5l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2c0 1.3 1 2.6 1.1 2.8.1.2 1.9 2.9 4.6 4 1.7.7 2.4.8 3.2.7.5-.1 1.5-.6 1.8-1.2.2-.6.2-1.1.1-1.2l-.4-.2Z"/></svg>WhatsApp</a></p>
@endif
    </div>

    <div class="buttons-block bg-primary small-12 large-3 padd-all-lg flex-container flex-dir-column align-center align-middle">
@foreach ($__buttons as $__button)
                                    <a class="button primary" href="{{ $__button['url'] }}" title="{{ $__button['title'] ?? $__button['label'] }}" target="_self">
                    {{ $__button['label'] }}
                </a>
@endforeach
                        </div>

    <div class="map-block bg-primary small-12 large-3 padd-all-lg flex-container flex-dir-column align-center">
        <img src="/assets/img/world-benin.svg" alt="Localisation du Bénin sur la carte du monde" class="world-map-footer"/>
    </div>
</div>
@if (! empty($__legal) || ! empty($__credit['label']))
    <div class="footer-bas">
        <nav class="footer-bas-in" aria-label="Informations légales">
            <ul class="footer-bas-liens">
@foreach ($__legal as $__l)
                <li><a href="{{ $__l['url'] }}">{{ $__l['label'] }}</a></li>
@endforeach
                {{-- Rouvre les réglages des cookies (modale de site-utils). --}}
                <li><button type="button" data-ba-consent-ouvrir aria-haspopup="dialog" aria-controls="ba-consent-modal">Gérer les cookies</button></li>
            </ul>
@if (! empty($__credit['label']))
            <p class="footer-bas-credit"><span class="footer-bas-credit__part">{{ $__credit['prefix'] ?? 'Site édité et réalisé par' }} @if (! empty($__credit['url']))<a href="{{ $__credit['url'] }}" target="_blank" rel="noopener">{{ $__credit['label'] }}</a>@else<strong>{{ $__credit['label'] }}</strong>@endif</span></p>
@endif
        </nav>
    </div>
    <link rel="stylesheet" href="/assets/ba-footer-bas.css?v={{ @filemtime(public_path('assets/ba-footer-bas.css')) }}">
    <link rel="stylesheet" href="/assets/ba-mobile.css?v={{ @filemtime(public_path('assets/ba-mobile.css')) }}" media="(max-width: 767.98px)">
    {{-- Image d'un site partenaire qui ne répond plus : la carte garde un fond aux couleurs du site
         au lieu de l'icône d'image cassée. --}}
    <script>
    (function () {
        function ko(img) {
            if (!img || img.tagName !== 'IMG' || img.classList.contains('ba-img-ko')) return;
            if (!/^https?:\/\//.test(img.getAttribute('src') || '') || img.src.indexOf(location.host) !== -1) return;
            img.classList.add('ba-img-ko');
            img.removeAttribute('srcset');
            if (img.parentElement) img.parentElement.classList.add('ba-img-ko-box');
        }
        document.addEventListener('error', function (e) { ko(e.target); }, true);
        function scan() { document.querySelectorAll('img').forEach(function (i) { if (i.complete && i.naturalWidth === 0 && i.getAttribute('src')) ko(i); }); }
        if (document.readyState === 'complete') scan(); else window.addEventListener('load', scan);
    })();
    </script>
    {{-- KWAABO, le guide virtuel (bouton de chat) : voir components/kwaabo.blade.php. --}}
    <x-kwaabo />
    {{-- Application installable (PWA) : service worker et invitation à l'installer. --}}
    @include('partials.pwa')
    {{-- Décor des fêtes : actif du 15 décembre au 10 janvier seulement (le script vérifie la date). --}}
    <script src="/assets/ba-fetes.js?v={{ @filemtime(public_path('assets/ba-fetes.js')) }}" defer></script>
    <script src="/assets/ba-pub-stats.js?v={{ @filemtime(public_path('assets/ba-pub-stats.js')) }}" defer></script>
    <script src="/assets/ba-compte.js?v={{ @filemtime(public_path('assets/ba-compte.js')) }}" defer></script>
    <script src="/assets/ba-voeux.js?v={{ @filemtime(public_path('assets/ba-voeux.js')) }}" defer></script>
    {{-- Textes justifiés sur tout le site, mobile compris. Chaque bloc de texte de plusieurs lignes
         passe en justifié, y compris ceux que des styles plus anciens forçaient à gauche. Pour limiter
         les blancs entre les mots, la césure française (ba-cesure.js) ajoute des points de coupure
         quand des espaces se creusent. Un texte centré garde sa dernière ligne centrée ; titres,
         boutons, menus, textes en gras ou en capitales, coordonnées et lignes uniques ne changent pas. --}}
    <script>
    (function () {
        var EXCLU = 'h1,h2,h3,h4,h5,h6,button,.button,[class*="btn"],nav,.site-header,label,td,th,pre,code,'
            + 'input,select,textarea,svg,figure figcaption.credit,.swiper-pagination,[contenteditable],[data-ba-just="non"]';
        var EN_LIGNE = { inline: 1, contents: 1, 'inline-block': 0 };
        function bloc(el) {
            while (el && el !== document.body) {
                var d = getComputedStyle(el).display;
                if (!EN_LIGNE[d]) return el;
                el = el.parentElement;
            }
            return null;
        }
        var faits = new WeakSet(); /* textes déjà réglés pour de bon : on ne les remesure plus */
        var MAX_ESPACE = 0.5;   /* en em, entre deux mots : environ deux espaces normales au plus */
        /* Mesure chaque espace du bloc une fois justifié (hors dernière ligne, qui ne s'étire pas). */
        function tropEspace(b, fs, limite) {
            var w = document.createTreeWalker(b, NodeFilter.SHOW_TEXT), n, r = document.createRange();
            var lim = limite || fs * MAX_ESPACE, bas = b.getBoundingClientRect().bottom - fs * 1.1;
            while ((n = w.nextNode())) {
                var v = n.nodeValue, i = -1;
                while ((i = v.indexOf(' ', i + 1)) !== -1) {
                    r.setStart(n, i); r.setEnd(n, i + 1);
                    var qs = r.getClientRects();
                    if (qs.length !== 1) continue; /* espace en fin de ligne : à cheval sur deux lignes */
                    var q = qs[0];
                    if (q.width > lim && q.bottom < bas) return true;
                }
            }
            return false;
        }
        /* Césure française chargée seulement si un paragraphe en a besoin (navigateurs sans
           césure automatique en français). */
        var cesure = 0; /* 0 : pas chargée, 1 : en cours, 2 : prête */
        function chargerCesure() {
            if (cesure) return;
            cesure = 1;
            var sc = document.createElement('script');
            sc.src = '/assets/ba-cesure.js?v={{ @filemtime(public_path('assets/ba-cesure.js')) }}';
            sc.async = true;
            sc.onload = function () { cesure = 2; plusTard(0); };
            sc.onerror = function () { cesure = 3; plusTard(0); };
            document.head.appendChild(sc);
        }
        function couper(b) {
            var w = document.createTreeWalker(b, NodeFilter.SHOW_TEXT), n, l = [];
            while ((n = w.nextNode())) if (!n.parentElement.closest('code,pre,kbd,script,style')) l.push(n);
            l.forEach(function (t) { var v = window.baCesure(t.nodeValue); if (v !== t.nodeValue) t.nodeValue = v; });
            b.setAttribute('data-ba-cesure', '1');
        }
        function annuler(b) {
            ['text-align', 'hyphens', '-webkit-hyphens', 'text-align-last', 'text-wrap', 'text-justify'].forEach(function (p) { b.style.removeProperty(p); });
        }
        function justifier() {
            var vus = new Set();
            var w = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
                acceptNode: function (n) { return /\S\S/.test(n.nodeValue) ? 1 : 3; }
            });
            var n;
            while ((n = w.nextNode())) {
                if (faits.has(n)) continue;
                var b = bloc(n.parentElement);
                if (!b || b.hasAttribute('data-ba-just')) { faits.add(n); continue; }
                if (vus.has(b)) continue;
                vus.add(b);
                if (b.textContent.replace(/\s+/g, ' ').trim().length < 40) { faits.add(n); continue; }
                if (b.closest(EXCLU) || b.closest('script,style,noscript')) { faits.add(n); continue; }
                /* Coordonnées ligne à ligne (adresse, téléphone, e-mail séparés par des retours) :
                   ce ne sont pas des paragraphes, les étirer creuserait de grands blancs. */
                if (b.closest('address') || b.querySelectorAll(':scope > br').length >= 2) { faits.add(n); continue; }
                var cs = getComputedStyle(b);
                var al = cs.textAlign;
                if (al === 'right' || al === 'end' || al === 'justify') { if (al === 'justify') b.setAttribute('data-ba-just', '1'); faits.add(n); continue; }
                if (/^(pre|nowrap)/.test(cs.whiteSpace) || cs.textTransform === 'uppercase' || parseInt(cs.fontWeight, 10) >= 600) { faits.add(n); continue; }
                var r = b.getBoundingClientRect();
                if (r.width < 160) continue;
                var lh = parseFloat(cs.lineHeight) || parseFloat(cs.fontSize) * 1.2;
                if (r.height < lh * 1.6) continue;
                b.style.setProperty('text-align', 'justify', 'important');
                b.style.setProperty('hyphens', 'auto');
                b.style.setProperty('-webkit-hyphens', 'auto');
                /* « text-wrap: pretty » raccourcit des lignes pour équilibrer le paragraphe :
                   en justifié, cela creuserait les espaces. */
                b.style.setProperty('text-wrap', 'wrap', 'important');
                if (al === 'center') b.style.setProperty('text-align-last', 'center', 'important');
                var fs = parseFloat(cs.fontSize);
                if (tropEspace(b, fs)) {
                    if (cesure < 2) {
                        /* On attend la césure : le bloc garde son alignement d'origine d'ici là. */
                        annuler(b);
                        if (cesure === 0) chargerCesure();
                        if (cesure !== 3) continue;
                    }
                    /* Mots trop écartés : la césure française ajoute des points de coupure. On ne
                       répartit jamais le blanc entre les lettres (lettres espacées, très visibles). */
                    if (cesure === 2 && !b.hasAttribute('data-ba-cesure')) couper(b);
                }
                b.setAttribute('data-ba-just', '1');
                faits.add(n);
            }
        }
        function reinitialiser() {
            document.querySelectorAll('[data-ba-just="1"],[data-ba-just="ecart"]').forEach(function (b) {
                if (b.style.textAlign || b.getAttribute('data-ba-just') === 'ecart') { annuler(b); b.removeAttribute('data-ba-just'); }
            });
            faits = new WeakSet();
        }
        var t;
        function plusTard(ms) { clearTimeout(t); t = setTimeout(justifier, ms || 250); }
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', function () { justifier(); });
        else justifier();
        window.addEventListener('load', function () { plusTard(50); });
        /* Les polices du site changent la largeur des mots : on remesure une fois chargées. */
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { reinitialiser(); plusTard(0); });
        /* Nouvelle largeur (rotation du téléphone, fenêtre redimensionnée) : tout est remesuré. */
        var largeur = window.innerWidth;
        window.addEventListener('resize', function () {
            if (window.innerWidth === largeur) return;
            largeur = window.innerWidth;
            reinitialiser();
            plusTard(300);
        });
        /* Onglets, accordéons, fenêtres de lecture et contenus ajoutés après coup. */
        document.addEventListener('click', function () { plusTard(450); }, true);
        if (window.MutationObserver) new MutationObserver(function () { plusTard(400); }).observe(document.body, { childList: true, subtree: true });
    })();
    </script>
@endif
    </footer>
