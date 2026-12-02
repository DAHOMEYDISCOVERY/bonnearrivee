/* Bannières publicitaires (x-pub.banniere) : rotation douce quand plusieurs campagnes partagent un emplacement. */
(function () {
    function init(zone) {
        var piste = zone.querySelector('[data-pub-rotation]');
        if (!piste) return;
        var items = piste.querySelectorAll('.pub-annonce');
        var compteur = zone.querySelector('[data-pub-compteur]');
        var i = 0, timer = null;
        var calme = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        function montre(k) {
            i = (k + items.length) % items.length;
            items.forEach(function (el, j) { el.hidden = j !== i; });
            if (compteur) compteur.textContent = (i + 1) + ' / ' + items.length;
        }
        function relance() { if (calme) return; clearInterval(timer); timer = setInterval(function () { montre(i + 1); }, 7000); }
        var p = zone.querySelector('[data-pub-prec]'), s = zone.querySelector('[data-pub-suiv]');
        if (p) p.addEventListener('click', function () { montre(i - 1); relance(); });
        if (s) s.addEventListener('click', function () { montre(i + 1); relance(); });
        zone.addEventListener('mouseenter', function () { clearInterval(timer); });
        zone.addEventListener('mouseleave', relance);
        relance();
    }
    function go() { document.querySelectorAll('[data-pub]').forEach(init); }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', go); else go();
})();
