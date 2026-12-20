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

    document.addEventListener('click', (e) => {
        const authTrigger = e.target.closest('[data-auth-action]');
        if (authTrigger) {
            const action = authTrigger.dataset.authAction;
            if (authTrigger.dataset.closeMobile !== undefined && typeof window.closeMobileMenu === 'function') {
                window.closeMobileMenu();
            }
            loadAuthModals().then(() => {
                if (action === 'open-login') window.openLoginModal?.();
                else if (action === 'open-register') window.openRegisterModal?.();
                else if (action === 'close-login') window.closeLoginModal?.();
                else if (action === 'close-register') window.closeRegisterModal?.();
                else if (action === 'switch-to-register') {
                    window.closeLoginModal?.(true);
                    setTimeout(() => window.openRegisterModal?.('preserve'), 300);
                } else if (action === 'switch-to-login') {
                    window.closeRegisterModal?.(true);
                    setTimeout(() => window.openLoginModal?.('preserve'), 300);
                } else if (action === 'show-login-manual') window.showLoginManualForm?.();
                else if (action === 'show-login-main') window.showMainLogin?.();
                else if (action === 'show-forgot') window.openForgotPasswordModal?.();
                else if (action === 'show-reg-manual') window.showManualForm?.();
                else if (action === 'show-reg-main') window.showMainRegister?.();
                else if (action === 'finish-verif') window.finishVerification?.();
                else if (action === 'resend-verif') window.resendVerification?.();
                else if (action === 'toggle-pass') window.togglePasswordVisibility?.(authTrigger.dataset.targetInput);
            });
            return;
        }

        const footerOpen = e.target.closest('[data-footer-modal]');
        if (footerOpen) {
            e.preventDefault();
            window.openFooterModal?.(footerOpen.dataset.footerModal);
            return;
        }

        if (e.target.closest('[data-close-footer-modal]')) {
            window.closeFooterModal?.();
        }
    });

    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!form || !form.id) return;
        if (form.id === 'formLoginManual') {
            e.preventDefault();
            loadAuthModals().then(() => window.handleLoginSubmit?.(e));
        } else if (form.id === 'formForgotPassword') {
            e.preventDefault();
            loadAuthModals().then(() => window.handleForgotPasswordSubmit?.(e));
        } else if (form.id === 'formRegisterManual') {
            e.preventDefault();
            loadAuthModals().then(() => window.handleRegisterSubmit?.(e));
        }
    });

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
            iframe.loading = 'lazy';
            iframe.referrerPolicy = 'no-referrer-when-downgrade';
            iframe.title = 'Lokasi Landeuh Village Riverside';
            iframe.className = 'block border-0 h-[100px] lg:h-[200px] rounded-[12px] lg:rounded-2xl w-full';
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
