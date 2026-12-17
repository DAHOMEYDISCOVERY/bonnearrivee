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
             les réponses IA de Google). Bouton officiel de Google ; sans
             JavaScript, le lien mène directement à la page de préférences. --}}
        <div class="ba-source-preferee">
            <div google-add-preferred-source-btn data-theme="light">
                <a class="ba-source-preferee__lien no-ext" href="https://google.com/preferences/source?q=bonnearrivee.bj" target="_blank" rel="noopener noreferrer">Ajouter Bonne Arrivée à mes sources préférées sur Google</a>
            </div>
        </div>
        <script async src="https://news.google.com/swg/js/v1/publisher.js"></script>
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
            </ul>
@if (! empty($__credit['label']))
            <p class="footer-bas-credit"><span class="footer-bas-credit__part">Éditeur : <strong>Tip Top Média</strong></span><span class="footer-bas-credit__sep" aria-hidden="true"> · </span><span class="footer-bas-credit__part">{{ $__credit['prefix'] ?? 'Site web réalisé par' }} @if (! empty($__credit['url']))<a href="{{ $__credit['url'] }}" target="_blank" rel="noopener">{{ $__credit['label'] }}</a>@else<strong>{{ $__credit['label'] }}</strong>@endif</span></p>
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
@endif
    </footer>
