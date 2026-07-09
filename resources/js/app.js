import './bootstrap.js';

// Avoid stale PWA assets in local development, which can break Filament layout/styles.
if (['127.0.0.1', 'localhost'].includes(window.location.hostname) && 'serviceWorker' in navigator) {
	navigator.serviceWorker.getRegistrations().then((registrations) => {
		registrations.forEach((registration) => {
			registration.unregister();
		});
	});

	if ('caches' in window) {
		caches.keys().then((keys) => {
			keys.forEach((key) => caches.delete(key));
		});
	}
}
