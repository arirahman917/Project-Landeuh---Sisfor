import { test, expect, attachPageGuards, assertCleanPageGuards } from '../support/test-fixtures.mjs';
import {
    loginAsAdmin,
    loginAsGuest,
    readSeedMeta,
    nextWeekdayYmd,
    addDaysYmd,
    setFlatpickrDatesInPage,
} from '../support/ui-helpers.mjs';

test.describe('04. Alur Penuh Pengunjung Booking, Pembayaran, Reschedule & ACC/Tolak Admin (Multi-Role)', () => {
    test('TC-04.1 & TC-04.2: Pengunjung booking dari katalog -> bayar -> invoice PDF -> ajukan reschedule -> Admin ACC -> jadwal berubah', async ({ browser }) => {
        test.setTimeout(90_000);
        const meta = readSeedMeta();
        const guestCtx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
        const adminCtx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
        const guestPage = await guestCtx.newPage();
        const adminPage = await adminCtx.newPage();
        const guestGuards = attachPageGuards(guestPage);
        const adminGuards = attachPageGuards(adminPage);

        let bookedNo = '';

        try {
            // 1. Pengunjung login & buka katalog /akomodasi
            await loginAsGuest(guestPage);
            await guestPage.goto('/akomodasi', { waitUntil: 'load' });

            const checkIn = nextWeekdayYmd(16);
            const checkOut = addDaysYmd(checkIn, 1);

            await setFlatpickrDatesInPage(guestPage, `#fp-input-${meta.cabinPinusId}`, [checkIn, checkOut]);
            await expect(guestPage.locator(`#date-text-${meta.cabinPinusId}`)).toContainText('1 Malam');

            await Promise.all([
                guestPage.waitForURL(`**/reservasi/overview/${meta.cabinPinusId}**`, { timeout: 45_000 }),
                guestPage.click(`#btn-pilih-${meta.cabinPinusId}`),
            ]);

            // 2. Uji validasi di Overview (kosongkan nama -> muncul modalValidasi, bukan native alert)
            await guestPage.fill('#namaLengkap', '');
            await guestPage.click('#btnLanjutkan');
            await expect(guestPage.locator('#modalValidasi')).toHaveClass(/show/);
            await expect(guestPage.locator('#mvMsg')).toContainText(/Nama Lengkap wajib diisi/i);
            await guestPage.click('#btnCloseValidasi');
            await expect(guestPage.locator('#modalValidasi')).not.toHaveClass(/show/);

            // Uji validasi kebijakan belum dicentang
            await guestPage.fill('#namaLengkap', 'Tamu Utama E2E');
            await guestPage.fill('#noHp', '081234500010');
            await guestPage.check('#chkUntukSaya');
            await guestPage.click('#btnLanjutkan');
            await expect(guestPage.locator('#modalValidasi')).toHaveClass(/show/);
            await expect(guestPage.locator('#mvMsg')).toContainText(/Kebijakan Reservasi/i);
            await guestPage.click('#btnCloseValidasi');
            await expect(guestPage.locator('#modalValidasi')).not.toHaveClass(/show/);

            // Baca modal kebijakan lalu centang & tambah extra person (+1 dewasa) untuk menguji kalkulasi harga dinamis
            await guestPage.click('#btnOpenKebijakan');
            await expect(guestPage.locator('#modalKebijakan')).toBeVisible();
            await guestPage.click('#btnCloseKebijakan');
            await guestPage.check('#chkKebijakan');

            const initialTotal = await guestPage.locator('#totalHarga').textContent();
            await guestPage.check('#chkTambahan');
            await guestPage.click('#btn-plus-dewasa');
            const updatedTotal = await guestPage.locator('#totalHarga').textContent();
            expect(updatedTotal).not.toEqual(initialTotal);

            // Submit booking -> tersimpan di DB (pending) & redirect ke /reservasi/metode-pembayaran/{id}
            await Promise.all([
                guestPage.waitForURL(`**/reservasi/metode-pembayaran/${meta.cabinPinusId}**`, { timeout: 45_000 }),
                guestPage.click('#btnLanjutkan'),
            ]);
            const methodUrl = new URL(guestPage.url());
            bookedNo = methodUrl.searchParams.get('booking_no') || '';
            expect(bookedNo).toMatch(/^LDH-/i);

            // 3. Halaman Metode Pembayaran: uji klik Bayar tanpa pilih metode -> muncul modalUserAlert
            await guestPage.click('#btnProcessPayment');
            await expect(guestPage.locator('#modalUserAlert')).toBeVisible();
            await expect(guestPage.locator('#userAlertTitle')).toContainText(/Metode Pembayaran Belum Dipilih/i);
            await guestPage.click('#userAlertConfirmBtn');
            await expect(guestPage.locator('#modalUserAlert')).toBeHidden();

            // Mock endpoint /reservasi/get-snap-token agar tes sandbox tidak bergantung koneksi Midtrans eksternal,
            // lalu simulasikan konfirmasi pembayaran sukses di sandbox non-prod (/reservasi/update-status)
            await guestPage.route('**/reservasi/get-snap-token', async (route) => {
                await route.fulfill({
                    status: 200,
                    contentType: 'application/json',
                    body: JSON.stringify({
                        success: true,
                        custom_redirect: `/payment/qris?no_pesanan=${encodeURIComponent(bookedNo)}`,
                    }),
                });
            });

            await guestPage.locator('input[name="paymentMethod"][value="QRIS"]').check({ force: true });
            await Promise.all([
                guestPage.waitForURL(`**/payment/qris**`, { timeout: 45_000 }),
                guestPage.click('#btnProcessPayment'),
            ]);
            await expect(guestPage.locator('h3.pay-heading-lg')).toContainText(/Scan atau unduh QR code/i);

            // Konfirmasi pembayaran sandbox (non-prod) menjadi 'success' via updateStatus
            const csrfGuest = await guestPage.locator('meta[name="csrf-token"]').getAttribute('content');
            const payResult = await guestPage.evaluate(async ({ token, no }) => {
                const r = await fetch('/reservasi/update-status', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                    body: JSON.stringify({ no_pesanan: no, status: 'success', metode_pembayaran: 'QRIS' }),
                });
                return { status: r.status, body: await r.json() };
            }, { token: csrfGuest, no: bookedNo });
            expect(payResult.status).toBe(200);
            expect(payResult.body.success).toBe(true);

            // Cek halaman konfirmasi & download E-Invoice PDF
            await guestPage.goto(`/reservasi/konfirmasi?booking_no=${encodeURIComponent(bookedNo)}`, { waitUntil: 'load' });
            await expect(guestPage.locator('body')).toContainText(bookedNo);
            const invoiceResp = await guestPage.request.get(`/invoice/${encodeURIComponent(bookedNo)}/download`);
            expect(invoiceResp.status()).toBe(200);
            expect(invoiceResp.headers()['content-type'] || '').toContain('pdf');

            // 4. Guest buka /pesanan tab Selesai/Lunas & ajukan Re-schedule
            await guestPage.goto('/pesanan', { waitUntil: 'load' });
            await guestPage.locator('.tab-btn[data-target="lunas"]').click();
            const orderCard = guestPage.locator('#tabContent_lunas > div', { hasText: bookedNo });
            await expect(orderCard).toBeVisible();

            await orderCard.locator(`[data-reschedule-btn="${bookedNo}"]`).click();
            await expect(guestPage.locator('#modalReschedule.active')).toBeVisible();
            await expect(guestPage.locator('#btnSubmitReschedule')).toBeDisabled();

            // Tunggu kalender reschedule termuat lalu klik 1 tanggal baru yang tersedia (pickable)
            const pickableDays = guestPage.locator('#modalReschedule .flatpickr-day.date-pickable:not(.flatpickr-disabled):not(.nextMonthDay)');
            if ((await pickableDays.count()) === 0) {
                await guestPage.locator('#modalReschedule .flatpickr-next-month').click();
            }
            await expect(pickableDays.first()).toBeVisible({ timeout: 10_000 });
            await pickableDays.last().click();

            await expect(guestPage.locator('#reschedPreview')).toBeVisible();
            await expect(guestPage.locator('#btnSubmitReschedule')).toBeEnabled();
            await guestPage.click('#btnSubmitReschedule');

            await expect(guestPage.locator('#modalRescheduleSuccess.active')).toBeVisible({ timeout: 10_000 });
            await Promise.all([
                guestPage.waitForEvent('load'),
                guestPage.click('#btnCloseRescheduleSuccess'),
            ]);
            await guestPage.locator('.tab-btn[data-target="lunas"]').click();
            await expect(guestPage.locator('#tabContent_lunas > div', { hasText: bookedNo })).toContainText(/Menunggu Konfirmasi|sedang ditinjau admin/i);

            // 5. Pindah ke Admin Context -> /admin/reschedule -> ACC ajuan
            await loginAsAdmin(adminPage);
            await adminPage.goto('/admin/reschedule', { waitUntil: 'load' });

            const ajuanRow = adminPage.locator('#ajuanBody tr', { hasText: bookedNo });
            await expect(ajuanRow).toBeVisible();
            await expect(ajuanRow).toContainText('Menunggu');

            // Klik ganda (dblclick) baris untuk cek Modal Detail Ajuan
            await ajuanRow.locator('td').first().dblclick();
            await expect(adminPage.locator('#modalDetailAjuan.opacity-100')).toBeVisible();
            await expect(adminPage.locator('#modalDetailContent')).toContainText(bookedNo);
            await adminPage.click('#btnCloseDetailAjuan');
            await expect(adminPage.locator('#modalDetailAjuan')).not.toHaveClass(/opacity-100/);

            // Klik Terima ([data-ajuan-accept]) -> konfirmasi -> selesai
            await ajuanRow.locator('[data-ajuan-accept]').click();
            await expect(adminPage.locator('#modalConfirm.opacity-100')).toBeVisible();
            await adminPage.click('#confirmOkBtn');

            await expect(adminPage.locator('#modalResult.opacity-100')).toBeVisible({ timeout: 10_000 });
            await expect(adminPage.locator('#resultTitle')).toContainText('Reschedule Diterima');
            await Promise.all([
                adminPage.waitForEvent('load'),
                adminPage.click('#btnCloseResultAjuan'),
            ]);
            await expect(adminPage.locator('#ajuanBody tr', { hasText: bookedNo })).toContainText('Diterima');

            // 6. Kembali ke Guest -> /pesanan -> verifikasi status berubah menjadi Reschedule Disetujui
            await guestPage.reload({ waitUntil: 'load' });
            await guestPage.locator('.tab-btn[data-target="lunas"]').click();
            await expect(guestPage.locator('#tabContent_lunas > div', { hasText: bookedNo })).toContainText(/Reschedule Disetujui|telah disetujui/i);
        } finally {
            assertCleanPageGuards(guestGuards);
            assertCleanPageGuards(adminGuards);
            await guestCtx.close();
            await adminCtx.close();
        }
    });

    test('TC-04.3 & TC-04.4: Guest ajukan reschedule pada LND-E2E-LUNAS-CONFLICT -> Admin Tolak -> status kembali aktif + proteksi non-admin', async ({ browser }) => {
        const guestCtx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
        const adminCtx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
        const guestPage = await guestCtx.newPage();
        const adminPage = await adminCtx.newPage();
        const guestGuards = attachPageGuards(guestPage);
        const adminGuards = attachPageGuards(adminPage);

        const targetNo = 'LND-E2E-LUNAS-CONFLICT';

        try {
            await loginAsGuest(guestPage);

            // Security check: Guest tidak boleh memaksa status reschedule menjadi 'rescheduled' via API
            const csrfGuest = await guestPage.locator('meta[name="csrf-token"]').getAttribute('content');
            const forbiddenRes = await guestPage.evaluate(async ({ token, no }) => {
                const r = await fetch('/reservasi/update-status', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                    body: JSON.stringify({ no_pesanan: no, status: 'rescheduled' }),
                });
                return r.status;
            }, { token: csrfGuest, no: targetNo });
            expect(forbiddenRes).toBe(403);

            // Guest ajukan reschedule untuk LND-E2E-LUNAS-CONFLICT
            await guestPage.goto('/pesanan', { waitUntil: 'load' });
            await guestPage.locator('.tab-btn[data-target="lunas"]').click();
            const card = guestPage.locator('#tabContent_lunas > div', { hasText: targetNo });
            await expect(card).toBeVisible();
            await card.locator(`[data-reschedule-btn="${targetNo}"]`).click();
            await expect(guestPage.locator('#modalReschedule.active')).toBeVisible();

            const pickable = guestPage.locator('#modalReschedule .flatpickr-day.date-pickable:not(.flatpickr-disabled):not(.nextMonthDay)');
            if ((await pickable.count()) === 0) {
                await guestPage.locator('#modalReschedule .flatpickr-next-month').click();
            }
            await expect(pickable.first()).toBeVisible({ timeout: 10_000 });
            await pickable.first().click();
            await guestPage.click('#btnSubmitReschedule');
            await expect(guestPage.locator('#modalRescheduleSuccess.active')).toBeVisible({ timeout: 10_000 });
            await Promise.all([
                guestPage.waitForEvent('load'),
                guestPage.click('#btnCloseRescheduleSuccess'),
            ]);

            // Admin Tolak pengajuan reschedule tersebut
            await loginAsAdmin(adminPage);
            await adminPage.goto('/admin/reschedule', { waitUntil: 'load' });
            const row = adminPage.locator('#ajuanBody tr', { hasText: targetNo });
            await expect(row).toBeVisible();
            await row.locator('[data-ajuan-reject]').click();
            await expect(adminPage.locator('#modalConfirm.opacity-100')).toBeVisible();
            await adminPage.click('#confirmOkBtn');

            await expect(adminPage.locator('#modalResult.opacity-100')).toBeVisible({ timeout: 10_000 });
            await expect(adminPage.locator('#resultTitle')).toContainText('Reschedule Ditolak');
            await Promise.all([
                adminPage.waitForEvent('load'),
                adminPage.click('#btnCloseResultAjuan'),
            ]);
            await expect(adminPage.locator('#ajuanBody tr', { hasText: targetNo })).toContainText('Ditolak');

            // Guest verifikasi di /pesanan bahwa status kembali aktif dengan keterangan Reschedule Ditolak
            await guestPage.reload({ waitUntil: 'load' });
            await guestPage.locator('.tab-btn[data-target="lunas"]').click();
            await expect(guestPage.locator('#tabContent_lunas > div', { hasText: targetNo })).toContainText(/Reschedule Ditolak/i);
        } finally {
            assertCleanPageGuards(guestGuards);
            assertCleanPageGuards(adminGuards);
            await guestCtx.close();
            await adminCtx.close();
        }
    });
});
