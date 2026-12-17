import { test, expect } from '../support/test-fixtures.mjs';
import {
    loginAsAdmin,
    loginAsGuest,
    selectLandeuhOption,
    expectAdminAlertAndClose,
    handleAdminConfirm,
} from '../support/ui-helpers.mjs';

test.describe('05. Filter, Sorting, Search & Manajemen Tabel di Semua Halaman', () => {
    test('TC-05.1: Guest Filter Jenis & Kapasitas Tamu di /akomodasi, Filter Tab & Pax di /paket-corporate, Tab di /pesanan', async ({ page }) => {
        // 1. /akomodasi: Filter jenis & kapasitas tamu
        await page.goto('/akomodasi', { waitUntil: 'load' });
        expect(await page.locator('#akomodasiList > div').count()).toBeGreaterThanOrEqual(3);
        await expect(page.locator('#akomodasiList')).toContainText('Cabin Pinus E2E');
        await expect(page.locator('#akomodasiList')).toContainText('Glamping VIP E2E');
        await expect(page.locator('#akomodasiList')).toContainText('Rumah Industrial E2E');

        await page.click('#akomodasiPickerTrigger');
        await page.click('.akomodasi-opt[data-jenis-key="opt-glamping"]');
        await expect(page.locator('#akomodasiList')).toContainText('Glamping VIP E2E');
        await expect(page.locator('#akomodasiList')).not.toContainText('Rumah Industrial E2E');

        await page.click('#akomodasiPickerTrigger');
        await page.click('.akomodasi-opt[data-jenis-key="opt-industrial"]');
        await expect(page.locator('#akomodasiList')).toContainText('Rumah Industrial E2E');
        await expect(page.locator('#akomodasiList')).not.toContainText('Glamping VIP E2E');

        // Reset ke Semua Akomodasi lalu filter kapasitas tamu -> 7 tamu (hanya Rumah Industrial max 8 yg lolos)
        await page.click('#akomodasiPickerTrigger');
        await page.click('.akomodasi-opt[data-jenis-key="all"]');
        await page.click('#guestPickerTrigger');
        for (let i = 0; i < 5; i++) {
            await page.click('#ako-btn-plus-dewasa');
        }
        await page.click('#ako-btn-done-dewasa');
        await expect(page.locator('#akomodasiList')).toContainText('Rumah Industrial E2E');
        await expect(page.locator('#akomodasiList')).not.toContainText('Cabin Pinus E2E');

        // 2. /paket-corporate: Filter kategori & jumlah pax + detail harga
        await page.goto('/paket-corporate', { waitUntil: 'load' });
        const initialAllCards = await page.locator('.corp-card:visible').count();
        expect(initialAllCards).toBeGreaterThanOrEqual(2);

        await page.click('.corp-tab[data-filter="Glamping"]');
        await expect(page.locator('.corp-card[data-category="Glamping"]:visible').first()).toBeVisible();
        await expect(page.locator('.corp-card[data-category="Cabin"]:visible')).toHaveCount(0);

        await page.click('.corp-tab[data-filter="Cabin"]');
        await expect(page.locator('.corp-card[data-category="Cabin"]:visible').first()).toBeVisible();
        await expect(page.locator('.corp-card[data-category="Glamping"]:visible')).toHaveCount(0);

        await page.click('.corp-tab[data-filter="all"]');
        const firstPriceBefore = await page.locator('.corp-card:visible .corp-total-price').first().textContent();
        await page.click('#btnPaxInc');
        const firstPriceAfter = await page.locator('.corp-card:visible .corp-total-price').first().textContent();
        expect(firstPriceAfter).not.toEqual(firstPriceBefore);

        // Detail harga modal
        await page.locator('[data-corp-price-info]').first().click();
        await expect(page.locator('#corpPriceInfoModal')).toBeVisible();
        await page.click('#corpPriceInfoCloseBtn');

        // 3. /pesanan: Tab Belum Dibayar / Selesai / Dibatalkan
        await loginAsGuest(page);
        await page.goto('/pesanan', { waitUntil: 'load' });
        await page.locator('.tab-btn[data-target="belumbayar"]').click();
        await expect(page.locator('#tabContent_belumbayar')).toContainText('LND-E2E-PENDING');

        await page.locator('.tab-btn[data-target="lunas"]').click();
        await expect(page.locator('#tabContent_lunas')).toContainText('LND-E2E-LUNAS-CONFLICT');

        await page.locator('.tab-btn[data-target="batal"]').click();
        await expect(page.locator('#tabContent_batal')).toContainText('LND-E2E-CANCEL');
    });

    test('TC-05.2: Admin Search, Filter, & Sorting di /admin/unit & /admin/corporate', async ({ page }) => {
        await loginAsAdmin(page);

        // 1. /admin/unit: Search, Filter Jenis, Sorting
        await page.goto('/admin/unit', { waitUntil: 'load' });
        await page.fill('#searchInput', 'Glamping VIP');
        await expect(page.locator('#unitList > div')).toHaveCount(1);
        await expect(page.locator('#unitList')).toContainText('Glamping VIP E2E');

        await page.fill('#searchInput', 'UnitTidakAdaXYZ999');
        await expect(page.locator('#unitList')).toContainText(/Tidak ada unit|belum tersedia|tidak ditemukan/i);
        await page.fill('#searchInput', '');

        await selectLandeuhOption(page, 'filterJenisAdmin', 'Rumah Industrial');
        await expect(page.locator('#unitList > div')).toHaveCount(1);
        await expect(page.locator('#unitList')).toContainText('Rumah Industrial E2E');
        await expect(page.locator('.landeuh-select-option-check')).toHaveCount(0);

        // Pastikan LandeuhSelect trigger & menu juga tanpa checklist dan tanpa outline/box-shadow focus
        const jenisTrigger = page.locator('[data-modern-select][data-select-id="filterJenisAdmin"] .landeuh-select-trigger');
        await jenisTrigger.click();
        const visibleJenisMenu = page.locator('.landeuh-select-menu.is-visible');
        await expect(visibleJenisMenu).toBeVisible();
        await expect(jenisTrigger).toHaveCSS('outline-style', 'none');
        await expect(jenisTrigger).toHaveCSS('box-shadow', 'none');
        await expect(visibleJenisMenu).toHaveCSS('border-top-width', '0px');
        await visibleJenisMenu.locator('.landeuh-select-option[data-value=""]').click();

        // Uji Sorting Nama A->Z dan Z->A
        await selectLandeuhOption(page, 'sortSelect', 'nama-az');
        const namesAz = await page.locator('#unitList h3').allTextContents();
        const sortedAz = [...namesAz].sort((a, b) => a.localeCompare(b));
        expect(namesAz).toEqual(sortedAz);

        await selectLandeuhOption(page, 'sortSelect', 'nama-za');
        const namesZa = await page.locator('#unitList h3').allTextContents();
        const sortedZa = [...namesZa].sort((a, b) => b.localeCompare(a));
        expect(namesZa).toEqual(sortedZa);

        // Uji Sorting Harga Terendah & Tertinggi
        await selectLandeuhOption(page, 'sortSelect', 'harga-asc');
        const firstLow = await page.locator('#unitList h3').first().textContent();
        await selectLandeuhOption(page, 'sortSelect', 'harga-desc');
        const firstHigh = await page.locator('#unitList h3').first().textContent();
        expect(firstHigh).not.toEqual(firstLow);
        expect(firstHigh).toContain('Rumah Industrial E2E');

        // Buka kalender tracking unit
        await page.locator('[data-unit-kalender]').first().click();
        await expect(page.locator('#modalKalender.opacity-100')).toBeVisible();
        await page.locator('#modalKalender').click({ position: { x: 10, y: 10 } });

        // 2. /admin/corporate: Search, Filter Jenis, Sorting
        await page.goto('/admin/corporate', { waitUntil: 'load' });
        await page.fill('#corpSearchInput', 'Outing');
        await expect(page.locator('#corpList .corp-card')).toHaveCount(1);
        await expect(page.locator('#corpList')).toContainText('Fullboard Glamping Outing E2E');
        await page.fill('#corpSearchInput', '');

        await selectLandeuhOption(page, 'filterJenisCorpInput', 'Corporate Glamping');
        await expect(page.locator('#corpList .corp-card')).toHaveCount(1);
        await selectLandeuhOption(page, 'filterJenisCorpInput', '');

        await selectLandeuhOption(page, 'sortCorpSelect', 'nama-az');
        const corpAz = await page.locator('#corpList .corp-card h3').allTextContents();
        expect(corpAz.map((t) => t.trim())).toEqual([...corpAz.map((t) => t.trim())].sort((a, b) => a.localeCompare(b)));

        await selectLandeuhOption(page, 'sortCorpSelect', 'nama-za');
        const corpZa = await page.locator('#corpList .corp-card h3').allTextContents();
        expect(corpZa.map((t) => t.trim())).toEqual([...corpZa.map((t) => t.trim())].sort((a, b) => b.localeCompare(a)));
    });

    test('TC-05.3: Admin Search, Filter, Sorting, Cetak PDF Alert, & CRUD di /admin/pesanan, /admin/reschedule, /admin/pelanggan', async ({ page }) => {
        await loginAsAdmin(page);

        // 1. /admin/pesanan: Search, Filter Jenis Layanan, Bulan, Sorting, & Cetak PDF kosong
        await page.goto('/admin/pesanan', { waitUntil: 'load' });
        await page.fill('#searchPesanan', 'LND-E2E-CORP');
        await expect(page.locator('#pesananBody tr')).toHaveCount(1);
        await expect(page.locator('#pesananBody')).toContainText('PT Maju Bersama');
        await page.fill('#searchPesanan', '');

        await selectLandeuhOption(page, 'filterJenisLayanan', 'Paket Corporate');
        await expect(page.locator('#pesananBody tr')).toHaveCount(1);
        await expect(page.locator('#pesananBody')).toContainText('LND-E2E-CORP');

        await selectLandeuhOption(page, 'filterJenisLayanan', 'Reguler');
        await expect(page.locator('#pesananBody')).not.toContainText('LND-E2E-CORP');
        await selectLandeuhOption(page, 'filterJenisLayanan', 'semua');

        // Sorting malam-asc vs malam-desc
        await selectLandeuhOption(page, 'sortPesanan', 'malam-desc');
        await expect(page.locator('#pesananBody tr').first()).toContainText('2 malam');
        await selectLandeuhOption(page, 'sortPesanan', 'malam-asc');
        await expect(page.locator('#pesananBody tr').first()).toContainText('1 malam');

        // Uji modal Cetak PDF pada bulan tanpa data -> memunculkan #modalAdminAlert (bukan alert native)
        await page.click('#btnOpenCetakPdfPesanan');
        await expect(page.locator('#modalCetakPdfPesanan')).toBeVisible();
        await selectLandeuhOption(page, 'filterBulanPesanan', '05');
        await page.click('#btnSubmitCetakPdfPesanan');
        await expectAdminAlertAndClose(page, /Data Tidak Ditemukan/i);
        await page.click('#btnCancelCetakPdfPesanan');

        // Uji Hapus Pesanan LND-E2E-TWO-NIGHTS pakai custom confirm modal (Batal lalu Ya)
        const delRow = page.locator('#pesananBody tr', { hasText: 'LND-E2E-TWO-NIGHTS' });
        await delRow.locator('[data-psn-delete]').click();
        await handleAdminConfirm(page, false, /Hapus Pesanan/i);
        await expect(page.locator('#pesananBody')).toContainText('LND-E2E-TWO-NIGHTS');

        await delRow.locator('[data-psn-delete]').click();
        await handleAdminConfirm(page, true, /Hapus Pesanan/i);
        await expectAdminAlertAndClose(page, /Pesanan Dihapus/i);
        await expect(page.locator('#pesananBody')).not.toContainText('LND-E2E-TWO-NIGHTS');

        // 2. /admin/reschedule: Filter status & Search
        await page.goto('/admin/reschedule', { waitUntil: 'load' });
        await page.click('#filterAccepted');
        await expect(page.locator('#ajuanBody')).toContainText('LND-E2E-RESCHED-DONE');
        await expect(page.locator('#ajuanBody')).not.toContainText('LND-E2E-RESCHED-REJECTED');

        await page.click('#filterRejected');
        await expect(page.locator('#ajuanBody')).toContainText('LND-E2E-RESCHED-REJECTED');
        await expect(page.locator('#ajuanBody')).not.toContainText('LND-E2E-RESCHED-DONE');

        await page.click('#filterAll');
        await page.fill('#searchAjuan', 'Citra');
        await expect(page.locator('#ajuanBody tr')).toHaveCount(1);
        await page.fill('#searchAjuan', '');

        // 3. /admin/pelanggan: Search, Sorting, Edit Pelanggan, & PDF Alert
        await page.goto('/admin/pelanggan', { waitUntil: 'load' });
        await page.fill('#searchPelanggan', 'Citra Dewi');
        await expect(page.locator('#pelangganBody tr')).toHaveCount(1);
        await page.fill('#searchPelanggan', '');

        // Toggle Sort Nama (ascending <-> descending)
        await page.click('#btnSortNama');
        const firstSort = await page.locator('#pelangganBody tr td:nth-child(2)').allTextContents();
        await page.click('#btnSortNama');
        const secondSort = await page.locator('#pelangganBody tr td:nth-child(2)').allTextContents();
        expect(firstSort).not.toEqual(secondSort);

        // Edit pelanggan Budi Santoso -> kosongkan dulu untuk uji validasi modal, lalu simpan nama baru
        const budiRow = page.locator('#pelangganBody tr', { hasText: 'budi.pelanggan@landeuh.test' });
        await budiRow.locator('[data-plg-edit]').click();
        await expect(page.locator('#modalEditPelanggan')).toBeVisible();
        await page.fill('#editPlg_nama', '');
        await page.click('#btnSubmitEditPelanggan');
        await expectAdminAlertAndClose(page, /Data Belum Lengkap/i);

        await page.fill('#editPlg_nama', 'Budi Santoso Updated');
        await page.click('#btnSubmitEditPelanggan');
        await expect(page.locator('#modalEditPelanggan')).toBeHidden();
        await expect(page.locator('#pelangganBody')).toContainText('Budi Santoso Updated');

        // Cetak PDF Pelanggan pada bulan tanpa data -> memunculkan #modalAdminAlert
        await page.click('#btnOpenCetakPdfPelanggan');
        await expect(page.locator('#modalCetakPdfPelanggan')).toBeVisible();
        await selectLandeuhOption(page, 'filterBulanPelanggan', '05');
        await page.click('#btnSubmitCetakPdfPelanggan');
        await expectAdminAlertAndClose(page, /Data Tidak Ditemukan/i);
        await page.click('#btnCancelCetakPdfPelanggan');
    });
});
