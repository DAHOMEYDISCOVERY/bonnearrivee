/* Ambassades au Bénin : filtres par continent, recherche, apparitions au défilement, compteurs. */
(function () {
    var root = document.querySelector('[data-amb]');
    if (!root) return;

    // Apparitions au défilement.
    var anims = root.querySelectorAll('.anim');
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('on'); io.unobserve(e.target); }
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.06 });
        anims.forEach(function (el) { io.observe(el); });
    } else {
        anims.forEach(function (el) { el.classList.add('on'); });
    }

    // Compteurs de l'ouverture.
    var reduit = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    root.querySelectorAll('[data-compte]').forEach(function (el) {
        var fin = parseInt(el.getAttribute('data-compte'), 10) || 0;
        if (reduit || !('IntersectionObserver' in window)) return;
        var o = new IntersectionObserver(function (en) {
            if (!en[0].isIntersecting) return;
            o.disconnect();
            var t0 = null;
            function pas(t) {
                if (!t0) t0 = t;
                var p = Math.min(1, (t - t0) / 1100);
                el.textContent = Math.round(fin * (1 - Math.pow(1 - p, 3)));
                if (p < 1) requestAnimationFrame(pas);
            }
            el.textContent = '0';
            requestAnimationFrame(pas);
        });
        o.observe(el);
    });

    // Filtres.
    var puces = root.querySelectorAll('.amb-puce');
    var champ = root.querySelector('[data-amb-cherche]');
    var fiches = root.querySelectorAll('[data-amb-fiche]');
    var groupes = root.querySelectorAll('[data-amb-groupe]');
    var compte = root.querySelector('[data-amb-compte]');
    var vide = root.querySelector('[data-amb-vide]');
    var zone = 'toutes';

    function norm(s) {
        return (s || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').trim();
    }

    function appliquer() {
        var q = norm(champ ? champ.value : '');
        var n = 0;
        fiches.forEach(function (f) {
            var ok = (zone === 'toutes' || f.getAttribute('data-zone') === zone) && (!q || f.getAttribute('data-nom').indexOf(q) !== -1);
            f.hidden = !ok;
            if (ok) { n++; f.classList.add('on'); }
        });
        groupes.forEach(function (g) {
            g.hidden = !g.querySelector('[data-amb-fiche]:not([hidden])');
        });
        if (compte) compte.textContent = n + (n > 1 ? ' représentations' : ' représentation');
        if (vide) vide.hidden = n !== 0;
    }

    puces.forEach(function (b) {
        b.addEventListener('click', function () {
            zone = b.getAttribute('data-zone');
            puces.forEach(function (x) {
                var on = x === b;
                x.classList.toggle('is-on', on);
                x.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
            appliquer();
        });
    });
    if (champ) champ.addEventListener('input', appliquer);

    // Lien vers une fiche (#amb-…) : on retire les filtres pour qu'elle soit visible.
    root.addEventListener('click', function (e) {
        var a = e.target.closest('a[href^="#amb-"]');
        if (!a) return;
        zone = 'toutes';
        if (champ) champ.value = '';
        puces.forEach(function (x) { var on = x.getAttribute('data-zone') === 'toutes'; x.classList.toggle('is-on', on); x.setAttribute('aria-pressed', on ? 'true' : 'false'); });
        appliquer();
    });
})();
