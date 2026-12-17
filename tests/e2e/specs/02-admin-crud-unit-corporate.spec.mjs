import path from 'node:path';
import { test, expect } from '../support/test-fixtures.mjs';
import { loginAsAdmin, selectLandeuhOption, expectAdminAlertAndClose } from '../support/ui-helpers.mjs';

test.describe('02. Admin CRUD Akomodasi & Paket Corporate', () => {
    const sampleImagePath = path.join(process.cwd(), 'public', 'images', 'akomodasi', 'carousel', 'a.webp');

    test('TC-02.1: Admin CRUD Unit Akomodasi + validasi modal kosong', async ({ page }) => {
        await loginAsAdmin(page);
        await page.goto('/admin/unit', { waitUntil: 'load' });

        // 1. Validasi form kosong memunculkan custom modal (bukan alert native)
        await page.click('#btnOpenTambahKamar');
        await expect(page.locator('#modalTambahKamar')).toBeVisible();
        await page.click('#btnSubmitTambahKamar');
        await expectAdminAlertAndClose(page, /Informasi Belum Lengkap/i);

        // 2. Create Unit Akomodasi baru (menggunakan input per item seperti Corporate)
        await page.fill('#tambah_nama', 'Villa E2E Riverside');
        await selectLandeuhOption(page, 'tambah_jenis', 'Cabin');
        await page.fill('#tambah_kasur', '2 King Bed');

        await page.click('#btnAddTambahUnitFasilitas');
        await page.locator('#tambah_fasilitas_list input').last().fill('AC');
        await page.click('#btnAddTambahUnitFasilitas');
        await page.locator('#tambah_fasilitas_list input').last().fill('WiFi');
        await page.click('#btnAddTambahUnitFasilitas');
        await page.locator('#tambah_fasilitas_list input').last().fill('Item Salah');
        await page.locator('#tambah_fasilitas_list [data-unit-dyn-del]').last().click();
        await expect(page.locator('#tambah_fasilitas_list input')).toHaveCount(2);

        await page.click('#btnAddTambahUnitMakanan');
        await page.locator('#tambah_makanan_list input').last().fill('Sarapan 4 Pax');
        await page.click('#btnAddTambahUnitCatatan');
        await page.locator('#tambah_catatan_list input').last().fill('Check-in 14.00 WIB');
        await page.fill('#tambah_maxOrang', '6');
        await page.fill('#tambah_slot', '2');
        await page.fill('#tambah_hargaWeekday', '1400000');
        await page.fill('#tambah_hargaWeekend', '1700000');
        await page.fill('#tambah_hargaHighseason', '2100000');
        await page.setInputFiles('#tambah_gambar', sampleImagePath);
        await expect(page.locator('#tambah_gambar_preview_container img')).toHaveCount(1);

        await Promise.all([
            page.waitForEvent('load'),
            page.click('#btnSubmitTambahKamar'),
        ]);
        await expect(page.locator('#unitList')).toContainText('Villa E2E Riverside');
        await expect(page.locator('#unitList')).toContainText('AC, WiFi');
        await expect(page.locator('#unitList')).not.toContainText('Item Salah');

        // 3. Edit Unit Akomodasi (verifikasi item termuat + tambah & hapus item)
        const targetCard = page.locator('#unitList > div', { hasText: 'Villa E2E Riverside' });
        await targetCard.locator('[data-unit-edit]').click();
        await expect(page.locator('#modalEditKamar')).toBeVisible();
        await expect(page.locator('#edit_fasilitas_list input')).toHaveCount(2);
        await expect(page.locator('#edit_fasilitas_list input').first()).toHaveValue('AC');
        await page.click('#btnAddEditUnitFasilitas');
        await page.locator('#edit_fasilitas_list input').last().fill('Private Pool');
        await page.locator('#edit_catatan_list [data-unit-dyn-del]').first().click();
        await expect(page.locator('#edit_catatan_list input')).toHaveCount(0);
        await page.fill('#edit_nama', 'Villa E2E Riverside Edited');
        await page.fill('#edit_hargaWeekday', '1450000');
        await Promise.all([
            page.waitForEvent('load'),
            page.click('#btnSubmitEditKamar'),
        ]);
        await expect(page.locator('#unitList')).toContainText('Villa E2E Riverside Edited');
        await expect(page.locator('#unitList')).toContainText('AC, WiFi, Private Pool');

        // 4. Delete Unit Hapus E2E (disposable)
        const deleteCard = page.locator('#unitList > div', { hasText: 'Unit Hapus E2E' });
        await expect(deleteCard).toBeVisible();
        await deleteCard.locator('[data-unit-delete]').click();
        await expect(page.locator('#modalDeleteKamar')).toBeVisible();
        await Promise.all([
            page.waitForEvent('load'),
            page.click('#btnConfirmDeleteKamar'),
        ]);
        await expect(page.locator('#unitList')).not.toContainText('Unit Hapus E2E');
    });

    test('TC-02.2: Admin CRUD Paket Corporate + validasi ukuran gambar > 2MB', async ({ page }) => {
        await loginAsAdmin(page);
        await page.goto('/admin/corporate', { waitUntil: 'load' });

        // 1. Buka Tambah Paket & uji validasi upload gambar > 2MB memakai modal modern
        await page.click('#btnOpenTambahCorp');
        await expect(page.locator('#modalTambahCorporate')).toBeVisible();
        const oversizedBuffer = Buffer.alloc(2 * 1024 * 1024 + 512, 0);
        await page.setInputFiles('#tambah_corp_gambar', {
            name: 'terlalu-besar.jpg',
            mimeType: 'image/jpeg',
            buffer: oversizedBuffer,
        });
        await expectAdminAlertAndClose(page, /Ukuran Gambar Terlalu Besar/i);

        // 2. Create Paket Corporate baru
        await page.fill('#tambah_corp_judul', 'Paket Gathering E2E');
        await selectLandeuhOption(page, 'tambah_corp_jenis', 'Corporate Cabin');
        const firstAccomCheckbox = page.locator('#tambah_corp_accommodation_list input[type="checkbox"]').first();
        await expect(firstAccomCheckbox).toBeVisible();
        await firstAccomCheckbox.check();

        await page.fill('#tambah_corp_max_orang', '100');
        await page.fill('#tambah_corp_harga_weekday', '420000');
        await page.fill('#tambah_corp_harga_weekend', '480000');
        await page.fill('#tambah_corp_harga_highseason', '550000');
        await page.click('#btnAddTambahFasilitas');
        await page.locator('#tambah_corp_fasilitas_list input').last().fill('Aula Pertemuan & Sound System');
        await page.click('#btnAddTambahMakanan');
        await page.locator('#tambah_corp_makanan_list input').last().fill('Makan 3x + 2x Coffee Break');
        await page.click('#btnAddTambahCatatan');
        await page.locator('#tambah_corp_catatan_list input').last().fill('Minimal 25 pax');
        await page.setInputFiles('#tambah_corp_gambar', sampleImagePath);

        await page.click('#btnSubmitTambahCorp');
        await expect(page.locator('#modalConfirmSaveCorp')).toBeVisible();
        await Promise.all([
            page.waitForEvent('load'),
            page.click('#btnProceedSaveCorp'),
        ]);
        await page.fill('#corpSearchInput', 'Paket Gathering E2E');
        await expect(page.locator('#corpList')).toContainText('Paket Gathering E2E');

        // 3. Edit Paket Corporate
        const corpCard = page.locator('#corpList .corp-card', { hasText: 'Paket Gathering E2E' });
        await corpCard.locator('[data-corp-edit]').click();
        await expect(page.locator('#modalEditCorporate')).toBeVisible();
        await page.fill('#edit_corp_judul', 'Paket Gathering E2E Edited');
        await page.click('#btnSubmitEditCorp');
        await expect(page.locator('#modalConfirmSaveCorp')).toBeVisible();
        await Promise.all([
            page.waitForEvent('load'),
            page.click('#btnProceedSaveCorp'),
        ]);
        await page.fill('#corpSearchInput', 'Paket Gathering E2E Edited');
        await expect(page.locator('#corpList')).toContainText('Paket Gathering E2E Edited');

        // 4. Hapus Paket Hapus E2E (disposable)
        await page.fill('#corpSearchInput', 'Paket Hapus E2E');
        const delCard = page.locator('#corpList .corp-card', { hasText: 'Paket Hapus E2E' });
        await expect(delCard).toBeVisible();
        await delCard.locator('[data-corp-delete]').click();
        await expect(page.locator('#modalDeleteCorporate')).toBeVisible();
        await Promise.all([
            page.waitForEvent('load'),
            page.click('#btnSubmitDeleteCorp'),
        ]);
        await page.fill('#corpSearchInput', 'Paket Hapus E2E');
        await expect(page.locator('#corpList')).not.toContainText('Paket Hapus E2E');
    });
});
