/* Régie publicitaire : onglets de la maquette, calculateur de campagne, message WhatsApp / mail. */
(function () {
    var root = document.querySelector('[data-regie]');
    if (!root) return;

    // Apparitions au défilement.
    var anims = root.querySelectorAll('.anim');
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (en) {
            en.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('on'); io.unobserve(e.target); } });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.05 });
        anims.forEach(function (el) { io.observe(el); });
    } else {
        anims.forEach(function (el) { el.classList.add('on'); });
    }

    var fmt = function (n) { return n.toLocaleString('fr-FR').replace(/[\s  ]/g, ' ') + ' F CFA'; };

    // ===== Onglets de la maquette =====
    var onglets = root.querySelectorAll('[data-rg-onglets] [role="tab"]');
    function ouvrir(id, focus) {
        onglets.forEach(function (b) {
            var on = b.getAttribute('data-page') === id;
            b.setAttribute('aria-selected', on ? 'true' : 'false');
            b.tabIndex = on ? 0 : -1;
            if (on && focus) b.focus();
        });
        root.querySelectorAll('[data-rg-panneau]').forEach(function (p) { p.hidden = p.getAttribute('data-rg-panneau') !== id; });
    }
    onglets.forEach(function (b, i) {
        b.addEventListener('click', function () { ouvrir(b.getAttribute('data-page')); });
        b.addEventListener('keydown', function (e) {
            if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
            e.preventDefault();
            var j = (i + (e.key === 'ArrowRight' ? 1 : onglets.length - 1)) % onglets.length;
            ouvrir(onglets[j].getAttribute('data-page'), true);
        });
    });

    // Bannière de la maquette : met en évidence son détail.
    root.addEventListener('click', function (e) {
        var ad = e.target.closest('[data-rg-ad]');
        if (!ad) return;
        var cle = ad.getAttribute('data-rg-ad');
        var panneau = ad.closest('[data-rg-panneau]');
        var actif = ad.getAttribute('aria-pressed') === 'true';
        panneau.querySelectorAll('[data-rg-ad]').forEach(function (x) { x.setAttribute('aria-pressed', 'false'); });
        panneau.querySelectorAll('[data-rg-slot]').forEach(function (x) { x.classList.remove('on'); });
        if (!actif) {
            ad.setAttribute('aria-pressed', 'true');
            var s = panneau.querySelector('[data-rg-slot="' + cle + '"]');
            if (s) { s.classList.add('on'); }
        }
    });

    // ===== Calculateur =====
    var cases = root.querySelectorAll('[data-rg-case]');
    var mois = root.querySelector('[data-rg-mois]');
    var compte = root.querySelector('[data-rg-compte]');
    var somme = root.querySelector('[data-rg-somme]');
    var demande = root.querySelector('[data-rg-demande]');

    function nbMois() { return Math.min(12, Math.max(1, parseInt(mois.value, 10) || 1)); }
    function choisis() { return Array.prototype.filter.call(cases, function (c) { return c.checked; }).map(function (c) { return c.closest('tr'); }); }
    function total() {
        var m = nbMois(), lignes = choisis(), k = lignes.length;
        var t = lignes.reduce(function (a, tr) { return a + (parseInt(tr.getAttribute('data-prix'), 10) || 0); }, 0);
        cases.forEach(function (c) { c.closest('tr').classList.toggle('is-sel', c.checked); });
        compte.textContent = k ? k + ' emplacement' + (k > 1 ? 's' : '') + ' × ' + m + ' mois' : 'Aucun emplacement choisi';
        somme.textContent = fmt(t * m);
        return t * m;
    }
    function resume() {
        var lignes = choisis();
        if (!lignes.length) return '';
        var m = nbMois();
        var liste = lignes.map(function (tr) { return '- ' + tr.getAttribute('data-libelle') + ', ' + fmt(parseInt(tr.getAttribute('data-prix'), 10) || 0) + ' par mois'; }).join('\n');
        return 'Emplacements souhaités sur bonnearrivee.bj :\n' + liste + '\nDurée : ' + m + ' mois\nMontant : ' + fmt(total());
    }
    function cocher(cles) {
        cles.forEach(function (k) { var c = root.querySelector('#rg-c-' + k); if (c) c.checked = true; });
        total();
    }

    cases.forEach(function (c) { c.addEventListener('change', total); });
    mois.addEventListener('input', total);
    root.querySelector('[data-rg-moins]').addEventListener('click', function () { mois.value = Math.max(1, nbMois() - 1); total(); });
    root.querySelector('[data-rg-plus]').addEventListener('click', function () { mois.value = Math.min(12, nbMois() + 1); total(); });

    root.querySelectorAll('[data-rg-ajouter]').forEach(function (b) {
        b.addEventListener('click', function () {
            cocher(b.getAttribute('data-rg-ajouter').split(','));
            document.getElementById('rg-campagne').scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    root.querySelector('[data-rg-demander]').addEventListener('click', function () {
        var r = resume();
        if (r) demande.value = r;
        document.getElementById('rg-contact').scrollIntoView({ behavior: 'smooth', block: 'start' });
        demande.focus({ preventScroll: true });
    });

    // Arrivée depuis une bannière « Réserver cet espace » : emplacement présélectionné.
    var choix = root.getAttribute('data-choix');
    if (choix && root.querySelector('#rg-c-' + choix)) {
        cocher([choix]);
        var tr = root.querySelector('[data-rg-ligne="' + choix + '"]');
        var panneau = root.querySelector('[data-rg-ad="' + choix + '"]');
        if (panneau) ouvrir(panneau.closest('[data-rg-panneau]').getAttribute('data-rg-panneau'));
        if (tr) setTimeout(function () { document.getElementById('rg-campagne').scrollIntoView({ block: 'start' }); }, 200);
    }

    // ===== Message =====
    var form = root.querySelector('[data-rg-form]');
    var nom = root.querySelector('[data-rg-nom]');
    var msg = root.querySelector('[data-rg-msg]');
    var mail = root.querySelector('[data-rg-mail]');
    var wa = root.getAttribute('data-whatsapp');

    function texte() {
        var t = demande.value.trim() || resume();
        if (!t) return '';
        var n = nom.value.trim();
        return 'Bonjour, ' + (n ? n + '. ' : '') + t;
    }
    function majMail() {
        var t = texte();
        mail.href = 'mailto:contact@bonnearrivee.bj?subject=' + encodeURIComponent('Régie publicitaire bonnearrivee.bj') + (t ? '&body=' + encodeURIComponent(t) : '');
    }
    [nom, demande].forEach(function (el) { el.addEventListener('input', majMail); });
    cases.forEach(function (c) { c.addEventListener('change', majMail); });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var t = texte();
        if (!t) {
            msg.textContent = 'Écrivez votre demande ou choisissez des emplacements plus haut.';
            demande.focus();
            return;
        }
        msg.textContent = 'WhatsApp s’ouvre avec votre message : il ne reste qu’à l’envoyer.';
        window.open('https://wa.me/' + wa + '?text=' + encodeURIComponent(t), '_blank', 'noopener');
    });
    mail.addEventListener('click', function (e) {
        if (!texte()) { e.preventDefault(); msg.textContent = 'Écrivez votre demande ou choisissez des emplacements plus haut.'; demande.focus(); return; }
        majMail();
    });

    total();
})();
