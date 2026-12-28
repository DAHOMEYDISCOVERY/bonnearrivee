/* Bonne Arrivée — service worker (application installable et lecture hors connexion).
 *
 * - Pages : réseau d'abord ; la dernière version consultée est gardée pour être relue
 *   hors connexion. Sans réseau ni copie : page « Vous êtes hors ligne » (/hors-ligne).
 * - Fichiers du site (/assets, polices, images) : servis depuis le cache, mis à jour en
 *   arrière-plan.
 * - Jamais mis en cache : administration, formulaires, chat Kwaabo, paiements, autres sites.
 *
 * Changer VERSION remplace tous les caches à la prochaine visite.
 */
const VERSION = 'ba-2026-12-28';
const PAGES = VERSION + '-pages';
const STATIQUE = VERSION + '-statique';
const HORS_LIGNE = '/hors-ligne';

/* Pages utiles en voyage, gardées dès l'installation. */
const ESSENTIELLES = [
    HORS_LIGNE,
    '/',
    '/sejourner/toutes-les-infos-pratiques',
    '/checklist',
    '/convertisseur',
    '/guide-conversation',
    '/sejourner/toutes-les-infos-pratiques/nous-contacter',
];

const EXCLUS = /^\/(admin|livewire|filament|kwaabo|lettre|wadunu|recherche|sitemap|storage\/livewire-tmp)(\/|$|\?)/;
const PAGES_MAX = 60;
const STATIQUE_MAX = 250;

self.addEventListener('install', (event) => {
    event.waitUntil((async () => {
        const cache = await caches.open(PAGES);
        // Une page indisponible ne doit pas empêcher l'installation.
        await Promise.all(ESSENTIELLES.map((url) =>
            fetch(url, { credentials: 'same-origin' })
                .then((r) => (r.ok ? cache.put(url, r) : null))
                .catch(() => null)
        ));
        await self.skipWaiting();
    })());
});

self.addEventListener('activate', (event) => {
    event.waitUntil((async () => {
        const noms = await caches.keys();
        await Promise.all(noms.filter((n) => n.startsWith('ba-') && !n.startsWith(VERSION)).map((n) => caches.delete(n)));
        await self.clients.claim();
    })());
});

async function limiter(nom, max) {
    const cache = await caches.open(nom);
    const cles = await cache.keys();
    for (let i = 0; i < cles.length - max; i++) {
        await cache.delete(cles[i]);
    }
}

async function page(request) {
    const cache = await caches.open(PAGES);
    try {
        const reponse = await fetch(request);
        if (reponse.ok && reponse.type === 'basic') {
            cache.put(request, reponse.clone()).then(() => limiter(PAGES, PAGES_MAX));
        }
        return reponse;
    } catch (e) {
        return (await cache.match(request, { ignoreSearch: true }))
            || (await cache.match(HORS_LIGNE))
            || new Response('Hors ligne', { status: 503, headers: { 'Content-Type': 'text/plain; charset=utf-8' } });
    }
}

async function statique(request) {
    const cache = await caches.open(STATIQUE);
    const enCache = await cache.match(request);
    const reseau = fetch(request).then((reponse) => {
        if (reponse.ok && reponse.type === 'basic') {
            cache.put(request, reponse.clone()).then(() => limiter(STATIQUE, STATIQUE_MAX));
        }
        return reponse;
    }).catch(() => enCache);
    return enCache || reseau;
}

self.addEventListener('fetch', (event) => {
    const request = event.request;
    if (request.method !== 'GET') return;
    const url = new URL(request.url);
    if (url.origin !== self.location.origin || EXCLUS.test(url.pathname)) return;

    if (request.mode === 'navigate') {
        event.respondWith(page(request));
        return;
    }
    if (/^\/(assets|css|js|storage)\//.test(url.pathname) || /\.(css|js|woff2?|webp|png|jpe?g|svg|ico)$/i.test(url.pathname)) {
        event.respondWith(statique(request));
    }
});
