{{--
    Motifs décoratifs d'inspiration béninoise (SVG en traits, couleur = currentColor).
    Usage : @include('partials.motif', ['motif' => 'cauris', 'classe' => '...'])
      vagues   : l'eau du lac Nokoué et de la lagune
      cauris   : coquillage-monnaie de la côte des Esclaves
      applique : losanges et dents de scie des tentures appliquées d'Abomey
      cercles  : les tours autour de l'Arbre du Retour, à Ouidah
      tata     : silhouette des tata somba de l'Atacora
      soleil   : soleil levant sur l'Atlantique
      rose     : rose des vents (« découvrir son point cardinal »)
--}}
@php $__m = $motif ?? 'applique'; $__c = $classe ?? ''; @endphp
<svg class="{{ $__c }}" viewBox="0 0 200 200" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
@switch($__m)
@case('vagues')
    <g stroke-width="3">
        @foreach ([30, 60, 90, 120, 150, 180] as $__y)
        <path d="M-10 {{ $__y }} q 17.5 -14 35 0 t 35 0 t 35 0 t 35 0 t 35 0 t 35 0 t 35 0"/>
        @endforeach
    </g>
    @break
@case('cauris')
    <g stroke-width="3">
        @foreach ([[50, 50, -20], [140, 60, 25], [70, 140, 15], [150, 150, -30]] as [$__x, $__y, $__r])
        <g transform="translate({{ $__x }} {{ $__y }}) rotate({{ $__r }})">
            <ellipse cx="0" cy="0" rx="22" ry="32"/>
            <path d="M0 -24 c -5 8 -5 40 0 48 M0 -24 c 5 8 5 40 0 48"/>
            @foreach ([-14, -6, 2, 10, 18] as $__d)
            <path d="M-4 {{ $__d }} h-4 M4 {{ $__d }} h4"/>
            @endforeach
        </g>
        @endforeach
    </g>
    @break
@case('cercles')
    <g stroke-width="2.5">
        @foreach ([18, 34, 50, 66, 82] as $__r)
        <circle cx="100" cy="100" r="{{ $__r }}" stroke-dasharray="{{ $__r % 2 ? '4 7' : '0' }}"/>
        @endforeach
        <path d="M100 82 v36 M92 92 l8 -10 8 10"/>
    </g>
    @break
@case('tata')
    <g stroke-width="3">
        <path d="M20 170 h160"/>
        <path d="M40 170 v-60 a20 20 0 0 1 40 0 v60"/><path d="M36 112 l24 -36 24 36"/>
        <path d="M95 170 v-80 h50 v80"/><path d="M90 92 h60"/>
        <path d="M150 170 v-50 a16 16 0 0 1 32 0 v50"/><path d="M146 122 l20 -30 20 30"/>
        <path d="M112 170 v-26 a8 8 0 0 1 16 0 v26"/>
    </g>
    @break
@case('soleil')
    <g stroke-width="3">
        <path d="M30 150 h140"/><path d="M55 150 a45 45 0 0 1 90 0"/>
        @foreach ([-75, -50, -25, 0, 25, 50, 75] as $__a)
        <path transform="rotate({{ $__a }} 100 150)" d="M100 92 v-30"/>
        @endforeach
        <path d="M45 170 q 13 -8 27 0 t 27 0 t 27 0 t 27 0"/>
    </g>
    @break
@case('rose')
    <g stroke-width="2.5">
        <circle cx="100" cy="100" r="70"/><circle cx="100" cy="100" r="52" stroke-dasharray="3 6"/>
        <path d="M100 22 l12 66 -12 12 -12 -12z M100 178 l12 -66 -12 -12 -12 12z M22 100 l66 12 12 -12 -12 -12z M178 100 l-66 12 -12 -12 12 -12z"/>
    </g>
    @break
@default
    <g stroke-width="3">
        @foreach ([40, 100, 160] as $__x)
        @foreach ([40, 100, 160] as $__y)
        <path d="M{{ $__x }} {{ $__y - 24 }} l24 24 -24 24 -24 -24z"/><path d="M{{ $__x }} {{ $__y - 10 }} l10 10 -10 10 -10 -10z"/>
        @endforeach
        @endforeach
        <path d="M0 196 l10 -10 10 10 10 -10 10 10 10 -10 10 10 10 -10 10 10 10 -10 10 10 10 -10 10 10 10 -10 10 10 10 -10 10 10 10 -10 10 10 10 -10 10 10"/>
    </g>
@endswitch
</svg>
