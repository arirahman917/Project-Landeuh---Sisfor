<?php
/**
 * Bootstrapper database SQLite terisolasi untuk Playwright E2E Testing.
 * Tidak pernah menyentuh database MySQL/production ataupun .env.
 */

$baseDir = dirname(__DIR__, 3);
$tmpDir = $baseDir . DIRECTORY_SEPARATOR . 'tests' . DIRECTORY_SEPARATOR . 'e2e' . DIRECTORY_SEPARATOR . '.tmp';
$dbPath = $tmpDir . DIRECTORY_SEPARATOR . 'e2e.sqlite';

if (!is_dir($tmpDir)) {
    mkdir($tmpDir, 0777, true);
}

if (file_exists($dbPath)) {
    @unlink($dbPath);
}
touch($dbPath);

// Paksa seluruh konfigurasi DB & layanan pihak ketiga ke mode lokal terisolasi
$envOverrides = [
    'APP_ENV' => 'local',
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => $dbPath,
    'SESSION_DRIVER' => 'file',
    'CACHE_STORE' => 'array',
    'QUEUE_CONNECTION' => 'sync',
    'MAIL_MAILER' => 'array',
    'CLOUDINARY_URL' => '',
    'FONNTE_TOKEN' => '',
    'MIDTRANS_IS_PRODUCTION' => 'false',
    'MIDTRANS_SERVER_KEY' => '',
    'MIDTRANS_CLIENT_KEY' => '',
];

foreach ($envOverrides as $k => $v) {
    putenv("$k=$v");
    $_ENV[$k] = $v;
    $_SERVER[$k] = $v;
}

require $baseDir . '/vendor/autoload.php';
$app = require $baseDir . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Accommodation;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\CorporatePackage;
use App\Models\DateSetting;
use App\Models\User;
use App\Support\SuperadminProvisioner;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

set_exception_handler(function (Throwable $e) {
    fwrite(STDERR, "[E2E_BOOTSTRAP_ERROR] " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n");
    exit(1);
});

// 1. Jalankan seluruh migrasi kecuali MySQL-only MODIFY COLUMN pada 2026_07_30_110000
Schema::dropAllTables();

$kernel->call('migrate:install');

// Buat tabel users dengan schema final tanpa CHECK constraint enum MySQL agar SQLite mendukung role=superadmin
$migrations = [
    '0001_01_01_000000_create_users_table',
    '0001_01_01_000001_create_cache_table',
    '0001_01_01_000002_create_jobs_table',
    '2026_05_19_041410_create_accommodations_table',
    '2026_05_19_041411_create_bookings_table',
    '2026_05_22_082039_add_columns_to_users_table',
    '2026_05_22_092538_add_role_to_users_table',
    '2026_05_22_112954_change_gambar_column_type_to_json_in_accommodations_table',
    '2026_05_22_120635_create_date_settings_table',
    '2026_07_26_210430_add_reschedule_columns_to_bookings_table',
    '2026_07_27_181425_add_jumlah_pax_to_bookings_table',
    '2026_07_28_102547_create_corporate_packages_table',
    '2026_07_28_102555_add_corporate_package_id_to_bookings_table',
    '2026_07_28_110707_update_corporate_packages_table',
    '2026_07_29_180000_add_blocked_dates_to_accommodations_and_corporate_packages_tables',
];

foreach ($migrations as $m) {
    $file = $baseDir . '/database/migrations/' . $m . '.php';
    $instance = require $file;
    $instance->up();
    DB::table('migrations')->insert(['migration' => $m, 'batch' => 1]);
}

// Recreate users table cleanly without SQLite ENUM check constraint
Schema::dropIfExists('users');
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('gender')->nullable();
    $table->string('phone')->nullable();
    $table->string('email')->unique();
    $table->string('google_id')->nullable();
    $table->timestamp('email_verified_at')->nullable();
    $table->string('password')->nullable();
    $table->string('role')->default('user');
    $table->string('status')->default('approved');
    $table->timestamp('last_login_at')->nullable();
    $table->rememberToken();
    $table->timestamps();
});
DB::table('migrations')->insert([
    'migration' => '2026_07_30_110000_add_columns_to_users_table_for_superadmin',
    'batch' => 1,
]);

// Run remaining migrations cleanly
$kernel->call('migrate', ['--force' => true]);

