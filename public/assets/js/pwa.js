// Registers the service worker (/sw.js) of the web app. It needs HTTPS (or localhost) and is skipped by browsers without support.
if ('serviceWorker' in navigator) {
  window.addEventListener('load', function () {
    navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(function (error) {
      console.warn('Service worker could not be registered:', error);
    });
  });
}
