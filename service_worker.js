const staticCacheName = 'site-static'; // nom du cache
const src = [   // éléments à mettre en cache
    '/index.php',
    '/favicon.ico',
    '/controllers/Login.php',
    '/views/templates/login.tpl',
    '/views/login/index.tpl',
    '/assets/app.js',
    '/assets/login.js',
    '/assets/login.css',
];

if (navigator.onLine) {
    console.log("En ligne");
} else {
    console.log("Hors ligne");
}

// installation du service worker
self.addEventListener('install', evt => {  // on vérifie que le service worker est bien installé
    //console.log('service worker has been installed');
    evt.waitUntil(     // pour celà, le site web va attendre la mise en cache des éléments
        caches.open(staticCacheName).then(cache => {
            console.log('caching shell assets');
            cache.addAll(src);  // mise en cache des éléments
        })
    );
});

// activation du service worker
self.addEventListener('activate', evt => {  
    //console.log('service worker has been activated');
 });

 // listes des évènements fetch
 self.addEventListener('fetch', evt => {
    //console.log('fetch event', evt);
    evt.respondWith(  // récupération des ressources mises en cache
        caches.match(evt.request).then(cacheRes => {
            return cacheRes || fetch(evt.request);
        })
    );
 });