// Pastikan hanya paket corporate deterministik E2E yang aktif (hapus hasil seeder bawaan jika ada yang mengarah ke URL eksternal)
CorporatePackage::query()->delete();
Accommodation::query()->delete();
Booking::query()->delete();
DateSetting::query()->delete();
ActivityLog::query()->delete();
User::query()->delete();

// 2. Seed Users (Superadmin, Admin Approved, Admin Pending untuk Reject, Admin Approved Disposable untuk Delete, & Guests)
SuperadminProvisioner::provision();

$adminMain = User::create([
    'name' => 'Admin Utama E2E',
    'gender' => 'Laki-laki',
    'phone' => '081234500001',
    'email' => 'admin.e2e@landeuh.test',
    'password' => Hash::make('E2ePass123!'),
    'role' => 'admin',
    'status' => 'approved',
    'email_verified_at' => now(),
]);
ActivityLog::log('Login ke Dashboard', $adminMain->id);

User::create([
    'name' => 'Admin Reject E2E',
    'gender' => 'Perempuan',
    'phone' => '081234500002',
    'email' => 'admin.reject.e2e@landeuh.test',
    'password' => Hash::make('E2ePass123!'),
    'role' => 'admin',
    'status' => 'pending',
    'email_verified_at' => now(),
]);

User::create([
    'name' => 'Admin Hapus E2E',
    'gender' => 'Laki-laki',
    'phone' => '081234500003',
    'email' => 'admin.delete.e2e@landeuh.test',
    'password' => Hash::make('E2ePass123!'),
    'role' => 'admin',
    'status' => 'approved',
    'email_verified_at' => now(),
]);

$guestMain = User::create([
    'name' => 'Tamu Utama E2E',
    'gender' => 'Laki-laki',
    'phone' => '081234500010',
    'email' => 'tamu.e2e@landeuh.test',
    'password' => Hash::make('E2ePass123!'),
    'role' => 'user',
    'status' => 'approved',
    'email_verified_at' => now(),
]);

User::create([
    'name' => 'Budi Santoso E2E',
    'gender' => 'Laki-laki',
    'phone' => '081234500011',
    'email' => 'budi.pelanggan@landeuh.test',
    'password' => Hash::make('E2ePass123!'),
    'role' => 'user',
    'status' => 'approved',
    'email_verified_at' => now(),
]);

User::create([
    'name' => 'Citra Dewi E2E',
    'gender' => 'Perempuan',
    'phone' => '081234500012',
    'email' => 'citra.pelanggan@landeuh.test',
    'password' => Hash::make('E2ePass123!'),
    'role' => 'user',
    'status' => 'approved',
    'email_verified_at' => now(),
]);

// 3. Seed Accommodations (4 unit mencakup semua jenis & rentang harga)
$cabinPinus = Accommodation::create([
    'judul' => 'Cabin Pinus E2E',
    'jenis' => 'Cabin',
    'kasur' => '1 Queen Bed',
    'merokok' => false,
    'fasilitas' => ['AC', 'WiFi', 'Air Panas', 'Teras'],
    'makanan' => ['Air Mineral', 'Kopi & Teh'],
    'max_orang' => 4,
    'catatan' => ['Check-in 14.00 WIB', 'Check-out 12.00 WIB'],
    'slot' => 3,
    'harga_weekday' => 850000,
    'harga_weekend' => 1050000,
    'harga_highseason' => 1350000,
    'gambar' => ['images/akomodasi/carousel/a.webp'],
    'blocked_dates' => [],
]);

$glampingVip = Accommodation::create([
    'judul' => 'Glamping VIP E2E',
    'jenis' => 'Glamping',
    'kasur' => '2 Queen Bed',
    'merokok' => false,
    'fasilitas' => ['AC', 'WiFi', 'Private Deck', 'River View'],
    'makanan' => ['Sarapan 4 Pax'],
    'max_orang' => 6,
    'catatan' => ['Check-in 14.00 WIB'],
    'slot' => 3,
    'harga_weekday' => 1250000,
    'harga_weekend' => 1500000,
    'harga_highseason' => 1850000,
    'gambar' => ['images/akomodasi/glamping_vip/c.webp'],
    'blocked_dates' => [],
]);

