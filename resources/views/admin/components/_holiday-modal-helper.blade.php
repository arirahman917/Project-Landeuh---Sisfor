{{-- ============================================================
     SHARED HOLIDAY MODAL FLATPICKR & SCROLL HELPER
     Digunakan oleh modal liburkan Kamar, Paket, dan Global
     ============================================================ --}}
<script nonce="{{ $cspNonce ?? '' }}">
window.LandeuhHolidayModalHelper = (function () {
    const MONTHS_ID_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const ISO_DATE_RE = /^\d{4}-\d{2}-\d{2}$/;

    function parseAndSortDates(input) {
        const rawList = Array.isArray(input)
            ? input
            : String(input || '').split(',').map((s) => s.trim());

        const valid = rawList.filter((d) => ISO_DATE_RE.test(d));
        return Array.from(new Set(valid)).sort();
    }

    function formatShortIdDate(isoStr) {
        const parts = String(isoStr).split('-');
        if (parts.length !== 3) return isoStr;
        const day = parseInt(parts[2], 10);
        const monthIdx = parseInt(parts[1], 10) - 1;
        const year = parts[0];
        if (isNaN(day) || monthIdx < 0 || monthIdx > 11) return isoStr;
        return `${day} ${MONTHS_ID_SHORT[monthIdx]} ${year}`;
    }

    function escapeHtml(text) {
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function renderDatePickerButton({
        buttonEl,
        inputEl = null,
        dateStr = '',
        emptyLabel = 'Pilih Tanggal Blokir',
        theme = 'red',
        countOnly = false,
    }) {
        if (!buttonEl) return [];

        const sorted = parseAndSortDates(dateStr);
        if (inputEl) {
            inputEl.value = sorted.join(', ');
        }

        if (sorted.length === 0) {
            buttonEl.classList.remove('items-stretch', 'justify-start', 'text-left');
            buttonEl.classList.add('items-center', 'justify-center', 'text-center');
            buttonEl.innerHTML = `
                <iconify-icon icon="lucide:calendar-plus" class="text-xl shrink-0" aria-hidden="true"></iconify-icon>
                <span>${escapeHtml(emptyLabel)}</span>
            `;
            return sorted;
        }

        if (countOnly) {
            buttonEl.classList.remove('items-stretch', 'justify-start', 'text-left');
            buttonEl.classList.add('items-center', 'justify-center', 'text-center');
            buttonEl.innerHTML = `
                <iconify-icon icon="lucide:calendar-check-2" class="text-xl shrink-0" aria-hidden="true"></iconify-icon>
                <span>Ubah Tanggal (${sorted.length} tanggal dipilih)</span>
            `;
            return sorted;
        }

        const isAmber = theme === 'amber';
        const titleColor = isAmber ? 'text-amber-900' : 'text-red-800';
        const hintColor = isAmber ? 'text-amber-700 decoration-amber-300' : 'text-red-700 decoration-red-300';
        const chipClasses = isAmber
            ? 'bg-white border border-amber-200/90 text-amber-900'
            : 'bg-white border border-red-200/90 text-red-800';

        const chipsHtml = sorted
            .map((iso) => `<span class="inline-flex items-center px-2.5 py-1 rounded-lg ${chipClasses} text-xs font-semibold tabular-nums shadow-2xs">${escapeHtml(formatShortIdDate(iso))}</span>`)
            .join('');

        buttonEl.classList.remove('items-center', 'justify-center', 'text-center');
        buttonEl.classList.add('items-stretch', 'justify-start', 'text-left');
        buttonEl.innerHTML = `
            <span class="w-full flex flex-col gap-2.5">
                <span class="w-full flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-2 text-sm font-bold ${titleColor}">
                        <iconify-icon icon="lucide:calendar-check-2" class="text-lg shrink-0" aria-hidden="true"></iconify-icon>
                        <span>${sorted.length} Tanggal Dipilih</span>
                    </span>
                    <span class="text-xs font-semibold ${hintColor} underline underline-offset-2 shrink-0">Ubah Tanggal</span>
                </span>
                <span class="w-full flex flex-wrap gap-1.5">${chipsHtml}</span>
            </span>
        `;

        return sorted;
    }

    function repositionCalendar(fp, scrollContainerEl = null) {
        if (!fp) return;
        requestAnimationFrame(() => {
            if (!fp.isOpen || !fp.calendarContainer) return;

            const anchor = fp._positionElement || fp.element;
            if (scrollContainerEl && anchor) {
                const containerRect = scrollContainerEl.getBoundingClientRect();
                const anchorRect = anchor.getBoundingClientRect();
                if (anchorRect.bottom < containerRect.top + 8 || anchorRect.top > containerRect.bottom - 8) {
                    fp.close();
                    return;
                }
            }

            if (typeof fp._positionCalendar === 'function') {
                fp._positionCalendar();
            }

            // Clamp vertically inside viewport using layout height + marginTop (unaffected by open transform)
            const cal = fp.calendarContainer;
            const computed = window.getComputedStyle(cal);
            const marginTop = parseFloat(computed.marginTop || '0') || 0;
            const calHeight = cal.offsetHeight || cal.getBoundingClientRect().height;
            const margin = 8;
            const currentTop = parseFloat(cal.style.top || '0');
            if (Number.isNaN(currentTop)) return;

            const minTop = window.pageYOffset + margin - marginTop;
            const maxTop = window.pageYOffset + window.innerHeight - margin - calHeight - marginTop;
            const clampedTop = Math.min(Math.max(currentTop, minTop), Math.max(minTop, maxTop));
            if (Math.abs(clampedTop - currentTop) > 0.5) {
                cal.style.top = `${clampedTop}px`;
            }
        });
    }

    function bindScrollableCalendar(scrollContainerEl, getFp) {
        if (!scrollContainerEl) return;
        if (typeof scrollContainerEl._landeuhFpScrollCleanup === 'function') {
            scrollContainerEl._landeuhFpScrollCleanup();
        }

        const onScroll = () => {
            const fp = typeof getFp === 'function' ? getFp() : getFp;
            if (fp && fp.isOpen) {
                repositionCalendar(fp, scrollContainerEl);
            }
        };

        scrollContainerEl.addEventListener('scroll', onScroll, { passive: true });
        scrollContainerEl._landeuhFpScrollCleanup = () => {
            scrollContainerEl.removeEventListener('scroll', onScroll);
        };
    }

    return {
        parseAndSortDates,
        formatShortIdDate,
        renderDatePickerButton,
        repositionCalendar,
        bindScrollableCalendar,
    };
})();
</script>
