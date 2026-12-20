-- =========================================================================
-- SQL SCRIPT: UPDATE 6 PAKET CORPORATE LANDEUH VILLAGE RIVERSIDE
-- Cocok untuk di-import langsung di phpMyAdmin Hostinger (Produksi)
-- Aman, non-destruktif, dan menjaga relasi booking ID 2 & ID 3
-- =========================================================================

-- 1. Paket Fullboard Cabin (A1) - ID: 2 (Mempertahankan ID eksisting)
INSERT INTO `corporate_packages` (
    `id`, `judul`, `jenis`, `jenis_akomodasi`, `accommodation_ids`, 
    `fasilitas`, `makanan`, `max_orang`, `catatan`, `slot`, 
    `harga_weekday`, `harga_weekend`, `harga_highseason`, `gambar`, `created_at`, `updated_at`
) VALUES (
    2,
    'Paket Fullboard Cabin',
    'Corporate Cabin',
    'Cabin',
    '[\"1\", \"4\", \"5\", \"6\", \"7\", \"8\", \"9\", \"10\"]',
    '[\"Menginap eksklusif di seluruh area Cabin (Cabin 1 - 8)\", \"Penggunaan seluruh 8 unit Cabin yang tersedia\", \"Akses fasilitas tepi sungai & area api unggun\"]',
    '[\"Makan 3 kali per malam\"]',
    150,
    '[\"Minimal pemesanan 25 pax. Maksimal 150 pax.\", \"Harga dihitung per peserta (per pax).\", \"Check-in pukul 14.00–21.00 WIB.\", \"Check-out pukul 12.00 WIB.\"]',
    8,
    500000.00,
    500000.00,
    500000.00,
    '[\"images/akomodasi/cabin7/a.webp\", \"images/akomodasi/cabin5/a.webp\", \"images/akomodasi/cabin4/a.webp\", \"images/akomodasi/kedai/a.webp\"]',
    NOW(),
    NOW()
) ON DUPLICATE KEY UPDATE
    `judul` = VALUES(`judul`),
    `jenis` = VALUES(`jenis`),
    `jenis_akomodasi` = VALUES(`jenis_akomodasi`),
    `accommodation_ids` = VALUES(`accommodation_ids`),
    `fasilitas` = VALUES(`fasilitas`),
    `makanan` = VALUES(`makanan`),
    `max_orang` = VALUES(`max_orang`),
    `catatan` = VALUES(`catatan`),
    `slot` = VALUES(`slot`),
    `harga_weekday` = VALUES(`harga_weekday`),
    `harga_weekend` = VALUES(`harga_weekend`),
    `harga_highseason` = VALUES(`harga_highseason`),
    `gambar` = VALUES(`gambar`),
    `updated_at` = NOW();

-- 2. Paket Fullboard Cabin + Trekking Curug Leuwi Asih (A2) - ID: 4
INSERT INTO `corporate_packages` (
    `id`, `judul`, `jenis`, `jenis_akomodasi`, `accommodation_ids`, 
    `fasilitas`, `makanan`, `max_orang`, `catatan`, `slot`, 
    `harga_weekday`, `harga_weekend`, `harga_highseason`, `gambar`, `created_at`, `updated_at`
) VALUES (
    4,
    'Paket Fullboard Cabin + Trekking Curug Leuwi Asih',
    'Corporate Cabin',
    'Cabin',
    '[\"1\", \"4\", \"5\", \"6\", \"7\", \"8\", \"9\", \"10\"]',
    '[\"Menginap eksklusif di seluruh area Cabin (Cabin 1 - 8)\", \"Penggunaan seluruh 8 unit Cabin yang tersedia\", \"Trekking Curug Leuwi Asih (Tiket masuk & pemandu lokal)\", \"Akses fasilitas tepi sungai & area api unggun\"]',
    '[\"Makan 3 kali per malam\"]',
    150,
    '[\"Minimal pemesanan 25 pax. Maksimal 150 pax.\", \"Harga dihitung per peserta (per pax).\", \"Termasuk tiket masuk Curug Leuwi Asih dan pemandu lokal.\", \"Check-in pukul 14.00–21.00 WIB.\", \"Check-out pukul 12.00 WIB.\"]',
    8,
    550000.00,
    550000.00,
    550000.00,
    '[\"images/paket_corporate/trekking3.jpg\", \"images/paket_corporate/trekking4.jpg\", \"images/paket_corporate/trekking1.jpg\", \"images/akomodasi/cabin7/a.webp\"]',
    NOW(),
    NOW()
) ON DUPLICATE KEY UPDATE
    `judul` = VALUES(`judul`),
    `jenis` = VALUES(`jenis`),
    `jenis_akomodasi` = VALUES(`jenis_akomodasi`),
    `accommodation_ids` = VALUES(`accommodation_ids`),
    `fasilitas` = VALUES(`fasilitas`),
    `makanan` = VALUES(`makanan`),
    `max_orang` = VALUES(`max_orang`),
    `catatan` = VALUES(`catatan`),
    `slot` = VALUES(`slot`),
    `harga_weekday` = VALUES(`harga_weekday`),
    `harga_weekend` = VALUES(`harga_weekend`),
    `harga_highseason` = VALUES(`harga_highseason`),
    `gambar` = VALUES(`gambar`),
    `updated_at` = NOW();

