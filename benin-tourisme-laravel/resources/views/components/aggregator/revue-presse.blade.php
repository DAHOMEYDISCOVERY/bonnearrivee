{{--
    Revue de presse « Ils parlent du Bénin » : cartes vers des articles de
    médias reconnus (données : resources/data/revue-presse.php).
    Défilement horizontal au doigt sur mobile, quatre colonnes sur grand écran.

    Usage : <x-aggregator.revue-presse />
--}}
@props([
    'pretitle' => 'Ils parlent du Bénin',
    'title' => 'La destination dont parle la presse internationale',
    'description' => 'Reportages, classements et grands récits : de Gala à Lonely Planet, les médias du voyage racontent le Bénin. Une sélection d’articles à lire chez leurs auteurs.',
])
@php
    $articles = is_file(resource_path('data/revue-presse.php')) ? (array) require resource_path('data/revue-presse.php') : [];
@endphp
@if($articles !== [])
<style>
.ba-presse{background:#13251d;color:#fff;padding:4.5rem 0 4rem}
.ba-presse__tete{max-width:46rem;margin:0 auto 2.5rem;text-align:center;padding:0 1.25rem}
.ba-presse__surtitre{display:inline-block;font-size:.72rem;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:#e3b04b;margin-bottom:.9rem}
.ba-presse__titre{color:#fff;margin:0;font-size:clamp(1.6rem,3vw,2.3rem);line-height:1.2}
.ba-presse__chapo{margin:1rem auto 0;max-width:40rem;color:rgba(255,255,255,.78);line-height:1.65;font-size:1rem;text-align:center}
.ba-presse__liste{list-style:none;margin:0 auto;padding:.5rem 1.25rem 1.5rem;max-width:1240px;display:flex;gap:1.5rem;overflow-x:auto;scroll-snap-type:x mandatory;scroll-padding:1.25rem;scrollbar-width:none}
.ba-presse__liste::-webkit-scrollbar{display:none}
.ba-presse__item{flex:0 0 min(20rem,84vw);scroll-snap-align:center;margin:0}
@media (min-width:640px){.ba-presse__item{flex-basis:calc((100% - 1.5rem)/2);scroll-snap-align:start}}
@media (min-width:1024px){.ba-presse__item{flex-basis:calc((100% - 4.5rem)/4)}}
.ba-presse__carte{display:flex;flex-direction:column;height:100%;background:#fff;color:#13251d;border-radius:1.1rem;overflow:hidden;text-decoration:none;border:1px solid rgba(255,255,255,.2);transition:transform .5s cubic-bezier(.16,1,.3,1),box-shadow .5s cubic-bezier(.16,1,.3,1)}
.ba-presse__carte:hover,.ba-presse__carte:focus-visible{transform:translateY(-.5rem);box-shadow:0 30px 60px -24px rgba(0,0,0,.6);color:#13251d}
.ba-presse__carte:focus-visible{outline:2px solid #e3b04b;outline-offset:4px}
.ba-presse__media{position:relative;aspect-ratio:16/10;overflow:hidden;background:#13251d}
.ba-presse__media img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .9s cubic-bezier(.16,1,.3,1)}
.ba-presse__carte:hover .ba-presse__media img{transform:scale(1.06)}
.ba-presse__genre{position:absolute;left:.85rem;top:.85rem;background:#13251d;color:#fff;font-size:.62rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;padding:.35rem .65rem;border-radius:999px}
.ba-presse__corps{display:flex;flex-direction:column;flex:1;padding:1.25rem 1.25rem 1.35rem}
.ba-presse__ligne{display:flex;align-items:center;justify-content:space-between;gap:.75rem;min-height:1.75rem}
.ba-presse__nom{font-family:Georgia,"Times New Roman",serif;font-style:italic;font-weight:700;font-size:1.15rem;letter-spacing:-.01em;color:#13251d}
.ba-presse__date{flex-shrink:0;font-size:.64rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:rgba(19,37,29,.5)}
.ba-presse__h{margin:.9rem 0 0;font-size:1rem;line-height:1.4;font-weight:700;color:#13251d;text-wrap:balance}
.ba-presse__lire{margin-top:auto;padding-top:1.25rem;display:inline-flex;align-items:center;gap:.4rem;font-size:.68rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#13251d}
.ba-presse__lire svg{width:.9rem;height:.9rem;transition:transform .5s cubic-bezier(.16,1,.3,1)}
.ba-presse__carte:hover .ba-presse__lire svg{transform:translate(2px,-2px)}
@media (prefers-reduced-motion:reduce){.ba-presse__carte,.ba-presse__media img,.ba-presse__lire svg{transition:none}}
</style>
<div class="page-section" data-ba-section="revue-presse">
    <section class="ba-presse" aria-labelledby="ba-presse-titre">
        <div class="ba-presse__tete">
            <span class="ba-presse__surtitre">{{ $pretitle }}</span>
            <h2 class="ba-presse__titre" id="ba-presse-titre">{{ $title }}</h2>
            @if($description)<p class="ba-presse__chapo">{{ $description }}</p>@endif
        </div>
        <ul class="ba-presse__liste" aria-label="Revue de presse">
            @foreach($articles as $a)
                <li class="ba-presse__item">
                    <a class="ba-presse__carte" href="{{ $a['url'] }}" target="_blank" rel="noopener noreferrer">
                        <div class="ba-presse__media">
                            <img src="{{ $a['image'] }}" alt="{{ $a['alt'] }}" width="640" height="480" loading="lazy" decoding="async">
                            @if(! empty($a['genre']))<span class="ba-presse__genre">{{ $a['genre'] }}</span>@endif
                        </div>
                        <div class="ba-presse__corps">
                            <div class="ba-presse__ligne">
                                <span class="ba-presse__nom">{{ $a['media'] }}</span>
                                <span class="ba-presse__date">{{ $a['date'] }}</span>
                            </div>
                            <h3 class="ba-presse__h">{{ $a['titre'] }}</h3>
                            <span class="ba-presse__lire">Lire l’article
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                            </span>
                        </div>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
</div>
@endif