$rumahIndustrial = Accommodation::create([
    'judul' => 'Rumah Industrial E2E',
    'jenis' => 'Rumah Industrial',
    'kasur' => '3 King Bed',
    'merokok' => false,
    'fasilitas' => ['AC', 'WiFi', 'Dapur Lengkap', 'Ruang Keluarga'],
    'makanan' => ['Sarapan 6 Pax'],
    'max_orang' => 8,
    'catatan' => ['Cocok untuk keluarga besar'],
    'slot' => 2,
    'harga_weekday' => 1750000,
    'harga_weekend' => 2100000,
    'harga_highseason' => 2500000,
    'gambar' => ['images/akomodasi/carousel/a.webp'],
    'blocked_dates' => [],
]);

Accommodation::create([
    'judul' => 'Unit Hapus E2E',
    'jenis' => 'Cabin',
    'kasur' => '1 Single Bed',
    'merokok' => false,
    'fasilitas' => ['Kipas Angin', 'WiFi'],
    'makanan' => ['Air Mineral'],
    'max_orang' => 2,
    'catatan' => ['Unit khusus uji hapus'],
    'slot' => 1,
    'harga_weekday' => 650000,
    'harga_weekend' => 750000,
    'harga_highseason' => 950000,
    'gambar' => ['images/akomodasi/carousel/a.webp'],
    'blocked_dates' => [],
]);

// 4. Seed Corporate Packages (6 paket agar CorporatePackageController::index tidak memicu CorporatePackageSeeder bawaan: 1 Glamping + 5 Cabin)
$corpCabin = CorporatePackage::create([
    'judul' => 'Fullboard Cabin Gathering E2E',
    'jenis' => 'Corporate Cabin',
    'jenis_akomodasi' => 'Cabin',
    'accommodation_ids' => [$cabinPinus->id],
    'fasilitas' => ['Akses seluruh area Cabin', 'Api unggun'],
    'makanan' => ['Makan 3x sehari'],
    'max_orang' => 120,
    'catatan' => ['Minimal 25 pax'],
    'slot' => $cabinPinus->slot,
    'harga_weekday' => 450000,
    'harga_weekend' => 500000,
    'harga_highseason' => 550000,
    'gambar' => ['images/paket_corporate/trekking1.webp'],
    'blocked_dates' => [],
]);

CorporatePackage::create([
    'judul' => 'Fullboard Glamping Outing E2E',
    'jenis' => 'Corporate Glamping',
    'jenis_akomodasi' => 'Glamping',
    'accommodation_ids' => [$glampingVip->id],
    'fasilitas' => ['Akses area Glamping VIP', 'Jeep Offroad'],
    'makanan' => ['Makan 3x + Coffee Break'],
    'max_orang' => 150,
    'catatan' => ['Minimal 25 pax'],
    'slot' => $glampingVip->slot,
    'harga_weekday' => 600000,
    'harga_weekend' => 650000,
    'harga_highseason' => 750000,
    'gambar' => ['images/paket_corporate/offroad1.webp'],
    'blocked_dates' => [],
]);

CorporatePackage::create([
    'judul' => 'Paket Hapus E2E',
    'jenis' => 'Corporate Cabin',
    'jenis_akomodasi' => 'Cabin',
    'accommodation_ids' => [$cabinPinus->id],
    'fasilitas' => ['Fasilitas uji hapus'],
    'makanan' => ['Snack'],
    'max_orang' => 60,
    'catatan' => ['Untuk uji delete'],
    'slot' => $cabinPinus->slot,
    'harga_weekday' => 350000,
    'harga_weekend' => 400000,
    'harga_highseason' => 450000,
    'gambar' => ['images/akomodasi/carousel/a.webp'],
    'blocked_dates' => [],
]);

CorporatePackage::create([
    'judul' => 'Corporate Cabin Retreat E2E',
    'jenis' => 'Corporate Cabin',
    'jenis_akomodasi' => 'Cabin',
    'accommodation_ids' => [$cabinPinus->id],
    'fasilitas' => ['Ruang Meeting', 'Sound System'],
    'makanan' => ['Makan 3x + Snack'],
    'max_orang' => 100,
    'catatan' => ['Minimal 25 pax'],
    'slot' => $cabinPinus->slot,
    'harga_weekday' => 475000,
    'harga_weekend' => 525000,
    'harga_highseason' => 575000,
    'gambar' => ['images/akomodasi/carousel/a.webp'],
    'blocked_dates' => [],
]);

