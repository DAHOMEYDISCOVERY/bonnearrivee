{{-- Bloc « La rédaction répond » : quatre articles de la rubrique « Le Bénin en questions »
     et un lien vers le sommaire. Usage : <x-conseils.a-la-une /> --}}
@php
    $cv = is_file(resource_path('data/conseils.php')) ? \App\Support\Conseils::donnees() : null;
    // Les nouveautés publiées passent en tête (plus récente d'abord), puis la sélection habituelle.
    $choix = $cv ? array_slice(array_values(array_unique(array_merge(
        array_keys(\App\Support\Conseils::nouveautes()),
        ['le-benin-est-il-sur', 'cout-voyage-une-semaine', 'meilleur-moment-pour-visiter', 'itineraire-10-jours-premier-voyage']
    ))), 0, 4) : [];
@endphp
@if($cv)
<link rel="stylesheet" href="/assets/ba-conseils.css?v={{ @filemtime(public_path('assets/ba-conseils.css')) }}">
<div class="page-section" data-ba-section="conseils">
<section class="cv cv--bloc" aria-labelledby="cv-une-t">
    <div class="cv-in cv-bloc">
        <h2 id="cv-une-t"><span>La rédaction répond</span>Le Bénin en questions</h2>
        <ul class="cv-cartes">
            @foreach($choix as $s)
                @php $m = $cv['articles'][$s] ?? null; @endphp
                @if($m && \App\Support\Conseils::estPublie($m))
                <li>
                    <a href="/conseils-voyage/{{ $s }}">
                        <img src="/assets/img/{{ $m['image'] }}-640x480.webp" alt="" width="640" height="480" loading="lazy" decoding="async">
                        <span class="cv-carte__theme">{{ $cv['themes'][$m['theme']]['libelle'] }}</span>
                        <strong>{{ $m['titre'] }}</strong>
                        <span class="cv-carte__min">{{ \Illuminate\Support\Carbon::parse(\App\Support\Conseils::date($m))->format('d/m/Y') }} · {{ $m['minutes'] }}&nbsp;min de lecture</span>
                    </a>
                </li>
                @endif
            @endforeach
        </ul>
        <p class="cv-tout"><a href="/conseils-voyage">Les {{ count(\App\Support\Conseils::publies()) }} questions sur le Bénin <span aria-hidden="true">→</span></a></p>
    </div>
</section>
</div>
@endif
