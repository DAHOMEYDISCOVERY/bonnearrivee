/* Bonne Arrivée — décor des fêtes (du 15 décembre au 10 janvier, heure du Bénin).
   1. Une pluie légère d'étoiles et de confettis aux couleurs du Bénin, à chaque chargement de page,
      quelques secondes, sans jamais bloquer un clic (pointer-events: none).
   2. La classe html.ba-fetes : petite étoile dorée qui scintille sur le bouton Kwaabo.
   3. Une frise lumineuse en pleine largeur sous l'en-tête (guirlande aux couleurs du drapeau).
   Hors de la période, le script ne fait rien. Respecte « réduire les animations ». */
(function () {
    'use strict';

    // Date au Bénin (UTC+1, sans heure d'été).
    var d = new Date(Date.now() + 3600000);
    var mois = d.getUTCMonth(), jour = d.getUTCDate();
    var enFete = (mois === 11 && jour >= 15) || (mois === 0 && jour <= 10);
    if (!enFete) return;

    document.documentElement.classList.add('ba-fetes');

    /* Frise lumineuse sous l'en-tête, sur toute la largeur.
       Un fil doré retombe en festons ; les ampoules ont les couleurs du drapeau béninois.
       - une vague de lumière court de gauche à droite ;
       - toutes les trois vagues, « le drapeau » : les verts, puis les jaunes, puis les rouges s'allument ;
       - les ampoules s'éclairent sous la souris ; un toucher fait jaillir quelques étoiles.
       L'animation s'arrête quand la frise n'est plus visible ou que l'onglet est caché. */
    var REDUIT = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
    function frise() {
        var entete = document.querySelector('.site-header');
        if (!entete || entete.querySelector('.ba-frise')) return;
        var NS = 'http://www.w3.org/2000/svg';
        var DRAPEAU = ['#008751', '#fcd116', '#e8112d'];

        var style = document.createElement('style');
        style.textContent =
            '.ba-frise{position:absolute;left:0;right:0;z-index:4;height:46px;pointer-events:none;overflow:visible;transition:opacity .3s,visibility .3s}' +
            // En défilant, l'en-tête devient une barre blanche fixe : la frise se retire (elle serait
            // coupée en deux entre la barre et la photo) et revient en haut de page.
            'body.is-scrolled .ba-frise,html.ba-frise-off .ba-frise{opacity:0;visibility:hidden;transition:none}' +
            // Menu ouvert : ni guirlande ni vignette de vœux par-dessus la navigation.
            'body.menu-is-open .ba-frise,body.menu-is-open .ba-frise-eclat{display:none!important}' +
            '.ba-frise svg{display:block;width:100%;height:100%;overflow:visible}' +
            '.ba-frise .halo{transition:opacity .12s linear}' +
            '.ba-frise-eclat{position:fixed;left:0;top:0;width:100%;height:100%;pointer-events:none;z-index:960}';
        document.head.appendChild(style);

        var boite = document.createElement('div');
        boite.className = 'ba-frise';
        boite.setAttribute('aria-hidden', 'true');
        if (getComputedStyle(entete).position === 'static') entete.style.position = 'relative';
        entete.appendChild(boite);

        var svg = document.createElementNS(NS, 'svg');
        boite.appendChild(svg);
        var ampoules = [], largeur = 0, mobile = false;

        function el(nom, attrs, parent) {
            var e = document.createElementNS(NS, nom);
            for (var k in attrs) e.setAttribute(k, attrs[k]);
            (parent || svg).appendChild(e);
            return e;
        }

        // En-tête transparent posé sur une grande photo (accueil, pages avec bloc d'ouverture) :
        // la frise pend librement sur la photo. Sur les pages à en-tête blanc, elle se fait
        // discrète : une guirlande fine, posée juste sous l'en-tête, qui ne masque pas le contenu.
        var HEROS = '.woody-component-hero,.emerv-hero,.event-hero,.ba-page-hero,.benin-page-hero,.wd-hero,.wd2-hero,.wv-hero,.landswpr';
        function surPhoto() {
            if (document.body.classList.contains('home')) return true;
            var c = document.querySelector('main .content-wrapper'), p = c && c.firstElementChild;
            while (p && /^(STYLE|SCRIPT|LINK|META|NOSCRIPT)$/.test(p.tagName)) p = p.nextElementSibling;
            return !!(p && (p.matches(HEROS) || p.querySelector(':scope > .landswpr')));
        }

        function construire() {
            largeur = entete.clientWidth;
            mobile = window.innerWidth < 768;
            var petit = window.innerWidth < 400, discret = !surPhoto();
            var H = discret ? (mobile ? 18 : 24) : (mobile ? 36 : 46);
            boite.style.height = H + 'px';
            boite.style.top = (discret ? entete.offsetHeight - 1 : entete.offsetHeight - (mobile ? 6 : 10)) + 'px';
            while (svg.firstChild) svg.removeChild(svg.firstChild);
            ampoules = [];
            svg.setAttribute('viewBox', '0 0 ' + largeur + ' ' + H);

            var pas = discret ? (mobile ? 56 : 80) : (petit ? 62 : mobile ? 72 : 118),
                creux = discret ? (mobile ? 3.5 : 5) : (petit ? 9 : mobile ? 11 : 15),
                parFeston = discret ? 3 : (mobile ? 3 : 4), y0 = discret ? 2 : 4;
            var n = Math.max(2, Math.round(largeur / pas)), w = largeur / n;
            var d = 'M0 ' + y0;
            for (var i = 0; i < n; i++) {
                var xa = i * w, xb = xa + w;
                d += ' Q' + (xa + w / 2).toFixed(1) + ' ' + (y0 + creux * 2) + ' ' + xb.toFixed(1) + ' ' + y0;
            }
            // Fil : un trait sombre et un reflet doré, comme un vrai fil de guirlande.
            el('path', { d: d, fill: 'none', stroke: '#10251b', 'stroke-opacity': '.55', 'stroke-width': '2.2' });
            el('path', { d: d, fill: 'none', stroke: '#fcd116', 'stroke-opacity': '.55', 'stroke-width': '.9' });
            // Attaches dorées aux points hauts.
            for (var j = 0; j <= n; j++) el('circle', { cx: (j * w).toFixed(1), cy: y0, r: discret ? 1.4 : mobile ? 1.8 : 2.4, fill: '#fcd116' });

            var k = 0;
            for (var f = 0; f < n; f++) {
                for (var b = 1; b <= parFeston; b++) {
                    var t = b / (parFeston + 1), xa2 = f * w;
                    // Point de la courbe (Bézier quadratique) et pente, pour incliner l'ampoule.
                    var x = xa2 + w * t, y = y0 + 2 * (1 - t) * t * (creux * 2);
                    var pente = Math.atan2(2 * (1 - 2 * t) * creux * 2, w) * 180 / Math.PI;
                    var coul = DRAPEAU[k % 3];
                    var g = el('g', { transform: 'translate(' + x.toFixed(1) + ' ' + y.toFixed(1) + ') rotate(' + pente.toFixed(1) + ')' });
                    var r = discret ? (mobile ? 2.2 : 2.8) : (petit ? 3 : mobile ? 3.4 : 4.4);
                    var halo = el('circle', { class: 'halo', cx: 0, cy: r + 3, r: r * 2.6, fill: coul, opacity: 0 }, g);
                    el('rect', { x: -r * 0.55, y: -1, width: r * 1.1, height: 3.2, rx: .8, fill: '#c9a227' }, g);
                    var verre = el('ellipse', { cx: 0, cy: r + 2.2, rx: r * 0.78, ry: r, fill: coul, opacity: .4 }, g);
                    el('ellipse', { cx: -r * 0.28, cy: r + 0.6, rx: r * 0.22, ry: r * 0.35, fill: '#fff', opacity: .55 }, g);
                    ampoules.push({ x: x, y: y + r + 2, coul: k % 3, halo: halo, verre: verre, alea: Math.random() * 6.28, v: 0 });
                    k++;
                }
            }
        }
        construire();
        var attente;
        window.addEventListener('resize', function () { clearTimeout(attente); attente = setTimeout(construire, 150); }, { passive: true });
        // La hauteur de l'en-tête bouge une fois le logo et les polices chargés : on recale la frise.
        if (document.readyState !== 'complete') window.addEventListener('load', construire);

        if (REDUIT) {
            ampoules.forEach(function (a) { a.verre.setAttribute('opacity', '.95'); a.halo.setAttribute('opacity', '.18'); });
            var masquer = function () { document.documentElement.classList.toggle('ba-frise-off', window.scrollY > 2 || document.body.classList.contains('is-scrolled')); };
            window.addEventListener('scroll', masquer, { passive: true });
            if (window.MutationObserver) new MutationObserver(masquer).observe(document.body, { attributes: true, attributeFilter: ['class'] });
            masquer();
            return;
        }

        // Souris : position dans le repère de la frise.
        var sx = -9999, sy = -9999;
        window.addEventListener('pointermove', function (e) {
            var r = boite.getBoundingClientRect();
            sx = (e.clientX - r.left) * (largeur / r.width); sy = e.clientY - r.top;
        }, { passive: true });

        // Toucher une ampoule : quelques étoiles jaillissent.
        window.addEventListener('pointerdown', function (e) {
            if (horsDuHaut()) return;
            var r = boite.getBoundingClientRect();
            if (e.clientY < r.top - 6 || e.clientY > r.bottom + 6) return;
            var px = (e.clientX - r.left) * (largeur / r.width), proche = null, dmin = 28;
            ampoules.forEach(function (a) { var dd = Math.abs(a.x - px); if (dd < dmin) { dmin = dd; proche = a; } });
            if (proche) { proche.v = 1.6; eclat(r.left + proche.x * r.width / largeur, r.top + proche.y, DRAPEAU[proche.coul]); }
        }, { passive: true });

        // Visible uniquement tout en haut de la page : dès qu'on défile (vers le bas ou en remontant),
        // la frise disparaît aussitôt et ne revient qu'une fois revenu au tout début de la page.
        function horsDuHaut() { return window.scrollY > 2 || document.body.classList.contains('is-scrolled'); }
        function suivreDefilement() {
            var off = horsDuHaut();
            document.documentElement.classList.toggle('ba-frise-off', off);
            if (!off) relancer();
        }
        window.addEventListener('scroll', suivreDefilement, { passive: true });

        var visible = true, enCours = false;
        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (es) { visible = es[0].isIntersecting; if (visible && !enCours) { enCours = true; requestAnimationFrame(image); } }).observe(boite);
        }

        var debut = performance.now();
        function image(t) {
            if (!visible || document.hidden || horsDuHaut()) { enCours = false; return; }
            enCours = true;
            var s = (t - debut) / 1000;
            var cycle = 4.2;                         // durée d'une vague (s)
            var vague = Math.floor(s / cycle), phase = (s % cycle) / cycle;
            var drapeau = vague % 3 === 2;           // une vague sur trois : le drapeau
            var tete = -0.15 + phase * 1.3;          // position de la vague (0 → 1 sur la largeur)
            for (var i = 0; i < ampoules.length; i++) {
                var a = ampoules[i], u = a.x / largeur, lum;
                if (drapeau) {
                    // Verts, puis jaunes, puis rouges, puis tout ensemble.
                    var etape = Math.floor(phase * 4);
                    lum = (etape === 3 || etape === a.coul) ? 0.95 : 0.25;
                } else {
                    var dv = (u - tete) / 0.11;
                    lum = 0.3 + 0.7 * Math.exp(-dv * dv) + 0.12 * Math.sin(s * 2.3 + a.alea);
                }
                var dx = a.x - sx, dy = a.y - sy, dist = Math.sqrt(dx * dx + dy * dy);
                if (dist < 90) lum = Math.max(lum, 1 - dist / 110);
                if (a.v > 0) { lum = Math.max(lum, Math.min(1, a.v)); a.v -= 0.025; }
                lum = Math.max(0.2, Math.min(1, lum));
                a.verre.setAttribute('opacity', (0.35 + lum * 0.65).toFixed(2));
                a.halo.setAttribute('opacity', (Math.max(0, lum - 0.45) * 0.5).toFixed(2));
            }
            requestAnimationFrame(image);
        }
        function relancer() { if (!enCours && !document.hidden) { enCours = true; requestAnimationFrame(image); } }
        document.addEventListener('visibilitychange', relancer);
        // Retour en haut de page (classe « is-scrolled » retirée par le site) : l'animation reprend.
        if (window.MutationObserver) new MutationObserver(suivreDefilement).observe(document.body, { attributes: true, attributeFilter: ['class'] });
        suivreDefilement();
        enCours = true;
        requestAnimationFrame(image);
    }

    // Petite gerbe d'étoiles à l'endroit touché.
    function eclat(x, y, couleur) {
        var c = document.createElement('canvas');
        c.className = 'ba-frise-eclat';
        document.body.appendChild(c);
        var ratio = Math.min(window.devicePixelRatio || 1, 2), ctx = c.getContext('2d');
        c.width = innerWidth * ratio; c.height = innerHeight * ratio; ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
        var ps = [], cols = [couleur, '#fcd116', '#fff'];
        for (var i = 0; i < 14; i++) {
            var a = Math.random() * Math.PI * 2, v = 60 + Math.random() * 120;
            ps.push({ x: x, y: y, vx: Math.cos(a) * v, vy: Math.sin(a) * v - 40, r: 2 + Math.random() * 3, c: cols[i % 3], rot: Math.random() * 6 });
        }
        var t0 = performance.now(), prec = t0;
        (function pas(t) {
            var dt = Math.min((t - prec) / 1000, .05), age = (t - t0) / 1000; prec = t;
            ctx.clearRect(0, 0, innerWidth, innerHeight);
            ps.forEach(function (p) {
                p.vy += 260 * dt; p.x += p.vx * dt; p.y += p.vy * dt; p.rot += 4 * dt;
                ctx.save(); ctx.globalAlpha = Math.max(0, 1 - age / 0.9); ctx.translate(p.x, p.y); ctx.rotate(p.rot); ctx.fillStyle = p.c;
                ctx.beginPath();
                for (var k = 0; k < 10; k++) { var an = -Math.PI / 2 + k * Math.PI / 5, rr = k % 2 ? p.r * .45 : p.r; ctx.lineTo(Math.cos(an) * rr, Math.sin(an) * rr); }
                ctx.closePath(); ctx.fill(); ctx.restore();
            });
            if (age < 0.9) requestAnimationFrame(pas); else c.remove();
        })(t0);
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', frise); else frise();

    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    // La pluie d'étoiles revient à chaque chargement de page (actualisation comprise).

    var COULEURS = ['#008751', '#fcd116', '#e8112d', '#fcd116'];
    var DUREE_EMISSION = 4200, DUREE_TOTALE = 8500;

    function lancer() {
        var c = document.createElement('canvas');
        c.setAttribute('aria-hidden', 'true');
        c.style.cssText = 'position:fixed;inset:0;width:100%;height:100%;pointer-events:none;z-index:950';
        document.body.appendChild(c);
        var ctx = c.getContext('2d');
        if (!ctx) { c.remove(); return; }

        var ratio = Math.min(window.devicePixelRatio || 1, 2), L, H;
        function taille() {
            L = window.innerWidth; H = window.innerHeight;
            c.width = Math.round(L * ratio); c.height = Math.round(H * ratio);
            ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
        }
        taille();
        window.addEventListener('resize', taille, { passive: true });

        var max = L < 768 ? 34 : 70;
        var parts = [], debut = performance.now(), dernier = debut, crees = 0;

        function nouvelle() {
            var etoile = Math.random() < 0.55;
            return {
                x: Math.random() * L,
                y: -20 - Math.random() * 40,
                v: 60 + Math.random() * 70,          // px/s
                oscA: 12 + Math.random() * 26,        // amplitude du balancement
                oscF: 0.6 + Math.random() * 1.1,
                ph: Math.random() * 6.28,
                r: etoile ? 4 + Math.random() * 5 : 3 + Math.random() * 3,
                rot: Math.random() * 6.28,
                vr: (Math.random() - 0.5) * 3,
                coul: COULEURS[(Math.random() * COULEURS.length) | 0],
                etoile: etoile,
                x0: 0
            };
        }

        function dessinerEtoile(r) {
            ctx.beginPath();
            for (var i = 0; i < 10; i++) {
                var a = -Math.PI / 2 + i * Math.PI / 5, rr = i % 2 ? r * 0.45 : r;
                ctx.lineTo(Math.cos(a) * rr, Math.sin(a) * rr);
            }
            ctx.closePath();
            ctx.fill();
        }

        function image(t) {
            var dt = Math.min((t - dernier) / 1000, 0.05), age = t - debut;
            dernier = t;
            // Émission progressive pendant les premières secondes.
            var cible = Math.min(max, Math.round(max * age / DUREE_EMISSION));
            while (crees < cible) { var p = nouvelle(); p.x0 = p.x; parts.push(p); crees++; }

            // Fondu final.
            var alpha = age > DUREE_TOTALE - 1500 ? Math.max(0, (DUREE_TOTALE - age) / 1500) : 1;
            ctx.clearRect(0, 0, L, H);
            for (var i = 0; i < parts.length; i++) {
                var q = parts[i];
                q.y += q.v * dt;
                q.ph += q.oscF * dt;
                q.rot += q.vr * dt;
                var x = q.x0 + Math.sin(q.ph) * q.oscA;
                if (q.y > H + 20) continue;
                ctx.save();
                ctx.globalAlpha = alpha * 0.92;
                ctx.translate(x, q.y);
                ctx.rotate(q.rot);
                ctx.fillStyle = q.coul;
                if (q.etoile) {
                    dessinerEtoile(q.r);
                } else {
                    // Confetti : petit rectangle qui « tourne » (largeur variable).
                    ctx.scale(1, Math.abs(Math.cos(q.ph * 2)) * 0.8 + 0.2);
                    ctx.fillRect(-q.r, -q.r * 0.45, q.r * 2, q.r * 0.9);
                }
                ctx.restore();
            }
            if (age < DUREE_TOTALE && !document.hidden) {
                requestAnimationFrame(image);
            } else {
                window.removeEventListener('resize', taille);
                c.remove();
            }
        }
        requestAnimationFrame(image);
    }

    // Après l'affichage de la page, pour ne pas retarder son chargement.
    if (document.readyState === 'complete') setTimeout(lancer, 400);
    else window.addEventListener('load', function () { setTimeout(lancer, 400); });
})();
