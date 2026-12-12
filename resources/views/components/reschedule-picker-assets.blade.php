{{-- =======================================================================
     SHARED COLORED MULTI-DATE QUOTA RESCHEDULE PICKER ASSETS (ADMIN & USER)
     ======================================================================= --}}
<style nonce="{{ $cspNonce ?? '' }}">
/* ── Colored Calendar Container & Grid ──────────────────────────────────── */
.resched-colored-cal-wrap .flatpickr-calendar,
.resched-colored-cal-wrap .flatpickr-calendar.inline {
    margin: 6px auto 2px !important;
    width: 100% !important;
    min-width: 0 !important;
    max-width: 100% !important;
    padding: 10px 12px !important;
    box-sizing: border-box !important;
    border: 1px solid #e7e5e4 !important;
    border-radius: .9rem !important;
    box-shadow: 0 4px 16px rgba(0, 0, 0, .06) !important;
    top: 0 !important;
    left: auto !important;
    right: auto !important;
    animation: none !important;
    background: #ffffff !important;
}
.resched-colored-cal-wrap .flatpickr-months {
    width: 100% !important;
    display: flex !important;
    align-items: center !important;
    position: relative !important;
    margin-bottom: 6px !important;
}
.resched-colored-cal-wrap .flatpickr-months .flatpickr-month {
    width: 100% !important;
    flex: 1 !important;
    height: 36px !important;
}
.resched-colored-cal-wrap .flatpickr-months .flatpickr-prev-month,
.resched-colored-cal-wrap .flatpickr-months .flatpickr-next-month {
    height: 36px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 0 10px !important;
}
.resched-colored-cal-wrap .flatpickr-current-month {
    width: 76% !important;
    left: 12% !important;
    height: 36px !important;
    padding: 0 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px !important;
    font-size: 1rem !important;
    font-weight: 700 !important;
    color: #1c1917 !important;
}
.resched-colored-cal-wrap .flatpickr-innerContainer {
    width: 100% !important;
    display: block !important;
    box-sizing: border-box !important;
    overflow: visible !important;
}
.resched-colored-cal-wrap .flatpickr-rContainer {
    width: 100% !important;
    min-width: 0 !important;
    max-width: 100% !important;
    display: block !important;
    box-sizing: border-box !important;
}
.resched-colored-cal-wrap .flatpickr-weekdays {
    width: 100% !important;
    min-width: 0 !important;
    max-width: 100% !important;
    height: auto !important;
    padding: 2px 0 4px !important;
    display: block !important;
    box-sizing: border-box !important;
}
.resched-colored-cal-wrap .flatpickr-weekdaycontainer {
    display: grid !important;
    grid-template-columns: repeat(7, minmax(0, 1fr)) !important;
    gap: 5px !important;
    width: 100% !important;
    min-width: 0 !important;
    max-width: 100% !important;
    padding: 0 2px !important;
    margin: 0 !important;
    box-sizing: border-box !important;
}
.resched-colored-cal-wrap .flatpickr-weekday {
    width: 100% !important;
    max-width: none !important;
    height: auto !important;
    line-height: 1.4 !important;
    margin: 0 !important;
    padding: 0 !important;
    text-align: center !important;
    font-size: .78rem !important;
    font-weight: 700 !important;
    color: #57534e !important;
    display: block !important;
    flex: none !important;
}
.resched-colored-cal-wrap .flatpickr-days {
    width: 100% !important;
    min-width: 0 !important;
    max-width: 100% !important;
    display: block !important;
    border: none !important;
    box-sizing: border-box !important;
    overflow: visible !important;
}
.resched-colored-cal-wrap .dayContainer {
    width: 100% !important;
    min-width: 0 !important;
    max-width: 100% !important;
    display: grid !important;
    grid-template-columns: repeat(7, minmax(0, 1fr)) !important;
    gap: 5px !important;
    padding: 2px !important;
    margin: 0 !important;
    box-sizing: border-box !important;
    flex: none !important;
    justify-content: stretch !important;
}
.resched-colored-cal-wrap .flatpickr-day {
    max-width: none !important;
    min-width: 0 !important;
    width: 100% !important;
    flex-basis: auto !important;
    height: 36px !important;
    line-height: 1 !important;
    margin: 0 !important;
    padding: 0 !important;
    box-sizing: border-box !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    border-radius: 8px !important;
    font-size: .84rem !important;
    transition: all .15s ease !important;
}

/* ── 1. Available / Pickable Dates ──────────────────────────────────────── */
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-pickable {
    cursor: pointer !important;
    font-weight: 700 !important;
    border-width: 1px !important;
    border-style: solid !important;
    opacity: 1 !important;
}
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-pickable.date-weekday {
    background: #10b981 !important;
    background-color: #10b981 !important;
    border-color: #059669 !important;
    color: #ffffff !important;
    box-shadow: 0 2px 4px rgba(16, 185, 129, .25) !important;
}
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-pickable.date-weekday:hover {
    background: #059669 !important;
    background-color: #059669 !important;
    border-color: #047857 !important;
    color: #ffffff !important;
    transform: scale(1.04) !important;
    z-index: 2 !important;
}

