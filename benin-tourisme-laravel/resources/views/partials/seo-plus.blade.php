{{--
    Compléments de référencement en bas de page (audit SEO, décembre 2026) :
      - « vos questions » : questions pratiques des pages trop courtes (H2 + H3),
        avec le balisage FAQPage ;
      - « À voir aussi » : chaque page de lieu renvoie vers « Que voir au Bénin »,
        « Quand partir » et deux lieux voisins.
    Contenus dans config/seo.php (clés faq, voisins, liens_communs).
--}}
@php
    $__seoChemin = \App\Support\ContentLayer::normalisePath(($baUrlFr ?? null) ?: request()->getPathInfo());
    $__seoFaq = config('seo.faq')[$__seoChemin] ?? null;
    $__seoVoisins = config('seo.voisins')[$__seoChemin] ?? null;
    $__seoLiens = $__seoVoisins ? array_merge((array) config('seo.liens_communs', []), $__seoVoisins) : [];
    unset($__seoLiens[$__seoChemin]);
@endphp
@if ($__seoFaq || $__seoLiens)
<style>
.ba-seoplus{background:#f6f3ec;padding:clamp(2.5rem,6vw,4rem) 0}
.ba-seoplus__in{max-width:1080px;margin:0 auto;padding:0 clamp(1.1rem,4vw,2rem)}
.ba-seoplus h2{margin:0 0 1.4rem;font-size:clamp(1.5rem,3vw,2rem);line-height:1.2;color:#0b3d2c}
.ba-seoplus__faq{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1rem;margin:0 0 2.5rem}
.ba-seoplus__q{background:#fff;border-radius:18px;padding:1.3rem 1.4rem;box-shadow:0 1px 0 rgba(11,61,44,.06)}
.ba-seoplus__q h3{margin:0 0 .55rem;font-size:1.06rem;line-height:1.35;color:#0b3d2c}
.ba-seoplus__q p{margin:0;font-size:.97rem;line-height:1.65;color:#33403a}
.ba-seoplus__liens{display:flex;flex-wrap:wrap;gap:.6rem;margin:0;padding:0;list-style:none}
.ba-seoplus__liens li{margin:0}
.ba-seoplus__liens a{display:inline-flex;align-items:center;gap:.45rem;padding:.7rem 1.1rem;border-radius:99px;background:#0b3d2c;color:#fff!important;font-weight:600;font-size:.95rem;text-decoration:none!important;transition:background .2s}
.ba-seoplus__liens a:hover,.ba-seoplus__liens a:focus-visible{background:#00804f}
.ba-seoplus__liens a::after{content:"→"}
@media (max-width:760px){.ba-seoplus__faq{grid-template-columns:1fr}}
</style>
<section class="ba-seoplus" aria-label="{{ $__seoFaq ? $__seoFaq['titre'] : 'À voir aussi' }}">
    <div class="ba-seoplus__in">
@if ($__seoFaq)
        <h2>{{ $__seoFaq['titre'] }}</h2>
        <div class="ba-seoplus__faq">
@foreach ($__seoFaq['questions'] as [$__q, $__r])
            <div class="ba-seoplus__q"><h3>{{ $__q }}</h3><p>{{ $__r }}</p></div>
@endforeach
        </div>
@endif
@if ($__seoLiens)
        <h2>À voir aussi</h2>
        <ul class="ba-seoplus__liens">
@foreach ($__seoLiens as $__url => $__label)
            <li><a href="{{ $__url }}">{{ $__label }}</a></li>
@endforeach
        </ul>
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
