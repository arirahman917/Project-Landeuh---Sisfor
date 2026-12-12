{{-- ============================================================
     MODAL ALERT / VALIDASI MODERN ADMIN
     Dipanggil via window.showAdminAlertModal(options | message)
     ============================================================ --}}

<div id="modalAdminAlert"
    class="fixed inset-0 z-[260] flex items-center justify-center bg-black/55 backdrop-blur-sm px-4 hidden"
    role="alertdialog"
    aria-modal="true"
    aria-labelledby="adminAlertTitle"
    aria-describedby="adminAlertDesc"
>
    <div id="adminAlertCard"
        class="relative w-full max-w-md bg-[#fdf6e3] rounded-3xl shadow-2xl border border-amber-200/80 overflow-hidden admin-alert-enter"
    >
        {{-- Top semantic accent bar --}}
        <div id="adminAlertAccent" class="h-1.5 w-full bg-amber-600 transition-colors"></div>

        {{-- Close button --}}
        <button type="button"
            id="adminAlertCloseBtn"
            data-close-admin-alert="1"
            aria-label="Tutup peringatan"
            class="absolute top-4 right-4 p-2 rounded-xl text-stone-600 hover:bg-stone-200/70 hover:text-stone-900 transition cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2d4a2d]"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        {{-- Body --}}
        <div class="px-6 sm:px-7 pt-7 pb-6 text-center">
            {{-- Semantic icon medallion --}}
            <div id="adminAlertIconWrap"
                class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-amber-100 text-amber-800 border border-amber-200 flex items-center justify-center shadow-inner"
            >
                <svg id="adminAlertIconSvg" class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                </svg>
            </div>

            <h2 id="adminAlertTitle"
                class="text-xl font-bold text-stone-900 tracking-tight font-serif"
            >
                Informasi Belum Lengkap
            </h2>

            <p id="adminAlertDesc" class="text-sm text-stone-700 leading-relaxed mt-2">
                Silakan lengkapi data yang diperlukan sebelum melanjutkan.
            </p>

            {{-- Itemized missing fields / details --}}
            <div id="adminAlertListWrap" class="hidden mt-4 rounded-2xl bg-white border border-amber-200/90 px-4 py-3 text-left shadow-xs">
                <p id="adminAlertListHeading" class="text-[11px] font-bold uppercase tracking-wider text-stone-600 mb-2">
                    Kolom yang perlu dilengkapi:
                </p>
                <ul id="adminAlertList" class="space-y-1.5 text-sm text-stone-800 font-medium"></ul>
            </div>

            {{-- Action button --}}
            <div class="mt-6">
                <button type="button"
                    id="adminAlertConfirmBtn"
                    data-close-admin-alert="1"
                    class="w-full min-h-[46px] py-3 px-6 rounded-xl text-sm font-bold text-[#fdf6e3] bg-[#2d4a2d] hover:bg-[#3d6b3d] active:scale-[0.99] transition shadow-md cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2d4a2d]"
                >
                    Mengerti
                </button>
            </div>

            {{-- Subtle Landeuh wave ornament --}}
            <div class="flex justify-center pt-4 opacity-25 pointer-events-none" aria-hidden="true">
                <svg width="56" height="10" viewBox="0 0 64 12" fill="none">
                    <path d="M2 9 Q10 1 20 6 Q26 0 32 5 Q38 0 44 6 Q54 1 62 9" stroke="#b45309" stroke-width="1.2" fill="none" stroke-linecap="round"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<style nonce="{{ $cspNonce ?? '' }}">