.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-pickable.date-weekend {
    background: #f59e0b !important;
    background-color: #f59e0b !important;
    border-color: #d97706 !important;
    color: #ffffff !important;
    box-shadow: 0 2px 4px rgba(245, 158, 11, .25) !important;
}
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-pickable.date-weekend:hover {
    background: #d97706 !important;
    background-color: #d97706 !important;
    border-color: #b45309 !important;
    color: #ffffff !important;
    transform: scale(1.04) !important;
    z-index: 2 !important;
}

.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-pickable.date-highseason {
    background: #ef4444 !important;
    background-color: #ef4444 !important;
    border-color: #dc2626 !important;
    color: #ffffff !important;
    box-shadow: 0 2px 4px rgba(239, 68, 68, .25) !important;
}
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-pickable.date-highseason:hover {
    background: #dc2626 !important;
    background-color: #dc2626 !important;
    border-color: #b91c1c !important;
    color: #ffffff !important;
    transform: scale(1.04) !important;
    z-index: 2 !important;
}

/* ── 2. Selected Dates (Override flatpickr-custom blue) ─────────────────── */
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.selected,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-pickable.selected {
    color: #ffffff !important;
    font-weight: 800 !important;
    transform: scale(1.04) !important;
    z-index: 3 !important;
    cursor: pointer !important;
}
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-weekday.selected,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-weekday.selected:hover {
    background: #047857 !important;
    background-color: #047857 !important;
    border-color: #064e3b !important;
    box-shadow: 0 0 0 2px #ffffff, 0 0 0 4px #047857 !important;
}
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-weekend.selected,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-weekend.selected:hover {
    background: #b45309 !important;
    background-color: #b45309 !important;
    border-color: #78350f !important;
    box-shadow: 0 0 0 2px #ffffff, 0 0 0 4px #b45309 !important;
}
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-highseason.selected,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-highseason.selected:hover {
    background: #b91c1c !important;
    background-color: #b91c1c !important;
    border-color: #7f1d1d !important;
    box-shadow: 0 0 0 2px #ffffff, 0 0 0 4px #b91c1c !important;
}

/* ── 3. Unpickable / Disabled / Booked / Quota-Full Dates ───────────────── */
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-unpickable,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-mismatch,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-quota-full,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.booked-date,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.h3-blocked,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.flatpickr-disabled {
    cursor: not-allowed !important;
    transform: none !important;
    box-shadow: none !important;
}

.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-unpickable.date-weekday,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-weekday.date-mismatch,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-weekday.date-quota-full,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-weekday.booked-date,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-weekday.h3-blocked,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-weekday.flatpickr-disabled {
    background: #e6f9f0 !important;
    background-color: #e6f9f0 !important;
    color: #047857 !important;
    border-color: transparent !important;
    opacity: .5 !important;
}

.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-unpickable.date-weekend,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-weekend.date-mismatch,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-weekend.date-quota-full,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-weekend.booked-date,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-weekend.h3-blocked,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-weekend.flatpickr-disabled {
    background: #fef3c7 !important;
    background-color: #fef3c7 !important;
    color: #b45309 !important;
    border-color: transparent !important;
    opacity: .5 !important;
}

.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-unpickable.date-highseason,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-highseason.date-mismatch,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-highseason.date-quota-full,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-highseason.booked-date,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-highseason.h3-blocked,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.date-highseason.flatpickr-disabled {
    background: #fee2e2 !important;
    background-color: #fee2e2 !important;
    color: #b91c1c !important;
    border-color: transparent !important;
    opacity: .5 !important;
}

.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.booked-date {
    text-decoration: line-through !important;
}
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.prevMonthDay,
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.nextMonthDay {
    opacity: .25 !important;
    cursor: not-allowed !important;
    background: transparent !important;
    border-color: transparent !important;
    color: #cbd5e1 !important;
}
.resched-colored-cal-wrap .flatpickr-calendar .flatpickr-day.today {
    border-color: transparent !important;
}