CorporatePackage::create([
    'judul' => 'Corporate Cabin Executive E2E',
    'jenis' => 'Corporate Cabin',
    'jenis_akomodasi' => 'Cabin',
    'accommodation_ids' => [$cabinPinus->id],
    'fasilitas' => ['Akses Private Lounge', 'Api Unggun'],
    'makanan' => ['Makan 3x Prasmanan'],
    'max_orang' => 90,
    'catatan' => ['Minimal 25 pax'],
    'slot' => $cabinPinus->slot,
    'harga_weekday' => 490000,
    'harga_weekend' => 540000,
    'harga_highseason' => 590000,
    'gambar' => ['images/akomodasi/carousel/a.webp'],
    'blocked_dates' => [],
]);

CorporatePackage::create([
    'judul' => 'Corporate Cabin Workshop E2E',
    'jenis' => 'Corporate Cabin',
    'jenis_akomodasi' => 'Cabin',
    'accommodation_ids' => [$cabinPinus->id],
    'fasilitas' => ['Proyektor & Screen', 'Coffee Break'],
    'makanan' => ['Makan 3x + BBQ'],
    'max_orang' => 110,
    'catatan' => ['Minimal 25 pax'],
    'slot' => $cabinPinus->slot,
    'harga_weekday' => 510000,
    'harga_weekend' => 560000,
    'harga_highseason' => 610000,
    'gambar' => ['images/akomodasi/carousel/a.webp'],
    'blocked_dates' => [],
]);

// 5. Seed Date Settings (disimpan sebagai string dipisahkan koma sesuai controller/view)
DateSetting::create([
    'type' => 'weekday',
    'name' => 'Weekday',
    'dates' => 'Minggu, Senin, Selasa, Rabu, Kamis',
]);
DateSetting::create([
    'type' => 'weekend',
    'name' => 'Weekend',
    'dates' => "Jum'at, Sabtu",
]);
DateSetting::create([
    'type' => 'highseason',
    'name' => 'Highseason Libur Panjang E2E',
    'dates' => Carbon::today()->addDays(90)->format('Y-m-d') . ', ' . Carbon::today()->addDays(91)->format('Y-m-d'),
]);

// Helper mencari weekday terdekat >= N hari ke depan (Minggu-Kamis: dayOfWeek 0..4)
$nextWeekday = function (int $minDaysAhead): Carbon {
    $d = Carbon::today()->addDays($minDaysAhead);
    while (!in_array($d->dayOfWeek, [0, 1, 2, 3, 4], true)) {
        $d->addDay();
    }
    return $d;
};

$dPending = $nextWeekday(25);
$dConflict = $nextWeekday(12);
$dCancel = $nextWeekday(32);
$dCorp = $nextWeekday(38);
$dReschedDone = $nextWeekday(44);
$dReschedRej = $nextWeekday(48);

// 6. Seed Bookings lintas status
Booking::create([
    'no_pesanan' => 'LND-E2E-PENDING',
    'accommodation_id' => $cabinPinus->id,
    'pemesan_nama' => $guestMain->name,
    'pemesan_telp' => $guestMain->phone,
    'pemesan_email' => $guestMain->email,
    'nama_tamu' => $guestMain->name,
    'check_in_date' => $dPending->format('Y-m-d'),
    'check_out_date' => $dPending->copy()->addDay()->format('Y-m-d'),
    'booked_dates' => [$dPending->format('Y-m-d')],
    'malam' => 1,
    'total' => 850000,
    'metode_pembayaran' => 'qris',
    'status' => 'pending',
    'payment_expired_at' => now()->addHour(),
]);

Booking::create([
    'no_pesanan' => 'LND-E2E-LUNAS-CONFLICT',
    'accommodation_id' => $glampingVip->id,
    'pemesan_nama' => $guestMain->name,
    'pemesan_telp' => $guestMain->phone,
    'pemesan_email' => $guestMain->email,
    'nama_tamu' => $guestMain->name,
    'check_in_date' => $dConflict->format('Y-m-d'),
    'check_out_date' => $dConflict->copy()->addDay()->format('Y-m-d'),
    'booked_dates' => [$dConflict->format('Y-m-d')],
    'malam' => 1,
    'total' => 1250000,
    'metode_pembayaran' => 'bca_va',
    'status' => 'success',
]);

