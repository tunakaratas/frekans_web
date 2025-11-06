const CACHE_NAME = 'frekans-v1.0.0';
const RUNTIME_CACHE = 'frekans-runtime-v1.0.0';
const OFFLINE_URL = '/frekans_web/index.php';

const STATIC_CACHE_URLS = [
    '/frekans_web/',
    '/frekans_web/index.php',
    '/frekans_web/diseases.php',
    '/frekans_web/about.php',
    '/frekans_web/settings.php',
    '/frekans_web/assets/css/light.css',
    '/frekans_web/assets/js/main.js',
    '/frekans_web/manifest.json'
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(STATIC_CACHE_URLS).catch(() => {});
        })
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames.map((cacheName) => {
                    if (cacheName !== CACHE_NAME && cacheName !== RUNTIME_CACHE) {
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );
    return self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);

    if (url.origin !== location.origin) {
        return;
    }

    if (request.method !== 'GET') {
        return;
    }

    if (url.pathname.includes('/assets/audio/')) {
        event.respondWith(
            caches.open(RUNTIME_CACHE).then((cache) => {
                return cache.match(request).then((cachedResponse) => {
                    if (cachedResponse) {
                        fetch(request).then((response) => {
                            if (response.status === 200) {
                                cache.put(request, response.clone());
                            }
                        }).catch(() => {});
                        return cachedResponse;
                    }
                    return fetch(request).then((response) => {
                        if (response.status === 200) {
                            cache.put(request, response.clone());
                        }
                        return response;
                    }).catch(() => {
                        return cache.match(request);
                    });
                });
            })
        );
        return;
    }

    if (url.pathname.includes('.php') || url.pathname === '/frekans_web/' || url.pathname === '/frekans_web') {
        event.respondWith(
            fetch(request).then((response) => {
                const responseClone = response.clone();
                caches.open(RUNTIME_CACHE).then((cache) => {
                    cache.put(request, responseClone);
                });
                return response;
            }).catch(() => {
                return caches.match(request).then((cachedResponse) => {
                    if (cachedResponse) {
                        return cachedResponse;
                    }
                    if (request.mode === 'navigate') {
                        return caches.match(OFFLINE_URL);
                    }
                });
            })
        );
        return;
    }

    event.respondWith(
        caches.match(request).then((cachedResponse) => {
            if (cachedResponse) {
                return cachedResponse;
            }

            return fetch(request).then((response) => {
                if (!response || response.status !== 200 || response.type !== 'basic') {
                    return response;
                }

                const responseToCache = response.clone();
                caches.open(RUNTIME_CACHE).then((cache) => {
                    cache.put(request, responseToCache);
                });

                return response;
            }).catch(() => {
                if (request.destination === 'image') {
                    return new Response('', { status: 404 });
                }
            });
        })
    );
});

self.addEventListener('message', (event) => {
    if (event.data && event.data.type === 'SKIP_WAITING') {
        self.skipWaiting();
    }
});

