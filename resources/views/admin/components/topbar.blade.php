{{-- ============================================================
     TOPBAR — Admin Dashboard Landeuh Village Riverside
     ============================================================ --}}

@php
    $recentBookings = \App\Models\Booking::with(['accommodation', 'corporatePackage'])
        ->where(function($query) {
            $query->where(function($q) {
                $q->where('status', 'success')
                  ->where('created_at', '>=', now()->subDays(5));
            })->orWhere(function($q) {
                $q->where('status', 'reschedule_pending')
                  ->where('updated_at', '>=', now()->subDays(5));
            });
        })
        ->get();

    // Sort descending by updated_at for reschedule_pending, and created_at for success
    $sortedBookings = $recentBookings->sortByDesc(function ($booking) {
        return $booking->status === 'reschedule_pending' ? $booking->updated_at : $booking->created_at;
    })->take(10);

    $notifListRaw = $sortedBookings->map(function ($booking) {
        $type = $booking->status === 'reschedule_pending' ? 'reschedule' : 'order';
        $title = $booking->status === 'reschedule_pending' ? 'Pengajuan Reschedule' : 'Pesanan Baru Masuk';
        
        $accTitle = $booking->accommodation
            ? $booking->accommodation->judul
            : ($booking->corporatePackage ? $booking->corporatePackage->judul : 'Akomodasi');
        $desc = $booking->status === 'reschedule_pending'
            ? "{$booking->pemesan_nama} mengajukan reschedule pesanan #{$booking->no_pesanan}."
            : "{$booking->pemesan_nama} memesan {$accTitle} untuk {$booking->malam} malam.";
            
        $timeStr = $booking->status === 'reschedule_pending'
            ? $booking->updated_at->diffForHumans()
            : $booking->created_at->diffForHumans();

        return [
            'type' => $type,
            'title' => $title,
            'desc' => $desc,
            'time' => $timeStr,
            'read' => false,
            'noPesanan' => $booking->no_pesanan,
            'active_time' => $booking->status === 'reschedule_pending'
                ? $booking->updated_at->toIso8601String()
                : $booking->created_at->toIso8601String(),
        ];
    })->values()->toArray();
@endphp

