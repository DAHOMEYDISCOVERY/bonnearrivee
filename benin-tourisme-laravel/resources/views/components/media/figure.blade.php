{{--
    Une image du site, avec son balisage schema.org et son crédit.

    Ce bloc apparaît 931 fois dans les pages : cartes, vignettes de menu, images de
    couverture, mur social. Il s'y présentait sous dix formes qui ne diffèrent que
    par trois choses — la stratégie de chargement, la présence d'une légende, et
    quelques attributs d'accessibilité.

    Trois stratégies de chargement cohabitent, héritées du thème d'origine :
      lazy    le chargement différé des cartes — une image d'attente, puis l'image
              réelle quand elle approche du regard, et un <noscript> pour les autres
      native  le chargement différé du navigateur, sans jeu de résolutions
      eager   les images de couverture, chargées en priorité

    `tools/roundtrip.php` vérifie figure par figure que le rendu équivaut à celui du
    thème d'origine, avant que la conversion ne remplace quoi que ce soit.

    Chaque directive termine sa ligne : PHP avale le saut de ligne qui suit `?>`,
    si bien que la mise en forme du gabarit ne ressort pas dans le rendu. Deux
    directives collées, elles, ne se compileraient pas — Blade exige une frontière
    de mot avant `@`.

    @param string      src          l'image affichée
    @param string      alt          texte alternatif
    @param string      loading      'lazy' (chargement différé), 'native' ou 'eager'
    @param string|null placeholder  image d'attente du chargement différé
    @param string|null srcset       jeu de résolutions, tel quel
    @param string      classes      classes de la figure
    @param bool        ariaHidden   masque la figure aux lecteurs d'écran
    @param bool        focusable    rend la figure atteignable au clavier
    @param string|null published    date de publication (schema.org)
    @param string|null description  description longue, masquée à l'affichage (omise quand elle
                                    répète la légende ou le texte alternatif : texte dupliqué)
    @param string|null caption      légende visible au survol
    @param string|null author       crédit photographique
    @param bool        captionHidden  la légende n'apparaît qu'au survol
    @param bool        nosnippet    exclut la légende des extraits des moteurs
    @param bool        instagram    légende du mur social : icône Instagram, crédit seul
    @param string|null mobile       jeu d'images verticales servi sur mobile (<picture>), sans zoom
    @param string|null sizes        attribut sizes, quand le défaut ne convient pas (héros de l'accueil :
                                    sur mobile, la photo paysage remplit un cadre vertical)
--}}
@props([
    'src',
    'alt' => '',
    'loading' => 'lazy',
    'placeholder' => null,
    'srcset' => null,
    'classes' => 'isRel imageObject',
    'ariaHidden' => false,
    'focusable' => false,
    'published' => null,
    'description' => null,
    'caption' => null,
    'author' => null,
    'captionHidden' => false,
    'nosnippet' => false,
    'instagram' => false,
    'sizes' => null,
    'mobile' => null,
])
<figure itemscope itemtype="http://schema.org/ImageObject" @if ($ariaHidden) aria-hidden="true" @endif class="{{ $classes }}" @if ($focusable) tabindex="0" @endif>
@if ($loading === 'lazy')@if ($mobile)<picture style="display:contents"><source media="(max-width: 767.98px)" srcset="{{ $mobile }}" sizes="100vw">@endif<img class="imageObject-img img-responsive a42-ac-replace-img" src="{{ $src }}" @if ($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes ?? '(max-width: 640px) 100vw, (max-width: 1200px) 50vw, 33vw' }}" @endif alt="{{ $alt }}" loading="lazy" decoding="async" itemprop="thumbnail">@if ($mobile)</picture>@endif
@endif
@if ($loading === 'native')<img class="imageObject-img img-responsive" src="{{ $src }}" alt="{{ $alt }}" loading="lazy" decoding="async" itemprop="thumbnail">@endif
@if ($loading === 'eager')@php $__hv = \App\Support\HeroImage::variantes((string) $src); $__hsrc = ($__hv && $__hv['srcset']) ? $__hv['src'] : $src; $__hset = ($__hv && $__hv['srcset']) ? $__hv['srcset'] : $srcset; $__hm = $mobile ?? ($__hv['mobile'] ?? null); @endphp
@if ($__hm)<picture style="display:contents"><source media="(max-width: 767.98px)" srcset="{{ $__hm }}" sizes="100vw">@endif<img class="imageObject-img img-responsive a42-ac-replace-img" src="{{ $__hsrc }}" alt="{{ $alt }}" @if ($__hset) srcset="{{ $__hset }}" sizes="{{ $sizes ?? '100vw' }}" @endif @if ($__hv) data-ba-hero="1" @if ($__hv['mobile'] && ! $mobile) data-ba-hero-mobile="{{ $__hv['mobile'] }}" @endif @endif fetchpriority="high" decoding="async" itemprop="thumbnail">@if ($__hm)</picture>@endif
@endif
@if ($published)<meta itemprop="datePublished" content="{{ $published }}">@endif
@if ($description !== null && trim((string) $description) !== trim((string) $caption) && trim((string) $description) !== trim((string) $alt))<p class="hide imageObject-description spanned" itemprop="description" aria-hidden="true" data-nosnippet>{{ $description }}</p>@endif
@if ($caption !== null || $author !== null)
    <figcaption class="imageObject-caption flex-container align-middle isAbs bottom left{{ $captionHidden ? ' hide' : '' }}" @if ($nosnippet) data-nosnippet @endif>
        <span class="imageObject-icon {{ $instagram ? 'wicon wicon-011-instagram' : 'copyright-icon' }} flex-container align-center align-middle">{{ $instagram ? '' : '©' }}</span>
        @if ($caption !== null)<p class="spanned imageObject-text imageObject-description" itemprop="caption">{{ $caption }}</p>@endif
        @if ($caption !== null && $author !== null)<p class="spanned imageObject-text separator">|</p>@endif
        @if ($author !== null)<p class="spanned imageObject-text imageObject-author" itemprop="copyrightHolder">{{ $author }}</p>@endif
    </figcaption>
@endif
</figure>
