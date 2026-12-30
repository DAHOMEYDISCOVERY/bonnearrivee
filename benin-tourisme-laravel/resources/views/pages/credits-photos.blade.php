{{-- Généré par tools/convert.py — ne pas modifier à la main. --}}
{{--
    Page autonome : elle n'utilise pas le gabarit Woody. Écrite à la main lors de
    la rédaction du site, elle porte son propre <head> et ses propres styles.
--}}
<!doctype html>
<html lang="{{ app()->getLocale() }}">@verbatim<head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex, follow">
<title>Crédits photos et cartographie | Bonne Arrivée</title>
<meta name="description" content="Crédits photos et cartographie du portail Bonne Arrivée — sources Wikimedia Commons, geoBoundaries, OpenStreetMap, Natural Earth.">
<link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-carte-32.png?v=carte1">
@endverbatim<link rel="canonical" href="{{ url()->current() }}">@verbatim
<style>
  :root{--green:#008751;--yellow:#fcd116;--red:#e8112d;--ink:#0b3d2c;
        --muted:#606060;--line:#e3e3e3;--bg:#fff;--md:15px;--xl:30px;--xxl:60px}
  *{box-sizing:border-box}
  body{margin:0;background:var(--bg);color:#1c1c1c;
       font:16px/1.6 Montserrat,-apple-system,BlinkMacSystemFont,"Segoe UI",Helvetica,Arial,sans-serif}
  header{background:var(--ink);color:#fff;padding:var(--xxl) var(--xl)}
  .flag{display:flex;width:120px;height:8px;margin-bottom:var(--md)}
  .flag i{flex:1} .flag i:nth-child(1){background:var(--green)}
  .flag i:nth-child(2){background:var(--yellow)} .flag i:nth-child(3){background:var(--red)}
  h1{margin:0 0 var(--md);font-size:2rem}
  h2{margin:var(--xxl) 0 var(--md);font-size:1.3rem;color:var(--ink)}
  h2:first-of-type{margin-top:0}
  header p{margin:0;max-width:64ch;opacity:.85} header a{color:var(--yellow)}
  main{max-width:1100px;margin:0 auto;padding:var(--xxl) var(--xl)}
  .note{border-left:4px solid var(--green);background:#f8f8f8;
        padding:var(--md) var(--xl);margin-bottom:var(--xl)}
  .note.osm{border-left-color:var(--yellow)}
  table{width:100%;border-collapse:collapse;font-size:.9rem}
  th{text-align:left;text-transform:uppercase;letter-spacing:.06em;font-size:.72rem;
     color:var(--muted);border-bottom:2px solid var(--ink);padding:0 var(--md) var(--md)}
  td{border-bottom:1px solid var(--line);padding:var(--md);vertical-align:middle}
  td.thumb{width:120px;padding-left:0}
  .thumb img{width:110px;height:62px;object-fit:cover;display:block;background:#eee}
  .file{color:var(--muted);font-size:.76rem;font-family:ui-monospace,Menlo,monospace}
  .lic{display:inline-block;background:#eef6f1;color:var(--ink);padding:2px 8px;
       font-size:.75rem;white-space:nowrap}
  a{color:var(--green)}
  dl{margin:0} dt{font-weight:700;color:var(--ink);margin-top:var(--md)}
  dd{margin:2px 0 0;color:#444}
  footer{border-top:1px solid var(--line);margin-top:var(--xxl);padding:var(--xl);
         text-align:center;color:var(--muted);font-size:.85rem}
  .wrap{overflow-x:auto}
  @media (max-width:767px){td.thumb,th:first-child{display:none}}
</style></head>
<body>
<header>
  <div class="flag"><i></i><i></i><i></i></div>
  <h1>Crédits</h1>
  <p>Toutes les photographies et toutes les données cartographiques de ce site sont
     réutilisables sous licence libre. Cette page fournit l’attribution exigée par
     ces licences. <a href="/">Retour à l’accueil</a></p>
</header>
<main>

  <div class="note">
    <strong>78 photographies</strong> composent la photothèque du site et
    <strong>29</strong> illustrent la carte interactive. Toutes viennent de
    <a href="https://commons.wikimedia.org" target="_blank" rel="noopener noreferrer">Wikimedia&nbsp;Commons</a>.
    Les licences CC&nbsp;BY et CC&nbsp;BY-SA imposent de citer l’auteur et la licence :
    c’est l’objet des tableaux ci-dessous. Les visuels en CC0 ou domaine public y figurent
    par transparence.
  </div>

  <div class="note osm">
    <strong>Données de la carte.</strong> Les tracés proviennent de trois sources, et
    <strong>les trois exigent leur mention</strong> :
    <dl>
      <dt>Frontières et départements</dt>
      <dd><a href="https://www.geoboundaries.org/" target="_blank" rel="noopener noreferrer">geoBoundaries</a> (ADM1, Bénin) — <strong>CC&nbsp;BY</strong>.
          Projection équirectangulaire : positions et distances indicatives.</dd>
      <dt>Fleuves, lacs, routes et voie ferrée</dt>
      <dd><a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap</a> —
          <strong>ODbL&nbsp;1.0</strong>, « Data © OpenStreetMap contributors ».</dd>
      <dt>Relief et fleuve Niger</dt>
      <dd><a href="https://www.naturalearthdata.com/" target="_blank" rel="noopener noreferrer">Natural Earth</a> — domaine public.</dd>
      <dt>Polices de la carte</dt>
      <dd>Bricolage Grotesque et Instrument Sans — SIL Open Font License.</dd>
    </dl>
  </div>

  <h2>Photothèque du site — 100 visuels</h2>
  <p style="color:var(--muted);margin-top:0">Chaque image du site est un recadrage de l’un de ces originaux.</p>
  <div class="wrap"><table>
    <thead><tr><th>Visuel</th><th>Sujet</th><th>Auteur</th><th>Licence</th><th>Source</th></tr></thead>
    <tbody>
    <tr>
      <td class="thumb"><img src="/assets/img/acadja-640x480.webp" alt="Pêcheurs en pirogue sur la lagune" loading="lazy"></td>
      <td><strong>Pêcheurs en pirogue sur la lagune</strong><br><span class="file">File:Cours du Mono au Bénin (14).jpg</span></td>
      <td>Ji-Elle</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/cours-du-mono-au-benin-14.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/aeroport-640x480.webp" alt="L&#x27;aéroport de Cotonou" loading="lazy"></td>
      <td><strong>L&#x27;aéroport de Cotonou</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/bouche-du-roy-640x480.webp" alt="Le lever du jour sur la Bouche du Roy" loading="lazy"></td>
      <td><strong>Le lever du jour sur la Bouche du Roy</strong><br><span class="file">File:Sunrise à l&#x27;embouchure de la Bouche du Roy.jpg</span></td>
      <td>Padonou Dotou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/sunrise-a-l-embouchure-de-la-bouche-du-roy.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/coton-640x480.webp" alt="Un champ de coton" loading="lazy"></td>
      <td><strong>Un champ de coton</strong><br><span class="file">File:Bénin-Champ de coton.jpg</span></td>
      <td>Ji-Elle</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/benin-champ-de-coton.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/dantokpa-640x480.webp" alt="Le marché Dantokpa à Cotonou" loading="lazy"></td>
      <td><strong>Le marché Dantokpa à Cotonou</strong><br><span class="file">File:Marché DANTOKPA.jpg</span></td>
      <td>jbdodane</td>
      <td><span class="lic">CC BY 2.0</span></td>
      <td><a href="/assets/img/wikimedia/marche-dantokpa.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/dassa-collines-640x480.webp" alt="Les collines de Dassa-Zoumè" loading="lazy"></td>
      <td><strong>Les collines de Dassa-Zoumè</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/ecole-640x480.webp" alt="Écoliers sur le chemin de l&#x27;école" loading="lazy"></td>
      <td><strong>Écoliers sur le chemin de l&#x27;école</strong><br><span class="file">File:DEGAN Gabin -( school children on their way to school ).jpg</span></td>
      <td>DEGAN Gabin</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/degan-gabin-school-children-on-their-way-to-school.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/egungun-640x480.webp" alt="Des Egungun en procession" loading="lazy"></td>
      <td><strong>Des Egungun en procession</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/foret-kpasse-640x480.webp" alt="La forêt sacrée de Kpassè" loading="lazy"></td>
      <td><strong>La forêt sacrée de Kpassè</strong><br><span class="file">File:Forêt sacrée de Ouidah 12.jpg</span></td>
      <td>Ivannovna</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/foret-sacree-de-ouidah-12.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/franc-cfa-640x480.webp" alt="Billets de franc CFA" loading="lazy"></td>
      <td><strong>Billets de franc CFA</strong><br><span class="file">File:Billet de monnaie - Bénin.jpg</span></td>
      <td>Houss 2020</td>
      <td><span class="lic">CC0</span></td>
      <td><a href="/assets/img/wikimedia/billet-de-monnaie-benin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/frontiere-640x480.webp" alt="Le tampon d&#x27;entrée au Bénin" loading="lazy"></td>
      <td><strong>Le tampon d&#x27;entrée au Bénin</strong><br><span class="file">File:Benin entry stamp.jpg</span></td>
      <td>Vitor Abdala</td>
      <td><span class="lic">Public domain</span></td>
      <td><a href="/assets/img/wikimedia/benin-entry-stamp.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/gare-routiere-640x480.webp" alt="Un car de transport interurbain" loading="lazy"></td>
      <td><strong>Un car de transport interurbain</strong><br><span class="file">File:Bus de la Fondation zinsou, Ouidah au Bénin.jpg</span></td>
      <td>Saliousoft</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/bus-de-la-fondation-zinsou-ouidah-au-benin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/gingembre-640x480.webp" alt="Vendeurs de boisson au gingembre" loading="lazy"></td>
      <td><strong>Vendeurs de boisson au gingembre</strong><br><span class="file">File:Epices devant des vélos 02.jpg</span></td>
      <td>Fawaz.tairou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/epices-devant-des-velos-02.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/grand-popo2-640x480.webp" alt="La plage de Grand-Popo" loading="lazy"></td>
      <td><strong>La plage de Grand-Popo</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/hebergement-640x480.webp" alt="Un écolodge au Bénin" loading="lazy"></td>
      <td><strong>Un écolodge au Bénin</strong><br><span class="file">File:Lodge dans le parc national de la Pendjari.jpg</span></td>
      <td>Padonou Dotou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/lodge-dans-le-parc-national-de-la-pendjari.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/maquis-640x480.webp" alt="La terrasse d&#x27;un maquis" loading="lazy"></td>
      <td><strong>La terrasse d&#x27;un maquis</strong><br><span class="file">File:Intérieur d&#x27;un bar Restaurant a Cotonou Bénin2.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/interieur-d-un-bar-restaurant-a-cotonou-benin2.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/marche-rue-640x480.webp" alt="Un marché de rue" loading="lazy"></td>
      <td><strong>Un marché de rue</strong><br><span class="file">File:Street market view in Come Benin Dec 2017.jpg</span></td>
      <td>Kulttuurinavigaattori</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/street-market-view-in-come-benin-dec-2017.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/nikki-640x480.webp" alt="La Gaani à cheval, à Nikki" loading="lazy"></td>
      <td><strong>La Gaani à cheval, à Nikki</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/ouidah-musee-640x480.webp" alt="Le musée d&#x27;histoire de Ouidah" loading="lazy"></td>
      <td><strong>Le musée d&#x27;histoire de Ouidah</strong><br><span class="file">File:Ouidah history museum.jpg</span></td>
      <td>Francisco Anzola</td>
      <td><span class="lic">CC BY 2.0</span></td>
      <td><a href="/assets/img/wikimedia/ouidah-history-museum.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/parc-w-640x480.webp" alt="La Mékrou dans le parc national du W" loading="lazy"></td>
      <td><strong>La Mékrou dans le parc national du W</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/piment-640x480.webp" alt="Piments sur un étal" loading="lazy"></td>
      <td><strong>Piments sur un étal</strong><br><span class="file">File:Piment-vert-jaune-rouge.jpg</span></td>
      <td>Richardspa</td>
      <td><span class="lic">CC0</span></td>
      <td><a href="/assets/img/wikimedia/piment-vert-jaune-rouge.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/sante-640x480.webp" alt="Un centre de santé" loading="lazy"></td>
      <td><strong>Un centre de santé</strong><br><span class="file">File:Centre de santé de Zogbodomey au Bénin 02.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/centre-de-sante-de-zogbodomey-au-benin-02.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/varan-640x480.webp" alt="Un varan du Nil" loading="lazy"></td>
      <td><strong>Un varan du Nil</strong><br><span class="file">File:Le Varan du Nil a la Pendjari.jpg</span></td>
      <td>AMADOU BAHLEMAN FARID</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/le-varan-du-nil-a-la-pendjari.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/vodun-days-640x480.webp" alt="La fête du Vodun à Ouidah" loading="lazy"></td>
      <td><strong>La fête du Vodun à Ouidah</strong><br><span class="file">File:10 Janvier 2023, Fête de vodoun à Ouidah 03.jpg</span></td>
      <td>Dieu229</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/10-janvier-2023-fete-de-vodoun-a-ouidah-03.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/abomey-basrelief-360x203.webp" alt="Le musée historique d’Abomey" loading="lazy"></td>
      <td><strong>Le musée historique d’Abomey</strong><br><span class="file">File:Entrée du Musée historique d&#x27;Abomey (2).jpg</span></td>
      <td>Ji-Elle</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/entree-du-musee-historique-d-abomey-2.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/abomey-palais-360x203.webp" alt="Les palais royaux d’Abomey" loading="lazy"></td>
      <td><strong>Les palais royaux d’Abomey</strong><br><span class="file">File:Royal Palaces of Abomey-133471.jpg</span></td>
      <td>Karalyn Monteil</td>
      <td><span class="lic">CC BY-SA 3.0 igo</span></td>
      <td><a href="/assets/img/wikimedia/royal-palaces-of-abomey-133471.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/amazone-360x203.webp" alt="Les Amazones du Dahomey" loading="lazy"></td>
      <td><strong>Les Amazones du Dahomey</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/ananas-360x203.webp" alt="L’ananas du Bénin" loading="lazy"></td>
      <td><strong>L’ananas du Bénin</strong><br><span class="file">File:Ananas du Bénin.jpg</span></td>
      <td>Saliousoft</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/ananas-du-benin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/artisanat-360x203.webp" alt="Artisanat traditionnel béninois" loading="lazy"></td>
      <td><strong>Artisanat traditionnel béninois</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/atacora-360x203.webp" alt="Les paysages de l’Atacora" loading="lazy"></td>
      <td><strong>Les paysages de l’Atacora</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cajou-360x203.webp" alt="L’anacarde, l’or jaune du Bénin" loading="lazy"></td>
      <td><strong>L’anacarde, l’or jaune du Bénin</strong><br><span class="file">File:Anacarde.jpg</span></td>
      <td>KOUAGOU Damien</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/anacarde.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/chutes-kota-360x203.webp" alt="Les chutes de Kota" loading="lazy"></td>
      <td><strong>Les chutes de Kota</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/chutes-tanougou-360x203.webp" alt="Les chutes de Tanougou" loading="lazy"></td>
      <td><strong>Les chutes de Tanougou</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cotonou-360x203.webp" alt="Une rue de Cotonou" loading="lazy"></td>
      <td><strong>Une rue de Cotonou</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cuisine-360x203.webp" alt="La cuisine béninoise" loading="lazy"></td>
      <td><strong>La cuisine béninoise</strong><br><span class="file">File:Arts culinaire du Bénin - Les plats de la cuisine béninoise</span></td>
      <td>Saliousoft</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/arts-culinaire-du-benin-les-plats-de-la-cuisine-beninoise-30.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/danse-360x203.webp" alt="Danseurs traditionnels béninois" loading="lazy"></td>
      <td><strong>Danseurs traditionnels béninois</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/dassa-360x203.webp" alt="Les collines de Dassa-Zoumè" loading="lazy"></td>
      <td><strong>Les collines de Dassa-Zoumè</strong><br><span class="file">File:Vue de Dassa depuis la colline de Kamaté.jpg</span></td>
      <td>Padonou Dotou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/vue-de-dassa-depuis-la-colline-de-kamate.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/epices-360x203.webp" alt="Le piment, base des sauces béninoises" loading="lazy"></td>
      <td><strong>Le piment, base des sauces béninoises</strong><br><span class="file">File:Piment vert écrasé dans une canari au Bénin.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/piment-vert-ecrase-dans-une-canari-au-benin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/foret-sacree-360x203.webp" alt="La forêt sacrée de Kpassè à Ouidah" loading="lazy"></td>
      <td><strong>La forêt sacrée de Kpassè à Ouidah</strong><br><span class="file">File:Portail d&#x27;entrée de la Forêt sacrée de KPASSE OUIDAH a</span></td>
      <td>Yelouassi</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/portail-d-entree-de-la-foret-sacree-de-kpasse-ouidah-au-benin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/ganvie-360x203.webp" alt="Ganvié, la cité lacustre du lac Nokoué" loading="lazy"></td>
      <td><strong>Ganvié, la cité lacustre du lac Nokoué</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/gelede-360x203.webp" alt="Masque Gèlèdè" loading="lazy"></td>
      <td><strong>Masque Gèlèdè</strong><br><span class="file">File:Brooklyn Museum 22.1584 Gelede Mask (2).jpg</span></td>
      <td>Unknown authorUnknown author</td>
      <td><span class="lic">CC BY 3.0</span></td>
      <td><a href="/assets/img/wikimedia/brooklyn-museum-22-1584-gelede-mask-2.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/hotel-360x203.webp" alt="Hébergement au Bénin" loading="lazy"></td>
      <td><strong>Hébergement au Bénin</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/karite-360x203.webp" alt="Le karité" loading="lazy"></td>
      <td><strong>Le karité</strong><br><span class="file">File:Parc national de la Pendjari-Vitellaria paradoxa (3).jpg</span></td>
      <td>Ji-Elle</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/parc-national-de-la-pendjari-vitellaria-paradoxa-3.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/lac-aheme-360x203.webp" alt="Le lac Ahémé" loading="lazy"></td>
      <td><strong>Le lac Ahémé</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/mangrove-360x203.webp" alt="La mangrove du fleuve Mono" loading="lazy"></td>
      <td><strong>La mangrove du fleuve Mono</strong><br><span class="file">File:Cours du Mono au Bénin (40).jpg</span></td>
      <td>Ji-Elle</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/cours-du-mono-au-benin-40.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/marche-360x203.webp" alt="Le marché Dantokpa à Cotonou" loading="lazy"></td>
      <td><strong>Le marché Dantokpa à Cotonou</strong><br><span class="file">File:Autoroute sous la passerelle du marché dantokpa à Cotonou B</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/autoroute-sous-la-passerelle-du-marche-dantokpa-a-cotonou-benin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/mariage-360x203.webp" alt="Un mariage traditionnel au Bénin" loading="lazy"></td>
      <td><strong>Un mariage traditionnel au Bénin</strong><br><span class="file">File:On the way to giving gifts for dowry (traditional marriage)</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/on-the-way-to-giving-gifts-for-dowry-traditional-marriage-in-benin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/natitingou-360x203.webp" alt="Natitingou, porte de l’Atacora" loading="lazy"></td>
      <td><strong>Natitingou, porte de l’Atacora</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/oiseau-360x203.webp" alt="Faune sauvage du Bénin" loading="lazy"></td>
      <td><strong>Faune sauvage du Bénin</strong><br><span class="file">File:Oiseau en alimentation.jpg</span></td>
      <td>Florentin66</td>
      <td><span class="lic">CC BY 4.0</span></td>
      <td><a href="/assets/img/wikimedia/oiseau-en-alimentation.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/ouidah-porte-360x203.webp" alt="La Porte du Non-Retour à Ouidah" loading="lazy"></td>
      <td><strong>La Porte du Non-Retour à Ouidah</strong><br><span class="file">File:Vue de nuit la porte du non retour a Ouidah 01.jpg</span></td>
      <td>Chiemelacebelae</td>
      <td><span class="lic">CC0</span></td>
      <td><a href="/assets/img/wikimedia/vue-de-nuit-la-porte-du-non-retour-a-ouidah-01.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/ouidah-pythons-360x203.webp" alt="Le Temple des Pythons à Ouidah" loading="lazy"></td>
      <td><strong>Le Temple des Pythons à Ouidah</strong><br><span class="file">File:Entrée du Temple des Pythons (Ouidah).jpg</span></td>
      <td>Ji-Elle</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/entree-du-temple-des-pythons-ouidah.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/ouidah-route-360x203.webp" alt="La Route de l’Esclave à Ouidah" loading="lazy"></td>
      <td><strong>La Route de l’Esclave à Ouidah</strong><br><span class="file">File:Route des esclaves à Ouidah au Bénin.jpg</span></td>
      <td>Hinnou Gontran Serge</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/route-des-esclaves-a-ouidah-au-benin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/pagne-360x203.webp" alt="Le pagne béninois" loading="lazy"></td>
      <td><strong>Le pagne béninois</strong><br><span class="file">File:Tissu Woodin.jpg</span></td>
      <td>Osia ZANNOU</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/tissu-woodin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/paysage-360x203.webp" alt="Paysage de l’Atacora" loading="lazy"></td>
      <td><strong>Paysage de l’Atacora</strong><br><span class="file">File:Atacora-Habitations et manguiers.jpg</span></td>
      <td>Ji-Elle</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/atacora-habitations-et-manguiers.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/pecheur-360x203.webp" alt="Pêcheurs sur le lac Nokoué" loading="lazy"></td>
      <td><strong>Pêcheurs sur le lac Nokoué</strong><br><span class="file">File:Fishermen near Ganvie Benin 2017.jpg</span></td>
      <td>Kulttuurinavigaattori</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/fishermen-near-ganvie-benin-2017.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/pendjari-babouin-360x203.webp" alt="Babouin dans le parc de la Pendjari" loading="lazy"></td>
      <td><strong>Babouin dans le parc de la Pendjari</strong><br><span class="file">File:Baboon, Pendjari (49024107223).jpg</span></td>
      <td>Raini Svensson</td>
      <td><span class="lic">Public domain</span></td>
      <td><a href="/assets/img/wikimedia/baboon-pendjari-49024107223.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/pendjari-buffle-360x203.webp" alt="Troupeau de buffles dans la Pendjari" loading="lazy"></td>
      <td><strong>Troupeau de buffles dans la Pendjari</strong><br><span class="file">File:Un troupeau de buffle dans le parc national de la pendjari </span></td>
      <td>Djouberou yekini</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/un-troupeau-de-buffle-dans-le-parc-national-de-la-pendjari-au-benini.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/pendjari-elephant-360x203.webp" alt="Éléphant du parc national de la Pendjari" loading="lazy"></td>
      <td><strong>Éléphant du parc national de la Pendjari</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/pendjari-hippo-360x203.webp" alt="Hippopotames de la Pendjari" loading="lazy"></td>
      <td><strong>Hippopotames de la Pendjari</strong><br><span class="file">File:Parc national de la Pendjari-Hippopotames à la Mare Sacrée </span></td>
      <td>Ji-Elle</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/parc-national-de-la-pendjari-hippopotames-a-la-mare-sacree-3.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/pendjari-lion-360x203.webp" alt="Lion du parc national de la Pendjari" loading="lazy"></td>
      <td><strong>Lion du parc national de la Pendjari</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/pendjari-savane-360x203.webp" alt="Savane du parc national de la Pendjari" loading="lazy"></td>
      <td><strong>Savane du parc national de la Pendjari</strong><br><span class="file">File:Pendjari.JPG</span></td>
      <td>Martin Wegmann</td>
      <td><span class="lic">CC BY-SA 3.0</span></td>
      <td><a href="/assets/img/wikimedia/pendjari.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/peuple-360x203.webp" alt="Rencontres au Bénin" loading="lazy"></td>
      <td><strong>Rencontres au Bénin</strong><br><span class="file">File:Enfants jouant Sékou (Bénin) en se transportant à l&#x27;ai</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/enfants-jouant-sekou-benin-en-se-transportant-a-l-aide-d-une-charrette-a-deux-ro.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/pirogue-360x203.webp" alt="Pirogue sur le lac Nokoué" loading="lazy"></td>
      <td><strong>Pirogue sur le lac Nokoué</strong><br><span class="file">File:Pirogue taxi a Ganvié la cité lacustre du sud du Bénin.jpg</span></td>
      <td>Ahya ATINDEHOU</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/pirogue-taxi-a-ganvie-la-cite-lacustre-du-sud-du-benin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/plage-fidjrosse-360x203.webp" alt="La plage de Fidjrossè à Cotonou" loading="lazy"></td>
      <td><strong>La plage de Fidjrossè à Cotonou</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/plage-grand-popo-360x203.webp" alt="La plage de Grand-Popo" loading="lazy"></td>
      <td><strong>La plage de Grand-Popo</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/porto-novo-360x203.webp" alt="La Grande Mosquée de Porto-Novo" loading="lazy"></td>
      <td><strong>La Grande Mosquée de Porto-Novo</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/restaurant-360x203.webp" alt="Table béninoise" loading="lazy"></td>
      <td><strong>Table béninoise</strong><br><span class="file">File:Fonio couscous served at the Restaurant du Fonio in Natitin</span></td>
      <td>Crop Trust</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/fonio-couscous-served-at-the-restaurant-du-fonio-in-natitingou-benin-55015102555.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/sunset-360x203.webp" alt="Coucher de soleil sur le Bénin" loading="lazy"></td>
      <td><strong>Coucher de soleil sur le Bénin</strong><br><span class="file">File:Coucher soleil benin.jpg</span></td>
      <td>GbetoC</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/coucher-soleil-benin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/tata-somba-360x203.webp" alt="Une tata somba du pays Betammaribe" loading="lazy"></td>
      <td><strong>Une tata somba du pays Betammaribe</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/vodun-360x203.webp" alt="La fête du Vodoun à Ouidah" loading="lazy"></td>
      <td><strong>La fête du Vodoun à Ouidah</strong><br><span class="file">File:10 Janvier 2023, Fête de vodoun à Ouidah 04.jpg</span></td>
      <td>Dieu229</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/10-janvier-2023-fete-de-vodoun-a-ouidah-04.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/zangbeto-360x203.webp" alt="Rituel de Zangbéto" loading="lazy"></td>
      <td><strong>Rituel de Zangbéto</strong><br><span class="file">Photo fournie par Bonne Arrivée</span></td>
      <td>Bonne Arrivée</td>
      <td><span class="lic">Tous droits réservés</span></td>
      <td>—</td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/zemidjan-360x203.webp" alt="Zémidjan, le taxi-moto de Cotonou" loading="lazy"></td>
      <td><strong>Zémidjan, le taxi-moto de Cotonou</strong><br><span class="file">File:Zemidjan de cotonou Bénin.jpg</span></td>
      <td>Rachad sanoussi</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/zemidjan-de-cotonou-benin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/dieu-legba-900x1125.webp" alt="Legba, gardien des seuils (Savalou)" loading="lazy"></td>
      <td><strong>Legba, gardien des seuils (Savalou)</strong><br><span class="file">File:VODOUN LEGBA DANS UNE LOCALITE DE LA VILLE DE SAVALOU AU BENIN.jpg</span></td>
      <td>Ahya ATINDEHOU</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:VODOUN_LEGBA_DANS_UNE_LOCALITE_DE_LA_VILLE_DE_SAVALOU_AU_BENIN.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/dieu-dan-900x1125.webp" alt="Dan : pythons royaux" loading="lazy"></td>
      <td><strong>Dan : pythons royaux</strong><br><span class="file">File:Python royal.jpg</span></td>
      <td>Padonou Dotou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Python_royal.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/dieu-heviosso-900x1125.webp" alt="Hèviosso au musée Honmè" loading="lazy"></td>
      <td><strong>Hèviosso au musée Honmè</strong><br><span class="file">File:Représentation du Hèviosso au Musée Honmè.jpg</span></td>
      <td>Rachad sanoussi</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Repr%C3%A9sentation_du_H%C3%A8viosso_au_Mus%C3%A9e_Honm%C3%A8.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/dieu-sakpata-900x1125.webp" alt="Autel de Sakpata" loading="lazy"></td>
      <td><strong>Autel de Sakpata</strong><br><span class="file">File:Divinité Béninoise Sakpata 07.jpg</span></td>
      <td>Mhope2010</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Divinit%C3%A9_B%C3%A9ninoise_Sakpata_07.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/dieu-mami-wata-900x1125.webp" alt="Mami Wata (chromolithographie ancienne)" loading="lazy"></td>
      <td><strong>Mami Wata (chromolithographie ancienne)</strong><br><span class="file">File:Mami Wata poster.png</span></td>
      <td>Auteur inconnu</td>
      <td><span class="lic">Domaine public</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Mami_Wata_poster.png" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/dieu-fa-900x1125.webp" alt="Plateau de divination du Fa" loading="lazy"></td>
      <td><strong>Plateau de divination du Fa</strong><br><span class="file">File:Fa divination tray ritual Réplica of Gedegbe Fa tray1.jpg</span></td>
      <td>Cargostperes</td>
      <td><span class="lic">CC0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Fa_divination_tray_ritual_R%C3%A9plica_of_Gedegbe_Fa_tray1.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/cuisine-amiwo-au-poisson.webp" alt="Un plat d&#x27;amiwo au poisson" loading="lazy"></td>
      <td><strong>Un plat d&#x27;amiwo au poisson</strong><br><span class="file">File:Un plats d&#x27;amiwo au poisson au benin.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Un_plats_d%27amiwo_au_poisson_au_benin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/cuisine-plat-d-akassa.webp" alt="Un plat d&#x27;akassa et sa sauce" loading="lazy"></td>
      <td><strong>Un plat d&#x27;akassa et sa sauce</strong><br><span class="file">File:Plat d&#x27;akassa.jpg</span></td>
      <td>Ciaro pictures</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Plat_d%27akassa.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/cuisine-poisson-gari-et-aloko.webp" alt="Poisson braisé, gari et aloko" loading="lazy"></td>
      <td><strong>Poisson braisé, gari et aloko</strong><br><span class="file">File:Arts culinaire du Bénin - Les plats de la cuisine béninoise 05.jpg</span></td>
      <td>Saliousoft</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Arts_culinaire_du_B%C3%A9nin_-_Les_plats_de_la_cuisine_b%C3%A9ninoise_05.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/cuisine-ninnouwi-et-pate-de-mais.webp" alt="Ninnouwi et pâte de maïs" loading="lazy"></td>
      <td><strong>Ninnouwi et pâte de maïs</strong><br><span class="file">File:Ninnouwi avec la pâte du maïs.jpg</span></td>
      <td>Aimeabibis</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Ninnouwi_avec_la_p%C3%A2te_du_ma%C3%AFs.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/cotonou-boulevard-de-la-marina.webp" alt="Le boulevard de la Marina, à Cotonou" loading="lazy"></td>
      <td><strong>Le boulevard de la Marina, à Cotonou</strong><br><span class="file">File:Boulevard de la Marina.jpg</span></td>
      <td>Osia ZANNOU</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Boulevard_de_la_Marina.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    </tbody>
  </table></div>

  <h2>Organisez : Où sortir, Se déplacer, Se divertir — 20 visuels</h2>
  <p>Photos des carnets d’adresses <a href="/sejourner/ou-sortir">Où sortir</a>, <a href="/sejourner/se-deplacer">Se déplacer</a> et <a href="/sejourner/se-divertir">Se divertir</a>. Les autres photos de ces pages figurent dans la photothèque ci-dessus.</p>
  <div class="wrap"><table>
    <thead><tr><th>Visuel</th><th>Sujet</th><th>Auteur</th><th>Licence</th><th>Source</th></tr></thead>
    <tbody>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/haie-vive.webp" alt="Haie Vive, la nuit, à Cotonou" loading="lazy"></td>
      <td><strong>Haie Vive, la nuit, à Cotonou</strong><br><span class="file">File:Quartier haie vive Cotonou la nuit 19.jpg</span></td>
      <td>Tohinde</td>
      <td><span class="lic">CC BY 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Quartier_haie_vive_Cotonou_la_nuit_19.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/concert-musiciens.webp" alt="Musiciens béninois en concert" loading="lazy"></td>
      <td><strong>Musiciens béninois en concert</strong><br><span class="file">File:Musicien en concert traditionnel au Bénin 01.jpg</span></td>
      <td>Ksperentos</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Musicien_en_concert_traditionnel_au_B%C3%A9nin_01.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/musicien-tenue.webp" alt="Chanteur béninois sur scène" loading="lazy"></td>
      <td><strong>Chanteur béninois sur scène</strong><br><span class="file">File:Musicien avec parue traditionnelle au Bénin.jpg</span></td>
      <td>Ksperentos</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Musicien_avec_parue_traditionnelle_au_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/musicien-scene.webp" alt="Musicien béninois en concert" loading="lazy"></td>
      <td><strong>Musicien béninois en concert</strong><br><span class="file">File:Musicien en concert traditionnel au Bénin 02.jpg</span></td>
      <td>Ksperentos</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Musicien_en_concert_traditionnel_au_B%C3%A9nin_02.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/sofitel-marina.webp" alt="Le Sofitel Cotonou Marina" loading="lazy"></td>
      <td><strong>Le Sofitel Cotonou Marina</strong><br><span class="file">File:Sofitel Cotonou Marina Hôtel &amp; Spa.jpg</span></td>
      <td>Freed Armel</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Sofitel_Cotonou_Marina_H%C3%B4tel_%26_Spa.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/sofitel-benin.webp" alt="L’entrée du Sofitel Cotonou Marina" loading="lazy"></td>
      <td><strong>L’entrée du Sofitel Cotonou Marina</strong><br><span class="file">File:Sofitel Bénin 01.jpg</span></td>
      <td>Alex Ahdn</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Sofitel_B%C3%A9nin_01.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/songhai-boutique.webp" alt="Boutique du Centre Songhaï à Porto-Novo" loading="lazy"></td>
      <td><strong>Boutique du Centre Songhaï à Porto-Novo</strong><br><span class="file">File:Shop at Songhai Center Porto Novo Benin.JPG</span></td>
      <td>Sophie Graubert</td>
      <td><span class="lic">CC BY-SA 3.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Shop_at_Songhai_Center_Porto_Novo_Benin.JPG" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/songhai-cultures.webp" alt="Cultures sous serre au Centre Songhaï" loading="lazy"></td>
      <td><strong>Cultures sous serre au Centre Songhaï</strong><br><span class="file">File:Songhai farm (crop growing).jpg</span></td>
      <td>Lovelyn Obiakor</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Songhai_farm_%28crop_growing%29.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/lagune-mangrove.webp" alt="Lagune et mangrove près de Cotonou" loading="lazy"></td>
      <td><strong>Lagune et mangrove près de Cotonou</strong><br><span class="file">File:Lagune, mangrove et nuage.jpg</span></td>
      <td>Padonou Dotou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Lagune%2C_mangrove_et_nuage.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/institut-francais.webp" alt="L’Institut français du Bénin à Cotonou" loading="lazy"></td>
      <td><strong>L’Institut français du Bénin à Cotonou</strong><br><span class="file">File:Institut français du Bénin.jpg</span></td>
      <td>FiossifrejusduBénin</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Institut_fran%C3%A7ais_du_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/canalolympia-wologuede.webp" alt="La salle de Wologuèdè à Cotonou" loading="lazy"></td>
      <td><strong>La salle de Wologuèdè à Cotonou</strong><br><span class="file">File:Entré CanalOlympia Wologuèdé à Cotonou.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Entr%C3%A9_CanalOlympia_Wologu%C3%A8d%C3%A9_%C3%A0_Cotonou.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/taxi-moto-cotonou.webp" alt="Taxis-motos sur le boulevard Saint-Michel à Cotonou" loading="lazy"></td>
      <td><strong>Taxis-motos sur le boulevard Saint-Michel à Cotonou</strong><br><span class="file">File:Taxi moto et clients sur le boulevard Saint-Michel à Cotonou au Bénin.jpg</span></td>
      <td>Saliousoft</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Taxi_moto_et_clients_sur_le_boulevard_Saint-Michel_%C3%A0_Cotonou_au_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/taxis-cotonou.webp" alt="Taxis dans une rue de Cotonou" loading="lazy"></td>
      <td><strong>Taxis dans une rue de Cotonou</strong><br><span class="file">File:Les taxi voitures de Cotonou.jpg</span></td>
      <td>Rachad sanoussi</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Les_taxi_voitures_de_Cotonou.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/parc-auto-parakou.webp" alt="Bus au parc automobile de Parakou" loading="lazy"></td>
      <td><strong>Bus au parc automobile de Parakou</strong><br><span class="file">File:Parc automobile de Parakou.jpg</span></td>
      <td>Saliousoft</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Parc_automobile_de_Parakou.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/gare-akassato.webp" alt="La gare routière d’Akassato" loading="lazy"></td>
      <td><strong>La gare routière d’Akassato</strong><br><span class="file">File:Gare routière d&#x27;akassato.jpg</span></td>
      <td>Saliousoft</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Gare_routi%C3%A8re_d%27akassato.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/gare-bohicon.webp" alt="La gare routière de Bohicon" loading="lazy"></td>
      <td><strong>La gare routière de Bohicon</strong><br><span class="file">File:Gare routière de Bohicon.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Gare_routi%C3%A8re_de_Bohicon.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/dd-van-vip.webp" alt="Intérieur d’un van VIP Dahomey Discovery" loading="lazy"></td>
      <td><strong>Intérieur d’un van VIP Dahomey Discovery</strong><br><span class="file">Photo fournie par Dahomey Discovery, partenaire</span></td>
      <td>Dahomey Discovery</td>
      <td><span class="lic">Avec autorisation</span></td>
      <td><a href="https://dahomeydiscovery.com" target="_blank" rel="noopener noreferrer">Dahomey Discovery</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/dd-bus-50.webp" alt="Bus de 50 places Dahomey Discovery" loading="lazy"></td>
      <td><strong>Bus de 50 places Dahomey Discovery</strong><br><span class="file">Photo fournie par Dahomey Discovery, partenaire</span></td>
      <td>Dahomey Discovery</td>
      <td><span class="lic">Avec autorisation</span></td>
      <td><a href="https://dahomeydiscovery.com" target="_blank" rel="noopener noreferrer">Dahomey Discovery</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/palais-congres-cotonou.webp" alt="Palais des congrès de Cotonou" loading="lazy"></td>
      <td><strong>Palais des congrès de Cotonou</strong><br><span class="file">File:Palais des congrès Cotonou.jpg</span></td>
      <td>Yendifa</td>
      <td><span class="lic">CC BY 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Palais_des_congr%C3%A8s_Cotonou.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/hall-des-arts-cotonou.webp" alt="Hall des Arts, Loisirs et Sports de Cotonou" loading="lazy"></td>
      <td><strong>Hall des Arts, Loisirs et Sports de Cotonou</strong><br><span class="file">File:Hall des arts de Cotonou angle 0.jpg</span></td>
      <td>Victoire Chris</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Hall_des_arts_de_Cotonou_angle_0.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    </tbody>
  </table></div>

  <h2>Organisez : Se dépenser — 31 visuels</h2>
  <p>Photos du carnet d’adresses <a href="/sejourner/se-depenser">Se dépenser</a>. Les autres photos de cette page figurent dans la photothèque ci-dessus.</p>
  <div class="wrap"><table>
    <thead><tr><th>Visuel</th><th>Sujet</th><th>Auteur</th><th>Licence</th><th>Source</th></tr></thead>
    <tbody>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/stade-amitie.webp" alt="Le stade de l’Amitié à Kouhounou, Cotonou (fiche et bandeau de la page)" loading="lazy"></td>
      <td><strong>Le stade de l’Amitié à Kouhounou, Cotonou (fiche et bandeau de la page)</strong><br><span class="file">File:Stade de l'amitié de Kouhounou vue de loin (Cotonou).jpg</span></td>
      <td>Prudencio Bohoso</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Stade_de_l%27amiti%C3%A9_de_Kouhounou_vue_de_loin_(Cotonou).jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/foot-amical.webp" alt="Match de football amical" loading="lazy"></td>
      <td><strong>Match de football amical</strong><br><span class="file">File:Match de foot amical.jpg</span></td>
      <td>AGOUNDOTE Rolland patrick</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Match_de_foot_amical.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/basket-cotonou.webp" alt="Basket-ball à Cotonou" loading="lazy"></td>
      <td><strong>Basket-ball à Cotonou</strong><br><span class="file">File:Cotonou Basket ball contre.jpg</span></td>
      <td>Homo Anchorus</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Cotonou_Basket_ball_contre.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/plage-grand-popo-sport.webp" alt="Plage de Grand-Popo" loading="lazy"></td>
      <td><strong>Plage de Grand-Popo</strong><br><span class="file">File:Plage de Grand-Popo (2).jpg</span></td>
      <td>Ji-Elle</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Plage_de_Grand-Popo_(2).jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/pirogue-aheme.webp" alt="Pirogue sur le lac Ahémé à Possotomè" loading="lazy"></td>
      <td><strong>Pirogue sur le lac Ahémé à Possotomè</strong><br><span class="file">File:Pirogue sur le lac Ahémé à Possotomé.jpg</span></td>
      <td>Fawaz.tairou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Pirogue_sur_le_lac_Ah%C3%A9m%C3%A9_%C3%A0_Possotom%C3%A9.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/chaine-atacora.webp" alt="Vue panoramique de la chaîne de l’Atacora" loading="lazy"></td>
      <td><strong>Vue panoramique de la chaîne de l’Atacora</strong><br><span class="file">File:Vue panoramique de la chaîne de Atacora.jpg</span></td>
      <td>Abdoul-Azize BOUKARY</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Vue_panoramique_de_la_cha%C3%AEne_de_Atacora.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/golf-ouidah.webp" alt="Ouidah Golf Club" loading="lazy"></td>
      <td><strong>Ouidah Golf Club</strong><br><span class="file">File:Ouidah Golf Club - 2.jpg</span></td>
      <td>Fawaz.tairou</td>
      <td><span class="lic">CC BY 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Ouidah_Golf_Club_-_2.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/stade-charles-de-gaulle.webp" alt="Échauffement des joueurs au stade Charles-de-Gaulle, Porto-Novo" loading="lazy"></td>
      <td><strong>Échauffement des joueurs au stade Charles-de-Gaulle, Porto-Novo</strong><br><span class="file">File:Echauffement collectif des joueurs au Stade Charles de Daules Porto-Novo.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Echauffement_collectif_des_joueurs_au_Stade_Charles_de_Daules_Porto-Novo.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/tour-peloton.webp" alt="Grand Prix des Amazones, Tour cycliste du Bénin 2026" loading="lazy"></td>
      <td><strong>Grand Prix des Amazones, Tour cycliste du Bénin 2026</strong><br><span class="file">File:Grand prix des Amazones - Tour cycliste du Bénin 2026 242.jpg</span></td>
      <td>Fawaz.tairou</td>
      <td><span class="lic">CC BY 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Grand_prix_des_Amazones_-_Tour_cycliste_du_B%C3%A9nin_2026_242.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/bouche-du-roy.webp" alt="Barque à la Bouche du Roy sur le fleuve Mono, Grand-Popo" loading="lazy"></td>
      <td><strong>Barque à la Bouche du Roy sur le fleuve Mono, Grand-Popo</strong><br><span class="file">File:Barque motorisée à la bouche du Roy sur le fleuve Mono.jpg</span></td>
      <td>Minyimin</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Barque_motoris%C3%A9e_%C3%A0_la_bouche_du_Roy_sur_le_fleuve_Mono.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/cheval-plage.webp" alt="Cavalier sur une plage de Cotonou" loading="lazy"></td>
      <td><strong>Cavalier sur une plage de Cotonou</strong><br><span class="file">File:Le cheval du jeune homme.jpg</span></td>
      <td>Oloudare king</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Le_cheval_du_jeune_homme.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/golf-ouidah-parcours.webp" alt="Ouidah Golf Club (fiche Golf du Benin Marina Hotel)" loading="lazy"></td>
      <td><strong>Ouidah Golf Club (fiche Golf du Benin Marina Hotel)</strong><br><span class="file">File:Ouidah Golf Club - 3.jpg</span></td>
      <td>Fawaz.tairou</td>
      <td><span class="lic">CC BY 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Ouidah_Golf_Club_-_3.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/badminton-palais-sports.webp" alt="Badminton féminin au Palais des sports du stade Général Mathieu Kérékou" loading="lazy"></td>
      <td><strong>Badminton féminin au Palais des sports du stade Général Mathieu Kérékou</strong><br><span class="file">File:Badminton féminin au palais du sport de Général Mathieu KEREKOU.jpg</span></td>
      <td>Joelflorentinpereira</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Badminton_f%C3%A9minin_au_palais_du_sport_de_G%C3%A9n%C3%A9ral_Mathieu_KEREKOU.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/badminton-air.webp" alt="Double de badminton à Cotonou (fiches AirBadminton et pickleball)" loading="lazy"></td>
      <td><strong>Double de badminton à Cotonou (fiches AirBadminton et pickleball)</strong><br><span class="file">File:Le jeu de double au badminton.jpg</span></td>
      <td>Joelflorentinpereira</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Le_jeu_de_double_au_badminton.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/taekwondo-cotonou.webp" alt="Lancement de saison de la Fédération béninoise de taekwondo" loading="lazy"></td>
      <td><strong>Lancement de saison de la Fédération béninoise de taekwondo</strong><br><span class="file">File:Lancement saison TAEKWONDO Cotonou Bénin.jpg</span></td>
      <td>Mah3110</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Lancement_saison_TAEKWONDO_Cotonou_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/handball-cotonou.webp" alt="Match de handball à Cotonou" loading="lazy"></td>
      <td><strong>Match de handball à Cotonou</strong><br><span class="file">File:Cotonou Confrontation handball.jpg</span></td>
      <td>Homo Anchorus</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Cotonou_Confrontation_handball.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/fit-sofitel.webp" alt="Sofitel Cotonou Marina Hotel & Spa" loading="lazy"></td>
      <td><strong>Sofitel Cotonou Marina Hotel & Spa</strong><br><span class="file">Photo officielle de l’établissement</span></td>
      <td>Sofitel Cotonou Marina Hotel & Spa</td>
      <td><span class="lic">Avec autorisation</span></td>
      <td><a href="https://all.accor.com/hotel/B845/index.fr.shtml" target="_blank" rel="noopener noreferrer">Site officiel</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/fit-novotel.webp" alt="Novotel Cotonou Orisha" loading="lazy"></td>
      <td><strong>Novotel Cotonou Orisha</strong><br><span class="file">Photo officielle de l’établissement</span></td>
      <td>Novotel Cotonou Orisha</td>
      <td><span class="lic">Avec autorisation</span></td>
      <td><a href="https://all.accor.com/hotel/1826/index.fr.shtml" target="_blank" rel="noopener noreferrer">Site officiel</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/fit-azalai.webp" alt="Azalaï Hôtel Cotonou" loading="lazy"></td>
      <td><strong>Azalaï Hôtel Cotonou</strong><br><span class="file">Photo officielle de l’établissement</span></td>
      <td>Azalaï Hôtel Cotonou</td>
      <td><span class="lic">Avec autorisation</span></td>
      <td><a href="https://www.azalai.com/azalai-hotel-cotonou" target="_blank" rel="noopener noreferrer">Site officiel</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/fit-golden-tulip.webp" alt="Golden Tulip Le Diplomate Cotonou" loading="lazy"></td>
      <td><strong>Golden Tulip Le Diplomate Cotonou</strong><br><span class="file">Photo officielle de l’établissement</span></td>
      <td>Golden Tulip Le Diplomate Cotonou</td>
      <td><span class="lic">Avec autorisation</span></td>
      <td><a href="https://diplomate-cotonou.goldentulip.com/" target="_blank" rel="noopener noreferrer">Site officiel</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/fit-benin-royal.webp" alt="Benin Royal Hotel" loading="lazy"></td>
      <td><strong>Benin Royal Hotel</strong><br><span class="file">Photo officielle de l’établissement</span></td>
      <td>Benin Royal Hotel</td>
      <td><span class="lic">Avec autorisation</span></td>
      <td><a href="https://www.beninroyalhotel.com/" target="_blank" rel="noopener noreferrer">Site officiel</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/fit-chez-gero.webp" alt="Chez Géro, Fidjrossè" loading="lazy"></td>
      <td><strong>Chez Géro, Fidjrossè</strong><br><span class="file">Photo officielle de l’établissement</span></td>
      <td>Chez Géro, Fidjrossè</td>
      <td><span class="lic">Avec autorisation</span></td>
      <td><a href="https://chezgero.com/salle-de-sport" target="_blank" rel="noopener noreferrer">Site officiel</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/fit-flex.webp" alt="Flex Fitness" loading="lazy"></td>
      <td><strong>Flex Fitness</strong><br><span class="file">Photo officielle de l’établissement</span></td>
      <td>Flex Fitness</td>
      <td><span class="lic">Avec autorisation</span></td>
      <td><a href="https://www.facebook.com/flexfitnessfidjrosse" target="_blank" rel="noopener noreferrer">Site officiel</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/fit-lucodette.webp" alt="Lucodette Gym Club" loading="lazy"></td>
      <td><strong>Lucodette Gym Club</strong><br><span class="file">Photo officielle de l’établissement</span></td>
      <td>Lucodette Gym Club</td>
      <td><span class="lic">Avec autorisation</span></td>
      <td><a href="https://lucodettegym.com/" target="_blank" rel="noopener noreferrer">Site officiel</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/menu-se-depenser-stade-640x320.webp" alt="Séance de sport collective au stade de Cotonou (carte du menu « Se dépenser »)" loading="lazy"></td>
      <td><strong>Séance de sport collective au stade de Cotonou (carte du menu « Se dépenser »)</strong><br><span class="file">File:Sport collectif d'entretien en week end au Stade de Cotonou au Bénin.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Sport_collectif_d%27entretien_en_week_end_au_Stade_de_Cotonou_au_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/fitness-groupe.webp" alt="Séance de fitness collective (rubrique Salles de sport)" loading="lazy"></td>
      <td><strong>Séance de fitness collective (rubrique Salles de sport)</strong><br><span class="file">File:Un groupe de personne en pleine activité sportive.jpg</span></td>
      <td>Freed Armel</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Un_groupe_de_personne_en_pleine_activit%C3%A9_sportive.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/boxe-bandes.webp" alt="Combattant bandant ses mains (fiche MMA)" loading="lazy"></td>
      <td><strong>Combattant bandant ses mains (fiche MMA)</strong><br><span class="file">File:Lhomme au K.O.jpg</span></td>
      <td>Bienvenue Tognon</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Lhomme_au_K.O.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/tennis-amitie.webp" alt="Court au stade de l’Amitié (fiche pickleball)" loading="lazy"></td>
      <td><strong>Court au stade de l’Amitié (fiche pickleball)</strong><br><span class="file">File:Homme et sport au tennis au stade de l'amitié.jpg</span></td>
      <td>Davissilva846</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Homme_et_sport_au_tennis_au_stade_de_l%27amiti%C3%A9.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/tennis-club-amitie.webp" alt="Tennis club de l’Amitié (fiche Cotonou Padel Club)" loading="lazy"></td>
      <td><strong>Tennis club de l’Amitié (fiche Cotonou Padel Club)</strong><br><span class="file">File:Homme et sport du tennis au tennis club de l'amitié.jpg</span></td>
      <td>Davissilva846</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Homme_et_sport_du_tennis_au_tennis_club_de_l%27amiti%C3%A9.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/echauffement-stade.webp" alt="Échauffement au stade (fiche Marathon Be the Best)" loading="lazy"></td>
      <td><strong>Échauffement au stade (fiche Marathon Be the Best)</strong><br><span class="file">File:Un groupe de femme en pleine séance de sport.jpg</span></td>
      <td>Freed Armel</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Un_groupe_de_femme_en_pleine_s%C3%A9ance_de_sport.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/organisez/etirements-seniors.webp" alt="Séance de sport matinale (fiche Semi-marathon de Cotonou)" loading="lazy"></td>
      <td><strong>Séance de sport matinale (fiche Semi-marathon de Cotonou)</strong><br><span class="file">File:Séance de sport matinale.jpg</span></td>
      <td>Freed Armel</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:S%C3%A9ance_de_sport_matinale.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    </tbody>
  </table></div>

  <h2>Ambassades au Bénin — 13 visuels et 40 drapeaux</h2>
  <p>Photos de la page <a href="/ambassades-au-benin">Ambassades au Bénin</a>. Les drapeaux proviennent de Wikimedia Commons et relèvent du domaine public.</p>
  <div class="wrap"><table>
    <thead><tr><th>Visuel</th><th>Sujet</th><th>Auteur</th><th>Licence</th><th>Source</th></tr></thead>
    <tbody>
    <tr>
      <td class="thumb"><img src="/assets/img/ambassades/ambassades-hero-1920x480.webp" alt="Haie Vive, la nuit (bandeau de la page)" loading="lazy"></td>
      <td><strong>Haie Vive, la nuit (bandeau de la page)</strong><br><span class="file">File:Quartier haie vive Cotonou la nuit 23.jpg</span></td>
      <td>Tohinde</td>
      <td><span class="lic">CC BY 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Quartier_haie_vive_Cotonou_la_nuit_23.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/ambassades/quartier-haie-vive.webp" alt="Rue du quartier Les Cocotiers, la nuit" loading="lazy"></td>
      <td><strong>Rue du quartier Les Cocotiers, la nuit</strong><br><span class="file">File:Rue du quartier Les cocotiers de Cotonou la nuit 03.jpg</span></td>
      <td>Fawaz.tairou</td>
      <td><span class="lic">CC BY 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Rue_du_quartier_Les_cocotiers_de_Cotonou_la_nuit_03.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/ambassades/quartier-marina.webp" alt="Le boulevard de la Marina vu du ciel" loading="lazy"></td>
      <td><strong>Le boulevard de la Marina vu du ciel</strong><br><span class="file">File:Boulevard de la Marina.jpg</span></td>
      <td>Osia ZANNOU</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Boulevard_de_la_Marina.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/ambassades/quartier-jean-paul-ii.webp" alt="L’avenue Jean-Paul II pavoisée pour la fête de l’Indépendance" loading="lazy"></td>
      <td><strong>L’avenue Jean-Paul II pavoisée pour la fête de l’Indépendance</strong><br><span class="file">File:Célébration du 64e anniversaire de l'indépendance du Bénin en 2024 vue sur le boulevard Avenue Jean-Paul II à Cotonou 02.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:C%C3%A9l%C3%A9bration_du_64e_anniversaire_de_l%27ind%C3%A9pendance_du_B%C3%A9nin_en_2024_vue_sur_le_boulevard_Avenue_Jean-Paul_II_%C3%A0_Cotonou_02.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/ambassades/quartier-djomehountin.webp" alt="Vue sur le quartier de Cadjèhoun" loading="lazy"></td>
      <td><strong>Vue sur le quartier de Cadjèhoun</strong><br><span class="file">File:Vue panoramique quartier cadjéhoun-Cotonou au Bénin.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Vue_panoramique_quartier_cadj%C3%A9houn-Cotonou_au_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/ambassades/quartier-aeroport.webp" alt="L’aéroport international Cardinal-Bernardin-Gantin" loading="lazy"></td>
      <td><strong>L’aéroport international Cardinal-Bernardin-Gantin</strong><br><span class="file">File:Façade principale de l'aéroport international de Cotonou.jpg</span></td>
      <td>Fawaz.tairou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Fa%C3%A7ade_principale_de_l%27a%C3%A9roport_international_de_Cotonou.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/ambassades/quartier-ganhi.webp" alt="Le marché de Ganhi, avenue Clozel" loading="lazy"></td>
      <td><strong>Le marché de Ganhi, avenue Clozel</strong><br><span class="file">File:Marché Ganhi, avenue Clozel et rue de la Poste.jpg</span></td>
      <td>Alacoolwiki</td>
      <td><span class="lic">CC BY 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:March%C3%A9_Ganhi%2C_avenue_Clozel_et_rue_de_la_Poste.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/ambassades/quartier-zongo.webp" alt="Vue sur le quartier de Zongo" loading="lazy"></td>
      <td><strong>Vue sur le quartier de Zongo</strong><br><span class="file">File:Vue panoramique du quartier Zongo à Cotonou au Bénin.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Vue_panoramique_du_quartier_Zongo_%C3%A0_Cotonou_au_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/ambassades/chancellerie-france.webp" alt="L’entrée de l’ambassade de France" loading="lazy"></td>
      <td><strong>L’entrée de l’ambassade de France</strong><br><span class="file">File:Ambassade de France près du Bénin.jpg</span></td>
      <td>Charbel1719</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Ambassade_de_France_pr%C3%A8s_du_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/ambassades/chancellerie-niger.webp" alt="La chancellerie du Niger à Cotonou" loading="lazy"></td>
      <td><strong>La chancellerie du Niger à Cotonou</strong><br><span class="file">File:Cotonou - ambassade du Niger 20251006.jpg</span></td>
      <td>Pymouss</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Cotonou_-_ambassade_du_Niger_20251006.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/ambassades/residence-nigeria.webp" alt="« Nigeria House », la résidence de l’ambassadeur du Nigeria" loading="lazy"></td>
      <td><strong>« Nigeria House », la résidence de l’ambassadeur du Nigeria</strong><br><span class="file">File:Nigeria House Cotonou.jpg</span></td>
      <td>Dvermeirre</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Nigeria_House_Cotonou.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/ambassades/immeuble-mtn-canada.webp" alt="Le siège de MTN Bénin, qui accueille l’ambassade du Canada" loading="lazy"></td>
      <td><strong>Le siège de MTN Bénin, qui accueille l’ambassade du Canada</strong><br><span class="file">File:Vue partielle du siège du Mtn Bénin.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Vue_partielle_du_si%C3%A8ge_du_Mtn_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/ambassades/palais-de-la-marina.webp" alt="Le Palais de la Marina, siège de la présidence" loading="lazy"></td>
      <td><strong>Le Palais de la Marina, siège de la présidence</strong><br><span class="file">File:Palais de la Marina ou Présidence de la République du Bénin 01.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Palais_de_la_Marina_ou_Pr%C3%A9sidence_de_la_R%C3%A9publique_du_B%C3%A9nin_01.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    </tbody>
  </table></div>

  <h2>À propos — 1 visuel</h2>
  <p>Photo du héros de la page <a href="/a-propos">À propos</a>.</p>
  <div class="wrap"><table>
    <thead><tr><th>Visuel</th><th>Sujet</th><th>Auteur</th><th>Licence</th><th>Source</th></tr></thead>
    <tbody>
    <tr>
      <td class="thumb"><img src="/assets/img/apropos-porto-novo-640x320.webp" alt="La Grande Mosquée de Porto-Novo" loading="lazy"></td>
      <td><strong>La Grande Mosquée de Porto-Novo, architecture afro-brésilienne</strong><br><span class="file">File:Grande Mosquee Porto-Novo Benin Joseph Herve Ahissou.jpg</span></td>
      <td>Gbetongninougbo Joseph Hervé Ahissou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Grande_Mosquee_Porto-Novo_Benin_Joseph_Herve_Ahissou.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    </tbody>
  </table></div>

  <h2>Carte interactive — 29 visuels</h2>
  <p style="color:var(--muted);margin-top:0">Les vingt-neuf lieux repérés sur la carte du Bénin.</p>
  <div class="wrap"><table>
    <thead><tr><th>Visuel</th><th>Lieu</th><th>Auteur</th><th>Licence</th><th>Source</th></tr></thead>
    <tbody>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/abomey.webp" alt="Palais royaux d’Abomey" loading="lazy"></td>
      <td><strong>Palais royaux d’Abomey</strong><br><span class="file">Royal Palaces of Abomey-133471.jpg</span></td>
      <td>Karalyn Monteil</td>
      <td><span class="lic">CC BY-SA 3.0 igo</span></td>
      <td><a href="/assets/img/wikimedia/royal-palaces-of-abomey-133471.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/aeroport.webp" alt="Aéroport de Cotonou" loading="lazy"></td>
      <td><strong>Aéroport de Cotonou</strong><br><span class="file">Avion de la Royal Air Maroc à Cotonou 03.jpg</span></td>
      <td>Houss 2020</td>
      <td><span class="lic">CC0</span></td>
      <td><a href="/assets/img/wikimedia/avion-royal-air-maroc-cotonou.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/aheme.webp" alt="Lac Ahémé" loading="lazy"></td>
      <td><strong>Lac Ahémé</strong><br><span class="file">Lac aheme à Guezin.jpg</span></td>
      <td>Rachad sanoussi</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/lac-aheme-a-guezin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/allada.webp" alt="Allada" loading="lazy"></td>
      <td><strong>Allada</strong><br><span class="file">Divinite-vodun-legba-lac-sacre-awouto-allada-benin.jpg</span></td>
      <td>Netho639</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/divinite-vodun-legba-lac-sacre-awouto-allada-benin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/boukoumbe.webp" alt="Tata somba à Boukoumbé" loading="lazy"></td>
      <td><strong>Tata somba à Boukoumbé</strong><br><span class="file">Tata somba, la maison traditionnelle à étage.jpg</span></td>
      <td>Justin ABADJAYE</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/tata-somba-la-maison-traditionnelle-a-etage.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/cotonou.webp" alt="Esplanade de l’Amazone, Cotonou" loading="lazy"></td>
      <td><strong>Esplanade de l’Amazone, Cotonou</strong><br><span class="file">Lever de soleil sur l&#x27;Esplanade de l&#x27;amazone à Cotonou</span></td>
      <td>Fawaz.tairou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/lever-de-soleil-sur-l-esplanade-de-l-amazone-a-cotonou.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/dassa.webp" alt="Collines de Dassa-Zoumè" loading="lazy"></td>
      <td><strong>Collines de Dassa-Zoumè</strong><br><span class="file">Vue de Dassa depuis la colline de Kamaté.jpg</span></td>
      <td>Padonou Dotou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/vue-de-dassa-depuis-la-colline-de-kamate.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/djougou.webp" alt="Djougou" loading="lazy"></td>
      <td><strong>Djougou</strong><br><span class="file">Straßenbild djougou.JPG</span></td>
      <td>Gregor Rom</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/stra-enbild-djougou.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/dogbo.webp" alt="Dogbo" loading="lazy"></td>
      <td><strong>Dogbo</strong><br><span class="file">Salle d&#x27;accueil du site homme à queue à Dogbo (Bénin).jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/salle-d-accueil-du-site-homme-a-queue-a-dogbo-benin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/ganvie.webp" alt="Ganvié" loading="lazy"></td>
      <td><strong>Ganvié</strong><br><span class="file">The village of Ganvié on Lake Nokoué.jpg</span></td>
      <td>Dr. Ondřej Havelka (cestovatel)</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/the-village-of-ganvie-on-lake-nokoue.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/grand-popo.webp" alt="Embouchure du Mono, Grand-Popo" loading="lazy"></td>
      <td><strong>Embouchure du Mono, Grand-Popo</strong><br><span class="file">Mono river estuary in Avloh, Grand-Popo, Benin.jpg</span></td>
      <td>Kulttuurinavigaattori</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/mono-river-estuary-in-avloh-grand-popo-benin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/ketou.webp" alt="Kétou" loading="lazy"></td>
      <td><strong>Kétou</strong><br><span class="file">Gèlèdé masked dancer, Kétou, Benin.jpg</span></td>
      <td>Jonathanbwilson1</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/gelede-masked-dancer-ketou-benin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/kota.webp" alt="Chutes de Kota" loading="lazy"></td>
      <td><strong>Chutes de Kota</strong><br><span class="file">Baignade aux chutes de Kota.jpg</span></td>
      <td>Ji-Elle</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/baignade-aux-chutes-de-kota.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/lama.webp" alt="Forêt classée de la Lama" loading="lazy"></td>
      <td><strong>Forêt classée de la Lama</strong><br><span class="file">Natural forest of Lama in Benin.jpg</span></td>
      <td>Rolex2019</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/natural-forest-of-lama-in-benin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/malanville.webp" alt="Malanville" loading="lazy"></td>
      <td><strong>Malanville</strong><br><span class="file">On the edge from the Niger river, Malanville.jpg</span></td>
      <td>Banasylve</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/on-the-edge-from-the-niger-river-malanville.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/natitingou.webp" alt="Natitingou" loading="lazy"></td>
      <td><strong>Natitingou</strong><br><span class="file">Benin Natitingou.JPG</span></td>
      <td>Baliola</td>
      <td><span class="lic">CC BY-SA 3.0</span></td>
      <td><a href="/assets/img/wikimedia/benin-natitingou.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/nikki.webp" alt="Nikki" loading="lazy"></td>
      <td><strong>Nikki</strong><br><span class="file">Place publique pour la Gaani, Nikki, département du Borgou, Béni</span></td>
      <td>Saliousoft</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/place-publique-pour-la-gaani-nikki-departement-du-borgou-benin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/ouidah.webp" alt="Porte du Non-Retour, Ouidah" loading="lazy"></td>
      <td><strong>Porte du Non-Retour, Ouidah</strong><br><span class="file">Porte du non-retour au Benin.jpg</span></td>
      <td>Borisghost</td>
      <td><span class="lic">CC0</span></td>
      <td><a href="/assets/img/wikimedia/porte-du-non-retour-au-benin.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/parakou.webp" alt="Parakou" loading="lazy"></td>
      <td><strong>Parakou</strong><br><span class="file">ParakouMosque.jpg</span></td>
      <td>UXrocks</td>
      <td><span class="lic">CC BY 3.0</span></td>
      <td><a href="/assets/img/wikimedia/parakoumosque.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/parc-w.webp" alt="Parc national du W" loading="lazy"></td>
      <td><strong>Parc national du W</strong><br><span class="file">Mekrou river in W-National Park MS 6380.JPG</span></td>
      <td>Marco Schmidt</td>
      <td><span class="lic">CC BY-SA 3.0</span></td>
      <td><a href="/assets/img/wikimedia/mekrou-river-in-w-national-park-ms-6380.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/pendjari.webp" alt="Parc national de la Pendjari" loading="lazy"></td>
      <td><strong>Parc national de la Pendjari</strong><br><span class="file">Eléphants in Pendjari.jpg</span></td>
      <td>Farid AMADOU BAHLEMAN</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/elephants-in-pendjari.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/port.webp" alt="Port de Cotonou" loading="lazy"></td>
      <td><strong>Port de Cotonou</strong><br><span class="file">Port autonome de Cotonou vu de haut (1).jpg</span></td>
      <td>Fawaz.tairou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/port-autonome-de-cotonou-vu-de-haut-1.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/porto-novo.webp" alt="Porto-Novo" loading="lazy"></td>
      <td><strong>Porto-Novo</strong><br><span class="file">Grande Mosquée de Porto-Novo au Bénin 01.jpg</span></td>
      <td>Gildaskiki</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/grande-mosquee-de-porto-novo-au-benin-01.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/savalou.webp" alt="Savalou" loading="lazy"></td>
      <td><strong>Savalou</strong><br><span class="file">Monument à Savalou.jpg</span></td>
      <td>MahugnonCam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/monument-a-savalou.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/save.webp" alt="Savè" loading="lazy"></td>
      <td><strong>Savè</strong><br><span class="file">Les Collines de save .jpg</span></td>
      <td>OBA</td>
      <td><span class="lic">CC BY-SA 3.0</span></td>
      <td><a href="/assets/img/wikimedia/les-collines-de-save.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/taneka.webp" alt="Pays Tanéka" loading="lazy"></td>
      <td><strong>Pays Tanéka</strong><br><span class="file">L&#x27;entrée du village Tanéka Béri 1.jpg</span></td>
      <td>Aimeabibis</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/l-entree-du-village-taneka-beri-1.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/tanguieta.webp" alt="Tanguiéta" loading="lazy"></td>
      <td><strong>Tanguiéta</strong><br><span class="file">Entrée de la ville de Tanguiéta.jpg</span></td>
      <td>Barke11</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/entree-de-la-ville-de-tanguieta.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/tanougou.webp" alt="Chutes de Tanougou" loading="lazy"></td>
      <td><strong>Chutes de Tanougou</strong><br><span class="file">Chutes de Tanougou (2).jpg</span></td>
      <td>Ji-Elle</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/chutes-de-tanougou-2.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/atlas-photos/tchaourou.webp" alt="Tchaourou" loading="lazy"></td>
      <td><strong>Tchaourou</strong><br><span class="file">Scène de marché, commune de Tchaourou 01.jpg</span></td>
      <td>Saliousoft</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="/assets/img/wikimedia/scene-de-marche-commune-de-tchaourou-01.webp" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/faune-varan-du-nil.webp" alt="Varan du Nil" loading="lazy"></td>
      <td><strong>Varan du Nil</strong><br><span class="file">File:Nile monitor (Varanus niloticus) 2.jpg</span></td>
      <td>Charles J. Sharp</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Nile_monitor_%28Varanus_niloticus%29_2.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/collines-marche-de-dassa.webp" alt="Le marché de Dassa-Zoumè" loading="lazy"></td>
      <td><strong>Le marché de Dassa-Zoumè</strong><br><span class="file">File:Marché de Dassa.jpg</span></td>
      <td>FaauBenin</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:March%C3%A9_de_Dassa.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/plateau-foret-de-la-lama.webp" alt="La forêt dense de la Lama" loading="lazy"></td>
      <td><strong>La forêt dense de la Lama</strong><br><span class="file">File:Forêt dense semi-décidue de la Lama.jpg</span></td>
      <td>Gloria SOSSA</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:For%C3%AAt_dense_semi-d%C3%A9cidue_de_la_Lama.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/plateau-singe-a-ventre-rouge.webp" alt="Singe à ventre rouge" loading="lazy"></td>
      <td><strong>Singe à ventre rouge</strong><br><span class="file">File:Cercopithecus erythrogaster.jpg</span></td>
      <td>KAKPO Sunday Berlioz</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Cercopithecus_erythrogaster.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/cote-salines-de-djegbadji.webp" alt="Djègbadji, entre lagune et mer, à Ouidah" loading="lazy"></td>
      <td><strong>Djègbadji, entre lagune et mer, à Ouidah</strong><br><span class="file">File:Djègbadji.jpg</span></td>
      <td>Padonou Dotou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Dj%C3%A8gbadji.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/cuisine-pate-noire-telibo.webp" alt="Pâte noire (télibo) et légumes" loading="lazy"></td>
      <td><strong>Pâte noire (télibo) et légumes</strong><br><span class="file">File:Plate de Pate noire au légumes au Benin.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Plate_de_Pate_noire_au_l%C3%A9gumes_au_Benin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/cuisine-wagassi.webp" alt="Le wagassi, fromage de lait peul" loading="lazy"></td>
      <td><strong>Le wagassi, fromage de lait peul</strong><br><span class="file">File:Fromage de lait wagassi 03.jpg</span></td>
      <td>Fhadel ALOU</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Fromage_de_lait_wagassi_03.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/cuisine-poisson-braise-et-piron.webp" alt="Poisson braisé et piron" loading="lazy"></td>
      <td><strong>Poisson braisé et piron</strong><br><span class="file">File:Plat de piron avec bar braisé.jpg</span></td>
      <td>Chado07</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Plat_de_piron_avec_bar_brais%C3%A9.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/collines-grotte-mariale-dassa.webp" alt="La grotte mariale de Dassa-Zoumè" loading="lazy"></td>
      <td><strong>La grotte mariale de Dassa-Zoumè</strong><br><span class="file">File:Grotte-Mariale-Dassa.jpg</span></td>
      <td>SMKMAYER</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Grotte-Mariale-Dassa.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/collines-recolte-igname-savalou.webp" alt="Récolte d’igname à Savalou" loading="lazy"></td>
      <td><strong>Récolte d’igname à Savalou</strong><br><span class="file">File:Récoltes d'igname à Savalou au Bénin.png</span></td>
      <td>Vital aimavo</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:R%C3%A9coltes_d%27igname_%C3%A0_Savalou_au_B%C3%A9nin.png" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/bdr-estuaire-du-mono-a-avloh.webp" alt="L’estuaire du Mono à Avloh, Grand-Popo" loading="lazy"></td>
      <td><strong>L’estuaire du Mono à Avloh, Grand-Popo</strong><br><span class="file">File:Mono river estuary in Avloh, Grand-Popo, Benin.jpg</span></td>
      <td>Kulttuurinavigaattori</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Mono_river_estuary_in_Avloh%2C_Grand-Popo%2C_Benin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/bdr-barque-sur-le-mono.webp" alt="Une barque sur le Mono, près de la Bouche du Roy" loading="lazy"></td>
      <td><strong>Une barque sur le Mono, près de la Bouche du Roy</strong><br><span class="file">File:Barque motorisée à la bouche du Roy sur le fleuve Mono.jpg</span></td>
      <td>Minyimin</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Barque_motoris%C3%A9e_%C3%A0_la_bouche_du_Roy_sur_le_fleuve_Mono.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/bdr-pecheur-a-l-epervier.webp" alt="Pêche à l’épervier à l’embouchure du Mono" loading="lazy"></td>
      <td><strong>Pêche à l’épervier à l’embouchure du Mono</strong><br><span class="file">File:Casting the net.jpg</span></td>
      <td>Kulttuurinavigaattori</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Casting_the_net.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/bdr-jonc-au-sechage.webp" alt="Jonc disposé en éventail pour sécher" loading="lazy"></td>
      <td><strong>Jonc disposé en éventail pour sécher</strong><br><span class="file">File:Jonc disposé en éventail pour séchage.jpg</span></td>
      <td>Padonou Dotou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Jonc_dispos%C3%A9_en_%C3%A9ventail_pour_s%C3%A9chage.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/bdr-tortue-marine.webp" alt="Une tortue marine" loading="lazy"></td>
      <td><strong>Une tortue marine</strong><br><span class="file">File:Tortue de mer.jpg</span></td>
      <td>Sunday Berlioz KAKPO</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Tortue_de_mer.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/bdr-fumage-du-poisson.webp" alt="Unité de fumage du poisson" loading="lazy"></td>
      <td><strong>Unité de fumage du poisson</strong><br><span class="file">File:Unité de fumage de poisson.jpg</span></td>
      <td>Jolyane01</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Unit%C3%A9_de_fumage_de_poisson.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/wikimedia/bdr-lever-du-soleil-a-l-embouchure.webp" alt="Lever du soleil à l’embouchure de la Bouche du Roy" loading="lazy"></td>
      <td><strong>Lever du soleil à l’embouchure de la Bouche du Roy</strong><br><span class="file">File:Sunrise à l'embouchure de la Bouche du Roy.jpg</span></td>
      <td>Padonou Dotou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Sunrise_%C3%A0_l%27embouchure_de_la_Bouche_du_Roy.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-que-voir-itineraire-960x720.webp" alt="Début de la route des pêches, entre Cotonou et Ouidah" loading="lazy"></td>
      <td><strong>Début de la route des pêches, entre Cotonou et Ouidah</strong><br><span class="file">File:Début de la route des pêches.jpg</span></td>
      <td>Aurelefreddy</td>
      <td><span class="lic">CC0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:D%C3%A9but_de_la_route_des_p%C3%AAches.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-que-voir-quand-960x720.webp" alt="Antilopes et oiseaux autour d’un point d’eau du parc de la Pendjari en saison sèche" loading="lazy"></td>
      <td><strong>Antilopes et oiseaux autour d’un point d’eau du parc de la Pendjari en saison sèche</strong><br><span class="file">File:Pendjari kuhantilopen.JPG</span></td>
      <td>Gregor Rom</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Pendjari_kuhantilopen.JPG" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-cotonou-journee-960x720.webp" alt="Lever de soleil sur l’esplanade de l’Amazone à Cotonou" loading="lazy"></td>
      <td><strong>Lever de soleil sur l’esplanade de l’Amazone à Cotonou</strong><br><span class="file">File:Lever de soleil sur l&#x27;Esplanade de l&#x27;amazone à Cotonou.jpg</span></td>
      <td>Fawaz.tairou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Lever_de_soleil_sur_l&#x27;Esplanade_de_l&#x27;amazone_%C3%A0_Cotonou.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-cotonou-sortir-960x720.webp" alt="Le quartier de Haie Vive à Cotonou, la nuit" loading="lazy"></td>
      <td><strong>Le quartier de Haie Vive à Cotonou, la nuit</strong><br><span class="file">File:Quartier haie vive Cotonou la nuit 35.jpg</span></td>
      <td>Tohinde</td>
      <td><span class="lic">CC BY 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Quartier_haie_vive_Cotonou_la_nuit_35.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-cotonou-pratique-960x720.webp" alt="Zémidjans et passagers sur le boulevard Saint-Michel à Cotonou" loading="lazy"></td>
      <td><strong>Zémidjans et passagers sur le boulevard Saint-Michel à Cotonou</strong><br><span class="file">File:Taxi moto et clients sur le boulevard Saint-Michel à Cotonou au Bénin.jpg</span></td>
      <td>Saliousoft</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Taxi_moto_et_clients_sur_le_boulevard_Saint-Michel_%C3%A0_Cotonou_au_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-cotonou-capitale-960x720.webp" alt="L’Assemblée nationale du Bénin à Porto-Novo" loading="lazy"></td>
      <td><strong>L’Assemblée nationale du Bénin à Porto-Novo</strong><br><span class="file">File:Assemblée Nationale du Bénin.jpg</span></td>
      <td>Ksperentos</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Assembl%C3%A9e_Nationale_du_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-cotonou-dormir-960x720.webp" alt="Un grand hôtel du quartier de la Marina à Cotonou" loading="lazy"></td>
      <td><strong>Un grand hôtel du quartier de la Marina à Cotonou</strong><br><span class="file">File:Sofitel Cotonou Marina Hôtel &amp; Spa.jpg</span></td>
      <td>Freed Armel</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Sofitel_Cotonou_Marina_H%C3%B4tel_%26_Spa.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-cotonou-quand-960x720.webp" alt="Promeneurs sur la plage de Fidjrossè à Cotonou" loading="lazy"></td>
      <td><strong>Promeneurs sur la plage de Fidjrossè à Cotonou</strong><br><span class="file">File:Petites foulées à la plage de Fidjrossè Cotonou Bénin.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Petites_foul%C3%A9es_%C3%A0_la_plage_de_Fidjross%C3%A8_Cotonou_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-cotonou-securite-960x720.webp" alt="Une avenue du centre de Cotonou" loading="lazy"></td>
      <td><strong>Une avenue du centre de Cotonou</strong><br><span class="file">File:Rue de cotonou 3.JPG</span></td>
      <td>Grind24</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Rue_de_cotonou_3.JPG" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-budget-tableau-960x720.webp" alt="Vue sur le marché Dantokpa à Cotonou" loading="lazy"></td>
      <td><strong>Vue sur le marché Dantokpa à Cotonou</strong><br><span class="file">File:Vue panoramique marché Dantokpa au Bénin.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Vue_panoramique_march%C3%A9_Dantokpa_au_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-budget-jour-960x720.webp" alt="Un plat de la cuisine béninoise" loading="lazy"></td>
      <td><strong>Un plat de la cuisine béninoise</strong><br><span class="file">File:Arts culinaire du Bénin - Les plats de la cuisine béninoise 16.jpg</span></td>
      <td>Saliousoft</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Arts_culinaire_du_B%C3%A9nin_-_Les_plats_de_la_cuisine_b%C3%A9ninoise_16.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-budget-semaine-960x720.webp" alt="Façade de l’aéroport international Cardinal Bernardin Gantin à Cotonou" loading="lazy"></td>
      <td><strong>Façade de l’aéroport international Cardinal Bernardin Gantin à Cotonou</strong><br><span class="file">File:Façade principale de l&#x27;aéroport international de Cotonou.jpg</span></td>
      <td>Fawaz.tairou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Fa%C3%A7ade_principale_de_l&#x27;a%C3%A9roport_international_de_Cotonou.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-budget-economiser-960x720.webp" alt="Préparation du gari, une base de la cuisine du quotidien au Bénin" loading="lazy"></td>
      <td><strong>Préparation du gari, une base de la cuisine du quotidien au Bénin</strong><br><span class="file">File:Benin - Gari photo 3.jpg</span></td>
      <td>Abby Wendle</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Benin_-_Gari_photo_3.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-budget-payer-960x720.webp" alt="Le marché Zobé à Ouidah" loading="lazy"></td>
      <td><strong>Le marché Zobé à Ouidah</strong><br><span class="file">File:Ouidah-Marché Zobé.jpg</span></td>
      <td>Ji-Elle</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Ouidah-March%C3%A9_Zob%C3%A9.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-budget-transport-960x720.webp" alt="Taxi-brousse sur une piste du nord du Bénin" loading="lazy"></td>
      <td><strong>Taxi-brousse sur une piste du nord du Bénin</strong><br><span class="file">File:Taxi brousse sur une piste au nord du Bénin.jpg</span></td>
      <td>Fawaz.tairou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Taxi_brousse_sur_une_piste_au_nord_du_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-budget-avant-960x720.webp" alt="Le parvis de l’aéroport international de Cotonou" loading="lazy"></td>
      <td><strong>Le parvis de l’aéroport international de Cotonou</strong><br><span class="file">File:Aéroport international cardinal Bernardin Gantin de Cotonou.jpg</span></td>
      <td>Fawaz.tairou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:A%C3%A9roport_international_cardinal_Bernardin_Gantin_de_Cotonou.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-budget-pourboire-960x720.webp" alt="Une piroguière à Ganvié, sur le lac Nokoué" loading="lazy"></td>
      <td><strong>Une piroguière à Ganvié, sur le lac Nokoué</strong><br><span class="file">File:Femme conduisant pirogue à Ganvié au Bénin.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Femme_conduisant_pirogue_%C3%A0_Ganvi%C3%A9_au_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-racines-pourquoi-960x720.webp" alt="La Porte du Non-Retour à Ouidah" loading="lazy"></td>
      <td><strong>La Porte du Non-Retour à Ouidah</strong><br><span class="file">File:Porte du non retour.jpg</span></td>
      <td>Geraud93</td>
      <td><span class="lic">CC0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Porte_du_non_retour.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-racines-etapes-960x720.webp" alt="Un bâtiment des palais royaux d’Abomey" loading="lazy"></td>
      <td><strong>Un bâtiment des palais royaux d’Abomey</strong><br><span class="file">File:Royal Palaces of Abomey-133470.jpg</span></td>
      <td>Karalyn Monteil</td>
      <td><span class="lic">CC BY-SA 3.0 IGO</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Royal_Palaces_of_Abomey-133470.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-racines-nationalite-960x720.webp" alt="Le mémorial du Grand Jubilé de l’an 2000 sur la plage de Ouidah" loading="lazy"></td>
      <td><strong>Le mémorial du Grand Jubilé de l’an 2000 sur la plage de Ouidah</strong><br><span class="file">File:Ouidah-Mémorial du Grand Jubilé de l&#x27;an 2000 (2).jpg</span></td>
      <td>Ji-Elle</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Ouidah-M%C3%A9morial_du_Grand_Jubil%C3%A9_de_l&#x27;an_2000_(2).jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-racines-preparer-960x720.webp" alt="La place Chacha à Ouidah, départ de la Route de l’Esclave" loading="lazy"></td>
      <td><strong>La place Chacha à Ouidah, départ de la Route de l’Esclave</strong><br><span class="file">File:Marché des esclaves.jpg</span></td>
      <td>Gbehlon</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:March%C3%A9_des_esclaves.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-racines-origines-960x720.webp" alt="Le mémorial de Zoungbodji, sur la Route de l’Esclave" loading="lazy"></td>
      <td><strong>Le mémorial de Zoungbodji, sur la Route de l’Esclave</strong><br><span class="file">File:20170319-2017 A630521 (32908036463).jpg</span></td>
      <td>Dan Sloan</td>
      <td><span class="lic">CC BY-SA 2.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:20170319-2017_A630521_(32908036463).jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-racines-quand-960x720.webp" alt="Revenants egungun dans l’arène des Vodun Days à Ouidah" loading="lazy"></td>
      <td><strong>Revenants egungun dans l’arène des Vodun Days à Ouidah</strong><br><span class="file">File:Vodun Days - Arène de Ouidah.jpg</span></td>
      <td>Eureka9090</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Vodun_Days_-_Ar%C3%A8ne_de_Ouidah.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-parakou-palais-960x720.webp" alt="Le palais royal de Kobourou à Parakou" loading="lazy"></td>
      <td><strong>Le palais royal de Kobourou à Parakou</strong><br><span class="file">File:Palais Royal de Kobourou à Parakou.jpg</span><br><span class="file">Aussi en bannière et vignette de la page</span></td>
      <td>Africasounvi</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Palais_Royal_de_Kobourou_%C3%A0_Parakou.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-parakou-hero-960x720.webp" alt="Le carrefour du centre de Parakou" loading="lazy"></td>
      <td><strong>Le carrefour du centre de Parakou</strong><br><span class="file">File:Parakou2.jpg</span><br><span class="file">Aussi en bannière et vignette de la page</span></td>
      <td>UXrocks</td>
      <td><span class="lic">CC BY 3.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Parakou2.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-parakou-zongo-960x720.webp" alt="Le marché et la mosquée Zongo de Parakou" loading="lazy"></td>
      <td><strong>Le marché et la mosquée Zongo de Parakou</strong><br><span class="file">File:Marché Zongo et Mosquée Zongo de Parakou.jpg</span></td>
      <td>Aboudouraman</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:March%C3%A9_Zongo_et_Mosqu%C3%A9e_Zongo_de_Parakou.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-djougou-hero-960x720.webp" alt="Cases rondes au village taneka de Béri" loading="lazy"></td>
      <td><strong>Cases rondes au village taneka de Béri</strong><br><span class="file">File:Village Tanéka Béri 03.jpg</span><br><span class="file">Aussi en bannière et vignette de la page</span></td>
      <td>Aimeabibis</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Village_Tan%C3%A9ka_B%C3%A9ri_03.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-djougou-marche-960x720.webp" alt="Le marché de Partago, région de Djougou" loading="lazy"></td>
      <td><strong>Le marché de Partago, région de Djougou</strong><br><span class="file">File:Marché de Partago au bénin.jpg</span></td>
      <td>Aimeabibis</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:March%C3%A9_de_Partago_au_b%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-djougou-rue-960x720.webp" alt="Une avenue de Djougou" loading="lazy"></td>
      <td><strong>Une avenue de Djougou</strong><br><span class="file">File:Straßenbild djougou.JPG</span></td>
      <td>Gregor Rom</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Stra%C3%9Fenbild_djougou.JPG" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-natitingou-hero-960x720.webp" alt="Natitingou au pied des collines" loading="lazy"></td>
      <td><strong>Natitingou au pied des collines</strong><br><span class="file">File:Benin Natitingou.JPG</span><br><span class="file">Aussi en bannière et vignette de la page</span></td>
      <td>Baliola</td>
      <td><span class="lic">CC BY-SA 3.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Benin_Natitingou.JPG" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-natitingou-musee-960x720.webp" alt="L’entrée du musée régional de Natitingou" loading="lazy"></td>
      <td><strong>L’entrée du musée régional de Natitingou</strong><br><span class="file">File:Musée Régional Natitingou.jpg</span></td>
      <td>Farid AMADOU BAHLEMAN</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Mus%C3%A9e_R%C3%A9gional_Natitingou.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-natitingou-kaba-960x720.webp" alt="La statue de Kaba à Natitingou" loading="lazy"></td>
      <td><strong>La statue de Kaba à Natitingou</strong><br><span class="file">File:Vue de face de la statue de KABA de Natitingou 01.jpg</span></td>
      <td>Barke11</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Vue_de_face_de_la_statue_de_KABA_de_Natitingou_01.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-aheme-hero-960x720.webp" alt="Un pêcheur en pirogue sur le lac Ahémé, près de Guézin" loading="lazy"></td>
      <td><strong>Un pêcheur en pirogue sur le lac Ahémé, près de Guézin</strong><br><span class="file">File:Lac aheme à Guezin.jpg</span><br><span class="file">Aussi en bannière et vignette de la page</span></td>
      <td>Rachad sanoussi</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Lac_aheme_%C3%A0_Guezin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-aheme-pirogues-960x720.webp" alt="Pirogues sur la rive du lac Ahémé" loading="lazy"></td>
      <td><strong>Pirogues sur la rive du lac Ahémé</strong><br><span class="file">File:Pirogues garées en bordure du Lac Ahémé..jpg</span></td>
      <td>Magnificat.229</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Pirogues_gar%C3%A9es_en_bordure_du_Lac_Ah%C3%A9m%C3%A9..jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-aheme-source-960x720.webp" alt="La source thermale de Possotomè" loading="lazy"></td>
      <td><strong>La source thermale de Possotomè</strong><br><span class="file">File:Source thermale de Possotomè.jpg</span></td>
      <td>Rachad sanoussi</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Source_thermale_de_Possotom%C3%A8.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-aheme-pecheurs-960x720.webp" alt="Pêcheurs à Gbakpodji, sur le lac Ahémé" loading="lazy"></td>
      <td><strong>Pêcheurs à Gbakpodji, sur le lac Ahémé</strong><br><span class="file">File:Pêcheurs à Gbakpodji au Bénin.jpg</span></td>
      <td>Mah3110</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:P%C3%AAcheurs_%C3%A0_Gbakpodji_au_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-dassa-hero-960x720.webp" alt="Dassa-Zoumè vue depuis la colline de Kamaté" loading="lazy"></td>
      <td><strong>Dassa-Zoumè vue depuis la colline de Kamaté</strong><br><span class="file">File:Vue de Dassa depuis la colline de Kamaté.jpg</span><br><span class="file">Aussi en bannière et vignette de la page</span></td>
      <td>Padonou Dotou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Vue_de_Dassa_depuis_la_colline_de_Kamat%C3%A9.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-dassa-collines-960x720.webp" alt="Les collines de Dassa" loading="lazy"></td>
      <td><strong>Les collines de Dassa</strong><br><span class="file">File:Collines de Dassa.jpg</span></td>
      <td>Rachad sanoussi</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Collines_de_Dassa.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-dassa-calvaire-960x720.webp" alt="Le calvaire de Dassa-Zoumè" loading="lazy"></td>
      <td><strong>Le calvaire de Dassa-Zoumè</strong><br><span class="file">File:Cérémonie au calvaire de Dassa-Zoumé (1).jpg</span></td>
      <td>Ji-Elle</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:C%C3%A9r%C3%A9monie_au_calvaire_de_Dassa-Zoum%C3%A9_%281%29.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-iti-popo-960x720.webp" alt="La plage de Grand-Popo" loading="lazy"></td>
      <td><strong>La plage de Grand-Popo</strong><br><span class="file">File:Plage de Grand-Popo (4).jpg</span></td>
      <td>Ji-Elle</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Plage_de_Grand-Popo_%284%29.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-iti-tata-960x720.webp" alt="Une tata somba à étage" loading="lazy"></td>
      <td><strong>Une tata somba à étage</strong><br><span class="file">File:Tata somba, la maison traditionnelle à étage.jpg</span></td>
      <td>Justin ABADJAYE</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Tata_somba%2C_la_maison_traditionnelle_%C3%A0_%C3%A9tage.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-iti-kota-960x720.webp" alt="Les chutes de Kota" loading="lazy"></td>
      <td><strong>Les chutes de Kota</strong><br><span class="file">File:Chutes de Kota (1).jpg</span></td>
      <td>Ji-Elle</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Chutes_de_Kota_%281%29.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-le-benin-est-il-sur-640x480.webp" alt="Le Bénin est-il un pays sûr pour les touristes ?" loading="lazy"></td>
      <td><strong>Le Bénin est-il un pays sûr pour les touristes ?</strong><br><span class="file">Vue panoramique quartier cadjéhoun-Cotonou au Bénin 1.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Vue_panoramique_quartier_cadj%C3%A9houn-Cotonou_au_B%C3%A9nin_1.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-cout-voyage-une-semaine-640x480.webp" alt="Combien coûte une semaine de voyage au Bénin ?" loading="lazy"></td>
      <td><strong>Combien coûte une semaine de voyage au Bénin ?</strong><br><span class="file">Marché Dantokpa 1.jpg</span></td>
      <td>Alacoolwiki</td>
      <td><span class="lic">CC BY 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:March%C3%A9_Dantokpa_1.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-meilleur-moment-pour-visiter-640x480.webp" alt="Quel est le meilleur moment pour visiter le Bénin ?" loading="lazy"></td>
      <td><strong>Quel est le meilleur moment pour visiter le Bénin ?</strong><br><span class="file">Coucher de soleil sur le parc national de la Pendjari (Bénin).jpg</span></td>
      <td>Fawaz.tairou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Coucher_de_soleil_sur_le_parc_national_de_la_Pendjari_(B%C3%A9nin).jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-obtenir-visa-rapidement-640x480.webp" alt="Visa pour le Bénin : comment l’obtenir rapidement" loading="lazy"></td>
      <td><strong>Visa pour le Bénin : comment l’obtenir rapidement</strong><br><span class="file">Aeroport International Cardinal Bernardin Gantin, Cotonou, Bénin Jan 10, 2020 09-22-41 AM.jpeg</span></td>
      <td>Fawaz.tairou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Aeroport_International_Cardinal_Bernardin_Gantin,_Cotonou,_B%C3%A9nin_Jan_10,_2020_09-22-41_AM.jpeg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-guide-obligatoire-640x480.webp" alt="Faut-il obligatoirement un guide au Bénin ?" loading="lazy"></td>
      <td><strong>Faut-il obligatoirement un guide au Bénin ?</strong><br><span class="file">Fort Portugais Ouidah Benin.jpg</span></td>
      <td>Rachad sanoussi</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Fort_Portugais_Ouidah_Benin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-itineraire-10-jours-premier-voyage-640x480.webp" alt="Premier voyage au Bénin : l’itinéraire de 10 jours" loading="lazy"></td>
      <td><strong>Premier voyage au Bénin : l’itinéraire de 10 jours</strong><br><span class="file">Route des pêche Bénin Togbin.jpg</span></td>
      <td>Fulgeda1</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Route_des_p%C3%AAche_B%C3%A9nin_Togbin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-vaccins-obligatoires-640x480.webp" alt="Quels vaccins sont obligatoires pour le Bénin ?" loading="lazy"></td>
      <td><strong>Quels vaccins sont obligatoires pour le Bénin ?</strong><br><span class="file">Pharmacie la concorde à cocotomey au Bénin.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Pharmacie_la_concorde_%C3%A0_cocotomey_au_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-louer-une-voiture-640x480.webp" alt="Louer une voiture et conduire soi-même au Bénin ?" loading="lazy"></td>
      <td><strong>Louer une voiture et conduire soi-même au Bénin ?</strong><br><span class="file">Bornes kilométriques, département du Borgou, Bénin 06.jpg</span></td>
      <td>Saliousoft</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Bornes_kilom%C3%A9triques,_d%C3%A9partement_du_Borgou,_B%C3%A9nin_06.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-ganvie-meilleur-moment-et-prix-640x480.webp" alt="Ganvié : quand y aller et comment payer le juste prix" loading="lazy"></td>
      <td><strong>Ganvié : quand y aller et comment payer le juste prix</strong><br><span class="file">Femme conduisant pirogue à Ganvié au Bénin.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Femme_conduisant_pirogue_%C3%A0_Ganvi%C3%A9_au_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-que-voir-a-ouidah-640x480.webp" alt="Que voir et que faire absolument à Ouidah ?" loading="lazy"></td>
      <td><strong>Que voir et que faire absolument à Ouidah ?</strong><br><span class="file">Porte du non-retour au Benin.jpg</span></td>
      <td>Borisghost</td>
      <td><span class="lic">CC0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Porte_du_non-retour_au_Benin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-combien-de-jours-tour-du-benin-640x480.webp" alt="Combien de jours pour faire le tour du Bénin ?" loading="lazy"></td>
      <td><strong>Combien de jours pour faire le tour du Bénin ?</strong><br><span class="file">Benin Natitingou.JPG</span></td>
      <td>Baliola</td>
      <td><span class="lic">CC BY-SA 3.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Benin_Natitingou.JPG" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-budget-par-jour-repas-logement-640x480.webp" alt="Budget par jour au Bénin : repas et logement" loading="lazy"></td>
      <td><strong>Budget par jour au Bénin : repas et logement</strong><br><span class="file">Amiwô accompagné de poisson frit.jpg</span></td>
      <td>Aimeabibis</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Amiw%C3%B4_accompagn%C3%A9_de_poisson_frit.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-pendjari-ouvert-et-securise-640x480.webp" alt="Le parc de la Pendjari est-il ouvert et sécurisé ?" loading="lazy"></td>
      <td><strong>Le parc de la Pendjari est-il ouvert et sécurisé ?</strong><br><span class="file">Parc national de la Pendjari.JPG</span></td>
      <td>Fawaz.tairou</td>
      <td><span class="lic">CC BY-SA 3.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Parc_national_de_la_Pendjari.JPG" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-voyager-seule-femme-640x480.webp" alt="Voyager seule au Bénin quand on est une femme" loading="lazy"></td>
      <td><strong>Voyager seule au Bénin quand on est une femme</strong><br><span class="file">Plage de Grand-Popo (2).jpg</span></td>
      <td>Ji-Elle</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Plage_de_Grand-Popo_(2).jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-carte-sim-cotonou-640x480.webp" alt="Carte SIM au Bénin : l’acheter à l’arrivée à Cotonou" loading="lazy"></td>
      <td><strong>Carte SIM au Bénin : l’acheter à l’arrivée à Cotonou</strong><br><span class="file">Siège Social de MTN Bénin.jpg</span></td>
      <td>Charbel1719</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Si%C3%A8ge_Social_de_MTN_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-payer-especes-ou-carte-640x480.webp" alt="Payer au Bénin : espèces ou carte bancaire ?" loading="lazy"></td>
      <td><strong>Payer au Bénin : espèces ou carte bancaire ?</strong><br><span class="file">BilletBCEAO.jpg</span></td>
      <td>Zenman</td>
      <td><span class="lic">CC BY-SA 3.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:BilletBCEAO.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-eviter-les-arnaques-640x480.webp" alt="Le meilleur conseil pour éviter les arnaques au Bénin" loading="lazy"></td>
      <td><strong>Le meilleur conseil pour éviter les arnaques au Bénin</strong><br><span class="file">Vue panoramique marché Dantokpa au Bénin1.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Vue_panoramique_march%C3%A9_Dantokpa_au_B%C3%A9nin1.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-choisir-une-agence-locale-640x480.webp" alt="Comment choisir une bonne agence locale au Bénin ?" loading="lazy"></td>
      <td><strong>Comment choisir une bonne agence locale au Bénin ?</strong><br><span class="file">Fort Portugais - Musée de Ouidah.jpg</span></td>
      <td>Bencas1</td>
      <td><span class="lic">CC0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Fort_Portugais_-_Mus%C3%A9e_de_Ouidah.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-se-deplacer-gozem-yango-zemidjan-bus-640x480.webp" alt="Gozem, Yango, zémidjan ou bus : se déplacer au Bénin" loading="lazy"></td>
      <td><strong>Gozem, Yango, zémidjan ou bus : se déplacer au Bénin</strong><br><span class="file">Zémidjan Abomey Calavi.jpg</span></td>
      <td>Oloudare king</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Z%C3%A9midjan_Abomey_Calavi.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-regles-de-politesse-et-traditions-640x480.webp" alt="Politesse et traditions à respecter au Bénin" loading="lazy"></td>
      <td><strong>Politesse et traditions à respecter au Bénin</strong><br><span class="file">Gelede masquerade, Benin, Nigeria.jpg</span></td>
      <td>Gogeafrica</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Gelede_masquerade,_Benin,_Nigeria.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-ou-dormir-hotels-maisons-hotes-ecolodges-640x480.webp" alt="Où dormir au Bénin : hôtels, maisons d’hôtes, écolodges" loading="lazy"></td>
      <td><strong>Où dormir au Bénin : hôtels, maisons d’hôtes, écolodges</strong><br><span class="file">20251005 - Cotonou- Arbre du voyageur.jpg</span></td>
      <td>Fabricio Cardenas</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:20251005_-_Cotonou-_Arbre_du_voyageur.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-que-mettre-dans-sa-valise-640x480.webp" alt="Que mettre dans sa valise pour le Bénin ?" loading="lazy"></td>
      <td><strong>Que mettre dans sa valise pour le Bénin ?</strong><br><span class="file">La plage Fidjrossè à Cotonou au Bénin.jpg</span></td>
      <td>MyLady333</td>
      <td><span class="lic">CC0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:La_plage_Fidjross%C3%A8_%C3%A0_Cotonou_au_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-visiter-abomey-et-ses-palais-640x480.webp" alt="Visiter Abomey et ses palais royaux" loading="lazy"></td>
      <td><strong>Visiter Abomey et ses palais royaux</strong><br><span class="file">Royal Palaces of Abomey-133470.jpg</span></td>
      <td>Karalyn Monteil</td>
      <td><span class="lic">CC BY-SA 3.0 igo</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Royal_Palaces_of_Abomey-133470.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-ou-se-baigner-640x480.webp" alt="Où se baigner au Bénin ? Pas forcément dans la mer" loading="lazy"></td>
      <td><strong>Où se baigner au Bénin ? Pas forcément dans la mer</strong><br><span class="file">Piscine de la ferme écotouristique Jacqueville de Tori 07.jpg</span></td>
      <td>Fawaz.tairou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Piscine_de_la_ferme_%C3%A9cotouristique_Jacqueville_de_Tori_07.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-trois-plats-a-gouter-640x480.webp" alt="Cuisine béninoise : trois plats à goûter absolument" loading="lazy"></td>
      <td><strong>Cuisine béninoise : trois plats à goûter absolument</strong><br><span class="file">Arts culinaire du Bénin - Les plats de la cuisine béninoise 16.jpg</span></td>
      <td>Saliousoft</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Arts_culinaire_du_B%C3%A9nin_-_Les_plats_de_la_cuisine_b%C3%A9ninoise_16.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-cout-chauffeur-prive-une-semaine-640x480.webp" alt="Chauffeur privé au Bénin : combien pour une semaine ?" loading="lazy"></td>
      <td><strong>Chauffeur privé au Bénin : combien pour une semaine ?</strong><br><span class="file">Route nationale inter Etat, axe Cotonou-Malanville.jpg</span></td>
      <td>Saliousoft</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Route_nationale_inter_Etat,_axe_Cotonou-Malanville.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-faut-il-parler-francais-640x480.webp" alt="Faut-il parler français pour voyager au Bénin ?" loading="lazy"></td>
      <td><strong>Faut-il parler français pour voyager au Bénin ?</strong><br><span class="file">Plaque de la Rue Delcasse à Porto-Novo au Bénin.jpg</span></td>
      <td>Saliousoft</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Plaque_de_la_Rue_Delcasse_%C3%A0_Porto-Novo_au_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-circuit-culturel-vaudou-640x480.webp" alt="Organiser un circuit culturel autour du vaudou" loading="lazy"></td>
      <td><strong>Organiser un circuit culturel autour du vaudou</strong><br><span class="file">Praticien vodun.jpg</span></td>
      <td>Marinos2.0</td>
      <td><span class="lic">CC0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Praticien_vodun.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-difference-nord-sud-640x480.webp" alt="Nord et sud du Bénin : quelles différences ?" loading="lazy"></td>
      <td><strong>Nord et sud du Bénin : quelles différences ?</strong><br><span class="file">Pendjari.JPG</span></td>
      <td>Martin Wegmann</td>
      <td><span class="lic">CC BY-SA 3.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Pendjari.JPG" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-pourboires-combien-laisser-640x480.webp" alt="Pourboires au Bénin : faut-il en laisser, et combien ?" loading="lazy"></td>
      <td><strong>Pourboires au Bénin : faut-il en laisser, et combien ?</strong><br><span class="file">Arts culinaire du Bénin - Les plats de la cuisine béninoise 05.jpg</span></td>
      <td>Saliousoft</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Arts_culinaire_du_B%C3%A9nin_-_Les_plats_de_la_cuisine_b%C3%A9ninoise_05.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-visiter-grand-popo-bouche-du-roy-640x480.webp" alt="Comment visiter Grand-Popo et la Bouche du Roy ?" loading="lazy"></td>
      <td><strong>Comment visiter Grand-Popo et la Bouche du Roy ?</strong><br><span class="file">Bouche du Roy vue de face.jpg</span></td>
      <td>BILLA1994</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Bouche_du_Roy_vue_de_face.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-meilleur-souvenir-a-rapporter-640x480.webp" alt="Le meilleur souvenir à rapporter du Bénin" loading="lazy"></td>
      <td><strong>Le meilleur souvenir à rapporter du Bénin</strong><br><span class="file">Tenture d&#x27;Abomey-Musée d&#x27;Angoulême.jpg</span></td>
      <td>Ji-Elle</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Tenture_d%27Abomey-Mus%C3%A9e_d%27Angoul%C3%AAme.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-assurance-voyage-640x480.webp" alt="Faut-il une assurance voyage spécifique pour le Bénin ?" loading="lazy"></td>
      <td><strong>Faut-il une assurance voyage spécifique pour le Bénin ?</strong><br><span class="file">Plaque indicative d&#x27;une pharmacie au Bénin 01.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Plaque_indicative_d%27une_pharmacie_au_B%C3%A9nin_01.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-voyager-avec-des-enfants-640x480.webp" alt="Voyager au Bénin avec des enfants en toute sérénité" loading="lazy"></td>
      <td><strong>Voyager au Bénin avec des enfants en toute sérénité</strong><br><span class="file">Arbre centenaire dans le jardin des plantes et de la nature de Porto-Novo au Bénin.jpg</span></td>
      <td>Padonou Dotou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Arbre_centenaire_dans_le_jardin_des_plantes_et_de_la_nature_de_Porto-Novo_au_B%C3%A9nin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-combiner-benin-et-togo-640x480.webp" alt="Comment combiner un voyage au Bénin et au Togo ?" loading="lazy"></td>
      <td><strong>Comment combiner un voyage au Bénin et au Togo ?</strong><br><span class="file">The border crossing into Togo from Benin (5488548755).jpg</span></td>
      <td>YoTuT from United States</td>
      <td><span class="lic">CC BY 2.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:The_border_crossing_into_Togo_from_Benin_(5488548755).jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-cotonou-en-48-heures-640x480.webp" alt="Le meilleur de Cotonou en 48 heures" loading="lazy"></td>
      <td><strong>Le meilleur de Cotonou en 48 heures</strong><br><span class="file">Lever de soleil sur l&#x27;Esplanade de l&#x27;amazone à Cotonou.jpg</span></td>
      <td>Fawaz.tairou</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Lever_de_soleil_sur_l%27Esplanade_de_l%27amazone_%C3%A0_Cotonou.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-ouidah-en-une-journee-et-une-nuit-640x480.webp" alt="Ouidah en une journée et une nuit" loading="lazy"></td>
      <td><strong>Ouidah en une journée et une nuit</strong><br><span class="file">Temple des Pythons de Ouidah 02.jpg</span></td>
      <td>Gildaskiki</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Temple_des_Pythons_de_Ouidah_02.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-grand-popo-possotome-en-une-journee-640x480.webp" alt="Grand-Popo et Possotomè en une journée" loading="lazy"></td>
      <td><strong>Grand-Popo et Possotomè en une journée</strong><br><span class="file">Lac aheme à Guezin.jpg</span></td>
      <td>Rachad sanoussi</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Lac_aheme_%C3%A0_Guezin.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-le-benin-avec-des-enfants-640x480.webp" alt="Le meilleur du Bénin avec des enfants" loading="lazy"></td>
      <td><strong>Le meilleur du Bénin avec des enfants</strong><br><span class="file">Elephants Pendjari.jpg</span></td>
      <td>Marc Auer</td>
      <td><span class="lic">CC BY 2.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Elephants_Pendjari.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/cv-rubrique-640x480.webp" alt="Le Bénin en questions" loading="lazy"></td>
      <td><strong>Le Bénin en questions</strong><br><span class="file">Pirogue à voile ou pirogue à balancier de type béninois sur le fleuve de Ganvié 05.jpg</span></td>
      <td>Adoscam</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Pirogue_%C3%A0_voile_ou_pirogue_%C3%A0_balancier_de_type_b%C3%A9ninois_sur_le_fleuve_de_Ganvi%C3%A9_05.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-tata-somba-640x480.webp" alt="Une tata somba et ses tourelles, dans l’Atacora" loading="lazy"></td>
      <td><strong>Une tata somba et ses tourelles, dans l’Atacora</strong><br><span class="file">File:Tata somba otamari.jpg</span></td>
      <td>Justin ABADJAYE</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Tata_somba_otamari.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-tata-entree-960x720.webp" alt="L’entrée d’une takienta et ses autels" loading="lazy"></td>
      <td><strong>L’entrée d’une takienta et ses autels</strong><br><span class="file">File:Tata Somba 1.jpg</span></td>
      <td>Dominik Schwarz</td>
      <td><span class="lic">CC BY-SA 3.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Tata_Somba_1.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-tata-champs-960x720.webp" alt="Des tata somba dans les champs, près de Natitingou" loading="lazy"></td>
      <td><strong>Des tata somba dans les champs, près de Natitingou</strong><br><span class="file">File:Des tata somba Natitingou.jpg</span></td>
      <td>Rachad sanoussi</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Des_tata_somba_Natitingou.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-tata-terrasse-960x720.webp" alt="Sur la terrasse d’une takienta" loading="lazy"></td>
      <td><strong>Sur la terrasse d’une takienta</strong><br><span class="file">File:Tata somba (49008464983).jpg</span></td>
      <td>Raini Svensson</td>
      <td><span class="lic">Domaine public</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Tata_somba_(49008464983).jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-tata-grenier-960x720.webp" alt="Un grenier vu depuis la terrasse" loading="lazy"></td>
      <td><strong>Un grenier vu depuis la terrasse</strong><br><span class="file">File:Tata Somba 1b.jpg</span></td>
      <td>Dominik Schwarz</td>
      <td><span class="lic">CC BY-SA 3.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Tata_Somba_1b.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-tata-fonio-960x720.webp" alt="Devant une takienta, le vannage du fonio" loading="lazy"></td>
      <td><strong>Devant une takienta, le vannage du fonio</strong><br><span class="file">File:Tata Somba et femme africaine.jpg</span></td>
      <td>Florentin66</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Tata_Somba_et_femme_africaine.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-tata-1930-960x720.webp" alt="Takienta et plate-forme à sécher le mil, Kougnakou, 1930" loading="lazy"></td>
      <td><strong>Takienta et plate-forme à sécher le mil, Kougnakou, 1930</strong><br><span class="file">File:Tata (case) somba et plate-forme à sécher le mil - A63698S.jpg</span></td>
      <td>Frédéric Gadmer (Archives de la Planète)</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Tata_(case)_somba_et_plate-forme_%C3%A0_s%C3%A9cher_le_mil_-_A63698S.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-tata-1930-grenier-640x480.webp" alt="Détail d’un grenier, Natitingou, 1930" loading="lazy"></td>
      <td><strong>Détail d’un grenier, Natitingou, 1930</strong><br><span class="file">File:Un tata (case) somba, détail sur le grenier - A63682S.jpg</span></td>
      <td>Frédéric Gadmer (Archives de la Planète)</td>
      <td><span class="lic">CC BY-SA 4.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Un_tata_(case)_somba,_d%C3%A9tail_sur_le_grenier_-_A63682S.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-tata-restaurant-960x720.webp" alt="Une takienta reconstruite pour les visiteurs, près de Natitingou" loading="lazy"></td>
      <td><strong>Une takienta reconstruite pour les visiteurs, près de Natitingou</strong><br><span class="file">File:Benin Tata Somba.JPG</span></td>
      <td>Martin Wegmann (Baliola)</td>
      <td><span class="lic">CC BY-SA 3.0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Benin_Tata_Somba.JPG" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    <tr>
      <td class="thumb"><img src="/assets/img/guide-tata-atacora-640x480.webp" alt="Les collines de l’Atacora autour de Natitingou" loading="lazy"></td>
      <td><strong>Les collines de l’Atacora autour de Natitingou</strong><br><span class="file">File:Les cases de Tata Somba à Natitingou.jpg</span></td>
      <td>Line 1921</td>
      <td><span class="lic">CC0</span></td>
      <td><a href="https://commons.wikimedia.org/wiki/File:Les_cases_de_Tata_Somba_%C3%A0_Natitingou.jpg" target="_blank" rel="noopener noreferrer">Commons</a></td>
    </tr>
    </tbody>
  </table></div>

</main>
<footer>
  Bonne Arrivée — site de démonstration. Structure et gabarits repris d’un site d’office
  de tourisme à des fins d’étude ; contenus, visuels et charte adaptés au Bénin.
</footer>
    <script src="/assets/benin-carrousels.js?v=a043a557"></script>
</body></html>@endverbatim
