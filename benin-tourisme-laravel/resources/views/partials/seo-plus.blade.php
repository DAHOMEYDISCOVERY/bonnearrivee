{{--
    Compléments de référencement en bas de page (audit SEO, décembre 2026) :
      - questions pratiques des pages trop courtes (H2 + H3, balisage FAQPage),
        en quatre mises en page : volet, frise, mosaïque, bandeau ;
      - « À voir aussi » : deux lieux voisins, « Que voir au Bénin » et « Quand
        partir », en cartes illustrées.
    Chaque page a sa palette et son motif (App\Support\Seo::theme). Contenus et
    réglages : config/seo.php. Styles : public/assets/ba-seoplus.css.
    Absent de la page d'accueil.
--}}
@php
    $__seoChemin = \App\Support\ContentLayer::normalisePath(($baUrlFr ?? null) ?: request()->getPathInfo());
    $__seoFaq = config('seo.faq')[$__seoChemin] ?? null;
    $__seoVoisins = config('seo.voisins')[$__seoChemin] ?? null;
    $__seoLiens = $__seoVoisins ? array_merge($__seoVoisins, (array) config('seo.liens_communs', [])) : [];
    unset($__seoLiens[$__seoChemin]);
    $__seoVignettes = (array) config('seo.vignettes', []);
    $__seoT = \App\Support\Seo::theme($__seoChemin);
    $__seoMise = $__seoFaq['mise_en_page'] ?? 'volet';
    $__seoRubrique = static fn (string $u): string => match (true) {
        str_starts_with($u, '/sejourner/toutes-les-infos-pratiques') => 'Infos pratiques',
        str_starts_with($u, '/sejourner') => 'Organisez',
        str_starts_with($u, '/activites') => 'Vivez',
        str_starts_with($u, '/benin-en-fete') => 'Bénin en fête',
        default => 'Découvrez',
    };
    $__seoCss = public_path('assets/ba-seoplus.css');
@endphp
@if ($__seoChemin !== '/' && ($__seoFaq || $__seoLiens))
{{-- Repères lus par App\Http\Middleware\SeoMarkup : ce bloc est remonté juste
     après le contenu de la page, avant les sections circuits et partenaires
     (écosystème), qui restent ainsi en fin de page. --}}
<!--ba-seoplus-->
<link rel="stylesheet" href="/assets/ba-seoplus.css?v={{ @filemtime($__seoCss) }}">
<div class="bsp bsp--{{ $__seoT['cle'] }}" style="--bsp-fonce:{{ $__seoT['fonce'] }};--bsp-accent:{{ $__seoT['accent'] }};--bsp-doux:{{ $__seoT['doux'] }}">
@if ($__seoFaq)
    <section class="bsp-faq bsp-faq--{{ $__seoMise }}" aria-labelledby="bsp-faq-titre">
        <div class="bsp-in">
@if ($__seoMise === 'volet')
            <div class="bsp-volet">
                <div class="bsp-volet__panneau">
                    @include('partials.motif', ['motif' => $__seoT['motif'], 'classe' => 'bsp-motif'])
                    <span class="bsp-k">Bon à savoir</span>
                    <h2 id="bsp-faq-titre">{{ $__seoFaq['titre'] }}</h2>
                    <p>{{ $__seoFaq['chapo'] ?? '' }}</p>
                    <a class="bsp-lien" href="/sejourner/toutes-les-infos-pratiques/nous-contacter">Une autre question ? Écrivez-nous</a>
                </div>
                <div class="bsp-acc">
