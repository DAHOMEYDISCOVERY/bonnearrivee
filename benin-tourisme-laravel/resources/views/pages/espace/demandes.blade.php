@extends('pages.espace.base')

@section('espace')
<section class="esp-carte" aria-labelledby="t-dem">
    <div class="esp-tete"><h2 id="t-dem" class="esp-h2">{{ $t('nav_demandes') }}</h2><a class="esp-btn esp-btn--petit" href="{{ route('espace.nouvelle') }}">{{ $t('nav_nouvelle') }}</a></div>
    @if ($demandes->count())
        <ul class="esp-demandes">
            @foreach ($demandes as $d)
                <li><a href="{{ route('espace.demande', $d) }}"><span class="esp-demandes__sujet">{{ $sujet($d) }}</span><span class="esp-demandes__meta">{{ $t('type_'.$d->type) }} · {{ $d->reference }} · {{ $date($d->created_at) }}</span></a>@include('pages.espace._statut', ['d' => $d])</li>
            @endforeach
        </ul>
        <div class="esp-pages">{{ $demandes->links('pagination::simple-default') }}</div>
    @else
        <p class="esp-vide">{{ $t('aucune_demande') }}</p>
    @endif
</section>
@endsection
