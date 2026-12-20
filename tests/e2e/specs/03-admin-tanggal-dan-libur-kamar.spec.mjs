import { test, expect, attachPageGuards, assertCleanPageGuards } from '../support/test-fixtures.mjs';
import {
    loginAsAdmin,
    loginAsGuest,
    readSeedMeta,
    nextWeekdayYmd,
    addDaysYmd,
    setFlatpickrDatesInPage,
    expectAdminAlertAndClose,
    handleAdminConfirm,
} from '../support/ui-helpers.mjs';

test.describe('03. Penentuan Tanggal, Libur Kamar/Paket, & Deteksi Konflik', () => {
    test('TC-03.1: Admin kelola Weekday, Weekend, Highseason, dan Libur Global', async ({ page }) => {
        await loginAsAdmin(page);
        await page.goto('/admin/tanggal', { waitUntil: 'load' });

        // 1. Tambah Highseason + uji validasi nama kosong pakai modal modern
        await page.click('#btnAddHighseason');
        await expect(page.locator('#modalEditTanggal')).toBeVisible();
        await page.fill('#editTgl_name', '');
        await page.click('#btnSaveModalTanggal');
        await expectAdminAlertAndClose(page, /Nama Periode Belum Diisi/i);

        const hsDate = nextWeekdayYmd(75);
        await page.fill('#editTgl_name', 'Highseason Uji E2E');
        await setFlatpickrDatesInPage(page, '#btnOpenKalender', [hsDate]);
        await page.click('#btnSaveModalTanggal');
        await expect(page.locator('#modalEditTanggal')).toBeHidden();
        await expect(page.locator('#highseasonList')).toContainText('Highseason Uji E2E');

        // 2. Uji hapus Highseason pakai custom confirm modal (Batal lalu Ya)
        const hsRow = page.locator('#highseasonList > div', { hasText: 'Highseason Uji E2E' });
        await hsRow.locator('[data-tgl-del-hs]').click();
        await handleAdminConfirm(page, false, /Hapus Periode High Season/i);
        await expect(page.locator('#highseasonList')).toContainText('Highseason Uji E2E');

        await hsRow.locator('[data-tgl-del-hs]').click();
        await handleAdminConfirm(page, true, /Hapus Periode High Season/i);
        await expect(page.locator('#highseasonList')).not.toContainText('Highseason Uji E2E');

        // 3. Tambah Libur Global Landeuh lalu hapus kembali
        const globalHolidayDate = nextWeekdayYmd(82);
        await page.click('#btnAddLiburLandeuh');
        await expect(page.locator('#modalEditTanggal')).toBeVisible();
        await page.fill('#editTgl_name', 'Libur Global E2E');
        await setFlatpickrDatesInPage(page, '#btnOpenKalender', [globalHolidayDate]);
        await page.click('#btnSaveModalTanggal');
        await expect(page.locator('#modalEditTanggal')).toBeHidden();
        await expect(page.locator('#liburLandeuhList')).toContainText('Libur Global E2E');

        // Hapus Libur Global E2E agar tidak memblokir test lain setelah ini
        const llRow = page.locator('#liburLandeuhList > div', { hasText: 'Libur Global E2E' });
        await llRow.locator('[data-tgl-del-ll]').click();
        await handleAdminConfirm(page, true, /Hapus Periode Libur/i);
        await expect(page.locator('#liburLandeuhList')).not.toContainText('Libur Global E2E');
    });

    test('TC-03.2 & TC-03.3: Admin liburin kamar (deteksi konflik + blokir tanggal) dan efek di Pengunjung', async ({ browser }) => {
        const meta = readSeedMeta();
        const adminCtx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
        const guestCtx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
        const adminPage = await adminCtx.newPage();
        const guestPage = await guestCtx.newPage();
        const adminGuards = attachPageGuards(adminPage);
        const guestGuards = attachPageGuards(guestPage);

        try {
            await loginAsAdmin(adminPage);
            await adminPage.goto('/admin/unit', { waitUntil: 'load' });

            // 1. Uji Liburkan Kamar pada tanggal bentrok dengan LND-E2E-LUNAS-CONFLICT (Glamping VIP E2E)
            await adminPage.click('#btnOpenLiburkanKamar');
            await expect(adminPage.locator('#modalLiburkanKamar')).toBeVisible();
            await adminPage.locator(`#liburKamarCheckboxes input[value="${meta.glampingVipId}"]`).check();
            await adminPage.fill('#liburKamar_name', 'Uji Konflik Perawatan');
            await setFlatpickrDatesInPage(adminPage, '#btnOpenKalenderLibur', [meta.conflictDate]);
            await adminPage.click('#btnSaveLiburKamar');

            // Harus muncul panel konflik pesanan & tombol simpan tetap disabled sampai konflik beres
            await expect(adminPage.locator('#liburKamarConflictWrap')).toBeVisible();
            await expect(adminPage.locator('#liburKamarConflictList')).toContainText('LND-E2E-LUNAS-CONFLICT');
            await expect(adminPage.locator('#btnSaveAfterLiburKamarConflictsCleared')).toBeDisabled();
            await adminPage.click('#btnCloseLiburKamarTop');
            await expect(adminPage.locator('#modalLiburkanKamar')).toBeHidden();

            // 2. Liburkan Kamar pada tanggal bebas konflik (Cabin Pinus E2E pada today + 65d)
            const blockedCabinDate = nextWeekdayYmd(65);
            await adminPage.click('#btnOpenLiburkanKamar');
            await expect(adminPage.locator('#modalLiburkanKamar')).toBeVisible();
            await adminPage.locator(`#liburKamarCheckboxes input[value="${meta.cabinPinusId}"]`).check();
            await adminPage.fill('#liburKamar_name', 'Renovasi Cabin E2E');
            await setFlatpickrDatesInPage(adminPage, '#btnOpenKalenderLibur', [blockedCabinDate]);
            await Promise.all([
                adminPage.waitForEvent('load'),
                adminPage.click('#btnSaveLiburKamar'),
            ]);

            const cabinCard = adminPage.locator('#unitList > div', { hasText: 'Cabin Pinus E2E' });
            await expect(cabinCard.locator('[data-unit-libur-list]')).toBeVisible();

            // 3. Verifikasi di sisi Pengunjung bahwa tanggal libur tersebut ditolak saat booking
            await loginAsGuest(guestPage);
            await guestPage.goto(`/reservasi/overview/${meta.cabinPinusId}?checkin=${blockedCabinDate}&malam=1`, { waitUntil: 'load' });
            await expect(guestPage.locator('#overviewSlotAlert')).toBeVisible();
            await expect(guestPage.locator('#btnLanjutkan')).toBeDisabled();

            // Verifikasi juga via API /reservasi/store bahwa server menolak booking tanggal libur
            const csrf = await guestPage.locator('meta[name="csrf-token"]').getAttribute('content');
            const storeBlocked = await guestPage.evaluate(async ({ token, accId, dt }) => {
                const r = await fetch('/reservasi/store', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                    body: JSON.stringify({
                        accommodation_id: accId,
                        pemesan_nama: 'Tamu Utama E2E',
                        pemesan_telp: '081234500010',
                        pemesan_email: 'tamu.e2e@landeuh.test',
                        nama_tamu: 'Tamu Utama E2E',
                        check_in_date: dt,
                        malam: 1,
                        total: '850000',
                    }),
                });
                return { status: r.status, body: await r.json().catch(() => ({})) };
            }, { token: csrf, accId: meta.cabinPinusId, dt: blockedCabinDate });
            expect(storeBlocked.status).toBe(400);

            // 4. Admin buka kembali jadwal libur kamar pakai custom confirm modal (Batal dulu -> masih ada; Ya -> terhapus)
            await cabinCard.locator('[data-unit-libur-list]').click();
            await expect(adminPage.locator('#modalListLibur')).toBeVisible();
            await adminPage.locator('#modalListLiburContent [data-unit-accordion]').first().click();
            await adminPage.locator('#modalListLiburContent [data-unit-del-libur]').first().click();
            await handleAdminConfirm(adminPage, false, /Buka Kembali Kamar/i);
            await expect(adminPage.locator('#modalListLiburContent')).toContainText('Renovasi Cabin E2E');

            await adminPage.locator('#modalListLiburContent [data-unit-del-libur]').first().click();
            await Promise.all([
                adminPage.waitForEvent('load'),
                handleAdminConfirm(adminPage, true, /Buka Kembali Kamar/i),
            ]);

            // 5. Uji Liburkan Paket Corporate di /admin/corporate lalu buka kembali
            await adminPage.goto('/admin/corporate', { waitUntil: 'load' });
            const corpBlockDate = nextWeekdayYmd(70);
            await adminPage.click('#btnOpenLiburkanPaket');
            await expect(adminPage.locator('#modalLiburkanPaket')).toBeVisible();
            await adminPage.locator('input[name="libur_pkg_categories[]"][value="Cabin"]').check();
            await adminPage.fill('#liburPaket_name', 'Libur Corporate Test E2E');
            await setFlatpickrDatesInPage(adminPage, '#btnOpenKalenderLiburPaket', [corpBlockDate]);
            await Promise.all([
                adminPage.waitForEvent('load'),
                adminPage.click('#btnSaveLiburPaket'),
            ]);

            await adminPage.locator(`#corpList [data-corp-libur-list="${meta.corpCabinId}"]`).click();
            await expect(adminPage.locator('#modalListLiburCorp')).toBeVisible();
            await adminPage.locator('#modalListLiburCorpContent [data-corp-accordion]').first().click();
            await adminPage.locator('#modalListLiburCorpContent [data-corp-del-libur]').first().click();
            await Promise.all([
                adminPage.waitForEvent('load'),
                handleAdminConfirm(adminPage, true, /Buka Kembali Jadwal Paket/i),
            ]);
        } finally {
            assertCleanPageGuards(adminGuards);
            assertCleanPageGuards(guestGuards);
            await adminCtx.close();
            await guestCtx.close();
        }
    });
});
