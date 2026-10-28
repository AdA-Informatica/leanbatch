
const CACHE_NAME = 'leanbatch-static-v2';
const OFFLINE_URL = './offline.html';

/**
 * Routes that must always use the server.
 * These pages may contain authenticated or user-specific data.
 */
const NETWORK_ONLY_ROUTES = [
    /^\/$/,
    /^\/home\/?$/,

    // Ingredients
    /^\/ingredients(?:\/|$)/,

    // Recipes
    /^\/recipes(?:\/|$)/,

    // Tags
    /^\/tags(?:\/|$)/,

    // Recommendations
    /^\/recommendations(?:\/|$)/,

    // Barcode scanning and scan history
    /^\/scan(?:\/|$)/,

    // Weekly menu
    /^\/weekly-menu(?:\/|$)/,

    // Profile and password management
    /^\/profile(?:\/|$)/,

    // Authentication
    /^\/login\/?$/,
    /^\/logout\/?$/,
    /^\/register\/?$/,
    /^\/password(?:\/|$)/,

    // API endpoints, if added
    /^\/api(?:\/|$)/,

    // Administrative routes, if added
    /^\/admin(?:\/|$)/,
];

/**
 * Install the service worker and cache the offline page.
 */
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then(async (cache) => {
            try {
                await cache.add(OFFLINE_URL);
            } catch (error) {
                console.error('Failed to cache offline page:', error);
            }
        })
    );

    self.skipWaiting();
});

/**
 * Remove outdated LeanBatch caches.
 */
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((cacheNames) =>
            Promise.all(
                cacheNames
                    .filter((name) => name.startsWith('leanbatch-'))
                    .filter((name) => name !== CACHE_NAME)
                    .map((name) => caches.delete(name))
            )
        )
    );

    self.clients.claim();
});

/**
 * Handle requests.
 */
self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);

    // Only handle GET requests to this website.
    if (
        request.method !== 'GET' ||
        url.origin !== self.location.origin
    ) {
        return;
    }

    const pathname = url.pathname;

    // Never cache Laravel routes containing dynamic or private data.
    const isNetworkOnlyRoute = NETWORK_ONLY_ROUTES.some((pattern) =>
        pattern.test(pathname)
    );

    if (isNetworkOnlyRoute) {
        // Try the server first. If offline, show the offline page.
        event.respondWith(
            fetch(request).catch(async () => {
                const cache = await caches.open(CACHE_NAME);

                return (
                    await cache.match(OFFLINE_URL)
                ) || new Response(
                    'You are offline. Please reconnect and try again.',
                    {
                        status: 503,
                        headers: {
                            'Content-Type': 'text/plain; charset=utf-8',
                        },
                    }
                );
            })
        );

        return;
    }

    // Cache only static Vite assets and app pwa-icons.
    const isStaticAsset =
        /\/build\/assets\/[^/]+$/.test(pathname) ||
        /\/icons\/[^/]+\.png$/i.test(pathname);

    if (isStaticAsset) {
        event.respondWith(
            caches.open(CACHE_NAME).then(async (cache) => {
                const cachedResponse = await cache.match(request);

                if (cachedResponse) {
                    return cachedResponse;
                }

                const response = await fetch(request);

                if (response.ok && response.type === 'basic') {
                    await cache.put(request, response.clone());
                }

                return response;
            })
        );

        return;
    }

    // Navigation requests are network-first and are never cached.
    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request).catch(async () => {
                const cache = await caches.open(CACHE_NAME);

                return (
                    await cache.match(OFFLINE_URL)
                ) || new Response(
                    'You are offline. Please reconnect and try again.',
                    {
                        status: 503,
                        headers: {
                            'Content-Type': 'text/plain; charset=utf-8',
                        },
                    }
                );
            })
        );
    }
});
