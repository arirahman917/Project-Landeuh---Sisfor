/* Service Worker untuk Web Push Admin Landeuh Village Riverside */
self.addEventListener('install', () => {
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(self.clients.claim());
});

self.addEventListener('push', (event) => {
    let payload = {};
    try {
        payload = event.data ? event.data.json() : {};
    } catch (e) {
        payload = {
            title: 'Landeuh Village Admin',
            body: event.data ? event.data.text() : 'Ada pembaruan reservasi baru.'
        };
    }

    const title = payload.title || 'Pesanan Baru Masuk';
    const options = {
        body: payload.body || 'Silakan buka dashboard admin untuk melihat detail.',
        icon: '/images/logo-landeuh.webp',
        badge: '/images/logo-landeuh.webp',
        tag: payload.tag || 'landeuh-admin-notif',
        renotify: true,
        vibrate: [250, 120, 250, 120, 250],
        data: {
            url: payload.url || '/admin/pesanan'
        }
    };

    event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const targetUrl = (event.notification.data && event.notification.data.url) || '/admin/pesanan';
    const absoluteTarget = new URL(targetUrl, self.location.origin).href;

    event.waitUntil(
        self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then((clientList) => {
            for (const client of clientList) {
                if (client.url.includes('/admin') && 'focus' in client) {
                    if ('navigate' in client) {
                        client.navigate(absoluteTarget);
                    }
                    return client.focus();
                }
            }
            if (self.clients.openWindow) {
                return self.clients.openWindow(absoluteTarget);
            }
            return null;
        })
    );
});
