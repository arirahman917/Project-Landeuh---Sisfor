export function initHeader() {
    const btn = document.getElementById('mobileMenuBtn');
    const menu = document.getElementById('mobileMenu');
    const backdrop = document.getElementById('mobileMenuBackdrop');
    const barsIcon = document.getElementById('menuIconBars');
    const closeIcon = document.getElementById('menuIconClose');

    window.closeMobileMenu = function closeMobileMenu() {
        if (!menu) return;
        menu.classList.remove('is-open');
        menu.classList.add('is-closed');
        if (backdrop) {
            backdrop.classList.remove('is-open');
            backdrop.classList.add('is-closed');
        }
        if (btn) btn.setAttribute('aria-expanded', 'false');
        if (barsIcon && closeIcon) {
            barsIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
        }
    };

    window.openMobileMenu = function openMobileMenu() {
        if (!menu) return;
        menu.classList.remove('is-closed');
        menu.classList.add('is-open');
        if (backdrop) {
            backdrop.classList.remove('is-closed');
            backdrop.classList.add('is-open');
        }
        if (btn) btn.setAttribute('aria-expanded', 'true');
        if (barsIcon && closeIcon) {
            barsIcon.classList.add('hidden');
            closeIcon.classList.remove('hidden');
        }
    };

    window.toggleMobileMenu = function toggleMobileMenu() {
        if (!menu) return;
        if (menu.classList.contains('is-open')) {
            window.closeMobileMenu();
        } else {
            window.openMobileMenu();
        }
    };

    if (btn) {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            window.toggleMobileMenu();
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', () => window.closeMobileMenu());
    }

    document.addEventListener('click', (e) => {
        if (menu && menu.classList.contains('is-open')) {
            if (!menu.contains(e.target) && (!btn || !btn.contains(e.target))) {
                window.closeMobileMenu();
            }
        }
    });

    document.querySelectorAll('.mobile-nav-link').forEach((link) => {
        link.addEventListener('click', () => window.closeMobileMenu());
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && menu && menu.classList.contains('is-open')) {
            window.closeMobileMenu();
        }
    });

    const header = document.getElementById('mainHeader');
    if (!header) return;

    const searchBar = document.getElementById('searchBarFixed');
    let cachedHeaderHeight = 0;

    if (searchBar) {
        searchBar.style.transition = 'transform 0.38s cubic-bezier(0.4,0,0.2,1)';
        const updateTop = () => {
            cachedHeaderHeight = header.offsetHeight;
            searchBar.style.top = `${cachedHeaderHeight}px`;
        };
        requestAnimationFrame(updateTop);
        window.addEventListener('resize', updateTop, { passive: true });
    }

    let lastScrollY = window.scrollY;
    let ticking = false;

    window.addEventListener(
        'scroll',
        () => {
            if (menu && menu.classList.contains('is-open') && Math.abs(window.scrollY - lastScrollY) > 25) {
                window.closeMobileMenu();
            }

            if (!ticking) {
                window.requestAnimationFrame(() => {
                    const currentY = window.scrollY;
                    if (!cachedHeaderHeight) {
                        cachedHeaderHeight = header.offsetHeight;
                    }

                    if (currentY <= 0) {
                        header.style.transform = 'translateY(0)';
                        if (searchBar) searchBar.style.transform = 'translateY(0)';
                    } else if (currentY > lastScrollY && (!menu || !menu.classList.contains('is-open'))) {
                        header.style.transform = 'translateY(-100%)';
                        if (searchBar) searchBar.style.transform = `translateY(-${cachedHeaderHeight}px)`;
                    } else {
                        header.style.transform = 'translateY(0)';
                        if (searchBar) searchBar.style.transform = 'translateY(0)';
                    }

                    lastScrollY = currentY;
                    ticking = false;
                });
                ticking = true;
            }
        },
        { passive: true }
    );
}
