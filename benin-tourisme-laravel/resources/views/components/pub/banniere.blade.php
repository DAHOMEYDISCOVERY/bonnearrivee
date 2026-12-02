{{--
    Bannière publicitaire réservable, propre à UN emplacement d'une page.
    Les campagnes se gèrent dans l'admin (Espace publicitaire › Campagnes partenaires),
    un onglet par page. Sans campagne active, un encart « Réservez cet espace » s'affiche.

    <x-pub.banniere emplacement="ou-sortir-haut" page="Où sortir" ton="nuit" />
    ton : nuit | departs | galerie | sport | dormir | manger (couleurs unies de la page)
--}}
@props(['emplacement', 'page' => '', 'ton' => 'sport', 'format' => 'large'])

@php
    $campagnes = \App\Models\AdCampaign::pour($emplacement);
    $n = $campagnes->count();
@endphp

<aside {{ $attributes->class(['pub', 'pub--'.$ton, 'pub--'.$format, 'pub--libre' => $n === 0]) }} data-pub="{{ $emplacement }}" aria-label="{{ $n ? 'Publicité' : 'Espace publicitaire disponible' }}" data-ba-dynamique>
    <div class="pub-in">
        <p class="pub-mention"><span>{{ $n ? 'Publicité' : 'Espace publicitaire' }}</span>@if($n > 1)<em data-pub-compteur>1 / {{ $n }}</em>@endif</p>

        @if($n)
            <div class="pub-piste" @if($n > 1) data-pub-rotation @endif>
                @foreach($campagnes as $c)
                    <article class="pub-annonce" @if(! $loop->first) hidden @endif>
                        <figure class="pub-visuel"><img src="{{ $c->image_url }}" alt="{{ $c->image_alt ?: $c->title }}" loading="lazy" decoding="async"></figure>
                        <div class="pub-texte">
                            @if($c->advertiser)<p class="pub-annonceur">{{ $c->advertiser }}</p>@endif
                            <h3>{{ $c->title }}</h3>
                            @if($c->description)<p class="pub-desc">{{ $c->description }}</p>@endif
                            @if($c->url)<a class="pub-btn" href="{{ $c->url }}" target="_blank" rel="noopener sponsored">{{ $c->button_label ?: 'Découvrir l’offre' }} <span aria-hidden="true">↗</span></a>@endif
                        </div>
                    </article>
                @endforeach
            </div>
            @if($n > 1)
                <div class="pub-nav"><button type="button" data-pub-prec aria-label="Annonce précédente">←</button><button type="button" data-pub-suiv aria-label="Annonce suivante">→</button></div>
            @endif
        @else
            <div class="pub-libre">
                <div class="pub-cadre" aria-hidden="true"><span class="pub-coin a"></span><span class="pub-coin b"></span><span class="pub-coin c"></span><span class="pub-coin d"></span><b>Votre marque ici</b><small>{{ $format === 'large' ? 'Visuel paysage · 1600 × 900 px' : 'Visuel · 1200 × 900 px' }}</small></div>
                <div class="pub-texte">
                    <h3>Cet emplacement est à réserver</h3>
                    <p class="pub-desc">Présentez votre marque aux voyageurs qui préparent leur séjour{{ $page ? ' sur la page « '.$page.' »' : '' }}. Diffusion à la période de votre choix, visuel et lien vers votre site.</p>
                    <a class="pub-btn" href="/sejourner/toutes-les-infos-pratiques/nous-contacter">Réserver cet espace <span aria-hidden="true">→</span></a>
                </div>
            </div>
        @endif
    </div>
</aside>

@once
    <link rel="stylesheet" href="/assets/ba-pub.css?v={{ @filemtime(public_path('assets/ba-pub.css')) }}">
    <script src="/assets/ba-pub.js?v={{ @filemtime(public_path('assets/ba-pub.js')) }}" defer></script>
@endonce