-- 3. Paket Fullboard Cabin + Offroad Jeep (A3) - ID: 5
INSERT INTO `corporate_packages` (
    `id`, `judul`, `jenis`, `jenis_akomodasi`, `accommodation_ids`, 
    `fasilitas`, `makanan`, `max_orang`, `catatan`, `slot`, 
    `harga_weekday`, `harga_weekend`, `harga_highseason`, `gambar`, `created_at`, `updated_at`
) VALUES (
    5,
    'Paket Fullboard Cabin + Offroad Jeep',
    'Corporate Cabin',
    'Cabin',
    '[\"1\", \"4\", \"5\", \"6\", \"7\", \"8\", \"9\", \"10\"]',
    '[\"Menginap eksklusif di seluruh area Cabin (Cabin 1 - 8)\", \"Penggunaan seluruh 8 unit Cabin yang tersedia\", \"Fun Offroad Jeep 4x4 (Jalur sungai & bukit)\", \"Akses fasilitas tepi sungai & area api unggun\"]',
    '[\"Makan 3 kali per malam\"]',
    150,
    '[\"Minimal pemesanan 25 pax. Maksimal 150 pax.\", \"Harga dihitung per peserta (per pax).\", \"Termasuk armada Jeep 4x4, driver berpengalaman, & bahan bakar.\", \"Check-in pukul 14.00–21.00 WIB.\", \"Check-out pukul 12.00 WIB.\"]',
    8,
    750000.00,
    750000.00,
    750000.00,
    '[\"images/paket_corporate/offroad2.jpg\", \"images/paket_corporate/offroad3.jpg\", \"images/paket_corporate/offroad4.jpg\", \"images/akomodasi/cabin7/a.webp\"]',
    NOW(),
    NOW()
) ON DUPLICATE KEY UPDATE
    `judul` = VALUES(`judul`),
    `jenis` = VALUES(`jenis`),
    `jenis_akomodasi` = VALUES(`jenis_akomodasi`),
    `accommodation_ids` = VALUES(`accommodation_ids`),
    `fasilitas` = VALUES(`fasilitas`),
    `makanan` = VALUES(`makanan`),
    `max_orang` = VALUES(`max_orang`),
    `catatan` = VALUES(`catatan`),
    `slot` = VALUES(`slot`),
    `harga_weekday` = VALUES(`harga_weekday`),
    `harga_weekend` = VALUES(`harga_weekend`),
    `harga_highseason` = VALUES(`harga_highseason`),
    `gambar` = VALUES(`gambar`),
    `updated_at` = NOW();

-- 4. Paket Fullboard Glamping (B1) - ID: 3 (Mempertahankan ID eksisting)
INSERT INTO `corporate_packages` (
    `id`, `judul`, `jenis`, `jenis_akomodasi`, `accommodation_ids`, 
    `fasilitas`, `makanan`, `max_orang`, `catatan`, `slot`, 
    `harga_weekday`, `harga_weekend`, `harga_highseason`, `gambar`, `created_at`, `updated_at`
) VALUES (
    3,
    'Paket Fullboard Glamping',
    'Corporate Glamping',
    'Glamping',
    '[\"3\", \"12\"]',
    '[\"Menginap eksklusif di area Glamping tepi sungai\", \"Penggunaan seluruh unit Glamping VIP & Reguler (13 unit)\", \"Akses fasilitas tepi sungai & area api unggun\"]',
    '[\"Makan 3 kali per malam\"]',
    150,
    '[\"Minimal pemesanan 25 pax. Maksimal 150 pax.\", \"Harga dihitung per peserta (per pax).\", \"Check-in pukul 14.00–21.00 WIB.\", \"Check-out pukul 12.00 WIB.\"]',
    13,
    400000.00,
    400000.00,
    400000.00,
    '[\"images/akomodasi/carousel/a.webp\", \"images/akomodasi/glamping_vip/c.webp\", \"images/akomodasi/glamping_reguler/a.webp\", \"images/akomodasi/kedai/a.webp\"]',
    NOW(),
    NOW()
) ON DUPLICATE KEY UPDATE
    `judul` = VALUES(`judul`),
    `jenis` = VALUES(`jenis`),
    `jenis_akomodasi` = VALUES(`jenis_akomodasi`),
    `accommodation_ids` = VALUES(`accommodation_ids`),
    `fasilitas` = VALUES(`fasilitas`),
    `makanan` = VALUES(`makanan`),
    `max_orang` = VALUES(`max_orang`),
    `catatan` = VALUES(`catatan`),
    `slot` = VALUES(`slot`),
    `harga_weekday` = VALUES(`harga_weekday`),
    `harga_weekend` = VALUES(`harga_weekend`),
    `harga_highseason` = VALUES(`harga_highseason`),
    `gambar` = VALUES(`gambar`),
    `updated_at` = NOW();

