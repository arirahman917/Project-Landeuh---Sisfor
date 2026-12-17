<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CorporatePackage;

class CorporatePackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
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
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491323/uliod99arscqwuipwnmu.webp',
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491325/m4t21zlamruyxzcwbbht.webp',
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491328/ycsfmy0n2qwyvldtlmns.webp',
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491330/moqhlhfvwjh6bwrcxfnv.webp',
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
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491345/yxwmsrevb22bv0bbvybg.webp',
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491349/q5okfnjm4hjnmavqpdnp.webp',
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491355/tgnxizasorb0tgpo4u7u.webp',
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491358/butjzcfhij6kmyge6ycn.webp',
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
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491361/rdc6ndxoqvvu2pdxglvn.webp',
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491366/jrnaszewacylfnyeizva.webp',
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491372/awliy2wiqvhngsud0otx.webp',
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491374/epstcbec7h1ubjdb9oiv.webp',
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
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491332/gwyik8eqmrsjam98wvzg.webp',
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491334/yneb1c5rmyucfpwj97yz.webp',
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491337/bb2f2dxhuxdwfmshznmt.webp',
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491340/weiptcq9d9jrb5eorbca.webp',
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
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491379/mzuop1edhcevk2svprvg.webp',
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491385/ow9acdiwuizbeeslek6j.webp',
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491391/zd7guioxaq5o21uk14a4.webp',
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491393/mrtbyluul85kiohbxu5b.webp',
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
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491402/ntmbydliidbzmeryhrwz.webp',
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491405/hb5qgx79ps5fgxrqopwr.webp',
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491430/y1urluqlmbze9naxn4jr.webp',
                    'https://res.cloudinary.com/alt2bswp/image/upload/v1797491432/klyftmv6uzrg7mvwygrq.webp',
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
}
