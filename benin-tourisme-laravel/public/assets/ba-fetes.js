/* Bonne Arrivée — décor des fêtes (du 15 décembre au 10 janvier, heure du Bénin).
   1. Une pluie légère d'étoiles et de confettis aux couleurs du Bénin, une fois par visite,
      quelques secondes, sans jamais bloquer un clic (pointer-events: none).
   2. La classe html.ba-fetes : petite étoile dorée qui scintille sur le bouton Kwaabo.
   Hors de la période, le script ne fait rien. Respecte « réduire les animations ». */
(function () {
    'use strict';

    // Date au Bénin (UTC+1, sans heure d'été).
    var d = new Date(Date.now() + 3600000);
    var mois = d.getUTCMonth(), jour = d.getUTCDate();
    var enFete = (mois === 11 && jour >= 15) || (mois === 0 && jour <= 10);
    if (!enFete) return;

    document.documentElement.classList.add('ba-fetes');

    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    try {
        if (sessionStorage.getItem('ba-fetes-pluie')) return;
        sessionStorage.setItem('ba-fetes-pluie', '1');
    } catch (e) { /* navigation privée : on montre la pluie */ }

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
