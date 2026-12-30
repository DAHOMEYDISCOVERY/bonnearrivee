/* KWAABO — guide virtuel de Bonne Arrivée : fenêtre de chat.
   La conversation est gardée pendant la visite (sessionStorage) : elle suit le
   visiteur de page en page. Les réponses arrivent du serveur (/kwaabo/question). */
(function () {
    'use strict';

    var racine = document.getElementById('kwaabo');
    if (!racine || racine.dataset.pret) return;
    racine.dataset.pret = '1';

    var cfg;
    try { cfg = JSON.parse(racine.getAttribute('data-kw') || '{}'); } catch (e) { return; }
    var t = cfg.t || {};
    var CLE = 'kwaabo.v1';
    var fab = racine.querySelector('.kw-fab');
    // Comme le bouton de l'écosystème : Kwaabo vit à la racine de la page, pour passer
    // au-dessus de l'en-tête du site au lieu de rester pris dans le pied de page.
    try { if (racine.parentNode !== document.body) document.body.appendChild(racine); } catch (e) { /* rien */ }

    var panneau = null, fil = null, saisie = null, envoyer = null;
    var etat = lireEtat();
    var enCours = false;

    document.documentElement.classList.add('kw-on');

    /* ---------------- état de la conversation ---------------- */
    function lireEtat() {
        try {
            var e = JSON.parse(sessionStorage.getItem(CLE) || 'null');
            if (e && Array.isArray(e.messages)) return e;
        } catch (er) { /* stockage indisponible */ }
        return { messages: [], ouvert: false };
    }
    function garder() {
        try { sessionStorage.setItem(CLE, JSON.stringify({ messages: etat.messages.slice(-30), ouvert: etat.ouvert })); } catch (er) { /* rien */ }
    }

    /* ---------------- outils ---------------- */
    function el(tag, cls, txt) {
        var n = document.createElement(tag);
        if (cls) n.className = cls;
        if (txt != null) n.textContent = txt;
        return n;
    }
    function svg(chemin) {
        return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + chemin + '</svg>';
    }
    var ICONES = {
        fermer: '<path d="M6 6l12 12M18 6L6 18"/>',
        nouvelle: '<path d="M3 12a9 9 0 1 0 3-6.7"/><path d="M3 4v5h5"/>',
        envoyer: '<path d="M12 19V5"/><path d="M5 12l7-7 7 7"/>',
        site: '<path d="M4 11l8-7 8 7"/><path d="M6 10v10h12V10"/>',
        web: '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a14 14 0 0 1 0 18a14 14 0 0 1 0-18"/>'
    };
    function echapper(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    function lienSur(url) {
        return /^\/(?!\/)/.test(url) || /^https?:\/\//i.test(url);
    }
    /* Markdown réduit et sûr : paragraphes, listes, **gras**, [liens](url). */
    function enHtml(md) {
        var lignes = String(md || '').replace(/\r/g, '').split('\n');
        var html = '', liste = null, para = [];
        function enLigne(s) {
            s = echapper(s);
            s = s.replace(/\[([^\]]+)\]\(([^)\s]+)\)/g, function (m, texte, url) {
                var u = url.replace(/&amp;/g, '&');
                if (!lienSur(u)) return texte;
                var ext = /^https?:\/\//i.test(u) && u.indexOf(location.host) === -1;
                return '<a href="' + echapper(u) + '"' + (ext ? ' target="_blank" rel="noopener"' : '') + '>' + texte + '</a>';
            });
            return s.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
        }
        function viderPara() { if (para.length) { html += '<p>' + para.map(enLigne).join('<br>') + '</p>'; para = []; } }
        function viderListe() { if (liste) { html += '</' + liste + '>'; liste = null; } }
        lignes.forEach(function (l) {
            var puce = l.match(/^\s*(?:[-*•])\s+(.*)$/), num = l.match(/^\s*\d+[.)]\s+(.*)$/);
            if (puce || num) {
                viderPara();
                var type = puce ? 'ul' : 'ol';
                if (liste !== type) { viderListe(); html += '<' + type + '>'; liste = type; }
                html += '<li>' + enLigne((puce || num)[1]) + '</li>';
            } else if (/^\s*$/.test(l)) {
                viderPara(); viderListe();
            } else {
                viderListe();
                para.push(l.replace(/^#+\s*/, ''));
            }
        });
        viderPara(); viderListe();
        return html;
    }

    /* ---------------- construction de la fenêtre ---------------- */
    function construire() {
        panneau = el('section', 'kw-panel');
        panneau.id = 'kw-panel';
        panneau.setAttribute('role', 'dialog');
        panneau.setAttribute('aria-labelledby', 'kw-nom');
        panneau.hidden = true;

        var tete = el('header', 'kw-tete');
        var med = el('span', 'kw-medaillon', 'K');
        med.setAttribute('aria-hidden', 'true');
        var txt = el('div', 'kw-tete__txt');
        var nom = el('p', 'kw-tete__nom', 'Kwaabo');
        nom.id = 'kw-nom';
        txt.appendChild(nom);
        txt.appendChild(el('p', 'kw-tete__sous', t.sousTitre || ''));
        var bNouv = el('button', 'kw-ico');
        bNouv.type = 'button';
        bNouv.setAttribute('aria-label', t.nouvelle || '');
        bNouv.title = t.nouvelle || '';
        bNouv.innerHTML = svg(ICONES.nouvelle);
        bNouv.addEventListener('click', nouvelleConversation);
        var bFermer = el('button', 'kw-ico');
        bFermer.type = 'button';
        bFermer.setAttribute('aria-label', t.fermer || '');
        bFermer.title = t.fermer || '';
        bFermer.innerHTML = svg(ICONES.fermer);
        bFermer.addEventListener('click', fermer);
        tete.appendChild(med); tete.appendChild(txt); tete.appendChild(bNouv); tete.appendChild(bFermer);

        fil = el('div', 'kw-fil');
        fil.setAttribute('role', 'log');
        fil.setAttribute('aria-live', 'polite');

        var pied = el('div', 'kw-pied');
        var form = el('form', 'kw-form');
        form.setAttribute('novalidate', '');
        var label = el('label', 'kw-sr', t.placeholder || '');
        label.setAttribute('for', 'kw-saisie');
        saisie = el('textarea', 'kw-saisie');
        saisie.id = 'kw-saisie';
        saisie.rows = 1;
        saisie.maxLength = 600;
        saisie.placeholder = t.placeholder || '';
        saisie.setAttribute('enterkeyhint', 'send');
        envoyer = el('button', 'kw-envoyer');
        envoyer.type = 'submit';
        envoyer.setAttribute('aria-label', t.envoyer || '');
        envoyer.innerHTML = svg(ICONES.envoyer);
        envoyer.disabled = true;
        form.appendChild(label); form.appendChild(saisie); form.appendChild(envoyer);

        var mentions = el('div', 'kw-mentions');
        var lc = el('a', '', t.conseiller || '');
        lc.href = cfg.contact || '/';
        mentions.appendChild(lc);
        pied.appendChild(form); pied.appendChild(mentions);

        panneau.appendChild(tete); panneau.appendChild(fil); panneau.appendChild(pied);
        racine.appendChild(panneau);

        saisie.addEventListener('input', function () { ajuster(); envoyer.disabled = enCours || !saisie.value.trim(); });
        saisie.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) { e.preventDefault(); form.requestSubmit ? form.requestSubmit() : soumettre(e); }
        });
        form.addEventListener('submit', soumettre);
        panneau.addEventListener('keydown', function (e) { if (e.key === 'Escape') fermer(); });

        afficherTout();
    }

    function ajuster() {
        saisie.style.height = 'auto';
        saisie.style.height = Math.max(36, Math.min(saisie.scrollHeight, 130)) + 'px';
        saisie.style.overflowY = saisie.scrollHeight > 130 ? 'auto' : 'hidden';
    }

    function afficherTout() {
        fil.innerHTML = '';
        ajouterBulleKwaabo({ texte: t.bienvenue || '' }, false);
        if (!etat.messages.length) afficherSuggestions();
        etat.messages.forEach(function (m) {
            if (m.role === 'user') ajouterBulleMoi(m.texte, false);
            else ajouterBulleKwaabo(m, false);
        });
        descendre(false);
    }

    function afficherSuggestions() {
        var boite = el('div', 'kw-suggestions');
        (t.suggestions || []).forEach(function (s) {
            var b = el('button', '', s);
            b.type = 'button';
            b.addEventListener('click', function () { poser(s); });
            boite.appendChild(b);
        });
        fil.appendChild(boite);
    }

    function ajouterBulleMoi(texte) {
        var m = el('div', 'kw-msg kw-msg--moi');
        var b = el('div', 'kw-bulle', texte);
        b.setAttribute('aria-label', (t.vous || '') + ' : ' + texte);
        m.appendChild(b);
        fil.appendChild(m);
        return m;
    }

    function ajouterBulleKwaabo(msg) {
        var m = el('div', 'kw-msg');
        var med = el('span', 'kw-medaillon', 'K');
        med.setAttribute('aria-hidden', 'true');
        var b = el('div', 'kw-bulle');
        b.innerHTML = enHtml(msg.texte);
        var sources = Array.isArray(msg.sources) ? msg.sources : [];
        var site = sources.filter(function (s) { return s.type === 'site' && lienSur(s.url); });
        var web = sources.filter(function (s) { return s.type === 'web' && lienSur(s.url); });
        if (site.length || web.length) {
            var bloc = el('div', 'kw-sources');
            [[site, t.sourcesSite, ICONES.site], [web, t.sourcesWeb, ICONES.web]].forEach(function (g) {
                if (!g[0].length) return;
                bloc.appendChild(el('p', 'kw-sources__t', g[1] || ''));
                var ul = el('ul');
                g[0].forEach(function (s) {
                    var li = el('li'), a = el('a');
                    a.href = s.url;
                    if (s.type === 'web') { a.target = '_blank'; a.rel = 'noopener'; }
                    a.innerHTML = svg(g[2]);
                    a.appendChild(el('span', '', s.type === 'web' ? (s.domaine || s.titre) : s.titre));
                    a.title = s.titre;
                    li.appendChild(a);
                    ul.appendChild(li);
                });
                bloc.appendChild(ul);
            });
            b.appendChild(bloc);
        }
        if (msg.origine === 'web' || msg.origine === 'site+web') b.appendChild(el('p', 'kw-note', t.noteWeb || ''));
        m.appendChild(med); m.appendChild(b);
        fil.appendChild(m);
        return m;
    }

    function descendre(doux) {
        if (!fil) return;
        fil.style.scrollBehavior = doux ? 'smooth' : 'auto';
        fil.scrollTop = fil.scrollHeight;
    }

    /* ---------------- envoi d'une question ---------------- */
    function soumettre(e) {
        if (e) e.preventDefault();
        poser(saisie.value);
    }

    function poser(texte) {
        texte = String(texte || '').trim().slice(0, 600);
        if (!texte || enCours) return;
        var sugg = fil.querySelector('.kw-suggestions');
        if (sugg) sugg.remove();

        var historique = etat.messages.slice(-6).map(function (m) { return { role: m.role, texte: String(m.texte).slice(0, 3800) }; });
        etat.messages.push({ role: 'user', texte: texte });
        garder();
        ajouterBulleMoi(texte);
        saisie.value = '';
        ajuster();
        enCours = true;
        envoyer.disabled = true;

        if (navigator.onLine === false) {
            terminer({ texte: t.horsLigne || '', erreur: true });
            return;
        }

        // Attente : les étapes défilent pendant que Kwaabo cherche.
        var attente = el('div', 'kw-msg');
        var med = el('span', 'kw-medaillon', 'K');
        med.setAttribute('aria-hidden', 'true');
        var bulle = el('div', 'kw-bulle kw-attente');
        bulle.innerHTML = '<span class="kw-points" aria-hidden="true"><i></i><i></i><i></i></span>';
        var etape = el('span', 'kw-sr', (t.etapes || [''])[0]); // lu par les lecteurs d'écran, invisible à l'écran
        bulle.appendChild(etape);
        attente.appendChild(med); attente.appendChild(bulle);
        fil.appendChild(attente);
        descendre(true);
        var n = 0;
        var minuteur = setInterval(function () {
            var etapes = t.etapes || [];
            if (n < etapes.length - 1) { n++; etape.textContent = etapes[n]; }
        }, 4500);

        var ctrl = window.AbortController ? new AbortController() : null;
        var delai = setTimeout(function () { if (ctrl) ctrl.abort(); }, 140000);

        fetch(cfg.url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Kwaabo': '1' },
            credentials: 'same-origin',
            body: JSON.stringify({ question: texte, locale: cfg.locale, historique: historique, site: '' }),
            signal: ctrl ? ctrl.signal : undefined
        })
            .then(function (r) { return r.json().catch(function () { return {}; }); })
            .then(function (d) {
                terminer({
                    texte: d.reponse || t.reseau || '',
                    sources: d.sources || [],
                    origine: d.origine || '',
                    erreur: !!d.erreur
                });
            })
            .catch(function () { terminer({ texte: t.reseau || '', erreur: true }); })
            .then(function () { clearInterval(minuteur); clearTimeout(delai); if (attente.parentNode) attente.remove(); });

        function terminer(rep) {
            if (minuteur) clearInterval(minuteur);
            if (attente && attente.parentNode) attente.remove();
            var msg = { role: 'assistant', texte: rep.texte, sources: rep.sources || [], origine: rep.origine || '' };
            ajouterBulleKwaabo(msg);
            if (!rep.erreur) {
                etat.messages.push(msg);
            } else {
                // Une question restée sans réponse n'est pas gardée dans l'historique envoyé.
                etat.messages.pop();
            }
            garder();
            enCours = false;
            envoyer.disabled = !saisie.value.trim();
            descendre(true);
        }
    }

    function nouvelleConversation() {
        if (enCours) return;
        etat.messages = [];
        garder();
        afficherTout();
        saisie.focus();
    }

    /* ---------------- ouvrir / fermer ---------------- */
    function ouvrir(focus) {
        if (!panneau) construire();
        panneau.hidden = false;
        montrerInvite(false);
        fab.setAttribute('aria-expanded', 'true');
        document.documentElement.classList.add('kw-open');
        etat.ouvert = true;
        garder();
        descendre(false);
        if (focus !== false) setTimeout(function () { saisie.focus({ preventScroll: true }); }, 60);
    }
    function fermer() {
        if (!panneau) return;
        panneau.hidden = true;
        fab.setAttribute('aria-expanded', 'false');
        document.documentElement.classList.remove('kw-open');
        etat.ouvert = false;
        garder();
        fab.focus({ preventScroll: true });
    }

    /* ---------------- bulle d'invite ----------------
       Trois messages à tour de rôle (« Une question sur votre voyage ? »…) : elle apparaît et
       disparaît au même rythme que la bulle du bouton de l'écosystème (« Besoin d'autres services ? »). */
    var invite = document.createElement('span');
    invite.className = 'kw-invite';
    invite.setAttribute('aria-hidden', 'true');
    invite.innerHTML = '<i></i><span></span>';
    var invites = Array.isArray(t.invite) && t.invite.length ? t.invite : ['Une question sur votre voyage ?'];
    var nInvite = 0;
    racine.appendChild(invite);
    invite.addEventListener('click', function () { montrerInvite(false); ouvrir(); });
    function montrerInvite(oui) {
        oui = !!oui && !(panneau && !panneau.hidden);
        if (oui && !invite.classList.contains('is-vu')) invite.lastChild.textContent = invites[nInvite++ % invites.length];
        invite.classList.toggle('is-vu', oui);
    }
    var eco = document.querySelector('[data-ba-eco]');
    if (eco && window.MutationObserver) {
        // Sur mobile, les deux bulles ne s'affichent jamais ensemble (elles se chevauchaient) :
        // une fois celle de l'écosystème, une fois celle de Kwaabo.
        var mobile = window.matchMedia('(max-width: 767.98px)'), tour = 0, html = document.documentElement;
        new MutationObserver(function () {
            var bulle = eco.classList.contains('is-bulle');
            if (!mobile.matches) { html.classList.remove('kw-tour'); montrerInvite(bulle); return; }
            if (bulle) {
                var aKwaabo = tour++ % 2 === 1;
                html.classList.toggle('kw-tour', aKwaabo);
                montrerInvite(aKwaabo);
            } else {
                montrerInvite(false);
            }
        }).observe(eco, { attributes: true, attributeFilter: ['class'] });
    } else if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        (function cycle() {
            setTimeout(function () {
                montrerInvite(!document.hidden);
                setTimeout(function () { montrerInvite(false); cycle(); }, 4500);
            }, 3000);
        })();
    }

    fab.addEventListener('click', function () {
        if (panneau && !panneau.hidden) fermer(); else ouvrir();
    });

    // La conversation reste ouverte d'une page à l'autre sur ordinateur (pas sur mobile, en plein écran).
    if (etat.ouvert && etat.messages.length && window.matchMedia('(min-width: 768px)').matches) {
        ouvrir(false);
    }
})();
