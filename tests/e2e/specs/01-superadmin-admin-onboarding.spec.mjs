import path from 'node:path';
import { test, expect, attachPageGuards, assertCleanPageGuards } from '../support/test-fixtures.mjs';
import { loginAsSuperadmin, loginAsAdmin, handleAdminConfirm } from '../support/ui-helpers.mjs';

test.describe('01. Onboarding Admin & Manajemen Superadmin (Multi-Role)', () => {
    const newAdminEmail = 'calon.admin.e2e@landeuh.test';
    const newAdminPass = 'E2eAdminPass123!';
    const newAdminName = 'Calon Admin Baru E2E';

    test('TC-01.1..01.5: Daftar admin -> diblokir sebelum ACC -> ACC Superadmin -> login berhasil -> log aktivitas -> tolak & hapus admin', async ({ browser }) => {
        const superCtx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
        const adminCtx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
        const superPage = await superCtx.newPage();
        const adminPage = await adminCtx.newPage();
        const superGuards = attachPageGuards(superPage);
        const adminGuards = attachPageGuards(adminPage);

        try {
            // 1. Admin baru mendaftar di /admin/register (uji validasi kosong dulu)
            await adminPage.goto('/admin/register', { waitUntil: 'load' });
            await adminPage.click('#btnAdminRegisterSubmit');
            await expect(adminPage.locator('#modalRegisterFailed')).toBeVisible();
            await expect(adminPage.locator('#regErrorMessage')).toContainText('Semua field wajib diisi');
            await adminPage.click('#btnRetryRegister');
            await expect(adminPage.locator('#registerFormCard')).toBeVisible();

            // Isi pendaftaran admin valid lengkap dengan dropdown gender custom (tanpa checklist & tanpa outline)
            await adminPage.fill('#regName', newAdminName);
            await adminPage.click('#btnGenderSelect');
            await expect(adminPage.locator('#genderDropdownMenu')).toBeVisible();
            await expect(adminPage.locator('#genderDropdownMenu .gender-check')).toHaveCount(0);
            const genderTriggerStyles = await adminPage.evaluate(() => {
                const btn = document.getElementById('btnGenderSelect');
                const menu = document.getElementById('genderDropdownMenu');
                return {
                    btnHasRing: btn.className.includes('ring-2') || btn.className.includes('border-amber-400'),
                    btnOutlineStyle: getComputedStyle(btn).outlineStyle,
                    menuBorderWidth: getComputedStyle(menu).borderTopWidth,
                };
            });
            expect(genderTriggerStyles.btnHasRing).toBe(false);
            expect(genderTriggerStyles.btnOutlineStyle).toBe('none');
            expect(genderTriggerStyles.menuBorderWidth).toBe('0px');
            await adminPage.locator('.gender-option-btn[data-gender-option="Laki-laki"]').click();
            await adminPage.fill('#regPhone', '081234500099');
            await adminPage.fill('#regEmail', newAdminEmail);
            await adminPage.fill('#regPassword', newAdminPass);
            await adminPage.click('#btnAdminRegisterSubmit');

            await expect(adminPage.locator('#modalRegisterSuccess')).toBeVisible({ timeout: 10_000 });
            await expect(adminPage.locator('#regSuccessMessage')).toContainText(/persetujuan Superadmin/i);

            // 2. Sebelum di-ACC Superadmin, admin baru HARUS ditolak saat login
            await adminPage.goto('/admin/login', { waitUntil: 'load' });
            await adminPage.fill('#adminLoginEmail', newAdminEmail);
            await adminPage.fill('#adminLoginPassword', newAdminPass);
            await adminPage.click('#btnAdminLoginSubmit');
            await expect(adminPage.locator('#modalLoginFailed')).toBeVisible();
            await expect(adminPage.locator('#adminLoginErrorText')).toContainText(/antrean persetujuan/i);
            await adminPage.click('#btnRetryAdminLogin');

            // Pastikan akses langsung ke /admin/dashboard juga terblokir untuk guest/unapproved
            await adminPage.goto('/admin/dashboard', { waitUntil: 'load' });
            await expect(adminPage).toHaveURL(/\/admin\/login/);

            // 3. Superadmin login dan kelola pendaftaran admin
            await loginAsSuperadmin(superPage);

            // Tolak admin.reject.e2e@landeuh.test lalu verifikasi tidak bisa login
            const rejectRow = superPage.locator('tr', { hasText: 'admin.reject.e2e@landeuh.test' });
            await expect(rejectRow).toBeVisible();
            await Promise.all([
                superPage.waitForEvent('load'),
                rejectRow.getByRole('button', { name: 'Tolak' }).click(),
            ]);
            await expect(superPage.locator('section', { hasText: 'Daftar Pendaftaran Admin Ditolak' })).toContainText('admin.reject.e2e@landeuh.test');

            // Uji login admin yang ditolak -> gagal
            await adminPage.goto('/admin/login', { waitUntil: 'load' });
            await adminPage.fill('#adminLoginEmail', 'admin.reject.e2e@landeuh.test');
            await adminPage.fill('#adminLoginPassword', 'E2ePass123!');
            await adminPage.click('#btnAdminLoginSubmit');
            await expect(adminPage.locator('#modalLoginFailed')).toBeVisible();
            await expect(adminPage.locator('#adminLoginErrorText')).toContainText(/ditolak/i);

            // 4. Superadmin ACC Calon Admin Baru E2E
            const pendingRow = superPage.locator('tr', { hasText: newAdminEmail });
            await expect(pendingRow).toBeVisible();
            await Promise.all([
                superPage.waitForEvent('load'),
                pendingRow.getByRole('button', { name: 'Setujui' }).click(),
            ]);
            await expect(superPage.locator('section', { hasText: 'Daftar Admin Aktif' })).toContainText(newAdminEmail);

            // 5. Admin baru sekarang berhasil login dan tercatat di log aktivitas
            await loginAsAdmin(adminPage, newAdminEmail, newAdminPass);
            await expect(adminPage).toHaveURL(/\/admin\/dashboard/);

            // Superadmin cek log aktivitas admin baru
            await Promise.all([
                superPage.waitForEvent('load'),
                superPage.click('#btnRefreshDashboard'),
            ]);
            const activeNewAdminRow = superPage.locator('tr', { hasText: newAdminEmail });
            await activeNewAdminRow.locator('.btn-open-admin-logs').click();
            await expect(superPage.locator('#superLogsOverlay')).toBeVisible();
            await expect(superPage.locator('#superLogsListWrapper')).toContainText('Login ke Dashboard');
            await superPage.click('#btnCloseModalLogsTop');
            await expect(superPage.locator('#superLogsOverlay')).toBeHidden();

            // 6. Superadmin uji hapus admin disposable pakai custom confirm modal (Batal dulu, lalu Ya)
            const deleteRow = superPage.locator('tr', { hasText: 'admin.delete.e2e@landeuh.test' });
            await expect(deleteRow).toBeVisible();
            await deleteRow.locator('.js-confirm-submit button[type="submit"]').click();
            await handleAdminConfirm(superPage, false, /Konfirmasi/i);
            await expect(superPage.locator('tr', { hasText: 'admin.delete.e2e@landeuh.test' })).toBeVisible();

            await deleteRow.locator('.js-confirm-submit button[type="submit"]').click();
            await Promise.all([
                superPage.waitForEvent('load'),
                handleAdminConfirm(superPage, true, /Konfirmasi/i),
            ]);
            await expect(superPage.locator('tr', { hasText: 'admin.delete.e2e@landeuh.test' })).toHaveCount(0);
        } finally {
            assertCleanPageGuards(superGuards);
            assertCleanPageGuards(adminGuards);
            await superCtx.close();
            await adminCtx.close();
        }
    });
});