-- 5. Paket Fullboard Glamping + Trekking Curug Leuwi Asih (B2) - ID: 6
INSERT INTO `corporate_packages` (
    `id`, `judul`, `jenis`, `jenis_akomodasi`, `accommodation_ids`, 
    `fasilitas`, `makanan`, `max_orang`, `catatan`, `slot`, 
    `harga_weekday`, `harga_weekend`, `harga_highseason`, `gambar`, `created_at`, `updated_at`
) VALUES (
    6,
    'Paket Fullboard Glamping + Trekking Curug Leuwi Asih',
    'Corporate Glamping',
    'Glamping',
    '[\"3\", \"12\"]',
    '[\"Menginap eksklusif di area Glamping tepi sungai\", \"Penggunaan seluruh unit Glamping VIP & Reguler (13 unit)\", \"Trekking Curug Leuwi Asih (Tiket masuk & pemandu lokal)\", \"Akses fasilitas tepi sungai & area api unggun\"]',
    '[\"Makan 3 kali per malam\"]',
    150,
    '[\"Minimal pemesanan 25 pax. Maksimal 150 pax.\", \"Harga dihitung per peserta (per pax).\", \"Termasuk tiket masuk Curug Leuwi Asih dan pemandu lokal.\", \"Check-in pukul 14.00–21.00 WIB.\", \"Check-out pukul 12.00 WIB.\"]',
    13,
    450000.00,
    450000.00,
    450000.00,
    '[\"images/paket_corporate/trekking4.jpg\", \"images/paket_corporate/trekking3.jpg\", \"images/paket_corporate/trekking1.jpg\", \"images/akomodasi/carousel/a.webp\"]',
    NOW(),
    NOW()
) ON DUPLICATE KEY UPDATE
    `judul` = VALUES(`judul`),
    `jenis` = VALUES(`jenis`),
    `jenis_akomodasi` = VALUES(`jenis_akomodasi`),
    `accommodation_ids` = VALUES(`accommodation_ids`),
    `fasilitas` = VALUES(`fasilitas`),
    `makanan` = VALUES(`makanan`),
    `max_orang` = VALUES(`max_orang`),
    `catatan` = VALUES(`catatan`),
    `slot` = VALUES(`slot`),
    `harga_weekday` = VALUES(`harga_weekday`),
    `harga_weekend` = VALUES(`harga_weekend`),
    `harga_highseason` = VALUES(`harga_highseason`),
    `gambar` = VALUES(`gambar`),
    `updated_at` = NOW();

-- 6. Paket Fullboard Glamping + Offroad Jeep (B3) - ID: 7
INSERT INTO `corporate_packages` (
    `id`, `judul`, `jenis`, `jenis_akomodasi`, `accommodation_ids`, 
    `fasilitas`, `makanan`, `max_orang`, `catatan`, `slot`, 
    `harga_weekday`, `harga_weekend`, `harga_highseason`, `gambar`, `created_at`, `updated_at`
) VALUES (
    7,
    'Paket Fullboard Glamping + Offroad Jeep',
    'Corporate Glamping',
    'Glamping',
    '[\"3\", \"12\"]',
    '[\"Menginap eksklusif di area Glamping tepi sungai\", \"Penggunaan seluruh unit Glamping VIP & Reguler (13 unit)\", \"Fun Offroad Jeep 4x4 (Jalur sungai & bukit)\", \"Akses fasilitas tepi sungai & area api unggun\"]',
    '[\"Makan 3 kali per malam\"]',
    150,
    '[\"Minimal pemesanan 25 pax. Maksimal 150 pax.\", \"Harga dihitung per peserta (per pax).\", \"Termasuk armada Jeep 4x4, driver berpengalaman, & bahan bakar.\", \"Check-in pukul 14.00–21.00 WIB.\", \"Check-out pukul 12.00 WIB.\"]',
    13,
    650000.00,
    650000.00,
    650000.00,
    '[\"images/paket_corporate/offroad3.jpg\", \"images/paket_corporate/offroad2.jpg\", \"images/paket_corporate/offroad4.jpg\", \"images/akomodasi/carousel/a.webp\"]',
    NOW(),
    NOW()
) ON DUPLICATE KEY UPDATE
    `judul` = VALUES(`judul`),
    `jenis` = VALUES(`jenis`),
    `jenis_akomodasi` = VALUES(`jenis_akomodasi`),
    `accommodation_ids` = VALUES(`accommodation_ids`),
    `fasilitas` = VALUES(`fasilitas`),
    `makanan` = VALUES(`makanan`),
    `max_orang` = VALUES(`max_orang`),
    `catatan` = VALUES(`catatan`),
    `slot` = VALUES(`slot`),
    `harga_weekday` = VALUES(`harga_weekday`),
    `harga_weekend` = VALUES(`harga_weekend`),
    `harga_highseason` = VALUES(`harga_highseason`),
    `gambar` = VALUES(`gambar`),
    `updated_at` = NOW();
