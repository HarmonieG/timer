// Service worker : permet d'ouvrir l'app sans réseau.
// Les données (donnees.php, GitHub) ne passent jamais par le cache.
const CACHE = "timer-v2";
const SHELL = ["./", "index.html", "manifest.webmanifest", "icon-180.png", "icon-192.png", "icon-512.png",
  "polices/fredoka-600.woff2", "polices/fraunces-400-italique.woff2", "polices/work-sans-400.woff2", "polices/work-sans-500.woff2", "polices/work-sans-600.woff2"];

self.addEventListener("install", (e) => {
  e.waitUntil(caches.open(CACHE).then((c) => c.addAll(SHELL)).then(() => self.skipWaiting()));
});

self.addEventListener("activate", (e) => {
  e.waitUntil(
    caches.keys()
      .then((keys) => Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k))))
      .then(() => self.clients.claim())
  );
});

self.addEventListener("fetch", (e) => {
  const req = e.request;
  if (req.method !== "GET") return;
  const url = new URL(req.url);
  if (url.hostname === "api.github.com" || url.pathname.endsWith(".php")) return;

  // Pages et fichiers de l'app : réseau d'abord (pour les mises à jour), cache si hors ligne.
  if (url.origin === self.location.origin) {
    e.respondWith(
      fetch(req)
        .then((res) => {
          if (res.ok) { const copy = res.clone(); caches.open(CACHE).then((c) => c.put(req, copy)); }
          return res;
        })
        .catch(() => caches.match(req).then((r) => r || caches.match("index.html")))
    );
  }
});
