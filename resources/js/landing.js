import { initSharedShell } from './modules/shared-shell';

function toIsoDate(d) {
    const year = d.getFullYear();
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

function hydrateDeferredMedia(el) {
    if (!el || el.dataset.hydrated) return;
    el.dataset.hydrated = '1';

    if (el.tagName === 'PICTURE') {
        el.querySelectorAll('source[data-srcset]').forEach((src) => {
            src.srcset = src.dataset.srcset;
            src.removeAttribute('data-srcset');
        });
        const img = el.querySelector('img');
        if (img) {
            if (img.dataset.srcset) {
                img.srcset = img.dataset.srcset;
                img.removeAttribute('data-srcset');
            }
            if (img.dataset.src) {
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
            }
        }
    } else if (el.tagName === 'IMG') {
        if (el.dataset.srcset) {
            el.srcset = el.dataset.srcset;
            el.removeAttribute('data-srcset');
        }
        if (el.dataset.src) {
            el.src = el.dataset.src;
            el.removeAttribute('data-src');
        }
    }
}

function initHero() {
    const carousel = document.getElementById('hero-carousel');
    if (!carousel) return;

    // 1. Progressive Hero Carousel (never competes with LCP slide #1 at initial load)
    const slides = carousel.querySelectorAll('.slide-item');
    if (slides.length > 1) {
        let currentSlide = 0;

        // Pre-hydrate next slide slightly before its transition
        setTimeout(() => hydrateDeferredMedia(slides[1]), 3500);

        setInterval(() => {
            const nextSlide = (currentSlide + 1) % slides.length;
            hydrateDeferredMedia(slides[nextSlide]);

            slides[currentSlide].classList.remove('opacity-100');
            slides[currentSlide].classList.add('opacity-0');
            currentSlide = nextSlide;
            slides[currentSlide].classList.remove('opacity-0');
            slides[currentSlide].classList.add('opacity-100');

            // Pre-hydrate the upcoming slide for next cycle
            const upcoming = (currentSlide + 1) % slides.length;
            hydrateDeferredMedia(slides[upcoming]);
        }, 5000);
    }

    // 2. Datepicker: native default text + lazy-load Flatpickr on first interaction
    const dateInput = document.getElementById('dateRangePicker');
    if (dateInput) {
        const today = new Date();
        const tomorrow = new Date(today.getTime() + 24 * 60 * 60 * 1000);
        const fmt = { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' };
        dateInput.value = `${today.toLocaleDateString('id-ID', fmt)} - ${tomorrow.toLocaleDateString('id-ID', fmt)}`;
        dateInput.dataset.isoRange = `${toIsoDate(today)} to ${toIsoDate(tomorrow)}`;

        let dpPromise = null;
        const prefetchDp = () => {
            if (!dpPromise) {
                dpPromise = import('./modules/hero-datepicker');
            }
            return dpPromise;
        };

        const openDatepicker = () => {
            prefetchDp().then((mod) => mod.mountHeroDatepicker(dateInput, true));
        };

        dateInput.addEventListener('pointerenter', prefetchDp, { once: true, passive: true });
        dateInput.addEventListener('touchstart', prefetchDp, { once: true, passive: true });
        dateInput.addEventListener('focus', openDatepicker);
        dateInput.addEventListener('click', openDatepicker);
    }

    // 3. Akomodasi Dropdown
    const akomodasiContainer = document.getElementById('akomodasiPickerContainer');
    const akomodasiTrigger = document.getElementById('akomodasiPickerTrigger');
    const akomodasiDropdown = document.getElementById('akomodasiPickerDropdown');
    const akomodasiLabel = document.getElementById('akomodasiPickerLabel');
    const akomodasiInput = document.getElementById('jenisAkomodasiInput');
    const akomodasiChevron = document.getElementById('akomodasiPickerChevron');
    const akomodasiOptions = document.querySelectorAll('.akomodasi-opt');

    if (akomodasiTrigger && akomodasiDropdown && akomodasiContainer) {
        akomodasiTrigger.addEventListener('click', () => {
            akomodasiDropdown.classList.toggle('opacity-0');
            akomodasiDropdown.classList.toggle('invisible');
            akomodasiDropdown.classList.toggle('translate-y-[-10px]');
            akomodasiChevron?.classList.toggle('rotate-180');
        });

        akomodasiOptions.forEach((option) => {
            option.addEventListener('click', (e) => {
                const value = e.currentTarget.getAttribute('data-value');
                if (akomodasiLabel) akomodasiLabel.textContent = value;
                if (akomodasiInput) akomodasiInput.value = value;
                akomodasiDropdown.classList.add('opacity-0', 'invisible', 'translate-y-[-10px]');
                akomodasiChevron?.classList.remove('rotate-180');
            });
        });

        document.addEventListener('click', (e) => {
            if (!akomodasiContainer.contains(e.target)) {
                akomodasiDropdown.classList.add('opacity-0', 'invisible', 'translate-y-[-10px]');
                akomodasiChevron?.classList.remove('rotate-180');
            }
        });
    }

    // 4. Guest Picker Counter
    const guestPickerTrigger = document.getElementById('guestPickerTrigger');
    const guestPickerDropdown = document.getElementById('guestPickerDropdown');
    const guestPickerContainer = document.getElementById('guestPickerContainer');
    const guestPickerLabel = document.getElementById('guestPickerLabel');
    const guestPickerChevron = document.getElementById('guestPickerChevron');
    const heroDewasaInput = document.getElementById('heroDewasaInput');
    const valDewasa = document.getElementById('val-dewasa');
    const btnMinDewasa = document.getElementById('btn-min-dewasa');
    const btnPlusDewasa = document.getElementById('btn-plus-dewasa');
    const btnSelesaiGuest = document.getElementById('btn-selesai-guest');

    function updateGuestUI() {
        const val = parseInt(heroDewasaInput.value, 10) || 2;
        if (valDewasa) valDewasa.textContent = String(val);
        if (guestPickerLabel) guestPickerLabel.textContent = `${val} Tamu`;
        if (btnMinDewasa) btnMinDewasa.disabled = val <= 1;
        if (btnPlusDewasa) btnPlusDewasa.disabled = val >= 10;
    }

    function toggleGuestDropdown() {
        if (!guestPickerDropdown) return;
        guestPickerDropdown.classList.toggle('hidden');
        guestPickerChevron?.classList.toggle('rotate-180');
    }

    if (guestPickerTrigger) {
        guestPickerTrigger.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleGuestDropdown();
        });
    }
    if (guestPickerDropdown) {
        guestPickerDropdown.addEventListener('click', (e) => e.stopPropagation());
    }
    if (btnSelesaiGuest) {
        btnSelesaiGuest.addEventListener('click', (e) => {
            e.preventDefault();
            toggleGuestDropdown();
        });
    }
    document.addEventListener('click', (e) => {
        if (guestPickerDropdown && guestPickerContainer && !guestPickerContainer.contains(e.target)) {
            guestPickerDropdown.classList.add('hidden');
            guestPickerChevron?.classList.remove('rotate-180');
        }
    });

    if (btnMinDewasa && heroDewasaInput) {
        btnMinDewasa.addEventListener('click', () => {
            const cur = parseInt(heroDewasaInput.value, 10) || 2;
            if (cur > 1) {
                heroDewasaInput.value = String(cur - 1);
                updateGuestUI();
            }
        });
    }
    if (btnPlusDewasa && heroDewasaInput) {
        btnPlusDewasa.addEventListener('click', () => {
            const cur = parseInt(heroDewasaInput.value, 10) || 2;
            if (cur < 10) {
                heroDewasaInput.value = String(cur + 1);
                updateGuestUI();
            }
        });
    }

    // 5. Tombol Cari (works accurately whether Flatpickr was opened or not)
    const btnCariHero = document.getElementById('btnCariHero');
    if (btnCariHero) {
        btnCariHero.addEventListener('click', (e) => {
            e.preventDefault();
            const jenis = akomodasiInput ? akomodasiInput.value : 'Semua Akomodasi';
            let tgl = '';
            const fp = dateInput ? dateInput._flatpickr : null;
            if (fp && fp.selectedDates && fp.selectedDates.length > 0) {
                tgl = fp.selectedDates.map(toIsoDate).join(' to ');
            } else if (dateInput && dateInput.dataset.isoRange) {
                tgl = dateInput.dataset.isoRange;
            } else if (dateInput) {
                tgl = dateInput.value;
            }
            const dewasa = heroDewasaInput ? heroDewasaInput.value : '2';
            window.location.href = `/akomodasi?jenis=${encodeURIComponent(jenis)}&tgl=${encodeURIComponent(tgl)}&dewasa=${encodeURIComponent(dewasa)}`;
        });
    }
}