/* ── Live Quota Progress Chips ──────────────────────────────────────────── */
.resched-quota-panel {
    border-radius: .75rem;
    background: #fafaf9;
    border: 1px solid #e7e5e4;
    padding: .65rem .8rem;
    margin-bottom: .65rem;
}
.resched-quota-chips {
    display: flex;
    flex-wrap: wrap;
    gap: .45rem;
    justify-content: center;
}
.resched-quota-chip {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    font-size: .74rem;
    font-weight: 700;
    padding: .3rem .65rem;
    border-radius: 9999px;
    border: 1.5px solid transparent;
    transition: all .2s ease;
}
.resched-quota-chip .q-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}
.resched-quota-chip.cat-weekday { background: #ecfdf5; border-color: #10b981; color: #047857; }
.resched-quota-chip.cat-weekday .q-dot { background: #10b981; }
.resched-quota-chip.cat-weekday.is-done { background: #047857; border-color: #064e3b; color: #ffffff; }
.resched-quota-chip.cat-weekday.is-done .q-dot { background: #ffffff; }

.resched-quota-chip.cat-weekend { background: #fffbeb; border-color: #f59e0b; color: #b45309; }
.resched-quota-chip.cat-weekend .q-dot { background: #f59e0b; }
.resched-quota-chip.cat-weekend.is-done { background: #b45309; border-color: #78350f; color: #ffffff; }
.resched-quota-chip.cat-weekend.is-done .q-dot { background: #ffffff; }

.resched-quota-chip.cat-highseason { background: #fef2f2; border-color: #ef4444; color: #b91c1c; }
.resched-quota-chip.cat-highseason .q-dot { background: #ef4444; }
.resched-quota-chip.cat-highseason.is-done { background: #b91c1c; border-color: #7f1d1d; color: #ffffff; }
.resched-quota-chip.cat-highseason.is-done .q-dot { background: #ffffff; }

.resched-quota-chip.cat-any { background: #f0fdf4; border-color: #3a523a; color: #2c402c; }
.resched-quota-chip.cat-any .q-dot { background: #3a523a; }
.resched-quota-chip.cat-any.is-done { background: #3a523a; border-color: #1e2e1e; color: #ffffff; }
.resched-quota-chip.cat-any.is-done .q-dot { background: #ffffff; }

.resched-quota-hint {
    margin-top: .45rem;
    text-align: center;
    font-size: .72rem;
    font-weight: 600;
    color: #57534e;
    line-height: 1.35;
}
.resched-quota-hint.is-ready {
    color: #15803d;
}

.resched-legend-row {
    display: flex;
    flex-wrap: wrap;
    gap: .75rem;
    margin-top: .55rem;
    font-size: .71rem;
    color: #57534e;
    justify-content: center;
}
.resched-legend-item {
    display: inline-flex;
    align-items: center;
    gap: .3rem;
}
.resched-legend-dot {
    width: 10px;
    height: 10px;
    border-radius: 3px;
    display: inline-block;
}

@media (max-width: 480px) {
    .resched-colored-cal-wrap .flatpickr-calendar.inline {
        padding: 8px 6px !important;
    }
    .resched-colored-cal-wrap .dayContainer,
    .resched-colored-cal-wrap .flatpickr-weekdaycontainer {
        gap: 3px !important;
    }
    .resched-colored-cal-wrap .flatpickr-day {
        height: 33px !important;
        border-radius: 6px !important;
        font-size: .78rem !important;
    }
    .resched-colored-cal-wrap .flatpickr-weekday {
        font-size: .72rem !important;
    }
}
.resched-dot-sm { display:inline-block; }
.resched-dot-weekday, .resched-legend-dot.cat-weekday { background:#10b981; }
.resched-dot-weekend, .resched-legend-dot.cat-weekend { background:#f59e0b; }
.resched-dot-highseason, .resched-legend-dot.cat-highseason { background:#ef4444; }
.resched-preview-title { font-size:.75rem; font-weight:700; color:#166534; margin-bottom:.25rem; }
.resched-preview-title--multi { margin-bottom:.35rem; }
.resched-preview-body { font-size:.82rem; color:#333; line-height:1.45; }
.resched-preview-chips { display:flex; flex-wrap:wrap; gap:5px; }
.resched-preview-chip { display:inline-flex; align-items:center; gap:4px; padding:2px 8px; border-radius:9999px; font-size:.72rem; font-weight:700; background:#fff; color:#1c1917; border:1px solid #d6d3d1; }
.resched-preview-chip.cat-weekday { border-color:#10b981; }
.resched-preview-chip.cat-weekend { border-color:#f59e0b; }
.resched-preview-chip.cat-highseason { border-color:#ef4444; }
.resched-chip-dot { width:7px; height:7px; border-radius:50%; display:inline-block; }
.resched-preview-chip.cat-weekday .resched-chip-dot { background:#10b981; }
.resched-preview-chip.cat-weekend .resched-chip-dot { background:#f59e0b; }
.resched-preview-chip.cat-highseason .resched-chip-dot { background:#ef4444; }
.resched-preview-note { font-size:.71rem; color:#15803d; margin-top:.4rem; line-height:1.4; }
.resched-h3-strike { text-decoration:line-through; font-size:.72em; font-weight:700; line-height:1; }
.resched-admin-preview { display:none; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:.5rem; padding:.6rem .8rem; }
</style>

<script nonce="{{ $cspNonce ?? '' }}">
(function () {
    if (window.LandeuhReschedulePicker) return;

    const DAYS_ID_SHORT = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
    const DAYS_ID = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const MONTHS_ID_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const MONTHS_ID = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const CAT_META = {
        weekday:    { label: 'Weekday',    color: '#10b981', chipCls: 'cat-weekday' },
        weekend:    { label: 'Weekend',    color: '#f59e0b', chipCls: 'cat-weekend' },
        highseason: { label: 'Highseason', color: '#ef4444', chipCls: 'cat-highseason' },
    };

    function toYmd(dateObj) {
        const y = dateObj.getFullYear();
        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
        const d = String(dateObj.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function parseYmd(ymd) {
        const p = String(ymd || '').split('T')[0].split(' ')[0].split('-');
        if (p.length !== 3) return null;
        return new Date(parseInt(p[0], 10), parseInt(p[1], 10) - 1, parseInt(p[2], 10));
    }

    function addDaysYmd(ymd, days) {
        const d = parseYmd(ymd);
        if (!d) return ymd;
        d.setDate(d.getDate() + days);
        return toYmd(d);
    }

    function expandNightRange(checkinStr, checkoutStr, explicitDates) {
        if (Array.isArray(explicitDates) && explicitDates.length > 0) {
            return Array.from(new Set(explicitDates.map(s => String(s).slice(0, 10)))).sort();
        }
        const ci = parseYmd(checkinStr);
        const co = parseYmd(checkoutStr);
        if (!ci || !co || co <= ci) return [];
        const list = [];
        const cur = new Date(ci);
        while (cur < co) {
            list.push(toYmd(cur));
            cur.setDate(cur.getDate() + 1);
        }
        return list;
    }

    function classifyDate(dateInput, settings) {
        const dateObj = dateInput instanceof Date ? dateInput : parseYmd(dateInput);
        if (!dateObj) return 'weekday';

        const ymd = toYmd(dateObj);
        const daysIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu'];
        const dayName = daysIndo[dateObj.getDay()];
        const list = Array.isArray(settings) ? settings : [];

        const hsSettings = list.filter(d => d.type === 'highseason');
        for (const hs of hsSettings) {
            if (hs.dates && hs.dates.includes(ymd)) return 'highseason';
        }

        const weSetting = list.find(d => d.type === 'weekend');
        if (weSetting && weSetting.dates) {
            if (weSetting.dates.includes(ymd) || weSetting.dates.includes(dayName)) return 'weekend';
        }

        return 'weekday';
    }

    function countByCategory(ymds, settings) {
        const counts = { weekday: 0, weekend: 0, highseason: 0 };
        (ymds || []).forEach(ymd => {
            const cat = classifyDate(ymd, settings);
            counts[cat] = (counts[cat] || 0) + 1;
        });
        return counts;
    }

    function formatShort(ymd) {
        const d = parseYmd(ymd);
        if (!d) return ymd;
        return `${d.getDate()} ${MONTHS_ID_SHORT[d.getMonth()]} ${d.getFullYear()}`;
    }

    function formatLong(ymd) {
        const d = parseYmd(ymd);
        if (!d) return ymd;
        return `${DAYS_ID[d.getDay()]}, ${d.getDate()} ${MONTHS_ID[d.getMonth()]} ${d.getFullYear()}`;
    }

    function isContiguousList(sortedYmds) {
        if (!sortedYmds || sortedYmds.length <= 1) return true;
        for (let i = 1; i < sortedYmds.length; i++) {
            if (addDaysYmd(sortedYmds[i - 1], 1) !== sortedYmds[i]) {
                return false;
            }
        }
        return true;
    }

    function countContiguousBlocks(sortedYmds) {
        if (!sortedYmds || sortedYmds.length === 0) return 0;
        let blocks = 1;
        for (let i = 1; i < sortedYmds.length; i++) {
            if (addDaysYmd(sortedYmds[i - 1], 1) !== sortedYmds[i]) {
                blocks++;
            }
        }
        return blocks;
    }

    function formatDurationSummaryHtml(counts, totalNights, isSamePrice) {
        const badges = [];
        if (isSamePrice) {
            badges.push(`<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">${totalNights} malam (Bebas Kategori)</span>`);
        } else {
            ['weekday', 'weekend', 'highseason'].forEach(cat => {
                const n = (counts && counts[cat]) || 0;
                if (n > 0) {
                    const meta = CAT_META[cat];
                    const clsMap = {
                        weekday: 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        weekend: 'bg-amber-50 text-amber-700 border-amber-200',
                        highseason: 'bg-red-50 text-red-700 border-red-200',
                    };
                    badges.push(`<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold border ${clsMap[cat]}"><span class="w-1.5 h-1.5 rounded-full resched-dot-${cat}"></span>${meta.label}: ${n} mlm</span>`);
                }
            });
        }
        return badges.join(' ');
    }

    function formatPreviewHtml(sortedYmds, settings) {
        if (!sortedYmds || sortedYmds.length === 0) return '';
        const contiguous = isContiguousList(sortedYmds);
        if (contiguous) {
            const ci = sortedYmds[0];
            const co = addDaysYmd(sortedYmds[sortedYmds.length - 1], 1);
            return `
                <div class="resched-preview-title">Preview Jadwal Baru (${sortedYmds.length} malam):</div>
                <div class="resched-preview-body">
                    Check-in: <strong>${formatLong(ci)}</strong><br>
                    Check-out: <strong>${formatLong(co)}</strong>
                </div>
            `;
        }

        const blockCount = countContiguousBlocks(sortedYmds);
        const chips = sortedYmds.map(ymd => {
            const cat = classifyDate(ymd, settings);
            const meta = CAT_META[cat];
            return `<span class="resched-preview-chip ${meta.chipCls}"><span class="resched-chip-dot"></span>${formatShort(ymd)}</span>`;
        }).join('');

        return `
            <div class="resched-preview-title resched-preview-title--multi">Tanggal Menginap Terpilih (${sortedYmds.length} malam &bull; ${blockCount} pesanan terpisah):</div>
            <div class="resched-preview-chips">${chips}</div>
            <div class="resched-preview-note">Karena tanggal tidak berturut-turut, pesanan otomatis dipecah menjadi <strong>${blockCount} pesanan</strong> setelah disimpan/disetujui.</div>
        `;
    }

    function create(opts) {
        const dateSettings = Array.isArray(opts.dateSettings) ? opts.dateSettings : [];
        const bookedSet = new Set((opts.bookedDates || []).map(d => String(d).slice(0, 10)));
        const originalDates = (opts.originalDates || []).map(d => String(d).slice(0, 10)).sort();
        const totalRequired = Math.max(1, originalDates.length || (opts.fallbackMalam || 1));
        const isSamePrice = !!opts.isSamePrice;
        const enforceH3 = !!opts.enforceH3;

        const quota = isSamePrice
            ? { any: totalRequired }
            : countByCategory(originalDates, dateSettings);

        let selectedList = [];
        let fp = null;

        function getCounts(list) {
            return isSamePrice
                ? { any: list.length }
                : countByCategory(list, dateSettings);
        }

        function isComplete(list) {
            if (list.length !== totalRequired) return false;
            if (isSamePrice) return true;
            const c = getCounts(list);
            return ['weekday', 'weekend', 'highseason'].every(k => (c[k] || 0) === (quota[k] || 0));
        }

        function renderQuotaAndPreview() {
            const counts = getCounts(selectedList);
            const ready = isComplete(selectedList);

            if (opts.quotaEl) {
                let chipsHtml = '';
                const remainingParts = [];

                if (isSamePrice) {
                    const picked = counts.any || 0;
                    const done = picked === totalRequired;
                    chipsHtml = `<span class="resched-quota-chip cat-any ${done ? 'is-done' : ''}">
                        <span class="q-dot"></span>
                        ${done ? '✓ ' : ''}Bebas Hari: ${picked} / ${totalRequired} malam
                    </span>`;
                    if (!done) {
                        remainingParts.push(`${totalRequired - picked} malam lagi`);
                    }
                } else {
                    ['weekday', 'weekend', 'highseason'].forEach(cat => {
                        const req = quota[cat] || 0;
                        if (req <= 0) return;
                        const picked = counts[cat] || 0;
                        const done = picked === req;
                        const meta = CAT_META[cat];
                        chipsHtml += `<span class="resched-quota-chip ${meta.chipCls} ${done ? 'is-done' : ''}">
                            <span class="q-dot"></span>
                            ${done ? '✓ ' : ''}${meta.label}: ${picked} / ${req} mlm
                        </span>`;
                        if (picked < req) {
                            remainingParts.push(`${req - picked} ${meta.label}`);
                        }
                    });
                }

                const hintText = ready
                    ? '✓ Semua kuota tanggal sudah terpenuhi. Klik tombol simpan/kirim untuk melanjutkan.'
                    : `Pilih tanggal satu per satu — sisa: ${remainingParts.join(', ')}`;

                opts.quotaEl.innerHTML = `
                    <div class="resched-quota-panel">
                        <div class="resched-quota-chips">${chipsHtml}</div>
                        <div class="resched-quota-hint ${ready ? 'is-ready' : ''}">${hintText}</div>
                    </div>
                `;
            }

            if (opts.previewEl) {
                if (selectedList.length > 0) {
                    opts.previewEl.style.display = 'block';
                    opts.previewEl.innerHTML = formatPreviewHtml(selectedList, dateSettings);
                } else {
                    opts.previewEl.style.display = 'none';
                    opts.previewEl.innerHTML = '';
                }
            }

            if (typeof opts.onStateChange === 'function') {
                opts.onStateChange({
                    valid: ready,
                    selectedDates: [...selectedList],
                    counts,
                    quota,
                    totalRequired,
                });
            }
        }

        const todayZero = new Date();
        todayZero.setHours(0, 0, 0, 0);
        const h3Zero = new Date(todayZero);
        h3Zero.setDate(todayZero.getDate() + 3);

        fp = flatpickr(opts.inputEl, {
            locale: 'id',
            mode: 'multiple',
            dateFormat: 'Y-m-d',
            minDate: 'today',
            inline: true,
            defaultDate: [],
            disable: [
                function (date) {
                    const d0 = new Date(date);
                    d0.setHours(0, 0, 0, 0);
                    if (d0 < todayZero) return true;
                    if (enforceH3 && d0 >= todayZero && d0 < h3Zero) return true;

                    const ymd = toYmd(d0);
                    // Keep currently selected dates enabled so clicking toggles them off
                    if (selectedList.includes(ymd)) return false;

                    if (bookedSet.has(ymd)) return true;

                    if (isSamePrice) {
                        return selectedList.length >= totalRequired;
                    }

                    const cat = classifyDate(d0, dateSettings);
                    const req = quota[cat] || 0;
                    if (req <= 0) return true;

                    const counts = getCounts(selectedList);
                    return (counts[cat] || 0) >= req;
                }
            ],
            onDayCreate: function (dObj, dStr, fpInst, dayElem) {
                const d0 = new Date(dayElem.dateObj);
                d0.setHours(0, 0, 0, 0);
                if (d0 < todayZero) return;

                const ymd = toYmd(d0);
                const cat = classifyDate(d0, dateSettings);
                dayElem.classList.add('date-' + cat);

                if (enforceH3 && d0 >= todayZero && d0 < h3Zero) {
                    dayElem.classList.add('h3-blocked', 'date-unpickable');
                    dayElem.innerHTML = '<span class="resched-h3-strike">H-3</span>';
                    return;
                }

                if (selectedList.includes(ymd)) {
                    dayElem.classList.add('date-pickable', 'selected');
                    return;
                }

                if (bookedSet.has(ymd)) {
                    dayElem.classList.add('booked-date', 'date-unpickable');
                    return;
                }

                if (isSamePrice) {
                    if (selectedList.length >= totalRequired) {
                        dayElem.classList.add('date-quota-full', 'date-unpickable');
                    } else {
                        dayElem.classList.add('date-pickable');
                    }
                    return;
                }

                const req = quota[cat] || 0;
                const counts = getCounts(selectedList);
                if (req <= 0) {
                    dayElem.classList.add('date-mismatch', 'date-unpickable');
                } else if ((counts[cat] || 0) >= req) {
                    dayElem.classList.add('date-quota-full', 'date-unpickable');
                } else {
                    dayElem.classList.add('date-pickable');
                }
            },
            onChange: function (selectedDates, dStr, fpInstance) {
                const candidate = Array.from(new Set(selectedDates.map(toYmd))).sort();
                let filtered = [];
                let overflowCat = null;

                if (isSamePrice) {
                    if (candidate.length > totalRequired) {
                        overflowCat = 'any';
                        filtered = candidate.slice(0, totalRequired);
                    } else {
                        filtered = candidate;
                    }
                } else {
                    const running = { weekday: 0, weekend: 0, highseason: 0 };
                    for (const ymd of candidate) {
                        const cat = classifyDate(ymd, dateSettings);
                        const req = quota[cat] || 0;
                        if (running[cat] < req) {
                            running[cat]++;
                            filtered.push(ymd);
                        } else {
                            overflowCat = cat;
                        }
                    }
                }

                if (overflowCat !== null) {
                    fpInstance.setDate(filtered, false);
                    if (typeof opts.onAlert === 'function') {
                        const label = overflowCat === 'any' ? 'Maksimal Malam' : CAT_META[overflowCat].label;
                        opts.onAlert(
                            'Kuota Kategori Terpenuhi',
                            `Kuota kategori ${label} sudah maksimal. Silakan pilih kategori hari yang masih tersisa atau klik ulang tanggal untuk membatalkan pilihan.`
                        );
                    }
                }

                selectedList = filtered;
                // Redraw so remaining dates of newly-filled categories immediately disable/enable
                fpInstance.redraw();
                renderQuotaAndPreview();
            }
        });

        // Jump calendar view to the first original date (or today if past)
        if (originalDates.length > 0) {
            const firstOrig = parseYmd(originalDates[0]);
            if (firstOrig && firstOrig >= todayZero) {
                fp.jumpToDate(firstOrig);
            }
        }

        renderQuotaAndPreview();

        return {
            instance: fp,
            getSelectedDates: () => [...selectedList],
            isComplete: () => isComplete(selectedList),
            destroy: () => { if (fp) fp.destroy(); }
        };
    }

    const _adminConflictControllers = {};
    const _adminConflictMeta = {};

    function escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, ch => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        }[ch]));
    }

    function fmtSlashDate(d) {
        if (!d) return d;
        const p = String(d).slice(0, 10).split('-');
        return p.length === 3 ? `${p[2]}-${p[1]}-${p[0]}` : d;
    }

    function normalizePendingDates(input) {
        if (Array.isArray(input)) {
            return input.map(s => String(s).trim().slice(0, 10)).filter(s => /^\d{4}-\d{2}-\d{2}$/.test(s));
        }
        return String(input || '')
            .split(',')
            .map(s => s.trim().slice(0, 10))
            .filter(s => /^\d{4}-\d{2}-\d{2}$/.test(s));
    }

    function buildAdminConflictCardHtml(p, ctx) {
        const prefix = ctx.prefix;
        const nights = Array.isArray(p.booked_dates) && p.booked_dates.length > 0
            ? p.booked_dates
            : expandNightRange(p.checkin, p.checkout);
        const malam = p.malam || nights.length || 1;
        const counts = p.category_counts || { weekday: 0, weekend: 0, highseason: 0 };
        const isSamePrice = !!p.is_same_price;
        const pendingBlockedDates = normalizePendingDates(ctx.pendingBlockedDates);

        _adminConflictMeta[`${prefix}_${p.id}`] = {
            bookingId: p.id,
            checkin: p.checkin,
            checkout: p.checkout,
            accomId: p.accommodation_id,
            pkgId: p.corporate_package_id,
            isCorp: !!p.is_corporate,
            bookedDates: nights,
            pendingBlockedDates,
            malam: malam,
            isSamePrice: isSamePrice,
            onRefresh: ctx.onRefresh,
            onAlert: ctx.onAlert,
        };

        const cleanPhone = String(p.pemesanTelp || '').replace(/^0/, '62').replace(/[-+\s]/g, '');
        const waReason = ctx.waReason || 'terdapat agenda libur pada tanggal tersebut';
        const schedText = p.is_contiguous === false && p.schedule_summary
            ? p.schedule_summary
            : `${fmtSlashDate(p.checkin)} s.d ${fmtSlashDate(p.checkout)}`;
        const waMsg = encodeURIComponent(
            `Halo Kak ${p.pemesanNama}, kami dari Landeuh Village. Mengenai pemesanan Kakak dengan nomor #${p.noPesanan} untuk akomodasi ${p.akomodasi} pada jadwal ${schedText} (${malam} malam), kami ingin menginfokan bahwa ${waReason}. Apakah boleh kami bantu untuk reschedule ke tanggal alternatif? Terima kasih.`
        );
        const waUrl = `https://wa.me/${cleanPhone}?text=${waMsg}`;

        const scheduleDisplay = p.is_contiguous === false && p.schedule_summary
            ? escapeHtml(p.schedule_summary)
            : `${fmtSlashDate(p.checkin)} &rarr; ${fmtSlashDate(p.checkout)}`;

        const catBadges = formatDurationSummaryHtml(counts, malam, isSamePrice);

        return `
            <div class="p-3.5 rounded-2xl border border-stone-200 bg-stone-50 flex flex-col gap-2.5">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2.5">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="text-[10px] font-bold text-white bg-red-500 px-2 py-0.5 rounded shadow-sm uppercase">${escapeHtml(p.noPesanan)}</span>
                            <span class="text-[10px] font-bold text-stone-700 bg-stone-200/80 px-2 py-0.5 rounded-full">Dibooking ${malam} malam</span>
                        </div>
                        <h4 class="text-xs sm:text-sm font-bold text-stone-800 mt-1.5 break-words">
                            ${escapeHtml(p.pemesanNama)} <span class="font-normal text-[11px] text-stone-500">(${escapeHtml(p.pemesanTelp)})</span>
                        </h4>
                        <p class="text-[11px] text-stone-600 mt-0.5 leading-relaxed">
                            Akomodasi: <strong>${escapeHtml(p.akomodasi)}</strong> · Tanggal: <strong>${scheduleDisplay}</strong>
                        </p>
                        <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                            ${catBadges}
                        </div>
                    </div>
                    <div class="flex gap-1.5 shrink-0 self-end sm:self-start">
                        <a href="${waUrl}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-[11px] flex items-center gap-1 transition shadow-sm">
                            <iconify-icon icon="lucide:message-square"></iconify-icon> WA
                        </a>
                        <button type="button" data-resched-action="toggle-conflict" data-prefix="${prefix}" data-booking-id="${p.id}" class="px-2.5 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white font-bold text-[11px] flex items-center gap-1 transition shadow-sm cursor-pointer">
                            <iconify-icon icon="lucide:calendar-range"></iconify-icon> Reschedule
                        </button>
                    </div>
                </div>

                <div id="${prefix}-resched-form-${p.id}" class="hidden p-3 rounded-xl bg-white border border-stone-200 mt-1 flex flex-col gap-2.5">
                    <div id="${prefix}-resched-quota-${p.id}"></div>
                    ${pendingBlockedDates.length > 0 ? `<div class="text-[11px] font-semibold text-red-700 bg-red-50 border border-red-200/80 rounded-lg px-2.5 py-1.5 text-center">Tanggal yang sedang akan diliburkan (${pendingBlockedDates.map(fmtSlashDate).join(', ')}) otomatis dikunci & tidak dapat dipilih.</div>` : ''}
                    <div class="resched-colored-cal-wrap">
                        <input type="text" id="${prefix}-resched-input-${p.id}" class="hidden">
                    </div>
                    <div class="resched-legend-row">
                        <span class="resched-legend-item"><span class="resched-legend-dot cat-weekday"></span>Weekday</span>
                        <span class="resched-legend-item"><span class="resched-legend-dot cat-weekend"></span>Weekend</span>
                        <span class="resched-legend-item"><span class="resched-legend-dot cat-highseason"></span>Highseason</span>
                    </div>
                    <div id="${prefix}-resched-preview-${p.id}" class="resched-admin-preview"></div>
                    <div class="flex justify-end gap-2 pt-1">
                        <button type="button" data-resched-action="close-conflict" data-prefix="${prefix}" data-booking-id="${p.id}" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-stone-100 text-stone-600 hover:bg-stone-200 transition cursor-pointer">Batal</button>
                        <button type="button" id="${prefix}-resched-save-${p.id}" disabled data-resched-action="save-conflict" data-prefix="${prefix}" data-booking-id="${p.id}" class="px-3.5 py-1.5 rounded-lg text-xs font-bold bg-stone-300 text-stone-500 cursor-not-allowed transition">Simpan Tanggal</button>
                    </div>
                </div>
            </div>
        `;
    }

    function toggleAdminConflict(prefix, bookingId) {
        const key = `${prefix}_${bookingId}`;
        const meta = _adminConflictMeta[key];
        const form = document.getElementById(`${prefix}-resched-form-${bookingId}`);
        if (!meta || !form) return;

        form.classList.toggle('hidden');
        if (form.classList.contains('hidden')) return;

        const inputEl = document.getElementById(`${prefix}-resched-input-${bookingId}`);
        const quotaEl = document.getElementById(`${prefix}-resched-quota-${bookingId}`);
        const previewEl = document.getElementById(`${prefix}-resched-preview-${bookingId}`);
        const saveBtn = document.getElementById(`${prefix}-resched-save-${bookingId}`);

        if (quotaEl) {
            quotaEl.innerHTML = '<div class="text-xs text-stone-500 text-center py-2">Memuat kalender ketersediaan...</div>';
        }
        if (saveBtn) {
            saveBtn.disabled = true;
            saveBtn.className = 'px-3.5 py-1.5 rounded-lg text-xs font-bold bg-stone-300 text-stone-500 cursor-not-allowed transition';
        }

        const targetId = meta.isCorp ? meta.pkgId : meta.accomId;
        fetch(`/reservasi/booked-dates/${targetId}?exclude_booking_id=${bookingId}&is_corporate=${meta.isCorp ? 1 : 0}`)
            .then(r => r.json())
            .then(data => {
                if (_adminConflictControllers[key]) {
                    _adminConflictControllers[key].destroy();
                    delete _adminConflictControllers[key];
                }

                const mergedBookedDates = Array.from(new Set([
                    ...(data.booked_dates || []),
                    ...(meta.pendingBlockedDates || []),
                ]));

                const controller = create({
                    inputEl,
                    quotaEl,
                    previewEl,
                    bookedDates: mergedBookedDates,
                    dateSettings: data.date_settings || [],
                    originalDates: meta.bookedDates,
                    fallbackMalam: meta.malam,
                    isSamePrice: typeof data.is_same_price === 'boolean' ? data.is_same_price : meta.isSamePrice,
                    enforceH3: false,
                    onStateChange: ({ valid }) => {
                        if (!saveBtn) return;
                        saveBtn.disabled = !valid;
                        saveBtn.className = valid
                            ? 'px-3.5 py-1.5 rounded-lg text-xs font-bold bg-green-600 text-white hover:bg-green-700 transition shadow-sm cursor-pointer'
                            : 'px-3.5 py-1.5 rounded-lg text-xs font-bold bg-stone-300 text-stone-500 cursor-not-allowed transition';
                    },
                    onAlert: (title, message) => {
                        if (typeof meta.onAlert === 'function') meta.onAlert('warning', title, message);
                    },
                });
                _adminConflictControllers[key] = controller;
            })
            .catch(err => {
                console.error(err);
                if (typeof meta.onAlert === 'function') {
                    meta.onAlert('error', 'Gagal Mengambil Ketersediaan', 'Gagal mengambil tanggal ketersediaan kamar/paket.');
                }
            });
    }

    function saveAdminConflict(prefix, bookingId) {
        const key = `${prefix}_${bookingId}`;
        const meta = _adminConflictMeta[key];
        const controller = _adminConflictControllers[key];
        const saveBtn = document.getElementById(`${prefix}-resched-save-${bookingId}`);
        if (!meta || !controller) return;

        const selectedDates = controller.getSelectedDates();
        if (!controller.isComplete()) {
            if (typeof meta.onAlert === 'function') {
                meta.onAlert('warning', 'Pilihan Tanggal Belum Lengkap', `Pilih tepat ${meta.malam} malam sesuai kuota kategori hari sebelum menyimpan.`);
            }
            return;
        }

        const origHtml = saveBtn ? saveBtn.innerHTML : 'Simpan Tanggal';
        if (saveBtn) {
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<iconify-icon icon="lucide:loader-2" class="animate-spin text-xs"></iconify-icon> Menyimpan...';
        }

        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        fetch('/admin/pesanan/force-reschedule', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf
            },
            body: JSON.stringify({
                booking_id: bookingId,
                selected_dates: selectedDates
            })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                if (typeof meta.onRefresh === 'function') meta.onRefresh();
            } else {
                if (typeof meta.onAlert === 'function') {
                    meta.onAlert('error', 'Gagal Memindahkan Jadwal', data.message || 'Gagal memindahkan jadwal pesanan.');
                }
                if (saveBtn) {
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = origHtml;
                }
            }
        })
        .catch(err => {
            console.error(err);
            if (typeof meta.onAlert === 'function') {
                meta.onAlert('error', 'Kesalahan Jaringan', 'Terjadi kesalahan jaringan saat menyimpan reschedule.');
            }
            if (saveBtn) {
                saveBtn.disabled = false;
                saveBtn.innerHTML = origHtml;
            }
        });
    }

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-resched-action]');
        if (!btn) return;
        const action = btn.dataset.reschedAction;
        const prefix = btn.dataset.prefix;
        const bookingId = Number.parseInt(btn.dataset.bookingId || '0', 10);
        if (!prefix || !bookingId) return;

        if (action === 'toggle-conflict') {
            toggleAdminConflict(prefix, bookingId);
        } else if (action === 'close-conflict') {
            document.getElementById(`${prefix}-resched-form-${bookingId}`)?.classList.add('hidden');
        } else if (action === 'save-conflict') {
            saveAdminConflict(prefix, bookingId);
        }
    });

    window.LandeuhReschedulePicker = {
        toYmd,
        parseYmd,
        classifyDate,
        expandNightRange,
        countByCategory,
        countContiguousBlocks,
        formatDurationSummaryHtml,
        formatPreviewHtml,
        create,
        buildAdminConflictCardHtml,
        toggleAdminConflict,
        saveAdminConflict,
    };
})();
</script>