Booking::create([
    'no_pesanan' => 'LND-E2E-CANCEL',
    'accommodation_id' => $rumahIndustrial->id,
    'pemesan_nama' => $guestMain->name,
    'pemesan_telp' => $guestMain->phone,
    'pemesan_email' => $guestMain->email,
    'nama_tamu' => $guestMain->name,
    'check_in_date' => $dCancel->format('Y-m-d'),
    'check_out_date' => $dCancel->copy()->addDays(2)->format('Y-m-d'),
    'booked_dates' => [$dCancel->format('Y-m-d'), $dCancel->copy()->addDay()->format('Y-m-d')],
    'malam' => 2,
    'total' => 3500000,
    'metode_pembayaran' => 'bni_va',
    'status' => 'failed',
]);

Booking::create([
    'no_pesanan' => 'LND-E2E-CORP',
    'corporate_package_id' => $corpCabin->id,
    'pemesan_nama' => 'Budi Santoso E2E',
    'pemesan_telp' => '081234500011',
    'pemesan_email' => 'budi.pelanggan@landeuh.test',
    'nama_tamu' => 'PT Maju Bersama',
    'check_in_date' => $dCorp->format('Y-m-d'),
    'check_out_date' => $dCorp->copy()->addDay()->format('Y-m-d'),
    'booked_dates' => [$dCorp->format('Y-m-d')],
    'malam' => 1,
    'jumlah_pax' => 30,
    'total' => 13500000,
    'metode_pembayaran' => 'mandiri_va',
    'status' => 'success',
]);

Booking::create([
    'no_pesanan' => 'LND-E2E-RESCHED-DONE',
    'accommodation_id' => $cabinPinus->id,
    'pemesan_nama' => 'Citra Dewi E2E',
    'pemesan_telp' => '081234500012',
    'pemesan_email' => 'citra.pelanggan@landeuh.test',
    'nama_tamu' => 'Citra Dewi E2E',
    'check_in_date' => $dReschedDone->format('Y-m-d'),
    'check_out_date' => $dReschedDone->copy()->addDay()->format('Y-m-d'),
    'booked_dates' => [$dReschedDone->format('Y-m-d')],
    'malam' => 1,
    'total' => 850000,
    'metode_pembayaran' => 'qris',
    'status' => 'rescheduled',
]);

Booking::create([
    'no_pesanan' => 'LND-E2E-RESCHED-REJECTED',
    'accommodation_id' => $glampingVip->id,
    'pemesan_nama' => 'Budi Santoso E2E',
    'pemesan_telp' => '081234500011',
    'pemesan_email' => 'budi.pelanggan@landeuh.test',
    'nama_tamu' => 'Budi Santoso E2E',
    'check_in_date' => $dReschedRej->format('Y-m-d'),
    'check_out_date' => $dReschedRej->copy()->addDay()->format('Y-m-d'),
    'booked_dates' => [$dReschedRej->format('Y-m-d')],
    'malam' => 1,
    'total' => 1250000,
    'metode_pembayaran' => 'gopay',
    'status' => 'reschedule_rejected',
]);

$dTwoNights = $nextWeekday(52);
Booking::create([
    'no_pesanan' => 'LND-E2E-TWO-NIGHTS',
    'accommodation_id' => $rumahIndustrial->id,
    'pemesan_nama' => 'Citra Dewi E2E',
    'pemesan_telp' => '081234500012',
    'pemesan_email' => 'citra.pelanggan@landeuh.test',
    'nama_tamu' => 'Citra Dewi E2E',
    'check_in_date' => $dTwoNights->format('Y-m-d'),
    'check_out_date' => $dTwoNights->copy()->addDays(2)->format('Y-m-d'),
    'booked_dates' => [$dTwoNights->format('Y-m-d'), $dTwoNights->copy()->addDay()->format('Y-m-d')],
    'malam' => 2,
    'total' => 3500000,
    'metode_pembayaran' => 'qris',
    'status' => 'pending',
    'payment_expired_at' => now()->addHour(),
]);

// Simpan metadata tanggal referensi agar spec test bisa memakainya secara deterministik
file_put_contents($tmpDir . DIRECTORY_SEPARATOR . 'seed-meta.json', json_encode([
    'conflictDate' => $dConflict->format('Y-m-d'),
    'cabinPinusId' => $cabinPinus->id,
    'glampingVipId' => $glampingVip->id,
    'rumahIndustrialId' => $rumahIndustrial->id,
    'corpCabinId' => $corpCabin->id,
], JSON_PRETTY_PRINT));

echo "E2E_DB_BOOTSTRAPPED\n";