function initTentangTimeline() {
    const container = document.getElementById('tentang-container');
    if (!container) return;

    const TOTAL = 5;
    let currentActiveIndex = 0; // Segment 0 is already active in server-rendered HTML
    const textEls = [];
    const imgEls = [];
    const labelEls = [];
    const barEls = [];

    for (let i = 1; i <= TOTAL; i++) {
        textEls.push(document.getElementById(`tentang-text-${i}`));
        imgEls.push(document.getElementById(`tentang-img-${i}`));
        labelEls.push(document.getElementById(`tentang-label-${i}`));
        barEls.push(document.getElementById(`tentang-progress-${i}`));
    }

    function showSegment(index) {
        for (let i = 0; i < TOTAL; i++) {
            const isActive = i === index;
            const textEl = textEls[i];
            const imgEl = imgEls[i];
            const labelEl = labelEls[i];

            if (textEl) {
                textEl.classList.toggle('opacity-100', isActive);
                textEl.classList.toggle('translate-y-0', isActive);
                textEl.classList.toggle('opacity-0', !isActive);
                textEl.classList.toggle('translate-y-6', !isActive);
                textEl.classList.toggle('pointer-events-none', !isActive);
            }
            if (imgEl) {
                if (isActive || i === index + 1) hydrateDeferredMedia(imgEl);
                imgEl.classList.toggle('opacity-100', isActive);
                imgEl.classList.toggle('scale-100', isActive);
                imgEl.classList.toggle('opacity-0', !isActive);
                imgEl.classList.toggle('scale-105', !isActive);
            }
            if (labelEl) {
                labelEl.classList.toggle('text-[#1b1b18]', isActive);
                labelEl.classList.toggle('font-bold', isActive);
                labelEl.classList.toggle('text-gray-400', !isActive);
                labelEl.classList.toggle('font-medium', !isActive);
            }
        }
    }

    function updateTimelineOnScroll() {
        const rect = container.getBoundingClientRect();
        const winH = window.innerHeight;
        const scrollDistance = rect.height - winH;
        if (scrollDistance <= 0) return;

        let progress = -rect.top / scrollDistance;
        progress = Math.max(0, Math.min(1, progress));

        const overallProgress = progress * TOTAL;
        const activeIndex = Math.min(Math.floor(overallProgress), TOTAL - 1);

        if (activeIndex !== currentActiveIndex) {
            showSegment(activeIndex);
            currentActiveIndex = activeIndex;
        } else if (progress > 0.02) {
            hydrateDeferredMedia(imgEls[1]);
        }

        for (let i = 0; i < TOTAL; i++) {
            const bar = barEls[i];
            if (!bar) continue;
            if (i < activeIndex) {
                bar.style.transform = 'scaleX(1)';
            } else if (i === activeIndex) {
                bar.style.transform = `scaleX(${overallProgress - activeIndex})`;
            } else {
                bar.style.transform = 'scaleX(0)';
            }
        }
    }

    let ticking = false;
    let scrollAttached = false;
    const onScroll = () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                updateTimelineOnScroll();
                ticking = false;
            });
            ticking = true;
        }
    };

    // Only attach scroll listener when section approaches viewport — zero forced reflow at load!
    if ('IntersectionObserver' in window) {
        const sectionObserver = new IntersectionObserver(
            (entries) => {
                const isNear = entries[0]?.isIntersecting;
                if (isNear) {
                    if (!scrollAttached) {
                        window.addEventListener('scroll', onScroll, { passive: true });
                        scrollAttached = true;
                    }
                    if (window.scrollY > 120) {
                        hydrateDeferredMedia(imgEls[1]);
                        updateTimelineOnScroll();
                    }
                } else if (scrollAttached) {
                    window.removeEventListener('scroll', onScroll);
                    scrollAttached = false;
                }
            },
            { rootMargin: '150px 0px' }
        );
        sectionObserver.observe(container);
    } else {
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    window._tentangTimeline = {
        jumpTo(index) {
            hydrateDeferredMedia(imgEls[index]);
            const scrollDistance = container.offsetHeight - window.innerHeight;
            const containerTop = window.scrollY + container.getBoundingClientRect().top;
            const targetScrollY = containerTop + (index / TOTAL) * scrollDistance + 5;
            window.scrollTo({ top: targetScrollY, behavior: 'smooth' });
        },
    };

    container.querySelectorAll('[data-segment]').forEach((seg) => {
        seg.addEventListener('click', () => {
            const idx = Number.parseInt(seg.dataset.segment || '0', 10);
            if (Number.isFinite(idx)) {
                window._tentangTimeline?.jumpTo(idx);
            }
        });
    });
}

