'use strict';
const CACHE='warborn-realms-9-0-0';
const scope=new URL(self.registration.scope);
const urls=['./','./index.html','./warborn.webmanifest','./warborn-icon.svg'].map(x=>new URL(x,scope).href);
self.addEventListener('install',e=>{e.waitUntil(caches.open(CACHE).then(c=>c.addAll(urls)).then(()=>self.skipWaiting()))});
self.addEventListener('activate',e=>{e.waitUntil(caches.keys().then(keys=>Promise.all(keys.filter(k=>k.startsWith('warborn-')&&k!==CACHE).map(k=>caches.delete(k)))).then(()=>self.clients.claim()))});
self.addEventListener('fetch',e=>{const u=new URL(e.request.url);if(e.request.method!=='GET'||u.origin!==scope.origin||!u.pathname.startsWith(scope.pathname))return;const known=urls.includes(u.href);if(!known&&e.request.mode!=='navigate')return;if(e.request.mode==='navigate'&&u.pathname!==scope.pathname&&u.pathname!==new URL('./index.html',scope).pathname)return;e.respondWith(fetch(e.request).then(res=>{if(res.ok&&known){const copy=res.clone();caches.open(CACHE).then(c=>c.put(e.request,copy)).catch(()=>{})}return res}).catch(async()=>{const c=await caches.open(CACHE);return await c.match(e.request)||await c.match(urls[1])||Response.error()}))});
