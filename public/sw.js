/**
 * Service worker of the web app.
 *
 * It only takes care of the offline case: if a page cannot be loaded because the device has no connection, the small page
 * /offline.html is shown instead of the error page of the browser. Pages, images, scripts, ... are NOT cached and always come
 * from the network, so the visitors never see outdated content.
 *
 * It has to be located in the root directory of the site (/sw.js), because it can only control the pages below its own path.
 * After a change of the precached files increase the VERSION, so the old cache is dropped.
 */
const VERSION = 'v1';
const CACHE_NAME = 'sfb-offline-' + VERSION;
const OFFLINE_URL = '/offline.html';
const PRECACHE_URLS = [
  OFFLINE_URL,
  '/assets/images/sfb/icons/icon-192.png'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then((cache) => cache.addAll(PRECACHE_URLS))
      .then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys()
      .then((names) => Promise.all(
        names
          .filter((name) => name.startsWith('sfb-offline-') && name !== CACHE_NAME)
          .map((name) => caches.delete(name))
      ))
      .then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', (event) => {
  const request = event.request;

  // only page navigations are handled, everything else is left to the browser
  if (request.mode !== 'navigate' || request.method !== 'GET') {
    return;
  }

  event.respondWith(
    fetch(request).catch(() => caches.match(OFFLINE_URL))
  );
});
