import fs from 'node:fs';
import path from 'node:path';
import { expect } from '@playwright/test';

export function readSeedMeta() {
    const metaPath = path.join(process.cwd(), 'tests', 'e2e', '.tmp', 'seed-meta.json');
    return JSON.parse(fs.readFileSync(metaPath, 'utf-8'));
}

export function formatYmd(date) {
    const y = date.getFullYear();
    const m = String(date.getMonth() + 1).padStart(2, '0');
    const d = String(date.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
}

/**
 * Cari tanggal weekday (Minggu-Kamis) minimal minDaysAhead hari ke depan.
 */
export function nextWeekdayYmd(minDaysAhead = 15) {
    const d = new Date();
    d.setHours(12, 0, 0, 0);
    d.setDate(d.getDate() + minDaysAhead);
    while (![0, 1, 2, 3, 4].includes(d.getDay())) {
        d.setDate(d.getDate() + 1);
    }
    return formatYmd(d);
}

export function addDaysYmd(ymd, days) {
    const [y, m, d] = ymd.split('-').map(Number);
    const dt = new Date(y, m - 1, d, 12, 0, 0, 0);
    dt.setDate(dt.getDate() + days);
    return formatYmd(dt);
}

export async function loginAsSuperadmin(page, email = 'superadmin1@gmail.com', password = 'superadmin') {
    await page.goto('/superadmin/login', { waitUntil: 'load' });
    await page.fill('#superEmail', email);
    await page.fill('#superPassword', password);
    await Promise.all([
        page.waitForURL('**/superadmin/dashboard', { timeout: 45_000 }),
        page.click('#btnSuperLoginSubmit'),
    ]);
    await expect(page.locator('h1')).toContainText(/Dashboard Superadmin/i);
}

export async function loginAsAdmin(page, email = 'admin.e2e@landeuh.test', password = 'E2ePass123!') {
    await page.goto('/admin/login', { waitUntil: 'load' });
    await page.fill('#adminLoginEmail', email);
    await page.fill('#adminLoginPassword', password);
    await Promise.all([
        page.waitForURL('**/admin/dashboard', { timeout: 45_000 }),
        page.click('#btnAdminLoginSubmit'),
    ]);
    await expect(page.locator('#unitList')).toBeVisible();
}

export async function loginAsGuest(page, email = 'tamu.e2e@landeuh.test', password = 'E2ePass123!') {
    await page.goto('/', { waitUntil: 'load' });
    const csrf = await page.locator('meta[name="csrf-token"]').getAttribute('content');
    const res = await page.evaluate(async ({ csrfToken, userEmail, userPassword }) => {
        const resp = await fetch('/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken || '',
            },
            body: JSON.stringify({ email: userEmail, password: userPassword }),
        });
        return { status: resp.status, body: await resp.json().catch(() => ({})) };
    }, { csrfToken: csrf, userEmail: email, userPassword: password });
    expect(res.status, `Login guest gagal: ${JSON.stringify(res)}`).toBe(200);
    await page.reload({ waitUntil: 'load' });
}

/**
 * Pilih opsi dari komponen modern dropdown LandeuhSelect.
 */
export async function selectLandeuhOption(page, selectId, value) {
    const root = page.locator(`[data-modern-select][data-select-id="${selectId}"]`);
    const trigger = root.locator('.landeuh-select-trigger');
    await trigger.scrollIntoViewIfNeeded();
    await trigger.click();
    // Menu dipindahkan ke document.body oleh LandeuhSelect saat terbuka
    const menuOption = page.locator(`.landeuh-select-menu.is-visible .landeuh-select-option[data-value="${value}"]`).first();
    await menuOption.waitFor({ state: 'visible', timeout: 5_000 });
    await menuOption.click();
    await expect(page.locator(`#${selectId}`)).toHaveValue(value);
}

/**
 * Pastikan tidak ada horizontal overflow di viewport saat ini.
 */
export async function expectNoHorizontalOverflow(page, label = '') {
    const metrics = await page.evaluate(() => ({
        scrollWidth: document.documentElement.scrollWidth,
        innerWidth: window.innerWidth,
    }));
    expect(
        metrics.scrollWidth,
        `Horizontal overflow pada ${label || page.url()}: ${metrics.scrollWidth} > ${metrics.innerWidth}`
    ).toBeLessThanOrEqual(metrics.innerWidth + 2);
}

/**
 * Verifikasi modal custom admin alert (#modalAdminAlert) tampil lalu tutup.
 */
export async function expectAdminAlertAndClose(page, expectedTitleRegex) {
    const modal = page.locator('#modalAdminAlert');
    await expect(modal).toBeVisible();
    if (expectedTitleRegex) {
        await expect(page.locator('#adminAlertTitle')).toContainText(expectedTitleRegex);
    }
    await page.click('#adminAlertConfirmBtn');
    await expect(modal).toBeHidden();
}

/**
 * Verifikasi modal custom admin confirm (#modalAdminAlert mode confirm) tampil lalu klik Ya/Batal.
 */
export async function handleAdminConfirm(page, accept = true, expectedTitleRegex = null) {
    const modal = page.locator('#modalAdminAlert');
    await expect(modal).toBeVisible();
    if (expectedTitleRegex) {
        await expect(page.locator('#adminAlertTitle')).toContainText(expectedTitleRegex);
    }
    if (accept) {
        await page.click('#adminAlertConfirmBtn');
    } else {
        await page.click('#adminAlertCancelBtn');
    }
    await expect(modal).toBeHidden();
}

/**
 * Memilih range atau single tanggal pada instance Flatpickr yang terikat ke elemen tombol/input.
 */
export async function setFlatpickrDatesInPage(page, inputSelector, datesArray) {
    await page.waitForFunction(
        (sel) => {
            const el = document.querySelector(sel);
            return Boolean(el && el._flatpickr);
        },
        inputSelector,
        { timeout: 8_000 }
    );
    const applied = await page.evaluate(({ sel, dates }) => {
        const el = document.querySelector(sel);
        if (!el || !el._flatpickr) return false;
        el._flatpickr.setDate(dates, true);
        return true;
    }, { sel: inputSelector, dates: datesArray });
    expect(applied, `Flatpickr instance tidak ditemukan pada ${inputSelector}`).toBe(true);
}
