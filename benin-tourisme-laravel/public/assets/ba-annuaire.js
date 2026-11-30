/* Carnet d'adresses « Organisez » : filtre par catégorie et par ville, apparition douce des fiches.
   Aucun texte n'est produit ici : les messages sont déjà dans la page (traduits avec elle). */
(function () {
    'use strict';
    var root = document.querySelector('.ban');
    if (!root) return;

    var puces = Array.prototype.slice.call(document.querySelectorAll('.ban-puce'));
    var ville = document.querySelector('[data-ban-ville]');
    var groupes = Array.prototype.slice.call(document.querySelectorAll('.ban-groupe'));
    var vide = document.querySelector('[data-ban-vide]');
    var filtres = document.querySelector('[data-ban-filtres]');
    var cat = '*';

    function contient(liste, v) {
        // « Cotonou et Ouidah », « Tout le Bénin » : une fiche multi-villes répond aussi à chaque ville citée
        return liste === '*' || liste === v || liste.indexOf(v) !== -1;
    }

    function appliquer() {
        var v = ville ? ville.value : '*';
        var total = 0;
        groupes.forEach(function (g) {
            var visibles = 0;
            var okCat = cat === '*' || g.getAttribute('data-groupe') === cat;
            g.querySelectorAll('.ban-fiche').forEach(function (f) {
                var ok = okCat && (v === '*' || contient(f.getAttribute('data-ville') || '', v));
                f.hidden = !ok;
                if (ok) { visibles++; f.classList.add('on'); }
            });
            g.hidden = visibles === 0;
            total += visibles;
        });
        if (vide) vide.hidden = total !== 0;
    }

    puces.forEach(function (b) {
        b.addEventListener('click', function () {
            cat = b.getAttribute('data-cat');
            puces.forEach(function (x) {
                var on = x === b;
                x.classList.toggle('est-actif', on);
                x.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
            appliquer();
            if (filtres) {
                var y = filtres.getBoundingClientRect().top + window.pageYOffset;
                if (window.pageYOffset > y) window.scrollTo({ top: y - 10, behavior: 'smooth' });
            }
        });
    });
    if (ville) ville.addEventListener('change', appliquer);

    // Bande des rubriques : sur mobile, amener la rubrique courante dans le champ
    var ici = document.querySelector('.ban-tuile.est-ici');
    var bande = ici && ici.closest('ul');
    if (bande && bande.scrollWidth > bande.clientWidth) {
        bande.scrollLeft += ici.getBoundingClientRect().left - bande.getBoundingClientRect().left - 12;
    }

    // Filtres collants : sous l'en-tête fixe du site s'il y en a un
    function hauteurEntete() {
        var h = document.querySelector('.topheader, .main-header, header.site-header');
        var r = h ? h.getBoundingClientRect() : null;
        var haut = r && getComputedStyle(h).position === 'fixed' ? Math.max(0, r.bottom) : 0;
        root.style.setProperty('--ban-haut', haut + 'px');
    }
    hauteurEntete();
    window.addEventListener('resize', hauteurEntete, { passive: true });

    // Apparition des fiches
    if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        root.classList.add('ban-anim');
        var io = new IntersectionObserver(function (entrees) {
            entrees.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('on'); io.unobserve(e.target); }
            });
        }, { rootMargin: '0px 0px -8% 0px' });
        root.querySelectorAll('.ban-fiche').forEach(function (f) { io.observe(f); });
    }
})();
