{{-- Modern User Alert & Confirm Modal (replaces native browser alert/confirm) --}}
<div id="modalUserAlert"
    class="fixed inset-0 z-[10050] flex items-center justify-center bg-black/55 backdrop-blur-sm px-4 hidden"
    role="alertdialog"
    aria-modal="true"
    aria-labelledby="userAlertTitle"
    aria-describedby="userAlertDesc"
>
    <div id="userAlertCard" class="user-alert-card relative w-full max-w-md bg-[#fdf6e3] rounded-3xl shadow-2xl border border-amber-200/80 overflow-hidden">
        <div id="userAlertAccent" class="h-1.5 w-full bg-amber-600 transition-colors"></div>
        <button type="button"
            id="userAlertCloseBtn"
            data-close-user-alert="1"
            aria-label="Tutup dialog"
            class="absolute top-3.5 right-3.5 min-w-[44px] min-h-[44px] flex items-center justify-center rounded-xl text-stone-600 hover:bg-stone-200/70 hover:text-stone-900 transition cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2d4a2d]">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <div class="px-6 sm:px-7 pt-7 pb-6 text-center">
            <div id="userAlertIconWrap" class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-amber-100 text-amber-800 border border-amber-200 flex items-center justify-center shadow-inner">
                <svg id="userAlertIconSvg" class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                </svg>
            </div>
            <h3 id="userAlertTitle" class="text-xl font-bold text-stone-900 tracking-tight font-serif">Perhatian</h3>
            <p id="userAlertDesc" class="text-sm text-stone-700 leading-relaxed mt-2 whitespace-pre-line"></p>
            <div id="userAlertActions" class="mt-6 grid grid-cols-1 gap-2.5">
                <button type="button"
                    id="userAlertCancelBtn"
                    data-cancel-user-alert="1"
                    class="hidden w-full min-h-[46px] py-2.5 px-5 rounded-xl text-sm font-bold text-stone-800 bg-white hover:bg-stone-100 border border-stone-300 transition shadow-xs cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-700">
                    Batal
                </button>
                <button type="button"
                    id="userAlertConfirmBtn"
                    data-confirm-user-alert="1"
                    class="w-full min-h-[46px] py-2.5 px-6 rounded-xl text-sm font-bold text-[#fdf6e3] bg-[#2d4a2d] hover:bg-[#3d6b3d] transition shadow-md cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2d4a2d]">
                    Mengerti
                </button>
            </div>
            <div class="flex justify-center pt-4 opacity-25 pointer-events-none" aria-hidden="true">
                <svg width="56" height="10" viewBox="0 0 64 12" fill="none">
                    <path d="M2 9 Q10 1 20 6 Q26 0 32 5 Q38 0 44 6 Q54 1 62 9" stroke="#b45309" stroke-width="1.2" fill="none" stroke-linecap="round"/>
                </svg>
            </div>
        </div>
    </div>
