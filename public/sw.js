const CACHE_NAME = 'teamboard-static-v1';
const STATIC_ASSETS = ['/css/teamboard.css', '/css/accessibility.css', '/js/teamboard.js'];

self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_ASSETS)));
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((cacheNames) => Promise.all(
            cacheNames
                .filter((cacheName) => cacheName.startsWith('teamboard-static-') && cacheName !== CACHE_NAME)
                .map((cacheName) => caches.delete(cacheName)),
        )),
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    const requestUrl = new URL(event.request.url);
    const isStaticAsset = ['style', 'script', 'font', 'image'].includes(event.request.destination);

    if (event.request.method !== 'GET' || requestUrl.origin !== self.location.origin || !isStaticAsset) {
        return;
    }

    event.respondWith(
        caches.match(event.request).then((cachedResponse) => cachedResponse || fetch(event.request).then((response) => {
            if (response.ok) {
                const responseCopy = response.clone();
                caches.open(CACHE_NAME).then((cache) => cache.put(event.request, responseCopy));
            }

            return response;
        })),
    );
});