@keyframes adminAlertIn {
    from { opacity: 0; transform: scale(0.96) translateY(6px); }
    to   { opacity: 1; transform: scale(1) translateY(0); }
}
.admin-alert-enter {
    animation: adminAlertIn 0.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
@media (prefers-reduced-motion: reduce) {
    .admin-alert-enter {
        animation: none !important;
    }
}
</style>

<script nonce="{{ $cspNonce ?? '' }}">
(function () {
    let activeFocusTarget = null;
    let activeOnClose = null;
    let previouslyFocused = null;
    let keydownHandler = null;

    const TYPE_CONFIG = {
        warning: {
            accentClass: 'h-1.5 w-full bg-amber-600 transition-colors',
            iconWrapClass: 'w-14 h-14 mx-auto mb-4 rounded-2xl bg-amber-100 text-amber-800 border border-amber-200 flex items-center justify-center shadow-inner',
            listWrapClass: 'mt-4 rounded-2xl bg-white border border-amber-200/90 px-4 py-3 text-left shadow-xs',
            markerColor: 'text-amber-700',
            iconPath: '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>'
        },
        error: {
            accentClass: 'h-1.5 w-full bg-red-700 transition-colors',
            iconWrapClass: 'w-14 h-14 mx-auto mb-4 rounded-2xl bg-red-100 text-red-700 border border-red-200 flex items-center justify-center shadow-inner',
            listWrapClass: 'mt-4 rounded-2xl bg-white border border-red-200/90 px-4 py-3 text-left shadow-xs',
            markerColor: 'text-red-700',
            iconPath: '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>'
        },
        info: {
            accentClass: 'h-1.5 w-full bg-[#2d4a2d] transition-colors',
            iconWrapClass: 'w-14 h-14 mx-auto mb-4 rounded-2xl bg-emerald-100 text-[#2d4a2d] border border-emerald-200 flex items-center justify-center shadow-inner',
            listWrapClass: 'mt-4 rounded-2xl bg-white border border-emerald-200/90 px-4 py-3 text-left shadow-xs',
            markerColor: 'text-[#2d4a2d]',
            iconPath: '<path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>'
        }
    };

    function bindModalKeyboard(modal) {
        if (keydownHandler) {
            document.removeEventListener('keydown', keydownHandler, true);
        }
        keydownHandler = function (e) {
            if (modal.classList.contains('hidden')) return;

            if (e.key === 'Escape') {
                e.preventDefault();
                e.stopPropagation();
                window.closeAdminAlertModal();
                return;
            }

            if (e.key === 'Tab') {
                const focusables = modal.querySelectorAll('button:not([disabled]), [href], [tabindex]:not([tabindex="-1"])');
                if (!focusables.length) return;
                const first = focusables[0];
                const last = focusables[focusables.length - 1];
                if (e.shiftKey && document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                } else if (!e.shiftKey && document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            }
        };
        document.addEventListener('keydown', keydownHandler, true);
    }

    window.showAdminAlertModal = function (options) {
        const opts = typeof options === 'string' ? { message: options } : (options || {});
        const type = TYPE_CONFIG[opts.type] ? opts.type : 'warning';
        const cfg = TYPE_CONFIG[type];

        const modal = document.getElementById('modalAdminAlert');
        const card = document.getElementById('adminAlertCard');
        const accent = document.getElementById('adminAlertAccent');
        const iconWrap = document.getElementById('adminAlertIconWrap');
        const iconSvg = document.getElementById('adminAlertIconSvg');
        const titleEl = document.getElementById('adminAlertTitle');
        const descEl = document.getElementById('adminAlertDesc');
        const listWrap = document.getElementById('adminAlertListWrap');
        const listHeading = document.getElementById('adminAlertListHeading');
        const listEl = document.getElementById('adminAlertList');
        const confirmBtn = document.getElementById('adminAlertConfirmBtn');

        if (!modal) return;

        previouslyFocused = document.activeElement;
        activeFocusTarget = typeof opts.focusTarget === 'string'
            ? document.getElementById(opts.focusTarget)
            : (opts.focusTarget || null);
        activeOnClose = typeof opts.onClose === 'function' ? opts.onClose : null;

        accent.className = cfg.accentClass;
        iconWrap.className = cfg.iconWrapClass;
        iconSvg.innerHTML = cfg.iconPath;

        titleEl.textContent = opts.title || (type === 'error' ? 'Terjadi Kesalahan' : 'Perhatian');
        descEl.textContent = opts.message || 'Harap periksa kembali data Anda.';

        const items = Array.isArray(opts.items) ? opts.items.filter(Boolean) : [];
        listEl.innerHTML = '';
        if (items.length > 0) {
            listWrap.className = cfg.listWrapClass;
            listHeading.textContent = opts.listHeading || 'Kolom yang perlu dilengkapi:';
            items.forEach(text => {
                const li = document.createElement('li');
                li.className = 'flex items-start gap-2 leading-snug';

                const marker = document.createElement('span');
                marker.className = `mt-0.5 shrink-0 ${cfg.markerColor}`;
                marker.setAttribute('aria-hidden', 'true');
                marker.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008Z"/></svg>';

                const span = document.createElement('span');
                span.textContent = text;

                li.appendChild(marker);
                li.appendChild(span);
                listEl.appendChild(li);
            });
            listWrap.classList.remove('hidden');
        } else {
            listWrap.classList.add('hidden');
        }

        confirmBtn.textContent = opts.buttonText || (activeFocusTarget ? 'Lengkapi Sekarang' : 'Mengerti');

        // Restart subtle entrance animation cleanly
        card.classList.remove('admin-alert-enter');
        void card.offsetWidth;
        card.classList.add('admin-alert-enter');

        modal.classList.remove('hidden');
        bindModalKeyboard(modal);
        confirmBtn.focus();
    };

    window.closeAdminAlertModal = function () {
        const modal = document.getElementById('modalAdminAlert');
        if (!modal || modal.classList.contains('hidden')) return;

        modal.classList.add('hidden');
        if (keydownHandler) {
            document.removeEventListener('keydown', keydownHandler, true);
            keydownHandler = null;
        }

        const target = activeFocusTarget;
        const onClose = activeOnClose;
        const prev = previouslyFocused;
        activeFocusTarget = null;
        activeOnClose = null;
        previouslyFocused = null;

        if (target && typeof target.focus === 'function') {
            const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (typeof target.scrollIntoView === 'function') {
                target.scrollIntoView({ behavior: prefersReduced ? 'auto' : 'smooth', block: 'center' });
            }
            target.focus({ preventScroll: true });
        } else if (prev && typeof prev.focus === 'function' && document.contains(prev)) {
            prev.focus();
        }

        if (onClose) onClose();
    };

    document.getElementById('modalAdminAlert')?.addEventListener('click', function (e) {
        if (e.target === this || e.target.closest('[data-close-admin-alert]')) {
            window.closeAdminAlertModal();
        }
    });
})();
</script>
