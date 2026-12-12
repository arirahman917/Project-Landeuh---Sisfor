{{-- ============================================================
     MODERN DROPDOWN COMPONENT & CONTROLLER (LandeuhSelect)
     Menggantikan native <select> agar tampil modern & konsisten
     di desktop maupun handphone (anti-clipping di dalam modal).
     ============================================================ --}}
<style nonce="{{ $cspNonce ?? '' }}">
.landeuh-select-trigger {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.45rem;
    padding: 0.625rem 0.8rem;
    border-radius: 0.75rem;
    border: 1px solid #e7e5e4;
    background-color: rgba(255, 255, 255, 0.92);
    color: #44403c;
    font-size: 0.8125rem;
    font-weight: 600;
    line-height: 1.25rem;
    text-align: left;
    transition: border-color 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    cursor: pointer;
    min-height: 42px;
}
@media (min-width: 640px) {
    .landeuh-select-trigger {
        padding: 0.625rem 0.9rem;
        font-size: 0.875rem;
    }
}
.landeuh-select-trigger:hover {
    background-color: #fffbeb;
    border-color: #fcd34d;
}
.landeuh-select-trigger:focus-visible,
.landeuh-select-trigger.is-open {
    outline: none;
    border-color: #d97706;
    box-shadow: 0 0 0 2px rgba(217, 119, 6, 0.25);
    background-color: #ffffff;
}
.landeuh-select-trigger.is-invalid {
    border-color: #ef4444 !important;
    background-color: rgba(254, 242, 242, 0.6) !important;
    box-shadow: 0 0 0 2px rgba(254, 202, 202, 0.85) !important;
}
.landeuh-select-trigger.is-open .landeuh-select-chevron {
    transform: rotate(180deg);
    color: #b45309;
}
.landeuh-select-menu {
    position: fixed;
    z-index: 99999;
    background: #ffffff;
    border: 1px solid rgba(217, 119, 6, 0.2);
    border-radius: 1rem;
    box-shadow: 0 18px 45px -12px rgba(28, 25, 23, 0.22), 0 4px 12px -2px rgba(28, 25, 23, 0.08);
    padding: 0.375rem;
    overflow-y: auto;
    overscroll-behavior: contain;
    opacity: 0;
    transform: translateY(-4px) scale(0.98);
    transition: opacity 0.16s ease, transform 0.16s ease;
    font-family: inherit;
}
.landeuh-select-menu.is-visible {
    opacity: 1;
    transform: translateY(0) scale(1);
}
.landeuh-select-option {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    width: 100%;
    padding: 0.55rem 0.75rem;
    border-radius: 0.65rem;
    font-size: 0.8125rem;
    font-weight: 500;
    color: #44403c;
    cursor: pointer;
    transition: background-color 0.15s ease, color 0.15s ease;
    text-align: left;
    border: none;
    background: transparent;
}
@media (min-width: 640px) {
    .landeuh-select-option {
        font-size: 0.875rem;
    }
}
.landeuh-select-option:hover {
    background-color: #fef3c7;
    color: #92400e;
}
.landeuh-select-option.is-selected {
    background-color: #fef3c7;
    color: #78350f;
    font-weight: 700;
}
.landeuh-select-option-check {
    width: 1rem;
    height: 1rem;
    color: #3a523a;
    flex-shrink: 0;
    opacity: 0;
}
.landeuh-select-option.is-selected .landeuh-select-option-check {
    opacity: 1;
}
@media (prefers-reduced-motion: reduce) {
    .landeuh-select-menu,
    .landeuh-select-chevron {
        transition: none !important;
    }
}
</style>