<header class="sticky top-0 z-30 flex items-center gap-4 px-4 sm:px-6 py-3
               bg-[#fdf6e3]/90 backdrop-blur-md border-b border-amber-200/60 shadow-sm"
>
    {{-- Hamburger (all screens) --}}
    <button id="sidebarToggle"
        type="button"
        class="p-2 rounded-xl text-stone-600 hover:bg-amber-100 transition cursor-pointer"
    >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    {{-- Logo on the left --}}
    <div class="flex items-center gap-2">
        <img id="topbarLogoImg" src="{{ asset('images/logo-landeuh.webp') }}" alt="Landeuh" class="h-9 w-auto object-contain">
        <div class="hidden sm:block leading-tight">
            <div class="text-xs font-bold text-stone-800 tracking-tight uppercase">Landeuh</div>
            <div class="text-[9px] text-stone-400 tracking-widest uppercase">Village Riverside</div>
        </div>
    </div>

    {{-- Spacer right --}}
    <div class="flex-1"></div>

    {{-- ── Notification Bell ── --}}
    <div class="relative" id="notifContainer">
        <button id="notifBtn"
            type="button"
            class="relative p-2.5 rounded-xl text-stone-500 hover:bg-amber-100 hover:text-stone-700 transition cursor-pointer"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
            </svg>
            {{-- Badge --}}
            <span id="notifBadge"
                class="notif-badge-bounce absolute -top-0.5 -right-0.5 w-5 h-5 rounded-full bg-red-500 text-white text-[10px] font-bold
                       flex items-center justify-center shadow-sm
                       animate-bounce"
            >3</span>
        </button>

        {{-- Notification Dropdown --}}
        <div id="notifPanel"
            class="hidden fixed sm:absolute left-3 right-3 sm:left-auto sm:right-0 top-[4.2rem] sm:top-[calc(100%+0.75rem)] sm:w-80 bg-white rounded-2xl
                   shadow-[0_15px_40px_-10px_rgba(0,0,0,0.18)] border border-gray-100 z-50 overflow-hidden"
        >
            <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
                <h4 class="text-sm font-extrabold text-stone-800">Notifikasi</h4>
                <button type="button" id="btnMarkAllRead" class="text-[11px] font-semibold text-amber-600 hover:text-amber-700 transition cursor-pointer">Tandai semua dibaca</button>
            </div>

            {{-- Status & Aktivasi Web Push HP --}}
            <div class="px-3.5 py-2.5 bg-amber-50/75 border-b border-amber-100 flex items-center justify-between gap-2">
                <div class="flex items-center gap-2 min-w-0">
                    <span id="pushStatusDot" class="w-2 h-2 rounded-full bg-stone-400 shrink-0"></span>
                    <span id="pushStatusText" class="text-[11px] font-semibold text-stone-700 truncate">Memeriksa push HP…</span>
                </div>
                <div class="flex items-center gap-1.5 shrink-0">
                    <button type="button" id="btnEnablePush"
                        class="hidden px-2.5 py-1 rounded-lg text-[10px] font-bold bg-[#2d4a2d] hover:bg-[#3d6b3d] text-white transition cursor-pointer">
                        Aktifkan
                    </button>
                    <button type="button" id="btnTestPush"
                        class="hidden px-2.5 py-1 rounded-lg text-[10px] font-bold bg-amber-100 hover:bg-amber-200 text-amber-800 border border-amber-200 transition cursor-pointer">
                        Tes Push
                    </button>
                </div>
            </div>
            <div id="pushIosHint" class="hidden px-3.5 py-2 bg-blue-50/80 border-b border-blue-100 text-[10.5px] leading-snug text-blue-800">
                Untuk iPhone/iPad: ketuk tombol <strong>Bagikan (Share)</strong> di Safari lalu pilih <strong>Tambah ke Layar Utama (Add to Home Screen)</strong>, lalu buka aplikasi dari ikon tersebut untuk mengaktifkan notifikasi push.
            </div>

            <div id="notifList" class="max-h-72 overflow-y-auto divide-y divide-gray-50">
                {{-- Populated by JS --}}
            </div>
            <div class="px-4 py-2.5 border-t border-gray-100 text-center">
                <span class="text-[11px] text-stone-400">Semua notifikasi ditampilkan</span>
            </div>
        </div>
    </div>

    {{-- User badge --}}
    <div class="relative" id="userMenuContainer">
        <button id="userMenuBtn"
            class="flex items-center gap-2.5 px-3 py-2 rounded-xl hover:bg-amber-100 transition"
        >
            <div class="hidden sm:block text-right">
                <div class="text-xs font-bold text-stone-800 leading-tight" id="topbarName">Jhon Doe</div>
            </div>
            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-amber-400 to-amber-600
                        flex items-center justify-center text-white font-bold text-sm shadow"
                 id="topbarAvatar">J</div>
        </button>

        {{-- User dropdown --}}
        <div id="userMenuDropdown"
            class="hidden absolute right-0 top-[calc(100%+0.75rem)] w-52 bg-white rounded-2xl
                   shadow-[0_15px_40px_-10px_rgba(0,0,0,0.15)] border border-gray-100 py-2 z-50"
        >
            <div class="px-5 py-3 border-b border-gray-100">
                <p class="text-sm font-bold text-stone-800" id="dropdownName">Jhon Doe</p>
                <p class="text-xs text-stone-400 truncate" id="dropdownEmail">admin@gmail.com</p>
            </div>
            <div class="pt-1">
                <button type="button" data-admin-logout="1"
                    class="w-full flex items-center gap-3 px-5 py-2.5 text-sm text-red-600
                           hover:bg-red-50 transition cursor-pointer">
                    <iconify-icon icon="lucide:log-out" class="text-base"></iconify-icon> Keluar
                </button>
            </div>
        </div>
    </div>
</header>

{{-- ── Push Notification Toast Container ── --}}
<div id="pushNotifContainer" class="fixed top-4 right-4 z-[9999] flex flex-col gap-3 pointer-events-none"></div>

<style nonce="{{ $cspNonce ?? '' }}">
.notif-badge-bounce {
    animation-duration: 2s;
}
/* Push notification toast */
.push-notif-toast {
    pointer-events:auto;
    background:#fff;
    border-radius:1rem;
    padding:1rem 1.25rem;
    min-width:320px;max-width:380px;
    box-shadow:0 15px 40px rgba(0,0,0,.15), 0 0 0 1px rgba(0,0,0,.04);
    display:flex;align-items:flex-start;gap:.75rem;
    transform:translateX(120%);
    opacity:0;
    transition:transform .5s cubic-bezier(.22,1,.36,1), opacity .5s ease;
    cursor:pointer;
}
.push-notif-toast.show {
    transform:translateX(0);
    opacity:1;
}
.push-notif-toast.hiding {
    transform:translateX(120%);
    opacity:0;
}
.push-notif-icon {
    width:40px;height:40px;border-radius:.75rem;
    display:flex;align-items:center;justify-content:center;
    flex-shrink:0;
}
.push-notif-icon.order { background:#dcfce7;color:#16a34a }
.push-notif-icon.reschedule { background:#fef3c7;color:#d97706 }
.push-notif-body { flex:1;min-width:0 }
.push-notif-title { font-size:.82rem;font-weight:800;color:#222;margin-bottom:.15rem }
.push-notif-desc { font-size:.75rem;color:#888;line-height:1.4 }
.push-notif-time { font-size:.65rem;color:#bbb;margin-top:.3rem }
.push-notif-close {
    background:none;border:none;color:#ccc;cursor:pointer;
    font-size:1.1rem;line-height:1;padding:0;
    transition:color .2s;flex-shrink:0;margin-top:.1rem;
}
.push-notif-close:hover { color:#888 }
/* Progress bar animation */
.push-notif-progress {
    height:3px;border-radius:2px;margin-top:.5rem;
    background:linear-gradient(90deg,#3a523a,#6ab04c);
    animation:progressShrink 5s linear forwards;
}
@keyframes progressShrink {
    from { width:100% }
    to { width:0% }
}
</style>

<script nonce="{{ $cspNonce ?? '' }}">
    // ── Profil akun (dari session server) ──────────────────────
    (function(){
        const name  = '{{ Auth::guard("admin")->check() ? Auth::guard("admin")->user()->name : "Admin" }}';
        const email = '{{ Auth::guard("admin")->check() ? Auth::guard("admin")->user()->email : "admin@example.com" }}';
        const el = (id) => document.getElementById(id);
        if (el('topbarAvatar')) el('topbarAvatar').textContent = name.charAt(0).toUpperCase();
        if (el('topbarName'))   el('topbarName').textContent   = name;
        if (el('dropdownName')) el('dropdownName').textContent  = name;
        if (el('dropdownEmail'))el('dropdownEmail').textContent = email;
    })();

    // ── Logout (Form POST ke Laravel) ───────────────────────────
    function adminLogout() {
        const form = document.getElementById('adminLogoutForm');
        if (form) {
            form.submit();
        } else {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const f = document.createElement('form');
            f.method = 'POST';
            f.action = '/admin/logout';
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = '_token';
            input.value = csrfToken;
            f.appendChild(input);
            document.body.appendChild(f);
            f.submit();
        }
    }

    // ── Account menu dropdown ──────────────────────────────────
    document.getElementById('userMenuBtn')?.addEventListener('click', (e) => {
        e.stopPropagation();
        document.getElementById('userMenuDropdown').classList.toggle('hidden');
        document.getElementById('notifPanel')?.classList.add('hidden');
    });

    // ── Notification Panel ─────────────────────────────────────
    const NOTIF_DATA = @json($notifListRaw);

    // Sync read states in localStorage using key: "{noPesanan}_{type}"
    (function() {
        const readKeys = JSON.parse(localStorage.getItem('read_notif_keys') || '[]').filter(Boolean);
        NOTIF_DATA.forEach(n => {
            const key = n.noPesanan ? `${n.noPesanan}_${n.type}` : '';
            if (key && readKeys.includes(key)) {
                n.read = true;
            }
        });
    })();

    function renderNotifList() {
        const list = document.getElementById('notifList');
        if (!list) return;
        list.innerHTML = NOTIF_DATA.map((n, i) => `
            <div class="flex items-start gap-3 px-4 py-3 hover:bg-amber-50/50 transition cursor-pointer ${n.read ? 'opacity-50' : ''}"
                 data-notif-idx="${i}">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0 ${n.type === 'order' ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600'}">
                    <iconify-icon icon="${n.type === 'order' ? 'lucide:shopping-bag' : 'lucide:calendar-clock'}" class="text-base"></iconify-icon>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-xs font-bold text-stone-800">${n.title}</div>
                    <div class="text-[11px] text-stone-500 leading-snug mt-0.5">${n.desc}</div>
                    <div class="text-[10px] text-stone-400 mt-1">${n.time}</div>
                </div>
                ${n.read ? '' : '<div class="w-2 h-2 rounded-full bg-blue-500 flex-shrink-0 mt-1.5"></div>'}
            </div>
        `).join('');

        const unread = NOTIF_DATA.filter(n => !n.read).length;
        const badge = document.getElementById('notifBadge');
        if (badge) {
            badge.textContent = unread;
            badge.style.display = unread > 0 ? 'flex' : 'none';
        }
    }

    function toggleNotifPanel(e) {
        e.stopPropagation();
        const panel = document.getElementById('notifPanel');
        panel.classList.toggle('hidden');
        document.getElementById('userMenuDropdown')?.classList.add('hidden');
    }

    function markAllRead() {
        const readKeys = JSON.parse(localStorage.getItem('read_notif_keys') || '[]').filter(Boolean);
        NOTIF_DATA.forEach(n => {
            n.read = true;
            const key = n.noPesanan ? `${n.noPesanan}_${n.type}` : '';
            if (key && !readKeys.includes(key)) {
                readKeys.push(key);
            }
        });
        localStorage.setItem('read_notif_keys', JSON.stringify(readKeys));
        renderNotifList();
    }

    function clickNotif(idx) {
        const item = NOTIF_DATA[idx];
        if (!item) return;
        item.read = true;
        
        const readKeys = JSON.parse(localStorage.getItem('read_notif_keys') || '[]').filter(Boolean);
        const key = item.noPesanan ? `${item.noPesanan}_${item.type}` : '';
        if (key && !readKeys.includes(key)) {
            readKeys.push(key);
            localStorage.setItem('read_notif_keys', JSON.stringify(readKeys));
        }
        
        renderNotifList();
        const target = item.type === 'reschedule' ? '/admin/reschedule' : '/admin/pesanan';
        window.location.href = target;
    }

    renderNotifList();

    // ── Real-time Notification Polling ─────────────────────────
    async function pollNotifications() {
        try {
            const response = await fetch('/admin/api/notifications');
            if (!response.ok) return;
            const freshNotifs = await response.json();
            
            const readKeys = JSON.parse(localStorage.getItem('read_notif_keys') || '[]').filter(Boolean);
            let hasNew = false;
            
            // Loop in reverse (oldest to newest of fresh) so we show popup toast in correct chronological order
            for (let i = freshNotifs.length - 1; i >= 0; i--) {
                const fresh = freshNotifs[i];
                const freshKey = fresh.noPesanan ? `${fresh.noPesanan}_${fresh.type}` : '';
                if (!freshKey) continue;
                
                const existingIndex = NOTIF_DATA.findIndex(n => n.noPesanan === fresh.noPesanan && n.type === fresh.type);
                
                if (existingIndex === -1) {
                    // Brand new notification!
                    fresh.read = readKeys.includes(freshKey);
                    
                    // Unshift into NOTIF_DATA
                    NOTIF_DATA.unshift(fresh);
                    hasNew = true;
                    
                    if (!fresh.read) {
                        showPushNotif(fresh.type, fresh.title, fresh.desc, fresh.noPesanan);
                    }
                } else {
                    // Already exists in NOTIF_DATA; refresh dynamic time and description.
                    const existing = NOTIF_DATA[existingIndex];
                    existing.time = fresh.time;
                    existing.desc = fresh.desc;
                    existing.title = fresh.title;
                    
                    // If local state is unread, but localStorage has it, sync it
                    if (readKeys.includes(freshKey)) {
                        existing.read = true;
                    }
                }
            }
            
            if (hasNew) {
                // Sort NOTIF_DATA descending by active_time
                NOTIF_DATA.sort((a, b) => {
                    const timeA = new Date(a.active_time || 0);
                    const timeB = new Date(b.active_time || 0);
                    return timeB - timeA;
                });
                
                // Keep max 10
                if (NOTIF_DATA.length > 10) {
                    NOTIF_DATA.length = 10;
                }
                
                renderNotifList();
            }
        } catch (err) {
            console.error('Failed to poll notifications:', err);
        }
    }

    // Poll every 15 seconds
    setInterval(pollNotifications, 15000);

    // ── Close on outside click ─────────────────────────────────
    document.addEventListener('click', () => {
        document.getElementById('userMenuDropdown')?.classList.add('hidden');
        document.getElementById('notifPanel')?.classList.add('hidden');
    });

    document.getElementById('notifPanel')?.addEventListener('click', e => e.stopPropagation());

    // ── Service Worker & Web Push (Android/iOS PWA/Desktop) ────
    let adminSwReg = null;

    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
        const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
        const rawData = window.atob(base64);
        const outputArray = new Uint8Array(rawData.length);
        for (let i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }
        return outputArray;
    }

    function updatePushStatusUI(state, label) {
        const dot = document.getElementById('pushStatusDot');
        const text = document.getElementById('pushStatusText');
        const btnEnable = document.getElementById('btnEnablePush');
        const btnTest = document.getElementById('btnTestPush');
        const iosHint = document.getElementById('pushIosHint');
        if (!dot || !text) return;

        const isIos = /iphone|ipad|ipod/i.test(navigator.userAgent);
        const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
        if (iosHint) {
            iosHint.classList.toggle('hidden', !(isIos && !isStandalone));
        }

        dot.className = 'w-2 h-2 rounded-full shrink-0 ' + (
            state === 'active' ? 'bg-green-500' :
            state === 'blocked' ? 'bg-red-500' :
            state === 'unsupported' ? 'bg-stone-400' : 'bg-amber-500 animate-pulse'
        );
        text.textContent = label;

        if (btnEnable) {
            btnEnable.classList.toggle('hidden', !(state === 'prompt' || state === 'inactive'));
        }
        if (btnTest) {
            btnTest.classList.toggle('hidden', state !== 'active');
        }
    }

    async function subscribeBrowserToWebPush(reg) {
        if (!reg || !reg.pushManager) return null;
        try {
            let sub = await reg.pushManager.getSubscription();
            if (!sub) {
                const keyRes = await fetch('/admin/api/push/vapid-key', {
                    headers: { 'Accept': 'application/json' }
                });
                if (!keyRes.ok) return null;
                const keyData = await keyRes.json();
                if (!keyData.publicKey) return null;

                sub = await reg.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: urlBase64ToUint8Array(keyData.publicKey)
                });
            }

            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const payload = sub.toJSON();
            const subRes = await fetch('/admin/api/push/subscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify(payload)
            });

            if (subRes.ok) {
                updatePushStatusUI('active', 'Push HP & Browser Aktif');
                return sub;
            }
        } catch (err) {
            console.warn('Web Push subscription gagal:', err);
        }
        return null;
    }

    async function initAdminPushServiceWorker() {
        const hasSw = 'serviceWorker' in navigator;
        const hasNotif = 'Notification' in window;
        const hasPush = 'PushManager' in window;

        if (!window.isSecureContext && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1') {
            updatePushStatusUI('unsupported', 'Push butuh HTTPS');
            return;
        }
        if (!hasSw || !hasNotif) {
            updatePushStatusUI('unsupported', 'Browser tidak mendukung');
            return;
        }

        try {
            adminSwReg = await navigator.serviceWorker.register('/sw.js', { scope: '/' });
            await navigator.serviceWorker.ready;
        } catch (e) {
            console.warn('Registrasi Service Worker gagal:', e);
        }

        if (Notification.permission === 'denied') {
            updatePushStatusUI('blocked', 'Izin notifikasi diblokir');
            return;
        }

        if (Notification.permission === 'granted') {
            if (adminSwReg && hasPush) {
                const sub = await subscribeBrowserToWebPush(adminSwReg);
                if (!sub) {
                    updatePushStatusUI('inactive', 'Notif lokal aktif');
                }
            } else {
                updatePushStatusUI('active', 'Notifikasi browser aktif');
            }
        } else {
            updatePushStatusUI('prompt', 'Push HP belum diaktifkan');
        }
    }

    window.enableAdminPush = async function() {
        if (!('Notification' in window)) return;
        try {
            const perm = await Notification.requestPermission();
            if (perm !== 'granted') {
                updatePushStatusUI(perm === 'denied' ? 'blocked' : 'prompt',
                    perm === 'denied' ? 'Izin notifikasi ditolak' : 'Push HP belum diaktifkan');
                return;
            }

            if (!adminSwReg && 'serviceWorker' in navigator) {
                adminSwReg = await navigator.serviceWorker.register('/sw.js', { scope: '/' });
                await navigator.serviceWorker.ready;
            }

            if (adminSwReg && 'PushManager' in window) {
                await subscribeBrowserToWebPush(adminSwReg);
            } else {
                updatePushStatusUI('active', 'Notifikasi browser aktif');
            }
        } catch (e) {
            console.warn('Gagal mengaktifkan push notif:', e);
        }
    };

    window.sendTestAdminPush = async function() {
        const btn = document.getElementById('btnTestPush');
        const origText = btn ? btn.textContent : 'Tes Push';
        if (btn) {
            btn.disabled = true;
            btn.textContent = 'Mengirim…';
        }
        try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const res = await fetch('/admin/api/push/test', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                }
            });
            const data = await res.json();
            if (!data.success) {
                showSystemNotification('Tes Notifikasi Admin', 'Jika pesan ini muncul, notifikasi perangkat siap digunakan.', '/admin/pesanan');
            }
        } catch (e) {
            console.warn('Gagal tes push:', e);
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.textContent = origText;
            }
        }
    };

    initAdminPushServiceWorker();

    function playNotifChime() {
        try {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            const ctx = new AudioCtx();
            const now = ctx.currentTime;
            [660, 880].forEach((freq, i) => {
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(freq, now + i * 0.11);
                gain.gain.setValueAtTime(0.08, now + i * 0.11);
                gain.gain.exponentialRampToValueAtTime(0.001, now + i * 0.11 + 0.25);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(now + i * 0.11);
                osc.stop(now + i * 0.11 + 0.25);
            });
        } catch (_) {}
    }

    async function showSystemNotification(title, desc, targetUrl) {
        if (!("Notification" in window) || Notification.permission !== "granted") return;
        try {
            const reg = adminSwReg || (navigator.serviceWorker ? await navigator.serviceWorker.getRegistration('/') : null);
            if (reg && typeof reg.showNotification === 'function') {
                await reg.showNotification(title, {
                    body: desc,
                    icon: '/images/logo-landeuh.webp',
                    badge: '/images/logo-landeuh.webp',
                    vibrate: [250, 120, 250],
                    tag: 'landeuh-fg-' + Date.now(),
                    renotify: true,
                    data: { url: targetUrl }
                });
                return;
            }
            const notif = new Notification(title, {
                body: desc,
                icon: '/images/logo-landeuh.webp',
                vibrate: [200, 100, 200]
            });
            notif.onclick = function() {
                window.focus();
                window.location.href = targetUrl;
                notif.close();
            };
        } catch (e) {
            console.warn('System notification skipped:', e);
        }
    }

    // ── Push Notification System ───────────────────────────────
    function showPushNotif(type, title, desc, noPesanan) {
        const container = document.getElementById('pushNotifContainer');
        if (!container) return;

        const target = type === 'reschedule' ? '/admin/reschedule' : '/admin/pesanan';
        
        // Trigger OS level notification & chime
        playNotifChime();
        showSystemNotification(title, desc, target);

        const toast = document.createElement('div');
        toast.className = 'push-notif-toast';
        toast.setAttribute('data-href', target);
        toast.innerHTML = `
            <div class="push-notif-icon ${type}">
                <iconify-icon icon="${type === 'order' ? 'lucide:shopping-bag' : 'lucide:calendar-clock'}" class="text-lg"></iconify-icon>
            </div>
            <div class="push-notif-body">
                <div class="push-notif-title">${title}</div>
                <div class="push-notif-desc">${desc}</div>
                <div class="push-notif-time">Baru saja</div>
                <div class="push-notif-progress"></div>
            </div>
            <button type="button" class="push-notif-close">&times;</button>
        `;
        toast.querySelector('.push-notif-close')?.addEventListener('click', function (ev) {
            ev.stopPropagation();
            dismissPush(this);
        });
        toast.addEventListener('click', function() {
            // Mark as read in localStorage
            if (noPesanan) {
                const readKeys = JSON.parse(localStorage.getItem('read_notif_keys') || '[]').filter(Boolean);
                const key = `${noPesanan}_${type}`;
                if (!readKeys.includes(key)) {
                    readKeys.push(key);
                    localStorage.setItem('read_notif_keys', JSON.stringify(readKeys));
                }
            }
            window.location.href = target;
        });
        container.appendChild(toast);

        // Trigger entrance
        requestAnimationFrame(() => {
            requestAnimationFrame(() => toast.classList.add('show'));
        });

        // Auto-dismiss after 5s
        setTimeout(() => dismissPush(toast.querySelector('.push-notif-close')), 5200);
    }

    function dismissPush(btn) {
        const toast = btn.closest('.push-notif-toast');
        if (!toast || toast.classList.contains('hiding')) return;
        toast.classList.add('hiding');
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 500);
    }

    document.getElementById('sidebarToggle')?.addEventListener('click', toggleSidebar);
    document.getElementById('topbarLogoImg')?.addEventListener('error', function () {
        this.style.display = 'none';
    });
    document.getElementById('notifBtn')?.addEventListener('click', toggleNotifPanel);
    document.getElementById('btnMarkAllRead')?.addEventListener('click', markAllRead);
    document.getElementById('btnEnablePush')?.addEventListener('click', enableAdminPush);
    document.getElementById('btnTestPush')?.addEventListener('click', sendTestAdminPush);
    document.getElementById('notifList')?.addEventListener('click', function (ev) {
        const item = ev.target.closest('[data-notif-idx]');
        if (item) {
            const idx = Number.parseInt(item.dataset.notifIdx || '-1', 10);
            if (Number.isFinite(idx) && idx >= 0) clickNotif(idx);
        }
    });
    document.addEventListener('click', function (ev) {
        if (ev.target.closest('[data-admin-logout]')) {
            adminLogout();
        }
    });
</script>