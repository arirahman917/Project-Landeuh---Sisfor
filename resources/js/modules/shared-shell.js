import { initHeader } from './header';

let authModulePromise = null;
function loadAuthModals() {
    if (!authModulePromise) {
        authModulePromise = import('./auth-modals').then((mod) => {
            mod.initAuthModals();
            return mod;
        });
    }
    return authModulePromise;
}

let footerModalPromise = null;
function loadFooterLegalModal() {
    if (!footerModalPromise) {
        footerModalPromise = import('./footer-legal-modal');
    }
    return footerModalPromise;
}

// Register lightweight lazy stubs immediately so inline onclick handlers always work
window.openLoginModal = (redirectUrl) => {
    loadAuthModals().then(() => window.openLoginModal(redirectUrl));
};
window.openRegisterModal = (redirectUrl) => {
    loadAuthModals().then(() => window.openRegisterModal(redirectUrl));
};
window.openForgotPasswordModal = () => {
    loadAuthModals().then(() => window.openForgotPasswordModal());
};
window.openFooterModal = (type) => {
    loadFooterLegalModal().then((mod) => mod.openFooterModal(type));
};
window.closeFooterModal = () => {
    loadFooterLegalModal().then((mod) => mod.closeFooterModal());
};

export function initSharedShell() {
    initHeader();

    // Unified single IntersectionObserver for scroll-reveal & lazy Google Maps
    const revealTargets = document.querySelectorAll(
        '[data-footer-col], [data-fasilitas-item], [data-fasilitas-animate], [data-jelajahi-title], [data-jelajahi-card], [data-faq-heading], [data-faq-item], [data-partner-heading]'
    );

    if (revealTargets.length > 0 && 'IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const el = entry.target;
                    if (el.hasAttribute('data-footer-col')) {
                        el.classList.add('footer-visible');
                    } else {
                        el.classList.add('is-visible');
                    }
                    revealObserver.unobserve(el);
                });
            },
            { threshold: 0.1 }
        );

        revealTargets.forEach((el) => revealObserver.observe(el));
    } else {
        revealTargets.forEach((el) => {
            el.classList.add(el.hasAttribute('data-footer-col') ? 'footer-visible' : 'is-visible');
        });
    }

    // Lazy-mount Google Maps iframe only when footer approaches viewport
    const mapContainer = document.getElementById('footerMapContainer');
    if (mapContainer && mapContainer.dataset.mapSrc) {
        const mountMap = () => {
            if (mapContainer.dataset.mounted) return;
            mapContainer.dataset.mounted = '1';
            const iframe = document.createElement('iframe');
            iframe.src = mapContainer.dataset.mapSrc;
            iframe.width = '100%';
            iframe.style.cssText = 'border:0; display:block;';
            iframe.allowFullscreen = true;
            iframe.loading = 'lazy';
            iframe.referrerPolicy = 'no-referrer-when-downgrade';
            iframe.title = 'Lokasi Landeuh Village Riverside';
            iframe.className = 'h-[100px] lg:h-[200px] rounded-[12px] lg:rounded-2xl w-full';
            mapContainer.innerHTML = '';
            mapContainer.appendChild(iframe);
        };

        if ('IntersectionObserver' in window) {
            const mapObserver = new IntersectionObserver(
                (entries) => {
                    if (entries.some((e) => e.isIntersecting)) {
                        mountMap();
                        mapObserver.disconnect();
                    }
                },
                { rootMargin: '300px 0px' }
            );
            mapObserver.observe(mapContainer);
        } else {
            mountMap();
        }
    }
}
