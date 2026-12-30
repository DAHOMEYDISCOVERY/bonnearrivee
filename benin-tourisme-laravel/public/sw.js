/* Bonne Arrivée — service worker (application installable et lecture hors connexion).
 *
 * - Pages : réseau d'abord ; la dernière version consultée est gardée pour être relue
 *   hors connexion. Sans réseau ni copie : page « Vous êtes hors ligne » (/hors-ligne).
 * - Feuilles de style et scripts : servis depuis le cache, mis à jour en arrière-plan.
 * - Images et polices : servies depuis le cache si elles y sont, sinon téléchargées puis gardées.
 * - Photos de la galerie (/assets/img/galerie/) : jamais interceptées ni gardées (trop lourdes,
 *   et une file d'attente du cache retardait l'ouverture des grands formats).
 * - Jamais mis en cache : administration, formulaires, chat Kwaabo, paiements, autres sites.
 *
 * Changer VERSION remplace tous les caches à la prochaine visite.
 */
const VERSION = 'ba-2026-12-30';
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

// Le nettoyage parcourt tout le cache : une fois toutes les 30 secondes au plus, pas à chaque fichier.
const dernierNettoyage = {};
async function limiter(nom, max) {
    const maintenant = Date.now();
    if (dernierNettoyage[nom] && maintenant - dernierNettoyage[nom] < 30000) return;
    dernierNettoyage[nom] = maintenant;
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

// Images et polices : elles changent rarement. Copie en cache servie telle quelle ; sinon réseau, puis mise en cache.
async function image(request) {
    const cache = await caches.open(STATIQUE);
    const enCache = await cache.match(request);
    if (enCache) return enCache;
    const reponse = await fetch(request);
    if (reponse.ok && reponse.type === 'basic') {
        cache.put(request, reponse.clone()).then(() => limiter(STATIQUE, STATIQUE_MAX)).catch(() => {});
    }
    return reponse;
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
    if (url.pathname.startsWith('/assets/img/galerie/')) return;   // le navigateur s'en charge seul
    if (/\.(woff2?|webp|png|jpe?g|gif|svg|ico|avif)$/i.test(url.pathname)) {
        event.respondWith(image(request));
        return;
    }
    if (/^\/(assets|css|js|storage)\//.test(url.pathname) || /\.(css|js)$/i.test(url.pathname)) {
        event.respondWith(statique(request));
    }
});
