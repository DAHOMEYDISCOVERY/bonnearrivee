/*
 * Mesure d'audience des annonces partenaires (régie Bonne Arrivée).
 * Une annonce compte comme « vue » quand elle est au moins à moitié visible pendant
 * une seconde ; chaque clic sur un de ses liens est signalé. Envoi groupé et discret
 * (navigator.sendBeacon) vers /pub/mesure. Aucun cookie, aucune donnée personnelle.
 */
(function () {
    'use strict';
    var annonces = document.querySelectorAll('[data-pub-id]');
    if (!annonces.length || !window.fetch) return;

    var page = location.pathname, vues = {}, file = [], minuterie = null;

    function envoyer(corps) {
        var json = JSON.stringify(corps);
        try {
            if (navigator.sendBeacon && navigator.sendBeacon('/pub/mesure', new Blob([json], { type: 'text/plain' }))) return;
        } catch (e) { /* repli ci-dessous */ }
        try { fetch('/pub/mesure', { method: 'POST', body: json, keepalive: true, credentials: 'same-origin', headers: { 'Content-Type': 'text/plain' } }); } catch (e) { /* sans effet sur la page */ }
    }
    function vider() {
        if (!file.length) return;
        envoyer({ p: page, v: file.splice(0, 20) });
    }
    function vue(id) {
        if (vues[id]) return;
        vues[id] = true;
        file.push(+id);
        clearTimeout(minuterie);
        minuterie = setTimeout(vider, 1500);
    }

    if ('IntersectionObserver' in window) {
        var attente = new Map();
        var io = new IntersectionObserver(function (entrees) {
            entrees.forEach(function (e) {
                var id = e.target.getAttribute('data-pub-id');
                if (e.isIntersecting && e.intersectionRatio >= 0.5 && !e.target.hidden) {
                    if (!attente.has(e.target)) attente.set(e.target, setTimeout(function () { vue(id); io.unobserve(e.target); }, 1000));
                } else if (attente.has(e.target)) {
                    clearTimeout(attente.get(e.target));
                    attente.delete(e.target);
                }
            });
        }, { threshold: [0, 0.5, 1] });
        annonces.forEach(function (a) { io.observe(a); });
    }

    function clic(ev) {
        var lien = ev.target.closest && ev.target.closest('a[href]');
        var annonce = lien && lien.closest('[data-pub-id]');
        if (!annonce) return;
        var id = annonce.getAttribute('data-pub-id');
        vue(id);
        vider();
        envoyer({ p: page, c: +id });
    }
    document.addEventListener('click', clic, true);
    document.addEventListener('auxclick', function (ev) { if (ev.button === 1) clic(ev); }, true);
    document.addEventListener('visibilitychange', function () { if (document.visibilityState === 'hidden') vider(); });
    window.addEventListener('pagehide', vider);
})();
