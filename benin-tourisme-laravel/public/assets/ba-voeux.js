/*
 * Bonne Arrivée — petite étiquette de vœux suspendue à la guirlande des fêtes (ba-fetes.js),
 * sur la page d'accueil uniquement. Elle se balance doucement au bout de son fil.
 *   - jusqu'au 31 décembre : « Joyeuses fêtes de fin d'année ! »
 *   - du 1er au 10 janvier : « Bonne et heureuse année 2027 ! »
 * La croix la masque (mémorisé sur l'appareil pour la période en cours). Elle disparaît avec la
 * guirlande quand on fait défiler la page. Textes dans la langue de la page.
 */
(function () {
    'use strict';
    if (!document.body || !document.body.classList.contains('home')) {
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', verifier);
        return;
    }
    demarrer();

    function verifier() { if (document.body.classList.contains('home')) demarrer(); }

    function demarrer() {
        var benin = new Date(Date.now() + 3600000);              // heure du Bénin (UTC+1)
        var m = benin.getUTCMonth(), j = benin.getUTCDate();
        var quand = m === 11 && j >= 15 ? 'noel' : (m === 0 && j <= 10 ? 'an' : null);
        if (/[?&]voeux=an\b/.test(location.search)) quand = 'an';
        if (!quand) return;
        var cle = 'ba-voeux-ferme-' + quand + '-' + (m === 11 ? benin.getUTCFullYear() + 1 : benin.getUTCFullYear());
        try { if (localStorage.getItem(cle)) return; } catch (e) { /* stockage indisponible : on affiche */ }

        var langue = (document.documentElement.lang || 'fr').slice(0, 2);
        var T = {
            fr: { noel: 'Joyeuses fêtes de fin d’année\u00a0!', an: 'Bonne et heureuse année 2027\u00a0!', fermer: 'Fermer le message de vœux' },
            en: { noel: 'Happy holidays!', an: 'Happy New Year 2027!', fermer: 'Close the greetings' },
            es: { noel: '¡Felices fiestas!', an: '¡Feliz Año Nuevo 2027!', fermer: 'Cerrar el mensaje' },
            pt: { noel: 'Boas festas!', an: 'Feliz Ano Novo 2027!', fermer: 'Fechar a mensagem' },
            zh: { noel: '节日快乐！', an: '2027 新年快乐！', fermer: '关闭祝福' }
        }[langue] || null;
        if (!T) return;

        var css = document.createElement('style');
        css.textContent =
            '.ba-vx-tag{position:absolute;top:3px;left:50%;transform:translateX(-50%);display:flex;flex-direction:column;align-items:center;pointer-events:auto;z-index:2}' +
            '.ba-vx-tag__fil{width:1px;height:34px;background:rgba(16,37,27,.75)}' +
            '.ba-vx-tag__carte{display:inline-flex;align-items:center;gap:6px;margin:0;padding:4px 5px 4px 13px;border:1px solid rgba(252,209,22,.75);border-radius:999px;background:#fffcf2;color:#0b3d2c;font:700 13px/1.2 Montserrat,system-ui,-apple-system,"Segoe UI","PingFang SC",sans-serif;white-space:nowrap;box-shadow:0 10px 24px -12px rgba(11,61,44,.75);transform-origin:50% -34px;animation:baVxBalance 5s ease-in-out infinite}' +
            '@keyframes baVxBalance{0%,100%{transform:rotate(-1.8deg)}50%{transform:rotate(1.8deg)}}' +
            '.ba-vx-tag__x{display:inline-grid;place-items:center;width:26px;height:26px;padding:0;border:0;border-radius:50%;background:transparent;color:inherit;cursor:pointer}' +
            '.ba-vx-tag__x:hover{background:rgba(11,61,44,.08)}' +
            '.ba-vx-tag__x:focus-visible{outline:2px solid #e8112d;outline-offset:1px}' +
            '@media (max-width:767.98px){.ba-vx-tag__fil{height:28px}.ba-vx-tag__carte{font-size:12px;padding:3px 4px 3px 11px;transform-origin:50% -28px}.ba-vx-tag__x{width:22px;height:22px}}' +
            '@media (prefers-reduced-motion:reduce){.ba-vx-tag__carte{animation:none}}';
        document.head.appendChild(css);

        var essais = 0;
        (function accrocher() {
            var frise = document.querySelector('.ba-frise');
            if (!frise) { if (++essais < 40) setTimeout(accrocher, 150); return; }   // guirlande pas encore posée
            var tag = document.createElement('div');
            tag.className = 'ba-vx-tag';
            tag.setAttribute('data-ba-just', 'non');
            tag.innerHTML =
                '<span class="ba-vx-tag__fil" aria-hidden="true"></span>' +
                '<p class="ba-vx-tag__carte" role="status"><span>' + T[quand] + '</span>' +
                '<button type="button" class="ba-vx-tag__x" aria-label="' + T.fermer + '">' +
                '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>' +
                '</button></p>';
            // La guirlande est décorative (masquée aux lecteurs d'écran) ; l'étiquette, elle, se lit.
            frise.removeAttribute('aria-hidden');
            var dessin = frise.querySelector('svg');
            if (dessin) dessin.setAttribute('aria-hidden', 'true');
            frise.appendChild(tag);
            tag.querySelector('.ba-vx-tag__x').addEventListener('click', function () {
                tag.remove();
                try { localStorage.setItem(cle, '1'); } catch (e) { /* sans effet */ }
            });
        })();
    }
})();