</div>
<style nonce="{{ $cspNonce ?? '' }}">
@keyframes modalUserAlertIn {
    from { opacity: 0; transform: scale(.96) translateY(6px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}
.user-alert-card {
    animation: modalUserAlertIn .2s cubic-bezier(.16,1,.3,1) forwards;
}
@media (prefers-reduced-motion: reduce) {
    .user-alert-card {
        animation: none !important;
    }
}
</style>
<script nonce="{{ $cspNonce ?? '' }}">
(function () {
    let activeOnClose = null;
    let activeConfirmResolver = null;
    let previouslyFocused = null;
    let keydownHandler = null;

    const PRIMARY_BTN = 'w-full min-h-[46px] py-2.5 px-6 rounded-xl text-sm font-bold text-[#fdf6e3] bg-[#2d4a2d] hover:bg-[#3d6b3d] transition shadow-md cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2d4a2d]';
    const DANGER_BTN = 'w-full min-h-[46px] py-2.5 px-6 rounded-xl text-sm font-bold text-white bg-red-700 hover:bg-red-800 transition shadow-md cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700';

    const TYPE_MAP = {
        warning: {
            accent: 'h-1.5 w-full bg-amber-600 transition-colors',
            iconWrap: 'w-14 h-14 mx-auto mb-4 rounded-2xl bg-amber-100 text-amber-800 border border-amber-200 flex items-center justify-center shadow-inner',
            btn: PRIMARY_BTN,
            svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>'
        },
        error: {
            accent: 'h-1.5 w-full bg-red-700 transition-colors',
            iconWrap: 'w-14 h-14 mx-auto mb-4 rounded-2xl bg-red-100 text-red-700 border border-red-200 flex items-center justify-center shadow-inner',
            btn: PRIMARY_BTN,
            svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>'
        },
        danger: {
            accent: 'h-1.5 w-full bg-red-700 transition-colors',
            iconWrap: 'w-14 h-14 mx-auto mb-4 rounded-2xl bg-red-100 text-red-700 border border-red-200 flex items-center justify-center shadow-inner',
            btn: DANGER_BTN,
            svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>'
        },
        info: {
            accent: 'h-1.5 w-full bg-[#2d4a2d] transition-colors',
            iconWrap: 'w-14 h-14 mx-auto mb-4 rounded-2xl bg-emerald-100 text-[#2d4a2d] border border-emerald-200 flex items-center justify-center shadow-inner',
            btn: PRIMARY_BTN,
            svg: '<path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>'
        },
        success: {
            accent: 'h-1.5 w-full bg-[#2d4a2d] transition-colors',
            iconWrap: 'w-14 h-14 mx-auto mb-4 rounded-2xl bg-emerald-100 text-[#2d4a2d] border border-emerald-200 flex items-center justify-center shadow-inner',
            btn: PRIMARY_BTN,
            svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>'
        }
    };

    function bindKeyboard(modal) {
        if (keydownHandler) {
            document.removeEventListener('keydown', keydownHandler, true);
        }
        keydownHandler = function (e) {
            if (modal.classList.contains('hidden')) return;
            if (e.key === 'Escape') {
                e.preventDefault();
                e.stopPropagation();
                window.closeUserAlertModal(false);
                return;
            }
            if (e.key === 'Tab') {
                const focusables = Array.from(
                    modal.querySelectorAll('button:not([disabled]), [href], [tabindex]:not([tabindex="-1"])')
                ).filter(el => !el.classList.contains('hidden') && el.offsetParent !== null);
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

    function openUserDialog(o, isConfirm) {
        const modal = document.getElementById('modalUserAlert');
        const card = document.getElementById('userAlertCard');
        const accent = document.getElementById('userAlertAccent');
        const iconWrap = document.getElementById('userAlertIconWrap');
        const iconSvg = document.getElementById('userAlertIconSvg');
        const titleEl = document.getElementById('userAlertTitle');
        const descEl = document.getElementById('userAlertDesc');
        const actionsEl = document.getElementById('userAlertActions');
        const cancelBtn = document.getElementById('userAlertCancelBtn');
        const confirmBtn = document.getElementById('userAlertConfirmBtn');
        if (!modal) return;

        if (activeConfirmResolver) {
            const prevResolve = activeConfirmResolver;
            activeConfirmResolver = null;
            prevResolve(false);
        }

        const type = TYPE_MAP[o.type] ? o.type : 'warning';
        const cfg = TYPE_MAP[type];

        previouslyFocused = document.activeElement;
        activeOnClose = typeof o.onClose === 'function' ? o.onClose : null;

        accent.className = cfg.accent;
        iconWrap.className = cfg.iconWrap;
        iconSvg.innerHTML = cfg.svg;
        titleEl.textContent = o.title || (type === 'error' ? 'Terjadi Kesalahan' : (isConfirm ? 'Konfirmasi' : 'Perhatian'));
        descEl.textContent = o.message || '';

        confirmBtn.className = cfg.btn;
        if (isConfirm) {
            actionsEl.className = 'mt-6 grid grid-cols-1 sm:grid-cols-2 gap-2.5';
            cancelBtn.classList.remove('hidden');
            cancelBtn.textContent = o.cancelText || 'Batal';
            confirmBtn.textContent = o.confirmText || 'Ya, Lanjutkan';
        } else {
            actionsEl.className = 'mt-6 grid grid-cols-1 gap-2.5';
            cancelBtn.classList.add('hidden');
            confirmBtn.textContent = o.buttonText || 'Mengerti';
        }

        card.classList.remove('user-alert-card');
        void card.offsetWidth;
        card.classList.add('user-alert-card');

        modal.classList.remove('hidden');
        bindKeyboard(modal);
        confirmBtn.focus();
    }

    window.showUserAlertModal = function (opts) {
        const o = typeof opts === 'string' ? { message: opts } : (opts || {});
        openUserDialog(o, false);
    };

    window.showUserConfirmModal = function (opts) {
        const o = typeof opts === 'string' ? { message: opts } : (opts || {});
        return new Promise(function (resolve) {
            openUserDialog(o, true);
            activeConfirmResolver = resolve;
        });
    };

    window.closeUserAlertModal = function (confirmed = false) {
        const modal = document.getElementById('modalUserAlert');
        if (!modal || modal.classList.contains('hidden')) return;

        modal.classList.add('hidden');
        if (keydownHandler) {
            document.removeEventListener('keydown', keydownHandler, true);
            keydownHandler = null;
        }

        const resolver = activeConfirmResolver;
        const onClose = activeOnClose;
        const prev = previouslyFocused;
        activeConfirmResolver = null;
        activeOnClose = null;
        previouslyFocused = null;

        if (prev && typeof prev.focus === 'function' && document.contains(prev)) {
            prev.focus();
        }
        if (resolver) resolver(Boolean(confirmed));
        if (onClose) onClose();
    };

    document.getElementById('modalUserAlert')?.addEventListener('click', function (e) {
        if (e.target.closest('[data-confirm-user-alert]')) {
            window.closeUserAlertModal(true);
            return;
        }
        if (e.target === this || e.target.closest('[data-close-user-alert]') || e.target.closest('[data-cancel-user-alert]')) {
            window.closeUserAlertModal(false);
        }
    });
})();
</script>