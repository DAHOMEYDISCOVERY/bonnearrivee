/* Bonne Arrivée — décor des fêtes (du 15 décembre au 10 janvier, heure du Bénin).
   1. Une pluie légère d'étoiles et de confettis aux couleurs du Bénin, à chaque chargement de page,
      quelques secondes, sans jamais bloquer un clic (pointer-events: none).
   2. La classe html.ba-fetes : petite étoile dorée qui scintille sur le bouton Kwaabo.
   3. Un petit sapin en guirlande lumineuse à droite du logo de l'en-tête.
   Hors de la période, le script ne fait rien. Respecte « réduire les animations ». */
(function () {
    'use strict';

    // Date au Bénin (UTC+1, sans heure d'été).
    var d = new Date(Date.now() + 3600000);
    var mois = d.getUTCMonth(), jour = d.getUTCDate();
    var enFete = (mois === 11 && jour >= 15) || (mois === 0 && jour <= 10);
    if (!enFete) return;

    document.documentElement.classList.add('ba-fetes');

    /* Sapin en guirlande lumineuse, à droite du logo de l'en-tête. */
    function sapin() {
        // Le logo est dans un bloc filtré en blanc (brightness/invert) : le sapin est donc
        // posé dans l'en-tête lui-même, à côté du logo, pour garder ses couleurs.
        var entete = document.querySelector('.site-header');
        var logo = entete && entete.querySelector('.menuLogo .brand-logo img, .menuLogo');
        if (!logo || entete.querySelector('.ba-sapin')) return;
        var style = document.createElement('style');
        style.textContent =
            '.ba-sapin{position:absolute;z-index:5;width:40px;height:54px;pointer-events:none}' +
            '.ba-sapin svg{display:block;width:100%;height:100%;overflow:visible}' +
            '.ba-sapin .b{animation:baBulbe 1.8s ease-in-out infinite;animation-delay:var(--d)}' +
            '.ba-sapin .e{transform-origin:20px 6px;animation:baEtoile 3s ease-in-out infinite}' +
            '@keyframes baBulbe{0%,100%{opacity:.35}50%{opacity:1}}' +
            '@keyframes baEtoile{0%,100%{transform:scale(.9)}50%{transform:scale(1.12)}}' +
            '@media (max-width:767.98px){.ba-sapin{width:25px;height:34px}}' +
            '@media (prefers-reduced-motion:reduce){.ba-sapin .b,.ba-sapin .e{animation:none;opacity:1}}';
        document.head.appendChild(style);

        // Fil de la guirlande : zigzag qui s'élargit vers le bas, avec un léger affaissement.
        var fil = 'M20 10 Q15 15 11 18 Q20 21 29 19 Q19 26 8 29 Q20 33 32 31 Q19 38 5 41 Q20 46 35 44';
        var pts = [[17,13],[13,17],[20,19.6],[27,19.6],[22,23.5],[14,27],[9,29],[17,31.6],[25,32],[31,31.3],[25,35],[15,38.5],[7,40.6],[14,43.4],[22,44.6],[30,44.4]];
        var couleurs = ['#fcd116', '#e8112d', '#00a05d'];
        var bulbes = '';
        pts.forEach(function (p, i) {
            bulbes += '<circle class="b" cx="' + p[0] + '" cy="' + p[1] + '" r="1.9" fill="' + couleurs[i % 3] + '" style="--d:' + ((i * 0.37) % 1.8).toFixed(2) + 's"/>';
        });
        var etoile = '<path class="e" fill="#fcd116" d="M20 1l1.5 3.4 3.7.3-2.8 2.4.9 3.6L20 8.8l-3.3 1.9.9-3.6-2.8-2.4 3.7-.3z"/>';
        var span = document.createElement('span');
        span.className = 'ba-sapin';
        span.setAttribute('aria-hidden', 'true');
        span.innerHTML = '<svg viewBox="0 0 40 54" xmlns="http://www.w3.org/2000/svg">' +
            '<path d="' + fil + '" fill="none" stroke="#fcd116" stroke-opacity=".75" stroke-width="1" stroke-linecap="round"/>' +
            '<rect x="18.3" y="46.5" width="3.4" height="5" rx="1" fill="#fcd116" fill-opacity=".75"/>' +
            bulbes + etoile + '</svg>';
        if (getComputedStyle(entete).position === 'static') entete.style.position = 'relative';
        entete.appendChild(span);

        // À droite du logo sur ordinateur ; à gauche sur mobile (à droite, la langue est trop proche).
        function placer() {
            var h = entete.getBoundingClientRect(), l = logo.getBoundingClientRect();
            if (!l.width) return;
            var mobile = window.innerWidth < 768, w = mobile ? 25 : 40, ht = mobile ? 34 : 54;
            span.style.left = Math.round(mobile ? l.left - h.left - w - 8 : l.right - h.left + 12) + 'px';
            span.style.top = Math.round(l.bottom - h.top - ht - (mobile ? 4 : 6)) + 'px';
        }
        placer();
        window.addEventListener('resize', placer, { passive: true });
        window.addEventListener('load', placer);
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', sapin); else sapin();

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
