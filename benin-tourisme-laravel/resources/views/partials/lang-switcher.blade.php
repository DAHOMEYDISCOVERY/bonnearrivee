@php
    $__loc  = $baLocale ?? app()->getLocale();
    $__fr   = $baUrlFr ?? '/';
    $__langs = \App\Support\Locales::ALL;
    $__cur  = $__langs[$__loc] ?? $__langs['fr'];
    // Chaque lien pointe vers la vraie adresse de la page dans la langue (/en/…,
    // /es/…) : c'est elle que les moteurs suivent. Au clic, on passe par
    // /langue/{code} (data-ba-bascule) : le cookie de langue est (re)positionné,
    // donc le choix est conservé sur tout le site et on peut revenir au français.
    // Attribut href entre apostrophes : SetLocale ne préfixe pas ces liens.
@endphp
<style>
/* Dans les outils de l'en-tête : même style transparent que la météo (texte posé sur la
   photo, couleur reprise de la loupe par le script de partials.meteo-heure). Prioritaire
   sur benin-overrides.min.css, qu'on ne régénère pas. */
.woody-component-headnavs .tools .lang-tool .ba-lang__toggle{background:none;border:0;box-shadow:none;padding:4px 2px;gap:5px;color:inherit;font:600 15px/1 Montserrat,Helvetica,sans-serif;text-shadow:0 1px 3px rgba(0,0,0,.45);backdrop-filter:none}
.woody-component-headnavs .tools .lang-tool .ba-lang__toggle:hover{background:none;border:0;box-shadow:none;opacity:.8}
.woody-component-headnavs .tools .lang-tool .ba-lang__toggle:focus-visible{outline:2px solid currentColor;outline-offset:3px;border-radius:4px}
.woody-component-headnavs .tools .lang-tool .ba-lang__flag{display:none}
.woody-component-headnavs .tools .lang-tool .ba-lang__code{color:inherit;letter-spacing:.04em}
.woody-component-headnavs .tools .lang-tool .ba-lang__caret{color:inherit;opacity:.85}
.woody-component-headnavs .tools .lang-tool.is-sombre .ba-lang__toggle{text-shadow:none}
/* Libellé « Recherche » écrit en dur dans la feuille du thème (content: "Recherche") : traduit ici. */
html[lang^="en"] .woody-component-headnavs .tools .woody-component-esSearch-block .esSearch-button::before{content:"Search"}
html[lang^="es"] .woody-component-headnavs .tools .woody-component-esSearch-block .esSearch-button::before{content:"Buscar"}
html[lang^="pt"] .woody-component-headnavs .tools .woody-component-esSearch-block .esSearch-button::before{content:"Pesquisar"}
html[lang^="zh"] .woody-component-headnavs .tools .woody-component-esSearch-block .esSearch-button::before{content:"搜索"}
/* Chinois : polices système CJK en relais des polices latines du thème, sans capitales ni lettrage espacé forcés. */
html[lang^="zh"] body{font-family:Montserrat,"PingFang SC","Hiragino Sans GB","Microsoft YaHei","Noto Sans SC","Source Han Sans SC",sans-serif}
html[lang^="zh"] :is(h1,h2,h3,h4,h5,h6,p,li,a,span,button,figcaption,blockquote){word-break:normal;overflow-wrap:anywhere;line-break:strict}
html[lang^="zh"] :is(h1,h2,h3,h4,h5,h6){letter-spacing:normal}
</style>
<div class="ba-lang" data-ba-dynamique>
    <button type="button" class="ba-lang__toggle" aria-haspopup="true" aria-expanded="false" aria-label="{{ __('messages.language') }}">
        <span class="ba-lang__flag" aria-hidden="true">{{ $__cur['flag'] }}</span>
        <span class="ba-lang__code">{{ strtoupper($__loc) }}</span>
        <span class="ba-lang__caret" aria-hidden="true">▾</span>
    </button>
    <ul class="ba-lang__menu" role="menu">
@foreach ($__langs as $__code => $__l)
        <li role="none"><a role="menuitem" href='{{ \App\Support\Locales::path($__code, $__fr) }}' data-ba-bascule="{{ '/langue/' . $__code . '?to=' . rawurlencode($__fr) }}" hreflang="{{ $__l['hreflang'] }}" lang="{{ $__l['hreflang'] }}" class="ba-lang__item{{ $__loc === $__code ? ' is-active' : '' }}"><span aria-hidden="true">{{ $__l['flag'] }}</span> {{ $__l['name'] }}</a></li>
@endforeach
    </ul>
</div>
<script>
(function(){
  var w=document.querySelector('.ba-lang'); if(!w) return;
  w.addEventListener('click',function(e){var a=e.target.closest&&e.target.closest('a[data-ba-bascule]');if(!a||e.metaKey||e.ctrlKey||e.shiftKey||e.button)return;e.preventDefault();location.href=a.getAttribute('data-ba-bascule');});
  // Placer le sélecteur à côté de l'outil Recherche quand c'est possible.
  try{
    var tools=document.querySelector('.woody-component-headnavs .tools');
    if(tools){var li=document.createElement('li');li.className='tool lang-tool';li.appendChild(w);tools.insertBefore(li,tools.firstChild);w.classList.add('ba-lang--in-tools');}
  }catch(e){}
  var b=w.querySelector('.ba-lang__toggle');
  b.addEventListener('click',function(e){e.stopPropagation();var o=w.classList.toggle('is-open');b.setAttribute('aria-expanded',o?'true':'false');});
  document.addEventListener('click',function(){w.classList.remove('is-open');b.setAttribute('aria-expanded','false');});
})();
</script>
@if (\App\Support\Locales::isTarget($baLocale ?? app()->getLocale()))
{{-- Hors français : libellés d'interface portés par des attributs (placeholder,
     aria-label…) et libellés du menu de recherche produits par le JavaScript
     Woody — hors de portée du traducteur serveur, traduits côté client. --}}