function initJelajahiSlider() {
    const slider = document.getElementById('jelajahiCards');
    if (!slider) return;

    slider.addEventListener(
        'wheel',
        (e) => {
            if (e.deltaY !== 0) {
                e.preventDefault();
                slider.scrollLeft += e.deltaY;
            }
        },
        { passive: false }
    );

    let isDown = false;
    let startX = 0;
    let scrollLeft = 0;

    slider.addEventListener('mousedown', (e) => {
        isDown = true;
        startX = e.pageX - slider.offsetLeft;
        scrollLeft = slider.scrollLeft;
    });
    slider.addEventListener('mouseleave', () => {
        isDown = false;
    });
    slider.addEventListener('mouseup', () => {
        isDown = false;
    });
    slider.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - slider.offsetLeft;
        slider.scrollLeft = scrollLeft - (x - startX) * 1.8;
    });
}

function initFaqAccordion() {
    const triggers = document.querySelectorAll('[data-faq-trigger]');
    if (!triggers.length) return;

    const allItems = document.querySelectorAll('[data-faq-item]');

    function setOpen(item, open) {
        const trigger = item.querySelector('[data-faq-trigger]');
        item.classList.toggle('is-open', open);
        if (trigger) trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const item = trigger.closest('[data-faq-item]');
            const wasOpen = item.classList.contains('is-open');
            allItems.forEach((it) => setOpen(it, false));
            if (!wasOpen) setOpen(item, true);
        });
    });
}

function bootLanding() {
    initSharedShell();
    initHero();
    initTentangTimeline();
    initJelajahiSlider();
    initFaqAccordion();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootLanding);
} else {
    bootLanding();
}
