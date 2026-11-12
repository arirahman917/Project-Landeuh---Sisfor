<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\CorporatePackage;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $packages = [
            // Kategori A: Paket Fullboard Cabin
            [
                'id'                => 2,
                'judul'             => 'Paket Fullboard Cabin',
                'jenis'             => 'Corporate Cabin',
                'jenis_akomodasi'   => 'Cabin',
                'accommodation_ids' => [1, 4, 5, 6, 7, 8, 9, 10],
                'fasilitas'         => [
                    'Menginap eksklusif di seluruh area Cabin (Cabin 1 - 8)',
                    'Penggunaan seluruh 8 unit Cabin yang tersedia',
                    'Akses fasilitas tepi sungai & area api unggun',
                ],
                'makanan'           => ['Makan 3 kali per malam'],
                'max_orang'         => 150,
                'catatan'           => [
                    'Minimal pemesanan 25 pax. Maksimal 150 pax.',
                    'Harga dihitung per peserta (per pax).',
                    'Check-in pukul 14.00–21.00 WIB.',
                    'Check-out pukul 12.00 WIB.',
                ],
                'slot'              => 8,
                'harga_weekday'     => 500000,
                'harga_weekend'     => 500000,
                'harga_highseason'  => 500000,
                'gambar'            => [
                    'images/akomodasi/cabin7/a.webp',
                    'images/akomodasi/cabin5/a.webp',
                    'images/akomodasi/cabin4/a.webp',
                    'images/akomodasi/kedai/a.webp',
                ],
            ],
            [
                'id'                => 4,
                'judul'             => 'Paket Fullboard Cabin + Trekking Curug Leuwi Asih',
                'jenis'             => 'Corporate Cabin',
                'jenis_akomodasi'   => 'Cabin',
                'accommodation_ids' => [1, 4, 5, 6, 7, 8, 9, 10],
                'fasilitas'         => [
                    'Menginap eksklusif di seluruh area Cabin (Cabin 1 - 8)',
                    'Penggunaan seluruh 8 unit Cabin yang tersedia',
                    'Trekking Curug Leuwi Asih (Tiket masuk & pemandu lokal)',
                    'Akses fasilitas tepi sungai & area api unggun',
                ],
                'makanan'           => ['Makan 3 kali per malam'],
                'max_orang'         => 150,
                'catatan'           => [
                    'Minimal pemesanan 25 pax. Maksimal 150 pax.',
                    'Harga dihitung per peserta (per pax).',
                    'Termasuk tiket masuk Curug Leuwi Asih dan pemandu lokal.',
                    'Check-in pukul 14.00–21.00 WIB.',
                    'Check-out pukul 12.00 WIB.',
                ],
                'slot'              => 8,
                'harga_weekday'     => 550000,
                'harga_weekend'     => 550000,
                'harga_highseason'  => 550000,
                'gambar'            => [
                    'images/paket_corporate/trekking3.jpg',
                    'images/paket_corporate/trekking4.jpg',
                    'images/paket_corporate/trekking1.jpg',
                    'images/akomodasi/cabin7/a.webp',
                ],
            ],
            [
                'id'                => 5,
                'judul'             => 'Paket Fullboard Cabin + Offroad Jeep',
                'jenis'             => 'Corporate Cabin',
                'jenis_akomodasi'   => 'Cabin',
                'accommodation_ids' => [1, 4, 5, 6, 7, 8, 9, 10],
                'fasilitas'         => [
                    'Menginap eksklusif di seluruh area Cabin (Cabin 1 - 8)',
                    'Penggunaan seluruh 8 unit Cabin yang tersedia',
                    'Fun Offroad Jeep 4x4 (Jalur sungai & bukit)',
                    'Akses fasilitas tepi sungai & area api unggun',
                ],
                'makanan'           => ['Makan 3 kali per malam'],
                'max_orang'         => 150,
                'catatan'           => [
                    'Minimal pemesanan 25 pax. Maksimal 150 pax.',
                    'Harga dihitung per peserta (per pax).',
                    'Termasuk armada Jeep 4x4, driver berpengalaman, & bahan bakar.',
                    'Check-in pukul 14.00–21.00 WIB.',
                    'Check-out pukul 12.00 WIB.',
                ],
                'slot'              => 8,
                'harga_weekday'     => 750000,
                'harga_weekend'     => 750000,
                'harga_highseason'  => 750000,
                'gambar'            => [
                    'images/paket_corporate/offroad2.jpg',
                    'images/paket_corporate/offroad3.jpg',
                    'images/paket_corporate/offroad4.jpg',
                    'images/akomodasi/cabin7/a.webp',
                ],
            ],

            // Kategori B: Paket Fullboard Glamping
            [
                'id'                => 3,
                'judul'             => 'Paket Fullboard Glamping',
                'jenis'             => 'Corporate Glamping',
                'jenis_akomodasi'   => 'Glamping',
                'accommodation_ids' => [3, 12],
                'fasilitas'         => [
                    'Menginap eksklusif di area Glamping tepi sungai',
                    'Penggunaan seluruh unit Glamping VIP & Reguler (13 unit)',
                    'Akses fasilitas tepi sungai & area api unggun',
                ],
                'makanan'           => ['Makan 3 kali per malam'],
                'max_orang'         => 150,
                'catatan'           => [
                    'Minimal pemesanan 25 pax. Maksimal 150 pax.',
                    'Harga dihitung per peserta (per pax).',
                    'Check-in pukul 14.00–21.00 WIB.',
                    'Check-out pukul 12.00 WIB.',
                ],
                'slot'              => 13,
                'harga_weekday'     => 400000,
                'harga_weekend'     => 400000,
                'harga_highseason'  => 400000,
                'gambar'            => [
                    'images/akomodasi/carousel/a.webp',
                    'images/akomodasi/glamping_vip/c.webp',
                    'images/akomodasi/glamping_reguler/a.webp',
                    'images/akomodasi/kedai/a.webp',
                ],
            ],
            [
                'id'                => 6,
                'judul'             => 'Paket Fullboard Glamping + Trekking Curug Leuwi Asih',
                'jenis'             => 'Corporate Glamping',
                'jenis_akomodasi'   => 'Glamping',
                'accommodation_ids' => [3, 12],
                'fasilitas'         => [
                    'Menginap eksklusif di area Glamping tepi sungai',
                    'Penggunaan seluruh unit Glamping VIP & Reguler (13 unit)',
                    'Trekking Curug Leuwi Asih (Tiket masuk & pemandu lokal)',
                    'Akses fasilitas tepi sungai & area api unggun',
                ],
                'makanan'           => ['Makan 3 kali per malam'],
                'max_orang'         => 150,
                'catatan'           => [
                    'Minimal pemesanan 25 pax. Maksimal 150 pax.',
                    'Harga dihitung per peserta (per pax).',
                    'Termasuk tiket masuk Curug Leuwi Asih dan pemandu lokal.',
                    'Check-in pukul 14.00–21.00 WIB.',
                    'Check-out pukul 12.00 WIB.',
                ],
                'slot'              => 13,
                'harga_weekday'     => 450000,
                'harga_weekend'     => 450000,
                'harga_highseason'  => 450000,
                'gambar'            => [
                    'images/paket_corporate/trekking4.jpg',
                    'images/paket_corporate/trekking3.jpg',
                    'images/paket_corporate/trekking1.jpg',
                    'images/akomodasi/carousel/a.webp',
                ],
            ],
            [
                'id'                => 7,
                'judul'             => 'Paket Fullboard Glamping + Offroad Jeep',
                'jenis'             => 'Corporate Glamping',
                'jenis_akomodasi'   => 'Glamping',
                'accommodation_ids' => [3, 12],
                'fasilitas'         => [
                    'Menginap eksklusif di area Glamping tepi sungai',
                    'Penggunaan seluruh unit Glamping VIP & Reguler (13 unit)',
                    'Fun Offroad Jeep 4x4 (Jalur sungai & bukit)',
                    'Akses fasilitas tepi sungai & area api unggun',
                ],
                'makanan'           => ['Makan 3 kali per malam'],
                'max_orang'         => 150,
                'catatan'           => [
                    'Minimal pemesanan 25 pax. Maksimal 150 pax.',
                    'Harga dihitung per peserta (per pax).',
                    'Termasuk armada Jeep 4x4, driver berpengalaman, & bahan bakar.',
                    'Check-in pukul 14.00–21.00 WIB.',
                    'Check-out pukul 12.00 WIB.',
                ],
                'slot'              => 13,
                'harga_weekday'     => 650000,
                'harga_weekend'     => 650000,
                'harga_highseason'  => 650000,
                'gambar'            => [
                    'images/paket_corporate/offroad3.jpg',
                    'images/paket_corporate/offroad2.jpg',
                    'images/paket_corporate/offroad4.jpg',
                    'images/akomodasi/carousel/a.webp',
                ],
            ],
        ];

        foreach ($packages as $pkgData) {
            CorporatePackage::updateOrCreate(
                ['id' => $pkgData['id']],
                $pkgData
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep ID 2 and 3 as original legacy packages, only remove added 4, 5, 6, 7
        CorporatePackage::whereIn('id', [4, 5, 6, 7])->delete();
    }
};
