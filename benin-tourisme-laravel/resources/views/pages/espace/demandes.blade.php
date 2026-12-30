@extends('pages.espace.base')

@section('espace')
<section class="esp-carte" aria-labelledby="t-dem">
    <div class="esp-tete"><h2 id="t-dem" class="esp-h2">Mes demandes</h2><a class="esp-btn esp-btn--petit" href="{{ route('espace.nouvelle') }}">Nouvelle demande</a></div>
    @if ($demandes->count())
        <ul class="esp-demandes">
            @foreach ($demandes as $d)
                <li><a href="{{ route('espace.demande', $d) }}"><span class="esp-demandes__sujet">{{ $d->sujet }}</span><span class="esp-demandes__meta">{{ $d->libelleType() }} · {{ $d->reference }} · {{ $d->created_at->format('d/m/Y') }}</span></a>@include('pages.espace._statut', ['d' => $d])</li>
            @endforeach
        </ul>
        <div class="esp-pages">{{ $demandes->links('pagination::simple-default') }}</div>
    @else
        <p class="esp-vide">Vous n’avez encore envoyé aucune demande.</p>
    @endif
</section>
@endsection