<script nonce="{{ $cspNonce ?? '' }}">
window.LandeuhSelect = (function () {
    const CHECK_SVG = '<svg class="landeuh-select-option-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
    const instances = new Map();
    let activeEntry = null;

    function escapeHtml(text) {
        return String(text ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function positionMenu(entry) {
        const { trigger, menu, root } = entry;
        const rect = trigger.getBoundingClientRect();
        const viewportW = window.innerWidth;
        const viewportH = window.innerHeight;
        const margin = 12;

        const minW = parseInt(root.getAttribute('data-menu-min-width') || '160', 10) || 160;
        const menuWidth = Math.min(Math.max(rect.width, minW), viewportW - margin * 2);

        let left = rect.left;
        if (left + menuWidth > viewportW - margin) {
            left = Math.max(margin, rect.right - menuWidth);
        }
        left = Math.max(margin, Math.min(left, viewportW - margin - menuWidth));

        menu.style.width = `${menuWidth}px`;
        menu.style.left = `${left}px`;

        const spaceBelow = viewportH - rect.bottom - margin;
        const spaceAbove = rect.top - margin;
        const openUpward = spaceBelow < 170 && spaceAbove > spaceBelow;
        const maxH = Math.max(120, Math.min(260, openUpward ? spaceAbove : spaceBelow));
        menu.style.maxHeight = `${maxH}px`;

        if (openUpward) {
            menu.style.top = 'auto';
            menu.style.bottom = `${viewportH - rect.top + 6}px`;
        } else {
            menu.style.bottom = 'auto';
            menu.style.top = `${rect.bottom + 6}px`;
        }
    }

    function closeActive() {
        if (!activeEntry) return;
        const entry = activeEntry;
        activeEntry = null;

        entry.trigger.classList.remove('is-open');
        entry.trigger.setAttribute('aria-expanded', 'false');
        entry.menu.classList.remove('is-visible');

        const restore = () => {
            if (activeEntry === entry) return;
            entry.menu.classList.add('hidden');
            if (entry.placeholder && entry.placeholder.parentNode) {
                entry.placeholder.parentNode.insertBefore(entry.menu, entry.placeholder);
            } else if (entry.root && !entry.root.contains(entry.menu)) {
                entry.root.appendChild(entry.menu);
            }
        };

        setTimeout(restore, 140);
    }

    function openEntry(entry) {
        if (activeEntry === entry) {
            closeActive();
            return;
        }
        closeActive();
        activeEntry = entry;

        if (!entry.placeholder) {
            entry.placeholder = document.createComment('landeuh-select-anchor');
            entry.menu.parentNode.insertBefore(entry.placeholder, entry.menu.nextSibling);
        }
        document.body.appendChild(entry.menu);

        entry.menu.classList.remove('hidden');
        positionMenu(entry);

        entry.trigger.classList.add('is-open');
        entry.trigger.setAttribute('aria-expanded', 'true');

        requestAnimationFrame(() => {
            if (activeEntry === entry) {
                entry.menu.classList.add('is-visible');
                const selectedOpt = entry.menu.querySelector('.landeuh-select-option.is-selected');
                if (selectedOpt && typeof selectedOpt.scrollIntoView === 'function') {
                    selectedOpt.scrollIntoView({ block: 'nearest' });
                }
            }
        });
    }

    function syncLabelAndSelection(entry, value) {
        const valStr = String(value ?? '');
        const options = Array.from(entry.menu.querySelectorAll('.landeuh-select-option'));
        let matched = null;

        options.forEach(opt => {
            const optVal = String(opt.getAttribute('data-value') ?? '');
            const isMatch = optVal === valStr;
            opt.classList.toggle('is-selected', isMatch);
            opt.setAttribute('aria-selected', isMatch ? 'true' : 'false');
            if (isMatch) matched = opt;
        });

        const fallbackLabel = entry.root.getAttribute('data-placeholder') || 'Pilih…';
        let labelText = fallbackLabel;
        if (matched) {
            labelText = matched.getAttribute('data-display') || matched.getAttribute('data-label') || matched.textContent.trim();
        }
        entry.labelEl.textContent = labelText;

        if (matched && valStr !== '') {
            entry.labelEl.classList.remove('text-stone-400');
        } else if (!matched && entry.root.getAttribute('data-placeholder')) {
            entry.labelEl.classList.add('text-stone-400');
        }
    }

    function bindOptionEvents(entry) {
        entry.menu.querySelectorAll('.landeuh-select-option').forEach(opt => {
            if (!opt.querySelector('.landeuh-select-option-check')) {
                const textWrap = document.createElement('span');
                textWrap.className = 'truncate';
                textWrap.textContent = opt.textContent.trim();
                opt.setAttribute('data-label', textWrap.textContent);
                opt.setAttribute('role', 'option');
                opt.innerHTML = '';
                opt.appendChild(textWrap);
                opt.insertAdjacentHTML('beforeend', CHECK_SVG);
            }
            if (opt.dataset.lsBound === '1') return;
            opt.dataset.lsBound = '1';
            opt.addEventListener('click', (e) => {
                e.stopPropagation();
                const val = opt.getAttribute('data-value') ?? '';
                entry.input.value = val;
                syncLabelAndSelection(entry, val);
                entry.trigger.classList.remove('is-invalid');
                closeActive();
                entry.input.dispatchEvent(new Event('change', { bubbles: true }));
            });
        });
    }

    function register(root) {
        if (!root) return null;
        const input = root.querySelector('input[type="hidden"]');
        const trigger = root.querySelector('.landeuh-select-trigger');
        const labelEl = root.querySelector('.landeuh-select-label');
        const menu = root.querySelector('.landeuh-select-menu');
        if (!input || !trigger || !labelEl || !menu) return null;

        const id = input.id || root.getAttribute('data-select-id');
        if (root.dataset.lsInit === '1' && id && instances.has(id)) {
            return instances.get(id);
        }
        root.dataset.lsInit = '1';

        const entry = { id, root, input, trigger, labelEl, menu, placeholder: null };
        if (id) instances.set(id, entry);

        bindOptionEvents(entry);
        syncLabelAndSelection(entry, input.value);

        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            openEntry(entry);
        });

        menu.addEventListener('click', (e) => e.stopPropagation());

        return entry;
    }

    function initAll(container = document) {
        container.querySelectorAll('[data-modern-select]').forEach(register);
    }

    document.addEventListener('click', (e) => {
        if (!activeEntry) return;
        if (!activeEntry.trigger.contains(e.target) && !activeEntry.menu.contains(e.target)) {
            closeActive();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && activeEntry) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            const trigger = activeEntry.trigger;
            closeActive();
            trigger?.focus();
        }
    }, true);

    window.addEventListener('resize', () => {
        if (activeEntry) positionMenu(activeEntry);
    });

    document.addEventListener('scroll', (e) => {
        if (!activeEntry) return;
        if (e.target === activeEntry.menu || activeEntry.menu.contains(e.target)) return;
        const rect = activeEntry.trigger.getBoundingClientRect();
        if (rect.bottom < 0 || rect.top > window.innerHeight) {
            closeActive();
        } else {
            positionMenu(activeEntry);
        }
    }, true);

    document.addEventListener('DOMContentLoaded', () => initAll());

    return {
        initAll,
        register,
        closeAll: closeActive,
        setValue(inputId, value, triggerChange = false) {
            const entry = instances.get(inputId);
            if (!entry) {
                const input = document.getElementById(inputId);
                if (input) {
                    input.value = value ?? '';
                    if (triggerChange) input.dispatchEvent(new Event('change', { bubbles: true }));
                }
                return;
            }
            entry.input.value = value ?? '';
            syncLabelAndSelection(entry, entry.input.value);
            if (entry.input.value !== '') {
                entry.trigger.classList.remove('is-invalid');
            }
            if (triggerChange) {
                entry.input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        },
        setOptions(inputId, items, selectedValue = null) {
            const entry = instances.get(inputId);
            if (!entry) return;
            entry.menu.innerHTML = (items || []).map(item => {
                const val = escapeHtml(item.value ?? '');
                const label = escapeHtml(item.label ?? item.text ?? val);
                const dispAttr = item.display ? ` data-display="${escapeHtml(item.display)}"` : '';
                return `<button type="button" class="landeuh-select-option" data-value="${val}"${dispAttr}>${label}</button>`;
            }).join('');
            bindOptionEvents(entry);
            const nextVal = selectedValue !== null ? selectedValue : entry.input.value;
            entry.input.value = nextVal ?? '';
            syncLabelAndSelection(entry, entry.input.value);
        },
        getTrigger(inputId) {
            return instances.get(inputId)?.trigger || null;
        },
        markInvalid(inputId, isInvalid) {
            const trigger = instances.get(inputId)?.trigger;
            if (trigger) {
                trigger.classList.toggle('is-invalid', !!isInvalid);
            }
        }
    };
})();
</script>
