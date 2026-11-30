{{-- Héros standard du site (même gabarit que les autres pages), puis le fil d'Ariane. --}}
<div class="woody-component woody-component-hero has-title has-pretitle tpl_02 isRel bgimg-op100 bg-black has-bgimg">
    <div class="hero-bg backgroundMedia img">
        <x-media.figure
            src="/assets/img/{{ $r['hero'] }}-1920x480.webp"
            alt="{{ $r['hero_alt'] }}"
            loading="eager"
            srcset="/assets/img/{{ $r['hero'] }}-360x90.webp 360w, /assets/img/{{ $r['hero'] }}-640x160.webp 640w, /assets/img/{{ $r['hero'] }}-1200x300.webp 1200w, /assets/img/{{ $r['hero'] }}-1920x480.webp 1920w"
            caption="{{ $r['hero_alt'] }}"
            :nosnippet="true"
        />
    </div>
    <div class="fullcenterbox fcbCol grid-container padd-top-md padd-bottom-md">
        <div class="hero-titles flex-container flex-dir-column align-center align-middle text-center"><div class="hero-texts has-pretitle has-title"><span class="hero-pretitle block-span">{{ $r['surtitre'] }}</span><h1 class="hero-title">{{ $r['titre'] }}</h1></div></div>
    </div>
</div>
<header class="page-teaser" id="the-page-teaser">
    <div class="woody-component woody-component-teaser trip-info-banner tpl_02 padd-bottom-md content-center">
        <div class="woody-component-breadcrumb breadcrumb-wrapper padd-all-sm"><ol class="flex-container align-middle wrap grid-container"><li><a href="/"><span>Accueil</span></a></li><span class="wicon wicon-034-fleche-suivant"></span><li><a href="/sejourner"><span>Organisez</span></a></li><span class="wicon wicon-034-fleche-suivant"></span><li><span>{{ $r['titre'] }}</span></li></ol></div>
    </div>
</header>
