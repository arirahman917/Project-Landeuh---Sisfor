import flatpickr from 'flatpickr';
import { Indonesian } from 'flatpickr/dist/l10n/id';
import 'flatpickr/dist/flatpickr.min.css';
import '../../css/flatpickr-custom.css';

const LIBUR_NASIONAL = [
    '2026-01-01', '2026-02-17', '2026-02-18', '2026-03-20',
    '2026-04-03', '2026-05-01', '2026-05-14', '2026-05-31',
    '2026-06-01', '2026-08-17', '2026-12-25',
];

function isSameCalendarDay(a, b) {
    if (!a || !b) return false;
    return a.getFullYear() === b.getFullYear()
        && a.getMonth() === b.getMonth()
        && a.getDate() === b.getDate();
}

function toIsoDate(d) {
    const year = d.getFullYear();
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

function fmtInputDisplay(dates) {
    if (!dates || dates.length === 0) return '';
    const fmt = { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' };
    if (dates.length === 1) {
        return dates[0].toLocaleDateString('id-ID', fmt);
    }
    return `${dates[0].toLocaleDateString('id-ID', fmt)} - ${dates[1].toLocaleDateString('id-ID', fmt)}`;
}

function updateHeroFpFooter(instance, selectedDates) {
    if (!instance || !instance.calendarContainer) return;
    let footer = instance.calendarContainer.querySelector('.fp-custom-footer');
    if (!footer) {
        footer = document.createElement('div');
        footer.className = 'fp-custom-footer';
        footer.innerHTML = `
            <div style="display:flex; align-items:center; gap:4px;"><span style="color:#059669; font-weight:700;">Check-in:</span> <span class="fp-in-val" style="color:#0f172a; font-weight:700;">Belum dipilih</span></div>
            <div style="display:flex; align-items:center; gap:4px;"><span style="color:#d97706; font-weight:700;">Check-out:</span> <span class="fp-out-val" style="color:#0f172a; font-weight:700;">Belum dipilih</span></div>
        `;
        instance.calendarContainer.appendChild(footer);
    }
    const inVal = footer.querySelector('.fp-in-val');
    const outVal = footer.querySelector('.fp-out-val');
    const fmtFull = { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' };

    if (!selectedDates || selectedDates.length === 0) {
        if (inVal) inVal.innerText = 'Belum dipilih';
        if (outVal) outVal.innerText = 'Belum dipilih';
    } else if (selectedDates.length === 1) {
        if (inVal) inVal.innerText = selectedDates[0].toLocaleDateString('id-ID', fmtFull);
        if (outVal) outVal.innerText = 'Pilih Check-out';

        setTimeout(() => {
            if (!instance.selectedDates || instance.selectedDates.length !== 1) return;
            const days = instance.calendarContainer.querySelectorAll('.flatpickr-day');
            const targetTime = new Date(selectedDates[0]).setHours(0, 0, 0, 0);
            days.forEach((day) => {
                if (day.dateObj && new Date(day.dateObj).setHours(0, 0, 0, 0) === targetTime) {
                    day.classList.add('selected', 'startRange');
                    day.style.setProperty('background-color', '#2563eb', 'important');
                    day.style.setProperty('color', '#ffffff', 'important');
                    day.style.setProperty('border-radius', '50%', 'important');
                }
            });
        }, 0);
    } else if (selectedDates.length === 2) {
        if (inVal) inVal.innerText = selectedDates[0].toLocaleDateString('id-ID', fmtFull);
        if (outVal) outVal.innerText = selectedDates[1].toLocaleDateString('id-ID', fmtFull);
    }
}

export function mountHeroDatepicker(dateInput, openImmediately = false) {
    if (!dateInput) return null;
    if (dateInput._flatpickr) {
        if (openImmediately) dateInput._flatpickr.open();
        return dateInput._flatpickr;
    }

    const today = new Date();
    const tomorrow = new Date(today.getTime() + 24 * 60 * 60 * 1000);
    const todayMidnight = new Date(today.getFullYear(), today.getMonth(), today.getDate());

    const fp = flatpickr(dateInput, {
        mode: 'range',
        minDate: 'today',
        dateFormat: 'D, d M Y',
        showMonths: window.innerWidth >= 768 ? 2 : 1,
        locale: Indonesian,
        closeOnSelect: false,
        defaultDate: [today, tomorrow],
        onReady(selectedDates, _dateStr, instance) {
            updateHeroFpFooter(instance, selectedDates);
            if (selectedDates.length === 2) {
                dateInput.value = fmtInputDisplay(selectedDates);
                dateInput.dataset.isoRange = selectedDates.map(toIsoDate).join(' to ');
            }
        },
        onOpen(selectedDates, _dateStr, instance) {
            updateHeroFpFooter(instance, selectedDates);
        },
        onChange(selectedDates, _dateStr, instance) {
            if (selectedDates.length === 2 && isSameCalendarDay(selectedDates[0], selectedDates[1])) {
                instance.clear(true, false);
                return;
            }

            updateHeroFpFooter(instance, selectedDates);
            dateInput.value = fmtInputDisplay(selectedDates);
            dateInput.dataset.isoRange = selectedDates.map(toIsoDate).join(' to ');

            if (selectedDates.length === 2) {
                setTimeout(() => {
                    if (instance.selectedDates.length === 2 && instance.isOpen) {
                        instance.close();
                    }
                }, 300);
            }
        },
        onDayCreate(_dObj, _dStr, _fp, dayElem) {
            const date = dayElem.dateObj;
            const formattedDate = toIsoDate(date);
            const isPast = date < todayMidnight;

            if (date.getDay() === 0 || LIBUR_NASIONAL.includes(formattedDate)) {
                dayElem.style.color = '#e53e3e';
                dayElem.style.fontWeight = '800';
                if (isPast) dayElem.style.opacity = '0.35';
            }
        },
    });

    document.addEventListener('mousedown', (e) => {
        if (fp.isOpen && fp.calendarContainer) {
            const isInsideCalendar = fp.calendarContainer.contains(e.target);
            const isInsideInput = dateInput.contains(e.target) || e.target === dateInput;
            const wrapper = dateInput.closest('.relative');
            const isInsideWrapper = wrapper ? wrapper.contains(e.target) : false;

            if (!isInsideCalendar && !isInsideInput && !isInsideWrapper) {
                fp.close();
            }
        }
    });

    if (openImmediately) {
        fp.open();
    }
    return fp;
}
