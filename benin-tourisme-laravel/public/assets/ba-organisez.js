/* Carnets d'adresses « Organisez » (Où sortir, Se déplacer, Se divertir) : filtre par catégorie
   et par ville, apparition douce des fiches. Commun aux trois pages, quel que soit leur design :
     [data-annuaire]        racine
     [data-filtre-cat="x"]  bouton de catégorie (« * » = tout)
     [data-filtre-ville]    liste déroulante des villes
     [data-groupe="x"]      groupe de fiches d'une catégorie
     [data-fiche]           une fiche (data-ville, « * » = partout)
     [data-vide]            message « aucune adresse »
   Aucun texte n'est produit ici : les messages sont déjà dans la page, traduits avec elle. */
(function () {
    'use strict';
    var root = document.querySelector('[data-annuaire]');
    if (!root) return;

    var boutons = Array.prototype.slice.call(root.querySelectorAll('[data-filtre-cat]'));
    var ville = root.querySelector('[data-filtre-ville]');
    var groupes = Array.prototype.slice.call(root.querySelectorAll('[data-groupe]'));
    var vide = root.querySelector('[data-vide]');
    var ancre = root.querySelector('[data-filtres]');
    var cat = '*';

    function appliquer() {
        var v = ville ? ville.value : '*';
        var total = 0;
        groupes.forEach(function (g) {
            var n = 0;
            var okCat = cat === '*' || g.getAttribute('data-groupe') === cat;
            g.querySelectorAll('[data-fiche]').forEach(function (f) {
                var fv = f.getAttribute('data-ville') || '';
                var ok = okCat && (v === '*' || fv === '*' || fv === v || fv.indexOf(v) !== -1);
                f.hidden = !ok;
                if (ok) { n++; f.classList.add('on'); }
            });
            g.hidden = n === 0;
            total += n;
        });
        if (vide) vide.hidden = total !== 0;
    }

    boutons.forEach(function (b) {
        b.addEventListener('click', function () {
            cat = b.getAttribute('data-filtre-cat');
            boutons.forEach(function (x) {
                var on = x === b;
                x.classList.toggle('est-actif', on);
                x.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
            appliquer();
            if (ancre) {
                var y = ancre.getBoundingClientRect().top + window.pageYOffset;
                if (window.pageYOffset > y) window.scrollTo({ top: y - 10, behavior: 'smooth' });
            }
        });
    });
    if (ville) ville.addEventListener('change', appliquer);

    // Bande des rubriques défilante (mobile) : amener la rubrique courante dans le champ
    function centrer() {
        var ici = root.querySelector('[aria-current="page"]');
        var bande = ici && ici.closest('[data-defile]');
        if (bande && bande.scrollWidth > bande.clientWidth) {
            bande.scrollLeft += ici.getBoundingClientRect().left - bande.getBoundingClientRect().left - 16;
        }
    }
    if (document.readyState === 'complete') centrer();
    else window.addEventListener('load', centrer);

    // Apparition des fiches
    if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        root.classList.add('anim');
        var io = new IntersectionObserver(function (es) {
            es.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('on'); io.unobserve(e.target); }
            });
        }, { rootMargin: '0px 0px -8% 0px' });
        root.querySelectorAll('[data-fiche]').forEach(function (f) { io.observe(f); });
    }
})();
