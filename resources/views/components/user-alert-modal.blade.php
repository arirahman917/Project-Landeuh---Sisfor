{{-- Modern User Alert Modal (replaces native browser alert) --}}
<div id="modalUserAlert"
    class="fixed inset-0 z-[10050] flex items-center justify-center bg-black/50 backdrop-blur-sm px-4 hidden"
    role="alertdialog"
    aria-modal="true"
    aria-labelledby="userAlertTitle"
    aria-describedby="userAlertDesc"
>
    <div class="user-alert-card relative w-full max-w-md bg-[#fdf6e3] rounded-3xl shadow-2xl border border-amber-200/80 overflow-hidden">
        <div id="userAlertAccent" class="h-1.5 w-full bg-amber-600"></div>
        <button type="button"
            data-close-user-alert="1"
            aria-label="Tutup peringatan"
            class="absolute top-3.5 right-3.5 p-2 rounded-xl text-stone-600 hover:bg-stone-200/70 hover:text-stone-900 transition cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <div class="px-6 pt-7 pb-6 text-center">
            <div id="userAlertIconWrap" class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-amber-100 text-amber-800 border border-amber-200 flex items-center justify-center shadow-inner">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                </svg>
            </div>
            <h3 id="userAlertTitle" class="text-lg font-bold text-stone-900">Perhatian</h3>
            <p id="userAlertDesc" class="text-sm text-stone-700 leading-relaxed mt-2"></p>
            <div class="mt-6">
                <button type="button"
                    id="userAlertConfirmBtn"
                    data-close-user-alert="1"
                    class="w-full min-h-[44px] py-2.5 px-6 rounded-xl text-sm font-bold text-[#fdf6e3] bg-[#2d4a2d] hover:bg-[#3d6b3d] transition shadow-md cursor-pointer">
                    Mengerti
                </button>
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
</style>
<script nonce="{{ $cspNonce ?? '' }}">
window.showUserAlertModal = function (opts) {
    const o = typeof opts === 'string' ? { message: opts } : (opts || {});
    const modal = document.getElementById('modalUserAlert');
    const accent = document.getElementById('userAlertAccent');
    const iconWrap = document.getElementById('userAlertIconWrap');
    const titleEl = document.getElementById('userAlertTitle');
    const descEl = document.getElementById('userAlertDesc');
    if (!modal) return;

    const isError = o.type === 'error';
    accent.className = 'h-1.5 w-full ' + (isError ? 'bg-red-600' : 'bg-amber-600');
    iconWrap.className = 'w-14 h-14 mx-auto mb-4 rounded-2xl flex items-center justify-center shadow-inner border ' +
        (isError ? 'bg-red-100 text-red-700 border-red-200' : 'bg-amber-100 text-amber-800 border-amber-200');
    titleEl.textContent = o.title || (isError ? 'Terjadi Kesalahan' : 'Perhatian');
    descEl.textContent = o.message || '';
    modal.classList.remove('hidden');
    document.getElementById('userAlertConfirmBtn')?.focus();
};
window.closeUserAlertModal = function () {
    document.getElementById('modalUserAlert')?.classList.add('hidden');
};
document.getElementById('modalUserAlert')?.addEventListener('click', function (e) {
    if (e.target === this || e.target.closest('[data-close-user-alert]')) {
        window.closeUserAlertModal();
    }
});
</script>
