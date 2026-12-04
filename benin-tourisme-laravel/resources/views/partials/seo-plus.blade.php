{{--
    Compléments de référencement en bas de page (audit SEO, décembre 2026) :
      - « vos questions » : questions pratiques des pages trop courtes (H2 + H3),
        avec le balisage FAQPage ;
      - « À voir aussi » : chaque page de lieu renvoie vers deux lieux voisins,
        « Que voir au Bénin » et « Quand partir », en cartes illustrées.
    Contenus dans config/seo.php (clés faq, voisins, liens_communs, vignettes).
    Absent de la page d'accueil.
--}}
@php
    $__seoChemin = \App\Support\ContentLayer::normalisePath(($baUrlFr ?? null) ?: request()->getPathInfo());
    $__seoFaq = config('seo.faq')[$__seoChemin] ?? null;
    $__seoVoisins = config('seo.voisins')[$__seoChemin] ?? null;
    $__seoLiens = $__seoVoisins ? array_merge($__seoVoisins, (array) config('seo.liens_communs', [])) : [];
    unset($__seoLiens[$__seoChemin]);
    $__seoVignettes = (array) config('seo.vignettes', []);
    $__seoRubrique = static fn (string $u): string => match (true) {
        str_starts_with($u, '/sejourner/toutes-les-infos-pratiques') => 'Infos pratiques',
        str_starts_with($u, '/sejourner') => 'Organisez',
        str_starts_with($u, '/activites') => 'Vivez',
        str_starts_with($u, '/benin-en-fete') => 'Bénin en fête',
        default => 'Découvrez',
    };
@endphp
@if ($__seoChemin !== '/' && ($__seoFaq || $__seoLiens))
<style>
.ba-seoplus{background:#f6f3ec;padding:clamp(3rem,7vw,5rem) 0}
.ba-seoplus__in{max-width:1180px;margin:0 auto;padding:0 clamp(1.1rem,4vw,2rem)}
.ba-seoplus__k{display:block;margin:0 0 .5rem;font-size:.74rem;font-weight:700;letter-spacing:.2em;text-transform:uppercase;color:#00804f}
.ba-seoplus h2{margin:0 0 1.6rem;font-size:clamp(1.6rem,3.2vw,2.3rem);line-height:1.15;color:#0b3d2c;font-weight:700}
.ba-seoplus__faq{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1rem;margin:0}
.ba-seoplus__q{background:#fff;border-radius:22px;padding:1.4rem 1.5rem;box-shadow:0 18px 40px -30px rgba(11,61,44,.35)}
.ba-seoplus__q h3{margin:0 0 .55rem;font-size:1.06rem;line-height:1.35;color:#0b3d2c}
.ba-seoplus__q p{margin:0;font-size:.97rem;line-height:1.65;color:#33403a}
.ba-seoplus__faq + .ba-seoplus__voir{margin-top:clamp(3rem,6vw,4.5rem)}
.ba-seoplus__cartes{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:1.1rem}
.ba-seoplus__cartes li{margin:0}
.ba-seoplus__carte{position:relative;display:block;aspect-ratio:4/5;border-radius:24px;overflow:hidden;isolation:isolate;background:#1b211e;color:#fff!important;text-decoration:none!important;box-shadow:0 24px 50px -34px rgba(11,61,44,.6)}
.ba-seoplus__carte img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:-2;transition:transform .7s cubic-bezier(.2,.7,.2,1)}
.ba-seoplus__carte::before{content:"";position:absolute;inset:0;z-index:-1;background:rgba(8,22,16,.22);transition:background .35s}
.ba-seoplus__carte:hover img,.ba-seoplus__carte:focus-visible img{transform:scale(1.06)}
.ba-seoplus__carte:hover::before,.ba-seoplus__carte:focus-visible::before{background:rgba(8,22,16,.38)}
.ba-seoplus__carte:focus-visible{outline:3px solid #fcd116;outline-offset:3px}
.ba-seoplus__bloc{position:absolute;left:.8rem;right:.8rem;bottom:.8rem;display:flex;align-items:center;justify-content:space-between;gap:.7rem;padding:.9rem 1rem;border-radius:18px;background:rgba(11,32,24,.8);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px)}
.ba-seoplus__txt small{display:block;margin-bottom:.2rem;font-size:.68rem;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:#fcd116}
.ba-seoplus__txt strong{display:block;font-size:1.02rem;line-height:1.25;color:#fff}
.ba-seoplus__fl{flex:none;display:grid;place-items:center;width:2.3rem;height:2.3rem;border-radius:50%;background:#fcd116;color:#0b3d2c;font-size:1.05rem;font-weight:700;transition:transform .3s}
.ba-seoplus__carte:hover .ba-seoplus__fl{transform:translateX(3px)}
@media (max-width:760px){.ba-seoplus__faq{grid-template-columns:1fr}.ba-seoplus__cartes{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;gap:.8rem;padding-bottom:.6rem}.ba-seoplus__cartes li{flex:0 0 72%;scroll-snap-align:start}.ba-seoplus__cartes{scrollbar-width:none}.ba-seoplus__cartes::-webkit-scrollbar{display:none}}
@media (prefers-reduced-motion:reduce){.ba-seoplus__carte img,.ba-seoplus__fl{transition:none}}
</style>
<section class="ba-seoplus" aria-label="{{ $__seoFaq ? $__seoFaq['titre'] : 'À voir aussi' }}">
    <div class="ba-seoplus__in">
@if ($__seoFaq)
        <span class="ba-seoplus__k">Bon à savoir</span>
        <h2>{{ $__seoFaq['titre'] }}</h2>
        <div class="ba-seoplus__faq">
@foreach ($__seoFaq['questions'] as [$__q, $__r])
            <div class="ba-seoplus__q"><h3>{{ $__q }}</h3><p>{{ $__r }}</p></div>
@endforeach
        </div>
@endif
@if ($__seoLiens)
        <div class="ba-seoplus__voir">
            <span class="ba-seoplus__k">Continuer la découverte</span>
            <h2>À voir aussi</h2>
            <ul class="ba-seoplus__cartes">
@foreach ($__seoLiens as $__url => $__label)
                <li><a class="ba-seoplus__carte" href="{{ $__url }}">
                    <img src="/assets/img/{{ $__seoVignettes[$__url] ?? 'paysage-640x480.webp' }}" alt="" width="640" height="480" loading="lazy" decoding="async">
                    <span class="ba-seoplus__bloc"><span class="ba-seoplus__txt"><small>{{ $__seoRubrique($__url) }}</small><strong>{{ $__label }}</strong></span><span class="ba-seoplus__fl" aria-hidden="true">→</span></span>
                </a></li>
@endforeach
            </ul>
        </div>
@endif
    </div>
</section>
@if ($__seoFaq && app()->getLocale() === 'fr')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn ($qr) => ['@type' => 'Question', 'name' => $qr[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qr[1]]], $__seoFaq['questions']),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endif
@endif
