/*
 * Icône « Mon espace » de l'en-tête (partials.headnavs) : au clic, un petit panneau de
 * connexion s'ouvre sous l'icône (e-mail, mot de passe). « Créer mon espace » mène à la
 * page d'inscription. Visiteur déjà connecté : le clic ouvre directement son espace.
 *
 * Les pages du site sont en cache : l'état de connexion et le jeton du formulaire sont
 * demandés à /espace/etat au premier clic (jamais au chargement de la page).
 */
(function () {
    'use strict';

    /* Bouton « œil » dans chaque champ mot de passe (panneau de l'en-tête et pages /espace) :
       affiche le mot de passe en clair, puis le masque à nouveau. */
    var styleOeil = document.createElement('style');
    styleOeil.textContent =
        '.ba-mdp{position:relative;display:block}' +
        '.ba-mdp input{padding-right:48px!important}' +
        '.ba-mdp__oeil{position:absolute;top:50%;right:6px;transform:translateY(-50%);display:grid;place-items:center;width:36px;height:36px;padding:0;border:0;border-radius:50%;background:transparent;color:#0b3d2c;cursor:pointer;opacity:.7}' +
        '.ba-mdp__oeil:hover{opacity:1;background:rgba(11,61,44,.08)}' +
        '.ba-mdp__oeil:focus-visible{outline:2px solid #fcd116;opacity:1}' +
        '.ba-mdp__oeil svg{width:20px;height:20px}' +
        '.esp-cote .ba-mdp__oeil{color:#fff}' +
        '.ba-mdp__oeil .barre{display:none}.ba-mdp__oeil[aria-pressed=true] .barre{display:inline}';
    document.head.appendChild(styleOeil);
    var OEIL = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="barre" d="M4 4l16 16"/></svg>';
    function oeils(racine) {
        (racine || document).querySelectorAll('.esp input[type=password], .ba-cpt input[type=password]').forEach(function (champ) {
            if (champ.parentNode.classList.contains('ba-mdp')) return;
            var boite = document.createElement('span');
            boite.className = 'ba-mdp';
            champ.parentNode.insertBefore(boite, champ);
            boite.appendChild(champ);
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'ba-mdp__oeil';
            b.setAttribute('aria-label', 'Afficher le mot de passe');
            b.setAttribute('aria-pressed', 'false');
            b.innerHTML = OEIL;
            b.addEventListener('click', function () {
                var visible = champ.type === 'password';
                champ.type = visible ? 'text' : 'password';
                b.setAttribute('aria-pressed', visible ? 'true' : 'false');
                b.setAttribute('aria-label', visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
                champ.focus({ preventScroll: true });
            });
            // Le mot de passe est toujours remasqué à l'envoi du formulaire.
            if (champ.form) champ.form.addEventListener('submit', function () { champ.type = 'password'; });
            boite.appendChild(b);
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', function () { oeils(); }); else oeils();

    var lien = document.querySelector('.ba-compte');
    if (!lien || !window.fetch) return;

    var panneau = null, etat = null, ouvert = false;

    var css = document.createElement('style');
    css.textContent =
        '.ba-cpt{position:fixed;z-index:2147482000;width:340px;max-width:calc(100vw - 24px);background:#fff;color:#0b3d2c;border-radius:18px;box-shadow:0 22px 60px rgba(11,61,44,.28);padding:22px;font-family:Montserrat,system-ui,-apple-system,"Segoe UI",sans-serif;opacity:0;transform:translateY(-6px);transition:opacity .16s,transform .16s}' +
        '.ba-cpt.is-ouvert{opacity:1;transform:none}' +
        '.ba-cpt *{box-sizing:border-box}' +
        '.ba-cpt__fleche{position:absolute;top:-7px;width:14px;height:14px;background:#fff;transform:rotate(45deg);border-radius:3px}' +
        '.ba-cpt__titre{margin:0 0 14px;font-size:1.05rem;font-weight:700;line-height:1.3;text-align:left}' +
        '.ba-cpt__fermer{position:absolute;top:10px;right:10px;width:32px;height:32px;border:0;border-radius:50%;background:transparent;color:#0b3d2c;font-size:22px;line-height:1;cursor:pointer}' +
        '.ba-cpt__fermer:hover{background:#f6f4ef}' +
        '.ba-cpt form{display:flex;flex-direction:column;gap:10px;margin:0}' +
        '.ba-cpt label{display:flex;flex-direction:column;gap:5px;margin:0;font-size:.82rem;font-weight:600;color:#0b3d2c}' +
        '.ba-cpt input[type=email],.ba-cpt input[type=password]{width:100%!important;margin:0!important;padding:12px 14px!important;border:0!important;border-radius:12px!important;background:#eef2ef!important;color:#0b3d2c!important;font:500 .95rem/1.3 Montserrat,system-ui,sans-serif!important;box-shadow:none!important;height:auto!important}' +
        '.ba-cpt input:focus{outline:3px solid #fcd116!important;background:#fff!important}' +
        '.ba-cpt .ba-cpt__case{flex-direction:row;align-items:center;gap:8px;font-weight:500}' +
        '.ba-cpt .ba-cpt__case input{width:16px;height:16px;margin:0;accent-color:#0b3d2c}' +
        '.ba-cpt__btn{display:block;width:100%;margin-top:4px;padding:13px 18px;border:0;border-radius:999px;background:#fcd116;color:#0b3d2c;font:700 .95rem/1 Montserrat,system-ui,sans-serif;cursor:pointer}' +
        '.ba-cpt__btn:disabled{opacity:.6;cursor:wait}' +
        '.ba-cpt__oubli{margin:10px 0 0;font-size:.82rem;text-align:left}' +
        '.ba-cpt__oubli a,.ba-cpt__creer a{color:#0b3d2c;font-weight:600}' +
        '.ba-cpt__creer{margin:14px -22px -22px;padding:14px 22px;background:#f6f4ef;border-radius:0 0 18px 18px;font-size:.86rem;text-align:left}' +
        '@media (max-width:599.98px){.ba-cpt{left:12px!important;right:12px;width:auto}.ba-cpt__fleche{display:none}}' +
        '@media (prefers-reduced-motion:reduce){.ba-cpt{transition:none}}';
    document.head.appendChild(css);

    function construire() {
        panneau = document.createElement('div');
        panneau.className = 'ba-cpt';
        panneau.setAttribute('role', 'dialog');
        panneau.setAttribute('aria-label', 'Connexion à mon espace');
        panneau.setAttribute('data-ba-just', 'non');
        panneau.innerHTML =
            '<span class="ba-cpt__fleche" aria-hidden="true"></span>' +
            '<button type="button" class="ba-cpt__fermer" aria-label="Fermer">×</button>' +
            '<p class="ba-cpt__titre">Connexion à mon espace</p>' +
            '<form method="post" action="/espace/connexion">' +
            '<input type="hidden" name="_token" value="">' +
            '<label>Adresse e-mail<input type="email" name="email" autocomplete="email" required></label>' +
            '<label>Mot de passe<input type="password" name="password" autocomplete="current-password" required></label>' +
            '<label class="ba-cpt__case"><input type="checkbox" name="souvenir" value="1" checked>Rester connecté</label>' +
            '<button type="submit" class="ba-cpt__btn">Se connecter</button>' +
            '</form>' +
            '<p class="ba-cpt__oubli"><a href="/espace/mot-de-passe-oublie">Mot de passe oublié ?</a></p>' +
            '<p class="ba-cpt__creer">Pas encore de compte ? <a href="/espace/inscription">Créer mon espace</a></p>';
        document.body.appendChild(panneau);
        oeils(panneau);
        panneau.querySelector('.ba-cpt__fermer').addEventListener('click', fermer);
        panneau.querySelector('form').addEventListener('submit', function (e) {
            var jeton = panneau.querySelector('input[name=_token]');
            if (!jeton.value) { e.preventDefault(); recupererEtat().then(function () { if (jeton.value) e.target.submit(); }); return; }
            panneau.querySelector('.ba-cpt__btn').disabled = true;
        });
    }

    function placer() {
        if (!panneau) return;
        var r = lien.getBoundingClientRect(), w = panneau.offsetWidth;
        var gauche = Math.min(Math.max(12, r.left + r.width / 2 - w / 2), window.innerWidth - w - 12);
        panneau.style.top = Math.round(r.bottom + 14) + 'px';
        panneau.style.left = Math.round(gauche) + 'px';
        var fl = panneau.querySelector('.ba-cpt__fleche');
        fl.style.left = Math.round(r.left + r.width / 2 - gauche - 7) + 'px';
    }

    function recupererEtat() {
        return fetch('/espace/etat', { credentials: 'same-origin', cache: 'no-store', headers: { Accept: 'application/json' } })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (d) {
                etat = d;
                if (d && panneau) panneau.querySelector('input[name=_token]').value = d.jeton || '';
                return d;
            })
            .catch(function () { return null; });
    }

    function ouvrir() {
        if (!panneau) construire();
        panneau.style.display = 'block';
        placer();
        requestAnimationFrame(function () { panneau.classList.add('is-ouvert'); });
        ouvert = true;
        lien.setAttribute('aria-expanded', 'true');
        setTimeout(function () { var c = panneau.querySelector('input[type=email]'); if (c) c.focus(); }, 60);
    }

    function fermer() {
        if (!panneau || !ouvert) return;
        panneau.classList.remove('is-ouvert');
        ouvert = false;
        lien.setAttribute('aria-expanded', 'false');
        setTimeout(function () { if (!ouvert) panneau.style.display = 'none'; }, 170);
    }

    lien.setAttribute('aria-haspopup', 'dialog');
    lien.setAttribute('aria-expanded', 'false');
    lien.addEventListener('click', function (e) {
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.button) return; // nouvel onglet : lien normal
        e.preventDefault();
        if (ouvert) { fermer(); return; }
        // Déjà connecté (vu au clic précédent) : direction l'espace.
        if (etat && etat.connecte) { location.href = '/espace'; return; }
        ouvrir();
        recupererEtat().then(function (d) {
            if (d && d.connecte) { fermer(); location.href = '/espace'; }
        });
    });

    document.addEventListener('click', function (e) {
        if (ouvert && panneau && !panneau.contains(e.target) && !lien.contains(e.target)) fermer();
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && ouvert) { fermer(); lien.focus(); } });
    window.addEventListener('resize', placer, { passive: true });
    window.addEventListener('scroll', function () { if (ouvert) placer(); }, { passive: true });
})();