@foreach ($__seoFaq['questions'] as $__i => [$__q, $__r])
                    <details class="bsp-acc__it" @if ($__i === 0) open @endif>
                        <summary><span class="bsp-num">{{ str_pad((string) ($__i + 1), 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $__q }}</h3><span class="bsp-plus" aria-hidden="true"></span></summary>
                        <p>{{ $__r }}</p>
                    </details>
@endforeach
                </div>
            </div>
@elseif ($__seoMise === 'frise')
            <header class="bsp-tete bsp-tete--centre">
                @include('partials.motif', ['motif' => $__seoT['motif'], 'classe' => 'bsp-motif bsp-motif--tete'])
                <span class="bsp-k">Bon à savoir</span>
                <h2 id="bsp-faq-titre">{{ $__seoFaq['titre'] }}</h2>
                <p>{{ $__seoFaq['chapo'] ?? '' }}</p>
            </header>
            <ol class="bsp-frise">
@foreach ($__seoFaq['questions'] as $__i => [$__q, $__r])
                <li class="bsp-frise__it"><span class="bsp-frise__pt" aria-hidden="true">{{ $__i + 1 }}</span><div class="bsp-frise__txt"><h3>{{ $__q }}</h3><p>{{ $__r }}</p></div></li>
@endforeach
            </ol>
@elseif ($__seoMise === 'mosaique')
            <header class="bsp-tete">
                <div>
                    <span class="bsp-k">Bon à savoir</span>
                    <h2 id="bsp-faq-titre">{{ $__seoFaq['titre'] }}</h2>
                    <p>{{ $__seoFaq['chapo'] ?? '' }}</p>
                </div>
                @include('partials.motif', ['motif' => $__seoT['motif'], 'classe' => 'bsp-motif bsp-motif--cote'])
            </header>
            <div class="bsp-mosaique">
@foreach ($__seoFaq['questions'] as $__i => [$__q, $__r])
                <div class="bsp-tuile @if ($__i === 0) bsp-tuile--forte @endif"><span class="bsp-tuile__n" aria-hidden="true">{{ str_pad((string) ($__i + 1), 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $__q }}</h3><p>{{ $__r }}</p></div>
@endforeach
            </div>
@else
            <div class="bsp-bandeau">
                @include('partials.motif', ['motif' => $__seoT['motif'], 'classe' => 'bsp-motif bsp-motif--bandeau'])
                <header class="bsp-tete bsp-tete--clair">
                    <span class="bsp-k">Bon à savoir</span>
                    <h2 id="bsp-faq-titre">{{ $__seoFaq['titre'] }}</h2>
                    <p>{{ $__seoFaq['chapo'] ?? '' }}</p>
                </header>
                <div class="bsp-acc bsp-acc--clair">
@foreach ($__seoFaq['questions'] as $__i => [$__q, $__r])
                    <details class="bsp-acc__it" @if ($__i < 2) open @endif>
                        <summary><span class="bsp-num">{{ str_pad((string) ($__i + 1), 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $__q }}</h3><span class="bsp-plus" aria-hidden="true"></span></summary>
                        <p>{{ $__r }}</p>
                    </details>
@endforeach
                </div>
            </div>
@endif
        </div>
    </section>
@endif
@if ($__seoLiens)
    <section class="bsp-voir" aria-labelledby="bsp-voir-titre">
        <div class="bsp-in">
            <header class="bsp-tete">
                <div>
                    <span class="bsp-k">Continuer la découverte</span>
                    <h2 id="bsp-voir-titre">À voir aussi</h2>
                </div>
                @include('partials.motif', ['motif' => $__seoT['motif'], 'classe' => 'bsp-motif bsp-motif--cote'])
            </header>
@php
    $__seoL = \App\Support\Equilibre::largeurs(count($__seoLiens), 4);
    $__seoLt = \App\Support\Equilibre::largeurs(count($__seoLiens), 2);
@endphp
            <ul class="bsp-cartes">
@foreach ($__seoLiens as $__url => $__label)
                <li style="--bsp-l:{{ $__seoL[$loop->index] }};--bsp-lt:{{ $__seoLt[$loop->index] }}"><a class="bsp-carte" href="{{ $__url }}">
                    <img src="/assets/img/{{ $__seoVignettes[$__url] ?? 'paysage-640x480.webp' }}" alt="" width="640" height="480" loading="lazy" decoding="async">
                    <span class="bsp-carte__bloc"><span class="bsp-carte__txt"><small>{{ $__seoRubrique($__url) }}</small><strong>{{ $__label }}</strong></span><span class="bsp-fl" aria-hidden="true">→</span></span>
                </a></li>
@endforeach
            </ul>
        </div>
    </section>
@endif
</div>
@if ($__seoFaq && app()->getLocale() === 'fr')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn ($qr) => ['@type' => 'Question', 'name' => $qr[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qr[1]]], $__seoFaq['questions']),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endif
<!--/ba-seoplus-->
@endif