<script data-i18n-skip>
(function(){
  var L = document.documentElement.getAttribute('lang') || 'en';
  var I = {
    en: {close:'Close', ph:'What are you looking for?', search:'Search',
         attr:{'Fermer la recherche':'Close search','Effacer':'Clear','Lancer la recherche':'Search','Recherche':'Search'},
         text:{'Voir tous les résultats sur la page recherche':'See all results on the search page','Voir tous les résultats':'See all results','Aucun résultat':'No results','Fermer':'Close'}},
    es: {close:'Cerrar', ph:'¿Qué está buscando?', search:'Buscar',
         attr:{'Fermer la recherche':'Cerrar la búsqueda','Effacer':'Borrar','Lancer la recherche':'Buscar','Recherche':'Buscar'},
         text:{'Voir tous les résultats sur la page recherche':'Ver todos los resultados en la página de búsqueda','Voir tous les résultats':'Ver todos los resultados','Aucun résultat':'Ningún resultado','Fermer':'Cerrar'}},
    pt: {close:'Fechar', ph:'O que o senhor procura?', search:'Pesquisar',
         attr:{'Fermer la recherche':'Fechar a pesquisa','Effacer':'Apagar','Lancer la recherche':'Pesquisar','Recherche':'Pesquisar'},
         text:{'Voir tous les résultats sur la page recherche':'Ver todos os resultados na página de pesquisa','Voir tous les résultats':'Ver todos os resultados','Aucun résultat':'Nenhum resultado','Fermer':'Fechar'}},
    zh: {close:'关闭', ph:'您在寻找什么？', search:'搜索',
         attr:{'Fermer la recherche':'关闭搜索','Effacer':'清除','Lancer la recherche':'搜索','Recherche':'搜索'},
         text:{'Voir tous les résultats sur la page recherche':'在搜索页面查看全部结果','Voir tous les résultats':'查看全部结果','Aucun résultat':'没有结果','Fermer':'关闭'}}
  }[L.slice(0,2)];
  if(!I) return;
  // Libellés d'attributs (statiques).
  var ATTR = I.attr;
  // Textes insérés dynamiquement par le menu de recherche.
  var TEXT = I.text;
  function fixAttrs(root){
    try{
      root.querySelectorAll('[data-menu-open]').forEach(function(el){ el.setAttribute('data-menu-open',I.close); });
      var ph=I.ph;
      root.querySelectorAll('[data-ba-search-overlay] input[type="search"], .woody-component-esSearch-block input[type="search"]').forEach(function(el){ el.setAttribute('placeholder',ph); el.setAttribute('title',ph); });
      root.querySelectorAll('[aria-label],[title],[data-label]').forEach(function(el){
        var a=el.getAttribute('aria-label'); if(a&&ATTR[a]) el.setAttribute('aria-label',ATTR[a]);
        var t=el.getAttribute('title'); if(t&&ATTR[t]) el.setAttribute('title',ATTR[t]);
        var d=el.getAttribute('data-label'); if(d&&ATTR[d]) el.setAttribute('data-label',ATTR[d]);
      });
      // Libellé visible de l'outil Recherche (span rempli par CSS/JS depuis data-label).
      root.querySelectorAll('.woody-component-esSearch-block .button-label, .woody-component-esSearch-block .show-for-sr').forEach(function(el){ if(el.textContent.trim()==='Recherche'){ el.textContent=I.search; } });
    }catch(e){}
  }
  function fixText(node){
    try{
      if(node.nodeType===1 && (!node.children || node.children.length===0)){
        var s=node.textContent;
        for(var k in TEXT){ if(s.indexOf(k)!==-1){ node.textContent=s.split(k).join(TEXT[k]); break; } }
        return;
      }
      if(node.nodeType===1 && node.childNodes){ node.childNodes.forEach(fixText); }
    }catch(e){}
  }
  function run(){
    fixAttrs(document);
    var scope=document.querySelector('[data-ba-search-overlay]')||document.querySelector('.woody-component-esSearch-block')||document.body;
    fixText(scope);
    // Filet : le composant de recherche Woody peut s'initialiser après coup.
    setTimeout(function(){ fixAttrs(document); fixText(scope); }, 500);
    try{
      new MutationObserver(function(muts){
        muts.forEach(function(m){ m.addedNodes && m.addedNodes.forEach(function(n){ if(n.nodeType===1){ fixText(n); fixAttrs(n); } }); });
      }).observe(scope,{childList:true,subtree:true});
    }catch(e){}
  }
  if(document.readyState!=='loading'){ run(); } else { document.addEventListener('DOMContentLoaded',run); }
})();
</script>
@endif
