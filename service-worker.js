const CACHE_NAME = "pwa-vente-cache-v1";

const urlsToCache = [
    "/",
    "/index.php",
    "/app.php",
    "/offline.html",
    "/manifest.json",

    "/assets/css/style.css",

    "/assets/js/app.js",
    "/assets/js/db.js",
    "/assets/js/sync.js",
    "/assets/js/network.js",

    "/assets/images/icon-192.png",
    "/assets/images/icon-512.png"
];

// INSTALL
self.addEventListener("install", event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
        .then(cache => cache.addAll(urlsToCache))
    );
});

// ACTIVATE
self.addEventListener("activate", event => {
    console.log("Service Worker activé");
});

// FETCH
self.addEventListener("fetch", event => {

    event.respondWith(
        fetch(event.request)
        .catch(() => {
            return caches.match(event.request)
                .then(response => {
                    return response || caches.match("/offline.html");
                });
        })
    );

});